<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Arquivo;
use App\Models\CommunityForm;
use App\Models\FormAttachment;
use App\Models\FormResponse;
use App\Models\Member;
use App\Models\PrayerRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class MemberViewTest extends TestCase
{
    use RefreshDatabase;

    private function person(string $role = 'Membro'): User
    {
        Role::findOrCreate($role, 'web');
        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }

    private function preview(User $admin): void
    {
        $this->actingAs($admin)->post('/visualizacao/membro')
            ->assertRedirect('/dashboard')->assertSessionHas('member_view_user_id', $admin->id);
    }

    public function test_administrator_can_enter_and_leave_without_changing_account_roles(): void
    {
        foreach (['Admin', 'Administrador'] as $role) {
            $admin = $this->person($role);
            $password = $admin->password;
            $this->actingAs($admin)->get('/dashboard')->assertSee('Ver como membro');
            $this->preview($admin);
            $this->get('/dashboard')->assertOk()->assertSee('Visualizando como membro')
                ->assertSee('Voltar à administração')->assertDontSee('Ver como membro');
            $this->get('/comunicados')->assertDontSee('Novo comunicado');
            $this->get('/membros')->assertDontSee('Adicionar membro');
            $this->get('/atividades')->assertDontSee('Criar formulário');
            $this->assertTrue($admin->fresh()->hasRole($role));
            $this->assertSame($password, $admin->fresh()->password);
            $this->delete('/visualizacao/membro')->assertRedirect('/dashboard')->assertSessionMissing('member_view_user_id');
            $this->get('/users')->assertOk();
            $this->get('/comunicados')->assertSee('Novo comunicado');
        }
    }

    public function test_visitors_members_and_leaders_cannot_use_the_administrator_switch(): void
    {
        $this->post('/visualizacao/membro')->assertRedirect('/login');
        $this->delete('/visualizacao/membro')->assertRedirect('/login');
        foreach (['Membro', 'Líder'] as $role) {
            $this->actingAs($this->person($role))->post('/visualizacao/membro')
                ->assertForbidden()->assertSessionMissing('member_view_user_id');
            $this->delete('/visualizacao/membro')->assertForbidden();
            $this->get('/dashboard')->assertDontSee('Ver como membro')->assertDontSee('Voltar à administração');
        }
    }

    public function test_preview_enforces_member_permissions_on_direct_requests(): void
    {
        $admin = $this->person('Admin');
        $record = Member::create(['name' => 'Pessoa de teste']);
        $this->preview($admin);
        foreach (['/users', '/users/create', '/users/'.$admin->id.'/edit', '/comunicados/novo', '/membros/novo', '/membros/'.$record->id.'/edit', '/membros/excluidos', '/atividades/novo'] as $path) {
            $this->get($path)->assertForbidden()->assertSee('Voltar à administração');
        }
        $this->post('/comunicados', [])->assertForbidden();
        $this->post('/membros', [])->assertForbidden();
        $this->put('/membros/'.$record->id, ['name' => 'Alterado'])->assertForbidden();
        $this->post('/users', [])->assertForbidden();
        $this->post('/atividades', [])->assertForbidden();
        $this->assertDatabaseHas('members', ['id' => $record->id, 'name' => 'Pessoa de teste']);
        $this->assertDatabaseCount('announcements', 0);
        $this->assertDatabaseCount('community_forms', 0);
    }

    public function test_preview_hides_leadership_prayers_and_drafts_but_preserves_own_requests(): void
    {
        $admin = $this->person('Admin');
        $other = $this->person();
        $private = PrayerRequest::create(['user_id' => $other->id, 'subject' => 'Reservado à liderança', 'person' => 'Teste', 'body' => 'OUTRO_PEDIDO_RESERVADO', 'audience' => 'lideranca', 'categories' => []]);
        PrayerRequest::create(['user_id' => $admin->id, 'subject' => 'Meu pedido', 'person' => 'Teste', 'body' => 'PEDIDO_DO_PROPRIO_AUTOR', 'audience' => 'lideranca', 'categories' => []]);
        Announcement::create(['user_id' => $admin->id, 'title' => 'AVISO_EM_RASCUNHO', 'body' => 'Teste']);
        $draft = CommunityForm::create(['user_id' => $admin->id, 'title' => 'FORMULARIO_EM_RASCUNHO', 'category' => 'participacao', 'status' => 'rascunho', 'fields' => []]);
        $this->preview($admin);
        $this->get('/oracao')->assertDontSee('OUTRO_PEDIDO_RESERVADO')->assertSee('PEDIDO_DO_PROPRIO_AUTOR');
        $this->get('/oracao/'.$private->id.'/editar')->assertForbidden();
        $this->post('/oracao/'.$private->id.'/orando', ['support' => true])->assertForbidden();
        $this->get('/dashboard')->assertDontSee('AVISO_EM_RASCUNHO');
        $this->get('/comunicados')->assertDontSee('AVISO_EM_RASCUNHO');
        $this->get('/atividades')->assertDontSee('FORMULARIO_EM_RASCUNHO');
        $this->get('/atividades/'.$draft->id)->assertForbidden();
        $this->get('/atividades/'.$draft->id.'/respostas')->assertForbidden();
        $this->get('/atividades/'.$draft->id.'/exportar')->assertForbidden();
    }

    public function test_preview_applies_member_download_roles_and_private_response_attachments(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('materiais/teste.pdf', 'teste');
        $admin = $this->person('Admin');
        $other = $this->person();
        $file = Arquivo::create(['user_id' => $admin->id, 'name' => 'Material', 'category' => 'ebd', 'path' => 'materiais/teste.pdf', 'disk' => 'local', 'downloads_enabled' => true, 'download_roles' => ['Membro']]);
        $form = CommunityForm::create(['user_id' => $admin->id, 'title' => 'Atividade', 'category' => 'participacao', 'status' => 'aberto', 'fields' => []]);
        $response = FormResponse::create(['community_form_id' => $form->id, 'user_id' => $other->id, 'answers' => []]);
        $attachment = FormAttachment::create(['community_form_id' => $form->id, 'form_response_id' => $response->id, 'user_id' => $other->id, 'field_key' => 'f_arquivo', 'original_name' => 'teste.pdf', 'path' => 'materiais/teste.pdf', 'mime_type' => 'application/pdf', 'size' => 5]);
        $this->preview($admin);
        $this->get('/materiais/'.$file->id.'/download')->assertOk();
        $file->update(['download_roles' => ['Admin']]);
        $this->get('/materiais/'.$file->id.'/download')->assertForbidden();
        $file->update(['download_roles' => null, 'downloads_enabled' => false]);
        $this->get('/materiais/'.$file->id.'/download')->assertForbidden();
        foreach (['', '/visualizar', '/download'] as $suffix) {
            $this->get('/atividades/arquivos/'.$attachment->id.$suffix)->assertForbidden();
        }
    }

    public function test_standard_member_contributions_remain_available_in_preview(): void
    {
        $admin = $this->person('Admin');
        $this->preview($admin);
        $this->post('/files', ['name' => 'Tentativa de gestão', 'category' => 'ebd', 'external_url' => 'https://example.org/aula'])->assertSessionHasErrors('category');
        $this->post('/files', ['name' => 'Contribuição de teste', 'category' => 'comunhao', 'external_url' => 'https://example.org/material'])->assertSessionHasNoErrors()->assertRedirect();
        $this->post('/oracao', ['subject' => 'Pedido de teste', 'person' => 'Teste', 'body' => 'Pedido do autor', 'categories' => ['Família'], 'audience' => 'lideranca'])->assertSessionHasNoErrors()->assertRedirect('/oracao');
        $this->assertDatabaseHas('files', ['user_id' => $admin->id, 'category' => 'comunhao']);
        $this->assertDatabaseHas('prayer_requests', ['user_id' => $admin->id, 'audience' => 'lideranca']);
    }

    public function test_last_administrator_remains_protected_in_member_view(): void
    {
        $admin = $this->person('Admin');
        $this->preview($admin);
        $this->delete('/profile', ['password' => 'password'])->assertForbidden();
        $this->assertNotSoftDeleted($admin);
        $this->assertTrue($admin->fresh()->isAdministratorAccount());
    }

    public function test_preview_is_bound_to_the_account_and_cleared_on_logout(): void
    {
        $admin = $this->person('Admin');
        $otherAdmin = $this->person('Admin');
        $this->actingAs($otherAdmin)->withSession(['member_view_user_id' => $admin->id])->get('/users')->assertOk();
        $this->preview($admin);
        $this->post('/logout')->assertSessionMissing('member_view_user_id')->assertRedirect('/');
        $this->actingAs($admin)->get('/users')->assertOk();
    }
}
