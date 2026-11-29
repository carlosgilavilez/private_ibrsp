<?php

namespace Tests\Feature;

use App\Models\PrayerRequest;
use App\Models\User;
use App\Support\PrayerPdf;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PrayerInboxTest extends TestCase
{
    use RefreshDatabase;

    private function person(string $role = 'Membro', array $attributes = []): User
    {
        Role::findOrCreate($role, 'web');
        $user = User::factory()->create($attributes);
        $user->assignRole($role);
        return $user;
    }

    private function payload(array $attributes = []): array
    {
        return $attributes + ['subject' => 'Pedido de teste', 'person' => 'Pessoa de teste', 'body' => 'Conteúdo sintético para oração',
            'audience' => 'lideranca', 'categories' => ['Família']];
    }

    private function prayer(User $author, array $attributes = []): PrayerRequest
    {
        return PrayerRequest::create($this->payload($attributes) + ['user_id' => $author->id, 'status' => 'em_oracao']);
    }

    public function test_inbox_and_exports_are_restricted_to_effective_leadership(): void
    {
        $paths = ['/oracao/recebidos', '/oracao/recebidos/imprimir', '/oracao/recebidos/pdf'];
        foreach ($paths as $path) $this->get($path)->assertRedirect('/login');

        $member = $this->person();
        $this->actingAs($member)->get('/oracao')->assertDontSee('Pedidos recebidos');
        foreach ($paths as $path) $this->get($path)->assertForbidden();

        foreach (['Admin', 'Administrador', 'Líder', 'Lider'] as $role) {
            $this->actingAs($this->person($role))->get('/oracao')->assertSee('Pedidos recebidos');
            $this->get('/oracao/recebidos')->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        }
        $admin = $this->person('Admin');
        $this->actingAs($admin)->post('/visualizacao/membro', ['return_to' => '/oracao/recebidos?status=respondido&audience=lideranca'])
            ->assertRedirect('/oracao?status=respondido');
        $this->get('/oracao')->assertDontSee('Pedidos recebidos');
        foreach ($paths as $path) $this->get($path)->assertForbidden();
        $this->delete('/visualizacao/membro', ['return_to' => '/oracao/recebidos?status=respondido#conteudo'])
            ->assertRedirect('/oracao/recebidos?status=respondido#conteudo');
    }

    public function test_new_member_submission_reaches_inbox_with_author_audience_and_status(): void
    {
        $member = $this->person('Membro', ['name' => 'Autor de teste']);
        $this->actingAs($member)->post('/oracao', $this->payload(['subject' => 'Novo pedido reservado']))
            ->assertRedirect('/oracao');
        $this->prayer($member, ['subject' => 'Pedido respondido', 'status' => 'respondido', 'audience' => 'membros']);
        $this->prayer($member, ['subject' => 'Pedido arquivado'])->delete();

        $response = $this->actingAs($this->person('Admin'))->get('/oracao/recebidos')->assertOk()
            ->assertSee('Novo pedido reservado')->assertSee('Autor de teste')->assertSee('Pessoa de teste')
            ->assertSee('Somente a liderança e o autor')->assertSee('Pedido respondido')->assertDontSee('Pedido arquivado')
            ->assertSee('Ver pedido completo')->assertViewHas('prayers', fn ($rows) => $rows->total() === 2);
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
    }

    public function test_search_is_grouped_with_audience_and_status_and_covers_subject_person_author(): void
    {
        $author = $this->person('Membro', ['name' => 'Autor Único']);
        $other = $this->person();
        $this->prayer($author, ['subject' => 'Título distintivo', 'person' => 'Pessoa distinta']);
        $this->prayer($other, ['subject' => 'Título distintivo', 'status' => 'respondido']);
        $this->prayer($other, ['person' => 'Pessoa distinta', 'audience' => 'membros']);
        $this->actingAs($this->person('Admin'));
        foreach (['Título distintivo', 'Pessoa distinta', 'Autor Único'] as $search) {
            $this->get('/oracao/recebidos?'.http_build_query(['search' => $search, 'status' => 'em_oracao', 'audience' => 'lideranca']))
                ->assertOk()->assertViewHas('prayers', fn ($rows) => $rows->total() === 1 && $rows->first()->user_id === $author->id);
        }
    }

    public function test_pagination_keeps_filters_and_escapes_submitted_text(): void
    {
        $member = $this->person();
        for ($i = 1; $i <= 14; $i++) $this->prayer($member, ['subject' => 'Busca '.$i, 'body' => '<script>alert("teste")</script>']);
        $this->actingAs($this->person('Admin'))->get('/oracao/recebidos?search=Busca&status=em_oracao&audience=lideranca')
            ->assertOk()->assertViewHas('prayers', fn ($rows) => $rows->count() === 12 && $rows->total() === 14)
            ->assertSee('search=Busca&amp;status=em_oracao&amp;audience=lideranca&amp;page=2', false)
            ->assertSee('&lt;script&gt;alert(', false)->assertDontSee('<script>alert(', false);
        $this->get('/oracao/recebidos?search=Busca&status=em_oracao&audience=lideranca&page=2')
            ->assertViewHas('prayers', fn ($rows) => $rows->count() === 2);
    }

    public function test_print_and_pdf_use_the_entire_filtered_inbox_and_preserve_return_filters(): void
    {
        $member = $this->person();
        for ($i = 1; $i <= 14; $i++) $this->prayer($member, ['subject' => 'Selecionado '.$i]);
        $this->prayer($member, ['subject' => 'Não selecionado', 'status' => 'respondido']);
        $this->prayer($member, ['subject' => 'Selecionado fora da audiência', 'audience' => 'membros']);
        $query = '?search=Selecionado&status=em_oracao&audience=lideranca';
        $this->actingAs($this->person('Admin'))->get('/oracao/recebidos/imprimir'.$query)->assertOk()
            ->assertViewHas('prayers', fn ($rows) => $rows->count() === 14)
            ->assertSee('Selecionado 14')->assertDontSee('Não selecionado')->assertDontSee('Selecionado fora da audiência')
            ->assertSee('Voltar aos pedidos recebidos')->assertSee('Busca: Selecionado');
        $renderer = Mockery::mock(PrayerPdf::class);
        $renderer->shouldReceive('render')->once()->with(Mockery::on(fn ($html) => str_contains($html, 'Selecionado 14')
            && ! str_contains($html, 'Não selecionado') && ! str_contains($html, 'Selecionado fora da audiência')))->andReturn('%PDF-1.7 TESTE');
        $this->app->instance(PrayerPdf::class, $renderer);
        $this->get('/oracao/recebidos/pdf'.$query)->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertDatabaseCount('prayer_requests', 16);
    }

    public function test_invalid_filters_are_rejected_and_empty_inbox_has_no_fake_requests(): void
    {
        $this->actingAs($this->person('Admin'))->get('/oracao/recebidos')->assertOk()->assertSee('Nenhum pedido recebido');
        $this->getJson('/oracao/recebidos?status=errado&audience=publico&search[]=indevido')
            ->assertUnprocessable()->assertJsonValidationErrors(['search', 'status', 'audience']);
        $this->get('/oracao/recebidos/imprimir')->assertOk()->assertSee('Nenhum pedido de oração neste filtro.');
        $this->assertDatabaseCount('prayer_requests', 0);
    }
}
