<?php

namespace Tests\Feature;

use App\Models\CommunityForm;
use App\Models\FormAttachment;
use App\Models\PrayerRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PortalFormDialogTest extends TestCase
{
    use RefreshDatabase;

    private function person(string $role = 'Membro'): User
    {
        Role::findOrCreate($role, 'web');
        $user = User::factory()->create();
        $user->assignRole($role);
        return $user;
    }

    private function payload(): array
    {
        return ['subject' => 'Pedido de teste', 'person' => 'Comunidade de teste', 'body' => 'Conteúdo sintético reservado.', 'categories' => ['Família'], 'audience' => 'lideranca'];
    }

    public function test_dialog_requests_require_authentication_and_keep_normal_page_available(): void
    {
        $this->withHeaders(['X-Portal-Dialog' => '1'])->get('/oracao/novo')->assertRedirect('/login');
        $this->postJson('/oracao', $this->payload())->assertUnauthorized();
        $this->actingAs($this->person())->get('/oracao/novo', ['X-Portal-Dialog' => '1'])
            ->assertOk()->assertSee('data-portal-dialog-content', false)->assertDontSee('portal-shell')
            ->assertSee('Somente a liderança e eu')->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $this->withHeaders(['X-Portal-Dialog' => '0'])->get('/oracao/novo')->assertOk()->assertSee('portal-shell');
    }

    public function test_prayer_json_validation_does_not_save_and_success_preserves_author_and_audience(): void
    {
        $member = $this->person();
        $this->actingAs($member)->postJson('/oracao', array_replace($this->payload(), ['categories' => []]))
            ->assertUnprocessable()->assertJsonValidationErrors('categories');
        $this->assertDatabaseCount('prayer_requests', 0);
        $this->postJson('/oracao', $this->payload())->assertOk()->assertJsonPath('redirect', route('prayers.index'))
            ->assertSessionHas('status');
        $this->assertDatabaseCount('prayer_requests', 1);
        $this->assertDatabaseHas('prayer_requests', ['user_id' => $member->id, 'audience' => 'lideranca', 'status' => 'em_oracao']);
    }

    public function test_partial_header_and_json_cannot_bypass_prayer_ownership_or_member_preview(): void
    {
        $author = $this->person();
        $prayer = PrayerRequest::create($this->payload() + ['user_id' => $author->id, 'status' => 'em_oracao']);
        $admin = $this->person('Admin');
        $this->actingAs($admin)->post('/visualizacao/membro')->assertRedirect();
        $this->get('/oracao/'.$prayer->id.'/editar', ['X-Portal-Dialog' => '1'])->assertForbidden();
        $this->putJson('/oracao/'.$prayer->id, array_replace($this->payload(), ['body' => 'Alteração indevida']))->assertForbidden();
        $this->assertSame($this->payload()['body'], $prayer->fresh()->body);
        $this->actingAs($author)->get('/oracao/'.$prayer->id.'/editar', ['X-Portal-Dialog' => '1'])->assertOk()->assertSee('Editar pedido de oração');
        $this->putJson('/oracao/'.$prayer->id, array_replace($this->payload(), ['subject' => 'Pedido atualizado']))->assertOk()->assertJsonPath('redirect', route('prayers.index'));
        $this->assertSame('Pedido atualizado', $prayer->fresh()->subject);
    }

    public function test_activity_dialog_preserves_draft_visibility_validation_uploads_and_single_response(): void
    {
        Storage::fake('local');
        $form = CommunityForm::create([
            'user_id' => $this->person('Admin')->id, 'title' => 'Atividade de teste', 'category' => 'participacao', 'status' => 'rascunho',
            'fields' => [
                ['key' => 'f_opcao', 'label' => 'Participação', 'type' => 'select', 'required' => true, 'options' => ['Sim', 'Não']],
                ['key' => 'f_arquivo', 'label' => 'Arquivo', 'type' => 'file', 'required' => true, 'options' => []],
            ],
        ]);
        $member = $this->person();
        $this->actingAs($member)->get('/atividades/'.$form->id, ['X-Portal-Dialog' => '1'])->assertForbidden();
        $form->update(['status' => 'aberto']);
        $this->get('/atividades/'.$form->id, ['X-Portal-Dialog' => '1'])->assertOk()->assertSee('data-portal-dialog-content', false)->assertDontSee('portal-shell')->assertSee('multipart/form-data', false);
        $this->postJson('/atividades/'.$form->id.'/responder', ['answers' => ['f_opcao' => 'Inventada']])
            ->assertUnprocessable()->assertJsonValidationErrors(['answers.f_opcao', 'answers.f_arquivo']);
        $this->withHeaders(['Accept' => 'application/json', 'X-Portal-Dialog' => '1'])->post('/atividades/'.$form->id.'/responder', ['answers' => [
            'f_opcao' => 'Sim', 'f_arquivo' => UploadedFile::fake()->create('apoio.pdf', 1, 'application/pdf'),
        ]])->assertOk()->assertJsonPath('redirect', route('forms.show', $form));
        $this->assertDatabaseCount('form_responses', 1);
        $attachment = FormAttachment::firstOrFail();
        Storage::disk('local')->assertExists($attachment->path);
        $this->postJson('/atividades/'.$form->id.'/responder', ['answers' => ['f_opcao' => 'Não']])->assertUnprocessable()->assertJsonValidationErrors('answers');
        $this->actingAs($this->person())->get('/atividades/'.$form->id, ['X-Portal-Dialog' => '1'])->assertOk()->assertDontSee('Sua resposta');
        $this->get('/atividades/arquivos/'.$attachment->id.'/visualizar')->assertForbidden();
    }
}
