<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Arquivo;
use App\Models\Member;
use App\Models\PrayerRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PortalAccessTest extends TestCase
{
    use RefreshDatabase;

    private function person(string $role = 'Membro'): User
    {
        Role::findOrCreate($role, 'web');
        $user = User::factory()->create();
        $user->assignRole($role);
        Member::create(['user_id' => $user->id, 'name' => $user->name, 'email' => $user->email]);
        return $user;
    }

    private function prayer(User $author, string $audience = 'lideranca'): PrayerRequest
    {
        return PrayerRequest::create([
            'user_id' => $author->id, 'subject' => 'Pedido reservado', 'person' => 'Pessoa exemplo',
            'body' => 'CONTEUDO CONFIDENCIAL DE TESTE', 'categories' => ['Saúde'], 'audience' => $audience,
        ]);
    }

    public function test_visitors_cannot_access_community_pages_or_downloads(): void
    {
        foreach (['/dashboard', '/membros', '/comunicados', '/oracao', '/materiais', '/materiais/1/download', '/materiais/1/visualizar', '/membros/1/foto'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_members_can_navigate_every_main_module(): void
    {
        $this->actingAs($this->person());
        $this->get('/dashboard')->assertRedirect('/mural');
        foreach (['/membros', '/comunicados', '/oracao', '/materiais', '/oracao/novo', '/files/upload'] as $url) {
            $this->get($url)->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        }
    }

    public function test_members_cannot_manage_other_members_or_create_announcements(): void
    {
        $member = $this->person();
        $other = $this->person();
        $this->actingAs($member)->get('/users')->assertForbidden();
        $this->get('/membros/'.$other->id.'/edit')->assertForbidden();
        $this->put('/membros/'.$other->id, ['name' => 'Alterado'])->assertForbidden();
        $this->post('/comunicados', ['title' => 'Aviso', 'body' => 'Teste', 'publish' => 'published'])->assertForbidden();
        $this->post('/membros', ['name' => 'Tentativa'])->assertForbidden();
    }

    public function test_private_prayers_are_hidden_from_other_members(): void
    {
        $private = $this->prayer($this->person());
        $this->actingAs($this->person())->get('/oracao?status=todos')->assertOk()->assertDontSee($private->body);
        $this->get('/oracao/'.$private->id.'/editar')->assertForbidden();
        $this->post('/oracao/'.$private->id.'/orando', ['support' => true])->assertForbidden();
        $this->patch('/oracao/'.$private->id.'/situacao', ['status' => 'respondido'])->assertForbidden();
        $this->delete('/oracao/'.$private->id)->assertForbidden();
        $this->assertDatabaseHas('prayer_requests', ['id' => $private->id, 'deleted_at' => null]);
    }

    public function test_author_and_leadership_can_read_private_prayers(): void
    {
        $author = $this->person();
        $private = $this->prayer($author);
        $this->actingAs($author)->get('/oracao')->assertSee($private->body);
        $this->actingAs($this->person('Líder'))->get('/oracao')->assertSee($private->body);
    }

    public function test_shared_prayers_are_visible_but_cannot_be_edited_by_another_member(): void
    {
        $shared = $this->prayer($this->person(), 'membros');
        $this->actingAs($this->person())->get('/oracao')->assertSee($shared->body);
        $this->put('/oracao/'.$shared->id, ['subject' => 'Alterado'])->assertForbidden();
    }

    public function test_member_can_submit_a_prayer_and_choose_the_audience(): void
    {
        $member = $this->person();
        $this->actingAs($member)->post('/oracao', [
            'subject' => 'Vida espiritual', 'person' => 'Nossa família', 'body' => 'Pedido de exemplo',
            'categories' => ['Vida espiritual'], 'audience' => 'lideranca',
        ])->assertSessionHasNoErrors()->assertRedirect('/oracao');
        $this->assertDatabaseHas('prayer_requests', ['user_id' => $member->id, 'audience' => 'lideranca']);
    }

    public function test_support_is_idempotent_and_can_be_removed(): void
    {
        $prayer = $this->prayer($this->person(), 'membros');
        $member = $this->person();
        $this->actingAs($member)->post('/oracao/'.$prayer->id.'/orando', ['support' => true])->assertRedirect();
        $this->post('/oracao/'.$prayer->id.'/orando', ['support' => true])->assertRedirect();
        $this->assertDatabaseCount('prayer_supports', 1);
        $this->post('/oracao/'.$prayer->id.'/orando', ['support' => false]);
        $this->assertDatabaseCount('prayer_supports', 0);
    }

    public function test_drafts_do_not_appear_for_members(): void
    {
        $leader = $this->person('Líder');
        $draft = Announcement::create(['user_id' => $leader->id, 'title' => 'RASCHUNHO RESERVADO', 'body' => 'Revisão']);
        $this->actingAs($this->person())->get('/comunicados')->assertDontSee($draft->title);
        $this->get('/dashboard')->assertDontSee($draft->title);
        $this->actingAs($leader)->get('/comunicados')->assertSee($draft->title);
    }

    public function test_leadership_can_publish_and_archive_announcements(): void
    {
        $this->actingAs($this->person('Líder'))->post('/comunicados', ['title' => 'Novo aviso', 'body' => 'Texto do aviso', 'publish' => 'published', 'pinned' => 1])->assertRedirect('/comunicados');
        $notice = Announcement::firstOrFail();
        $this->assertNotNull($notice->published_at);
        $this->delete('/comunicados/'.$notice->id)->assertRedirect('/comunicados');
        $this->assertSoftDeleted($notice);
    }

    public function test_uploads_are_private_and_downloads_require_authentication(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        $this->actingAs($this->person('Admin'))->post('/files', [
            'name' => 'Aula de teste', 'category' => 'ebd', 'file' => UploadedFile::fake()->create('aula.pdf', 3, 'application/pdf'),
        ])->assertSessionHasNoErrors()->assertRedirect();
        $file = Arquivo::firstOrFail();
        Storage::disk('local')->assertExists($file->path);
        Storage::disk('public')->assertMissing($file->path);
        $this->actingAs($this->person())->get('/materiais/'.$file->id.'/download')->assertOk();
        $this->get('/materiais/'.$file->id.'/visualizar')->assertOk();
    }

    public function test_disabled_downloads_are_enforced_on_the_server(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('materiais/restrito.pdf', 'conteudo');
        $file = Arquivo::create(['name' => 'Restrito', 'category' => 'ebd', 'user_id' => $this->person('Admin')->id, 'path' => 'materiais/restrito.pdf', 'mime_type' => 'application/pdf', 'size' => 8, 'downloads_enabled' => false]);
        $this->actingAs($this->person())->get('/materiais/'.$file->id.'/download')->assertForbidden();
    }

    public function test_members_can_only_upload_to_the_community_area(): void
    {
        $this->actingAs($this->person())->post('/files', ['name' => 'Tentativa', 'category' => 'ebd', 'external_url' => 'https://example.org/aula'])->assertSessionHasErrors('category');
        $this->post('/files', ['name' => 'Compartilhamento', 'category' => 'comunhao', 'external_url' => 'https://example.org/material'])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertDatabaseCount('files', 1);
    }

    public function test_members_cannot_archive_other_members_materials(): void
    {
        $file = Arquivo::create(['name' => 'Contribuição', 'category' => 'comunhao', 'user_id' => $this->person()->id, 'external_url' => 'https://example.org/material']);
        $this->actingAs($this->person())->delete('/materiais/'.$file->id)->assertForbidden();
    }

    public function test_external_materials_reject_javascript_links(): void
    {
        $this->actingAs($this->person('Admin'))->post('/files', ['name' => 'Link inválido', 'category' => 'ebd', 'external_url' => 'javascript:alert(1)'])->assertSessionHasErrors('external_url');
    }

    public function test_archived_members_can_be_restored(): void
    {
        $user = $this->person();
        $member = Member::where('user_id', $user->id)->firstOrFail();
        $member->delete();
        $this->actingAs($this->person('Admin'))->post('/membros/'.$member->id.'/restore')->assertRedirect('/membros/excluidos');
        $this->assertNotSoftDeleted($member);
    }

    public function test_last_administrator_cannot_be_removed_or_demoted(): void
    {
        $admin = $this->person('Admin');
        $this->actingAs($admin)->delete('/users/'.$admin->id)->assertForbidden();
        $this->put('/users/'.$admin->id, ['name' => $admin->name, 'email' => $admin->email, 'role' => 'Membro'])->assertForbidden();
        $this->delete('/profile', ['password' => 'password'])->assertForbidden();
    }

    public function test_administrator_can_open_all_management_forms(): void
    {
        $admin = $this->person('Admin');
        $member = $this->person();
        $prayer = $this->prayer($member);
        $announcement = Announcement::create(['user_id' => $admin->id, 'title' => 'Aviso', 'body' => 'Teste']);
        $file = Arquivo::create(['user_id' => $admin->id, 'name' => 'Material', 'category' => 'ebd', 'external_url' => 'https://example.org/aula']);
        $this->actingAs($admin);
        foreach (['/users','/users/create','/users/'.$member->id.'/edit','/membros/'.$member->id.'/edit','/membros/excluidos','/comunicados/novo','/comunicados/'.$announcement->id.'/editar','/oracao/'.$prayer->id.'/editar','/materiais/'.$file->id,'/profile'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_import_previews_without_writing_and_does_not_reset_existing_passwords(): void
    {
        $path = storage_path('framework/testing/ibrsp-import-test.csv');
        \Illuminate\Support\Facades\File::ensureDirectoryExists(dirname($path));
        file_put_contents($path, "Nome;E-mail;Telefone\nPessoa Exemplo;importado@ibrsp.test;\n");
        $this->artisan('ibrsp:importar-membros', ['arquivo' => $path])->assertExitCode(0);
        $this->assertDatabaseCount('members', 0);
        $this->artisan('ibrsp:importar-membros', ['arquivo' => $path, '--aplicar' => true])->assertExitCode(0);
        $member = Member::firstOrFail();
        $this->artisan('ibrsp:importar-membros', ['arquivo' => $path, '--aplicar' => true, '--atualizar' => true])->assertExitCode(0);
        $this->assertDatabaseCount('members', 1);
        $this->assertDatabaseCount('users', 0);
        $this->assertSame($member->id, Member::firstOrFail()->id);
        unlink($path);
    }

    public function test_demo_import_rejects_real_email_addresses(): void
    {
        config(['ibrsp.demo' => true]);
        $path = storage_path('framework/testing/ibrsp-import-real-test.csv');
        \Illuminate\Support\Facades\File::ensureDirectoryExists(dirname($path));
        file_put_contents($path, "Nome,E-mail\nExemplo,pessoa@example.org\n");
        $this->artisan('ibrsp:importar-membros', ['arquivo' => $path, '--aplicar' => true])->assertExitCode(1);
        $this->assertDatabaseCount('users', 0);
        unlink($path);
    }

    public function test_review_accounts_can_sign_in_without_appearing_in_the_member_directory(): void
    {
        $reviewer = $this->person('Admin');
        $member = $this->person();
        config(['ibrsp.directory_hidden_emails' => [$reviewer->email]]);
        $this->assertFalse(User::directory()->whereKey($reviewer->id)->exists());
        $this->assertTrue(User::directory()->whereKey($member->id)->exists());
        $this->actingAs($reviewer)->get('/dashboard')->assertOk();
    }

    public function test_directory_keeps_people_without_email_and_with_shared_family_email(): void
    {
        config(['ibrsp.demo' => false]);
        $path = storage_path('framework/testing/shared-directory.csv');
        \Illuminate\Support\Facades\File::ensureDirectoryExists(dirname($path));
        file_put_contents($path, "Nome,E-mail,Telefone\nPessoa Um,familia@example.org,123\nPessoa Dois,familia@example.org,456\nPessoa Sem Email,,789\n");
        $this->artisan('ibrsp:importar-membros', ['arquivo' => $path, '--aplicar' => true])->assertExitCode(0);
        $this->assertDatabaseCount('members', 3);
        $this->assertDatabaseCount('users', 0);
        $this->assertSame(3, Member::directory()->count());
        $this->assertDatabaseHas('members', ['name' => 'Pessoa Sem Email', 'email' => null]);
        unlink($path);
    }

    public function test_member_directory_photos_require_login_and_are_served_privately(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('membros/retrato.jpeg', 'imagem de teste');
        $member = Member::create(['name' => 'Pessoa do diretório', 'foto' => 'retrato.jpeg']);
        $this->get('/membros/'.$member->id.'/foto')->assertRedirect('/login');
        $this->actingAs($this->person())->get('/membros/'.$member->id.'/foto')->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
    }

    public function test_leadership_can_register_a_directory_entry_without_creating_login(): void
    {
        $this->actingAs($this->person('Líder'))->post('/membros', ['name' => 'Pessoa sem conta', 'telefone' => '12345'])->assertRedirect('/membros');
        $this->assertDatabaseHas('members', ['name' => 'Pessoa sem conta', 'email' => null]);
        $this->assertDatabaseCount('users', 1);
    }
}
