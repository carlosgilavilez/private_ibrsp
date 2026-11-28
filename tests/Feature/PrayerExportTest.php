<?php

namespace Tests\Feature;

use App\Models\PrayerRequest;
use App\Models\User;
use App\Support\PrayerPdf;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PrayerExportTest extends TestCase
{
    use RefreshDatabase;

    private function person(string $role = 'Membro'): User
    {
        Role::findOrCreate($role, 'web');
        $user = User::factory()->create();
        $user->assignRole($role);
        return $user;
    }

    private function prayer(User $author, string $body, string $audience = 'membros', string $status = 'em_oracao'): PrayerRequest
    {
        return PrayerRequest::create([
            'user_id' => $author->id, 'subject' => 'Pedido de teste', 'person' => 'Comunidade de teste',
            'body' => $body, 'audience' => $audience, 'status' => $status, 'categories' => ['Família'],
        ]);
    }

    public function test_print_and_pdf_require_authentication(): void
    {
        $this->get('/oracao/imprimir')->assertRedirect('/login');
        $this->get('/oracao/pdf')->assertRedirect('/login');
    }

    public function test_member_report_preserves_audience_status_and_archived_requests(): void
    {
        $member = $this->person();
        $other = $this->person();
        $this->prayer($other, 'PUBLICO_ATIVO');
        $this->prayer($other, 'RESERVADO_DE_OUTRA_PESSOA', 'lideranca');
        $this->prayer($member, 'MEU_RESERVADO', 'lideranca');
        $this->prayer($other, 'PUBLICO_RESPONDIDO', 'membros', 'respondido');
        $this->prayer($other, 'ARQUIVADO')->delete();
        $this->actingAs($member)->get('/oracao/imprimir')->assertOk()->assertSee('PUBLICO_ATIVO')->assertSee('MEU_RESERVADO')
            ->assertDontSee('RESERVADO_DE_OUTRA_PESSOA')->assertDontSee('PUBLICO_RESPONDIDO')->assertDontSee('ARQUIVADO');
        $this->get('/oracao/imprimir?status=respondido')->assertSee('PUBLICO_RESPONDIDO')->assertDontSee('PUBLICO_ATIVO')->assertDontSee('MEU_RESERVADO');
        $this->get('/oracao/imprimir?status=todos')->assertSee('PUBLICO_ATIVO')->assertSee('PUBLICO_RESPONDIDO')->assertSee('MEU_RESERVADO')->assertDontSee('RESERVADO_DE_OUTRA_PESSOA');
    }

    public function test_leadership_report_and_member_preview_use_their_respective_audiences(): void
    {
        $admin = $this->person('Admin');
        $this->prayer($this->person(), 'PEDIDO_SO_DA_LIDERANCA', 'lideranca');
        $this->actingAs($admin)->get('/oracao/imprimir')->assertSee('PEDIDO_SO_DA_LIDERANCA');
        $this->post('/visualizacao/membro')->assertRedirect('/dashboard');
        $this->get('/oracao/imprimir')->assertDontSee('PEDIDO_SO_DA_LIDERANCA');
        $this->delete('/visualizacao/membro');
        $this->get('/oracao/imprimir')->assertSee('PEDIDO_SO_DA_LIDERANCA');
    }

    public function test_report_contains_all_matching_pages_and_escapes_user_html(): void
    {
        $member = $this->person();
        for ($i = 1; $i <= 18; $i++) {
            $this->prayer($member, 'PEDIDO_RELATORIO_'.$i);
        }
        $this->prayer($member, '<script>CONTEUDO_ESCAPADO</script>');
        $this->actingAs($member)->get('/oracao')->assertViewHas('prayers', fn ($rows) => $rows->count() === 12);
        $this->get('/oracao/imprimir')->assertViewHas('prayers', fn ($rows) => $rows->count() === 19)
            ->assertSee('PEDIDO_RELATORIO_18')->assertSee('&lt;script&gt;CONTEUDO_ESCAPADO&lt;/script&gt;', false)
            ->assertDontSee('<script>CONTEUDO_ESCAPADO</script>', false);
    }

    public function test_pdf_receives_only_visible_requests_and_private_response_headers(): void
    {
        $member = $this->person();
        $this->prayer($member, 'MEU_PEDIDO_EXPORTADO');
        $this->prayer($this->person(), 'SEGREDO_NAO_EXPORTADO', 'lideranca');
        $renderer = Mockery::mock(PrayerPdf::class);
        $renderer->shouldReceive('render')->once()->with(Mockery::on(fn ($html) => str_contains($html, 'MEU_PEDIDO_EXPORTADO') && ! str_contains($html, 'SEGREDO_NAO_EXPORTADO') && ! str_contains($html, 'onclick=')))->andReturn('%PDF-1.7 TESTE');
        $this->app->instance(PrayerPdf::class, $renderer);
        $response = $this->actingAs($member)->get('/oracao/pdf')->assertOk()->assertHeader('Content-Type', 'application/pdf')->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $this->assertStringContainsString('attachment;', $response->headers->get('Content-Disposition'));
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
    }

    public function test_real_pdf_is_generated_for_an_empty_report_without_examples(): void
    {
        $response = $this->actingAs($this->person())->get('/oracao/pdf')->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-', $response->getContent());
        $this->assertGreaterThan(3000, strlen($response->getContent()));
        $this->assertDatabaseCount('prayer_requests', 0);
    }

    public function test_legacy_activity_links_and_submissions_remain_authorized(): void
    {
        $member = $this->person();
        $this->actingAs($member)->get('/formularios?page=2')->assertRedirect('/atividades?page=2');
        $this->get('/formularios/novo')->assertRedirect('/atividades/novo');
        $this->get('/atividades/novo')->assertForbidden();
        $this->post('/formularios', [])->assertForbidden();
    }
}
