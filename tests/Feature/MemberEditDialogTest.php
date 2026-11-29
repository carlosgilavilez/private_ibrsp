<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class MemberEditDialogTest extends TestCase
{
    use RefreshDatabase;

    private function person(string $role): User
    {
        Role::findOrCreate($role, 'web');
        $user = User::factory()->create();
        $user->assignRole($role);
        return $user;
    }

    public function test_dialog_requires_leadership_and_keeps_normal_page_fallback(): void
    {
        $record = Member::create(['name' => 'Ficha de ensaio', 'telefone' => 'CONTATO_RESERVADO']);
        $path = '/membros/'.$record->id.'/edit';
        $this->get($path, ['X-Portal-Dialog' => '1'])->assertRedirect('/login');
        $this->actingAs($this->person('Membro'))->get($path, ['X-Portal-Dialog' => '1'])
            ->assertForbidden()->assertDontSee('CONTATO_RESERVADO');
        foreach (['Admin', 'Líder'] as $role) {
            $this->actingAs($this->person($role))->get($path, ['X-Portal-Dialog' => '1'])->assertOk()
                ->assertSee('data-portal-dialog-content', false)->assertSee('data-portal-dialog-form', false)
                ->assertSee('CONTATO_RESERVADO')->assertDontSee('portal-shell');
            $this->get($path)->assertOk()->assertSee('portal-shell');
        }
        $admin = $this->person('Admin');
        $this->actingAs($admin)->post('/visualizacao/membro');
        $this->get($path, ['X-Portal-Dialog' => '1'])->assertForbidden()->assertDontSee('CONTATO_RESERVADO');
        $this->putJson('/membros/'.$record->id, ['name' => 'Indevido'])->assertForbidden();
        $this->assertSame('Ficha de ensaio', $record->fresh()->name);
    }

    public function test_validation_does_not_modify_member_and_multipart_save_keeps_directory_context(): void
    {
        Storage::fake('local');
        $record = Member::create(['name' => 'Ficha de ensaio', 'telefone' => 'Contato existente', 'foto' => 'original.jpg']);
        Storage::disk('local')->put('membros/original.jpg', 'original preserved');
        $this->actingAs($this->person('Admin'))->putJson('/membros/'.$record->id, ['name' => '', 'telefone' => 'Indevido'])
            ->assertUnprocessable()->assertJsonValidationErrors('name');
        $this->assertSame('Contato existente', $record->fresh()->telefone);
        $destination = '/membros?search=Ficha&page=2#membro-'.$record->id;
        $this->post('/membros/'.$record->id, ['_method' => 'PUT', 'name' => 'Ficha atualizada',
            'foto' => UploadedFile::fake()->createWithContent('retrato.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+yqzwAAAAASUVORK5CYII=')),
            'return_to' => $destination, 'user_id' => 999], ['Accept' => 'application/json'])
            ->assertOk()->assertJsonPath('redirect', $destination);
        $record->refresh();
        $this->assertSame('Ficha atualizada', $record->name);
        $this->assertNull($record->user_id);
        $this->assertSame('Contato existente', $record->telefone);
        Storage::disk('local')->assertExists('membros/'.$record->foto);
        Storage::disk('local')->assertExists('membros/original.jpg');
        $this->assertDatabaseCount('users', 1);
    }

    public function test_redirects_stay_inside_directory_and_html_submission_still_works(): void
    {
        $record = Member::create(['name' => 'Ficha de ensaio']);
        $this->actingAs($this->person('Admin'));
        foreach (['https://example.com/membros', '//example.com/membros', '/users', "/membros\r\nLocation: fora", ['invalid']] as $target) {
            $this->putJson('/membros/'.$record->id, ['name' => 'Ficha de ensaio', 'return_to' => $target])
                ->assertOk()->assertJsonPath('redirect', '/membros');
        }
        $this->put('/membros/'.$record->id, ['name' => 'Ficha de ensaio'])->assertRedirect('/membros');
    }
}
