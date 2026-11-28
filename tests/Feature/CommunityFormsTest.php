<?php

namespace Tests\Feature;

use App\Models\Arquivo;
use App\Models\CommunityForm;
use App\Models\FormAttachment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CommunityFormsTest extends TestCase
{
    use RefreshDatabase;

    private function person(string $role = 'Membro'): User
    {
        Role::findOrCreate($role, 'web');
        $user = User::factory()->create();
        $user->assignRole($role);
        return $user;
    }

    private function form(User $author, string $status = 'aberto', array $fields = []): CommunityForm
    {
        return CommunityForm::create([
            'user_id' => $author->id, 'title' => 'Atividade de teste', 'category' => 'participacao', 'status' => $status,
            'fields' => $fields ?: [['key' => 'f_participar', 'label' => 'Vai participar?', 'type' => 'select', 'required' => true, 'options' => ['Sim', 'Não']]],
        ]);
    }

    public function test_forms_and_attachments_require_authentication(): void
    {
        foreach (['/atividades', '/atividades/novo', '/atividades/1', '/atividades/1/respostas', '/atividades/1/exportar', '/atividades/arquivos/1', '/atividades/arquivos/1/visualizar', '/atividades/arquivos/1/download'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_prayers_and_activity_participation_are_separate_modules(): void
    {
        $this->actingAs($this->person())->get('/atividades')->assertOk()->assertSee('Participação em atividades')->assertDontSee('form-tile-prayer');
        $this->get('/oracao')->assertOk()->assertSee('Orações')->assertSee(route('prayers.create'), false)->assertSee('Imprimir pedidos')->assertSee('Baixar PDF');
        $this->get('/oracao/novo')->assertOk()->assertSee(route('prayers.index'), false);
    }

    public function test_only_leadership_can_create_manage_and_read_all_responses(): void
    {
        $form = $this->form($this->person('Admin'));
        $this->actingAs($this->person());
        $this->get('/atividades/novo')->assertForbidden();
        $this->post('/atividades', [])->assertForbidden();
        $this->get('/atividades/'.$form->id.'/editar')->assertForbidden();
        $this->put('/atividades/'.$form->id, [])->assertForbidden();
        $this->get('/atividades/'.$form->id.'/respostas')->assertForbidden();
        $this->get('/atividades/'.$form->id.'/exportar')->assertForbidden();
        $this->delete('/atividades/'.$form->id)->assertForbidden();
    }

    public function test_leader_can_prepare_draft_with_custom_questions_and_publish_it(): void
    {
        $this->actingAs($this->person('Líder'))->get('/atividades/novo')->assertOk();
        $payload = ['title' => 'Confirmação de participação', 'category' => 'participacao', 'status' => 'rascunho', 'fields' => [
            ['label' => 'Dias de participação', 'type' => 'checkboxes', 'required' => '1', 'options' => "Sábado\nDomingo\nSábado"],
            ['label' => 'Observações', 'type' => 'textarea', 'required' => '0'],
        ]];
        $this->post('/atividades', $payload)->assertSessionHasNoErrors()->assertRedirect();
        $form = CommunityForm::firstOrFail();
        $this->assertSame(['Sábado', 'Domingo'], $form->fields[0]['options']);
        $this->assertTrue($form->fields[0]['required']);
        $this->get('/atividades/'.$form->id)->assertOk();
        $this->put('/atividades/'.$form->id, $payload + [])->assertSessionHasNoErrors();
        $this->actingAs($this->person())->get('/atividades')->assertDontSee($form->title);
        $this->get('/atividades/'.$form->id)->assertForbidden();
        $this->actingAs($this->person('Admin'))->put('/atividades/'.$form->id, array_replace($payload,['status' => 'aberto']))->assertSessionHasNoErrors();
        $this->actingAs($this->person())->get('/atividades/'.$form->id)->assertOk()->assertSee('Dias de participação');
    }

    public function test_required_questions_options_and_single_response_are_enforced(): void
    {
        $form = $this->form($this->person('Admin'));
        $this->actingAs($this->person());
        $this->post('/atividades/'.$form->id.'/responder', [])->assertSessionHasErrors('answers.f_participar');
        $this->post('/atividades/'.$form->id.'/responder', ['answers' => ['f_participar' => 'Opção inventada']])->assertSessionHasErrors('answers.f_participar');
        $this->post('/atividades/'.$form->id.'/responder', ['answers' => ['f_participar' => 'Sim', 'intruso' => 'valor']])->assertSessionHasErrors('answers');
        $this->post('/atividades/'.$form->id.'/responder', ['answers' => ['f_participar' => 'Sim']])->assertSessionHasNoErrors()->assertRedirect('/atividades/'.$form->id);
        $this->get('/atividades/'.$form->id)->assertOk()->assertSee('Sua resposta')->assertSee('Sim');
        $this->post('/atividades/'.$form->id.'/responder', ['answers' => ['f_participar' => 'Não']])->assertSessionHasErrors('answers');
        $this->assertDatabaseCount('form_responses', 1);
        $this->assertSame('Sim', $form->responses()->firstOrFail()->answers['f_participar']);
    }

    public function test_other_members_cannot_read_answers_or_their_attachments(): void
    {
        Storage::fake('local');
        $admin = $this->person('Admin'); $author = $this->person();
        $form = $this->form($admin, 'aberto', [
            ['key' => 'f_texto', 'label' => 'Observação', 'type' => 'text', 'required' => true, 'options' => []],
            ['key' => 'f_arquivo', 'label' => 'Documento', 'type' => 'file', 'required' => true, 'options' => []],
        ]);
        $this->actingAs($author)->post('/atividades/'.$form->id.'/responder', ['answers' => [
            'f_texto' => 'RESPOSTA PRIVADA DE TESTE', 'f_arquivo' => UploadedFile::fake()->create('documento.pdf', 1, 'application/pdf'),
        ]])->assertSessionHasNoErrors();
        $attachment = FormAttachment::firstOrFail();
        Storage::disk('local')->assertExists($attachment->path);
        $this->get('/atividades/arquivos/'.$attachment->id)->assertOk()->assertSee('Pré-visualização');
        $this->get('/atividades/arquivos/'.$attachment->id.'/visualizar')->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->actingAs($this->person())->get('/atividades/'.$form->id)->assertOk()->assertDontSee('RESPOSTA PRIVADA DE TESTE');
        foreach (['', '/visualizar', '/download'] as $suffix) $this->get('/atividades/arquivos/'.$attachment->id.$suffix)->assertForbidden();
        $this->actingAs($admin)->get('/atividades/'.$form->id.'/respostas')->assertOk()->assertSee('RESPOSTA PRIVADA DE TESTE');
        $this->get('/atividades/arquivos/'.$attachment->id.'/download')->assertOk();
    }

    public function test_supporting_files_follow_form_visibility(): void
    {
        Storage::fake('local');
        $admin = $this->person('Admin');
        $this->actingAs($admin)->post('/atividades', ['title' => 'Preparação reservada', 'category' => 'outro', 'status' => 'rascunho', 'fields' => [['label' => 'Pergunta', 'type' => 'text']], 'attachments' => [UploadedFile::fake()->create('apoio.pdf', 1, 'application/pdf')]])->assertSessionHasNoErrors();
        $form = CommunityForm::firstOrFail(); $file = FormAttachment::firstOrFail();
        $this->actingAs($this->person())->get('/atividades/arquivos/'.$file->id.'/visualizar')->assertForbidden();
        $form->update(['status' => 'aberto']);
        $this->get('/atividades/arquivos/'.$file->id)->assertOk()->assertSee('Pré-visualização');
        $this->get('/atividades/arquivos/'.$file->id.'/visualizar')->assertOk();
        $form->delete();
        $this->get('/atividades/arquivos/'.$file->id.'/visualizar')->assertForbidden();
        Storage::disk('local')->assertExists($file->path);
    }

    public function test_deadline_and_closed_status_prevent_new_responses(): void
    {
        $form = $this->form($this->person('Admin'));
        $this->actingAs($this->person());
        $form->update(['closes_at' => now()->subMinute()]);
        $this->post('/atividades/'.$form->id.'/responder', ['answers' => ['f_participar' => 'Sim']])->assertForbidden();
        $form->update(['closes_at' => null, 'status' => 'encerrado']);
        $this->get('/atividades/'.$form->id)->assertOk()->assertSee('não está recebendo');
        $this->post('/atividades/'.$form->id.'/responder', ['answers' => ['f_participar' => 'Sim']])->assertForbidden();
        $this->assertDatabaseCount('form_responses', 0);
    }

    public function test_questions_with_responses_are_preserved_and_csv_is_private_and_safe(): void
    {
        $admin = $this->person('Admin'); $form = $this->form($admin);
        $member = $this->person(); $member->update(['name' => '=1+1']);
        $form->responses()->create(['user_id' => $member->id, 'answers' => ['f_participar' => 'Sim']]);
        $original = $form->fields;
        $this->actingAs($admin)->put('/atividades/'.$form->id, ['title' => 'Atualizado', 'category' => 'participacao', 'status' => 'encerrado', 'fields' => [['label' => 'Substituição indevida', 'type' => 'text']]])->assertSessionHasNoErrors();
        $this->assertSame($original, $form->fresh()->fields);
        $export = $this->get('/atividades/'.$form->id.'/exportar')->assertOk();
        $rows = explode("\n", trim($export->streamedContent()));
        $values = str_getcsv($rows[1], ';', '"', '');
        $this->assertSame("'=1+1", $values[1]);
        $this->assertSame('Sim', $values[2]);
        $this->put('/atividades/'.$form->id, ['title' => 'Atualizado', 'category' => 'participacao', 'status' => 'rascunho'])->assertSessionHasErrors('status');
    }

    public function test_office_previews_are_local_authenticated_and_not_served_as_html(): void
    {
        Storage::fake('local'); $user = $this->person('Admin');
        foreach (['docx', 'pptx', 'txt'] as $extension) {
            $path = 'materiais/preview.'.$extension; Storage::disk('local')->put($path, 'arquivo privado');
            $file = Arquivo::create(['user_id' => $user->id, 'name' => 'Material '.$extension, 'category' => 'ebd', 'path' => $path, 'disk' => 'local', 'mime_type' => 'application/octet-stream']);
            $this->actingAs($user)->get('/materiais/'.$file->id)->assertOk()->assertSee('data-file-preview', false)->assertSee('Pré-visualização');
            $this->get('/materiais/'.$file->id.'/visualizar')->assertOk()->assertHeader('Content-Type', 'application/octet-stream')->assertHeader('Content-Security-Policy', "default-src 'none'; frame-ancestors 'self'");
        }
    }

    public function test_pdf_uses_the_private_browser_renderer(): void
    {
        Storage::fake('local'); $user=$this->person();
        Storage::disk('local')->put('materiais/leitura.pdf', '%PDF-1.4');
        $file=Arquivo::create(['user_id'=>$user->id,'name'=>'Leitura','category'=>'ebd','path'=>'materiais/leitura.pdf','disk'=>'local','mime_type'=>'application/pdf']);
        $this->actingAs($user)->get('/materiais/'.$file->id)->assertOk()->assertSee('data-kind="pdf"',false)->assertSee(route('files.preview',$file),false);
        $this->get('/materiais/'.$file->id.'/visualizar')->assertOk()->assertHeader('Content-Type','application/pdf');
    }
}
