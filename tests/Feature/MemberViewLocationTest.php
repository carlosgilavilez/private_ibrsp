<?php

namespace Tests\Feature;

use App\Models\CommunityForm;
use App\Models\FormAttachment;
use App\Models\FormResponse;
use App\Models\Member;
use App\Models\PrayerRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class MemberViewLocationTest extends TestCase
{
    use RefreshDatabase;

    private function administrator(): User
    {
        Role::findOrCreate('Admin', 'web');
        $user = User::factory()->create();
        $user->assignRole('Admin');
        $this->actingAs($user);
        return $user;
    }

    private function activity(User $author, string $status): CommunityForm
    {
        return CommunityForm::create(['user_id' => $author->id, 'title' => 'Atividade de teste', 'category' => 'participacao', 'status' => $status, 'fields' => []]);
    }

    public function test_switch_preserves_each_common_module_query_and_fragment_in_both_directions(): void
    {
        $admin = $this->administrator();
        foreach (['/dashboard', '/membros?search=Pessoa%20de%20teste&page=2#conteudo', '/comunicados?search=teste#comunicado-1', '/oracao?status=respondido&page=2', '/oracao/novo', '/atividades?page=2', '/materiais?category=ebd&search=amor&page=3', '/files/upload', '/profile'] as $target) {
            $this->post('/visualizacao/membro', ['return_to' => $target])->assertRedirect($target)
                ->assertSessionHas('member_view_user_id', $admin->id);
            $this->delete('/visualizacao/membro', ['return_to' => $target])->assertRedirect($target)
                ->assertSessionMissing('member_view_user_id');
        }
        $this->get('/membros?search=teste&page=2')->assertOk()->assertSee('data-member-view-switch', false)
            ->assertSee('value="/membros?search=teste&amp;page=2"', false);
    }

    public function test_administrative_pages_use_the_accessible_view_of_the_same_module(): void
    {
        $admin = $this->administrator();
        $person = Member::create(['name' => 'Pessoa de teste']);
        $draft = $this->activity($admin, 'rascunho');
        $open = $this->activity($admin, 'aberto');
        $private = PrayerRequest::create(['user_id' => User::factory()->create()->id, 'subject' => 'Pedido reservado', 'person' => 'Teste', 'body' => 'Privado', 'audience' => 'lideranca', 'categories' => []]);
        foreach ([
            '/membros/'.$person->id.'/edit' => '/membros', '/membros/novo' => '/membros', '/membros/excluidos' => '/membros',
            '/comunicados/novo' => '/comunicados', '/comunicados/1/editar' => '/comunicados',
            '/atividades/novo' => '/atividades', '/atividades/'.$draft->id => '/atividades',
            '/atividades/'.$draft->id.'/editar' => '/atividades',
            '/atividades/'.$open->id.'/respostas' => '/atividades/'.$open->id,
            '/atividades/'.$open->id.'/editar' => '/atividades/'.$open->id,
            '/atividades/'.$open->id.'/exportar' => '/atividades/'.$open->id,
            '/oracao/'.$private->id.'/editar' => '/oracao', '/users' => '/profile', '/users/create' => '/profile',
        ] as $target => $expected) {
            $this->post('/visualizacao/membro', ['return_to' => $target])->assertRedirect($expected);
            $this->delete('/visualizacao/membro', ['return_to' => $expected])->assertRedirect($expected);
        }
    }

    public function test_open_activity_and_own_prayer_remain_on_their_current_page(): void
    {
        $admin = $this->administrator();
        $form = $this->activity($admin, 'aberto');
        $prayer = PrayerRequest::create(['user_id' => $admin->id, 'subject' => 'Meu pedido', 'person' => 'Teste', 'body' => 'Teste', 'audience' => 'lideranca', 'categories' => []]);
        foreach (['/atividades/'.$form->id.'#conteudo', '/oracao/'.$prayer->id.'/editar'] as $target) {
            $this->post('/visualizacao/membro', ['return_to' => $target])->assertRedirect($target);
            $this->delete('/visualizacao/membro', ['return_to' => $target])->assertRedirect($target);
        }
    }

    public function test_private_response_attachment_cannot_be_kept_in_member_preview(): void
    {
        $admin = $this->administrator();
        $form = $this->activity($admin, 'aberto');
        $response = FormResponse::create(['community_form_id' => $form->id, 'user_id' => User::factory()->create()->id, 'answers' => []]);
        $attachment = FormAttachment::create(['community_form_id' => $form->id, 'form_response_id' => $response->id, 'user_id' => $response->user_id, 'field_key' => 'f_arquivo', 'original_name' => 'teste.pdf', 'path' => 'teste.pdf', 'mime_type' => 'application/pdf', 'size' => 5]);
        $target = '/atividades/arquivos/'.$attachment->id;
        $this->post('/visualizacao/membro', ['return_to' => $target])->assertRedirect('/atividades/'.$form->id);
        $this->get($target)->assertForbidden();
        $this->delete('/visualizacao/membro', ['return_to' => $target])->assertRedirect($target);
    }

    public function test_returning_from_a_forbidden_page_restores_that_administrative_page(): void
    {
        $admin = $this->administrator();
        $target = '/users/'.$admin->id.'/edit';
        $this->post('/visualizacao/membro', ['return_to' => '/membros'])->assertRedirect('/membros');
        $this->get($target)->assertForbidden()->assertSee('value="'.$target.'"', false);
        $this->delete('/visualizacao/membro', ['return_to' => $target])->assertRedirect($target);
        $this->get($target)->assertOk();
    }

    public function test_return_destination_rejects_external_control_and_non_portal_locations(): void
    {
        $this->administrator();
        foreach (['https://example.org/membros', '//example.org/membros', '/%2Fexample.org', '/%5Cexample.org', '/membros?x=%0D%0ALocation:evil', '/login', '/logout', '/visualizacao/membro', '/nao-existe', str_repeat('a', 4100), ['unexpected' => 'array']] as $target) {
            $this->post('/visualizacao/membro', ['return_to' => $target])->assertRedirect('/dashboard');
            $this->delete('/visualizacao/membro', ['return_to' => $target])->assertRedirect('/dashboard');
        }
    }

    public function test_legacy_activity_locations_keep_their_query_after_canonicalization(): void
    {
        $this->administrator();
        $this->post('/visualizacao/membro', ['return_to' => '/formularios?page=2#conteudo'])->assertRedirect('/atividades?page=2#conteudo');
        $this->delete('/visualizacao/membro', ['return_to' => '/formularios?page=2#conteudo'])->assertRedirect('/atividades?page=2#conteudo');
    }
}
