<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Arquivo;
use App\Models\CommunityForm;
use App\Models\PrayerRequest;
use App\Models\User;
use App\Support\ChurchCalendar;
use App\Support\CommunityWall;
use App\Support\YouTubeLink;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CommunityWallCalendarTest extends TestCase
{
    use RefreshDatabase;

    private function person(string $role = 'Membro'): User
    {
        Role::findOrCreate($role, 'web');
        $user = User::factory()->create();
        $user->assignRole($role);
        return $user;
    }

    private function notice(User $user, array $attributes = []): Announcement
    {
        return Announcement::create($attributes + ['user_id' => $user->id, 'title' => 'Publicação de teste', 'body' => 'Mensagem de teste', 'kind' => 'comunicado', 'published_at' => now()]);
    }

    public function test_wall_calendar_and_post_details_require_authentication(): void
    {
        foreach (['/mural', '/calendario', '/mural/1'] as $path) {
            $this->get($path)->assertRedirect('/login');
        }
    }

    public function test_wall_unifies_published_sources_and_filters_by_type_and_search(): void
    {
        $member = $this->person();
        $this->notice($member, ['title' => 'Aviso da comunidade']);
        Arquivo::create(['user_id' => $member->id, 'name' => 'Estudo de esperança', 'category' => 'ebd']);
        Arquivo::create(['user_id' => $member->id, 'name' => 'Pregação do domingo', 'category' => 'pregacoes', 'external_url' => 'https://youtu.be/abcdefghijk']);
        CommunityForm::create(['user_id' => $member->id, 'title' => 'Encontro de famílias', 'category' => 'participacao', 'status' => 'aberto', 'fields' => []]);
        $this->actingAs($member)->get('/mural')->assertOk()->assertSee('Aviso da comunidade')->assertSee('Estudo de esperança')->assertSee('Pregação do domingo')->assertSee('Encontro de famílias');
        $this->get('/mural?type=culto')->assertSee('Pregação do domingo')->assertDontSee('Estudo de esperança')->assertDontSee('Aviso da comunidade');
        $this->get('/mural?search=esperan')->assertSee('Estudo de esperança')->assertDontSee('Pregação do domingo');
        $this->get('/mural?type=invalid')->assertSessionHasErrors('type');
    }

    public function test_member_wall_and_calendar_hide_drafts_future_and_archived_posts(): void
    {
        $member = $this->person();
        foreach ([['title' => 'DRAFT_SECRET', 'published_at' => null], ['title' => 'FUTURE_SECRET', 'published_at' => now()->addDay()], ['title' => 'ARCHIVED_SECRET', 'deleted_at' => now()]] as $data) {
            $deleted = $data['deleted_at'] ?? null;
            unset($data['deleted_at']);
            $post = $this->notice($member, $data + ['starts_at' => '2026-11-29 22:00:00']);
            if ($deleted) $post->delete();
            $this->actingAs($member)->get('/mural/'.$post->id)->assertStatus($deleted ? 404 : 403);
        }
        CommunityForm::create(['user_id' => $member->id, 'title' => 'FORM_DRAFT_SECRET', 'category' => 'participacao', 'status' => 'rascunho', 'fields' => []]);
        foreach (['/mural', '/calendario?month=2026-11'] as $path) {
            $this->get($path)->assertDontSee('DRAFT_SECRET')->assertDontSee('FUTURE_SECRET')->assertDontSee('ARCHIVED_SECRET')->assertDontSee('FORM_DRAFT_SECRET');
        }
    }

    public function test_private_prayers_never_enter_wall_even_for_leadership(): void
    {
        $admin = $this->person('Admin');
        PrayerRequest::create(['user_id' => $admin->id, 'subject' => 'PRIVATE_PRAYER_SECRET', 'person' => 'Synthetic person', 'categories' => ['Saúde'], 'body' => 'PRIVATE_BODY_SECRET', 'audience' => 'lideranca']);
        $this->actingAs($admin)->get('/mural')->assertOk()->assertDontSee('PRIVATE_PRAYER_SECRET')->assertDontSee('PRIVATE_BODY_SECRET');
    }

    public function test_same_link_in_post_and_library_appears_once_and_reappears_when_post_archived(): void
    {
        $member = $this->person();
        $url = 'https://www.youtube.com/watch?v=abcdefghijk';
        $post = $this->notice($member, ['title' => 'Canonical publication', 'external_url' => $url]);
        Arquivo::create(['user_id' => $member->id, 'name' => 'Library duplicate', 'category' => 'pregacoes', 'external_url' => $url]);
        $query = app(CommunityWall::class)->query($member);
        $this->assertSame(1, $query->count());
        $post->delete();
        $this->assertSame('Library duplicate', app(CommunityWall::class)->query($member)->first()->title);
    }

    public function test_leader_publishes_from_dialog_in_sao_paulo_time_and_can_archive(): void
    {
        $leader = $this->person('Líder');
        $this->actingAs($leader)->get('/mural/novo', ['X-Portal-Dialog' => '1'])->assertOk()->assertSee('data-portal-dialog-content', false)->assertDontSee('<html', false);
        $this->postJson('/mural', ['title' => 'Encontro confirmado', 'body' => 'Descrição', 'kind' => 'atividade', 'publish' => 'published', 'starts_at' => '2026-12-01T19:30', 'ends_at' => '2026-12-01T21:00', 'location' => 'Igreja'])->assertOk()->assertJsonStructure(['redirect']);
        $post = Announcement::firstOrFail();
        $this->assertSame('2026-12-01 22:30:00', $post->starts_at->copy()->utc()->format('Y-m-d H:i:s'));
        $this->get('/calendario?month=2026-12')->assertSee('Encontro confirmado')->assertSee('19:30');
        $this->delete('/mural/'.$post->id)->assertRedirect('/mural');
        $this->assertSoftDeleted($post);
    }

    public function test_members_and_admin_preview_cannot_publish_or_edit(): void
    {
        $admin = $this->person('Admin');
        $post = $this->notice($admin);
        foreach ([$this->person(), $admin] as $user) {
            $this->actingAs($user);
            if ($user->id === $admin->id) $this->withSession(['member_view_user_id' => $admin->id]);
            $this->get('/mural/novo')->assertForbidden();
            $this->get('/mural/'.$post->id.'/editar')->assertForbidden();
            $this->post('/mural', [])->assertForbidden();
            $this->put('/mural/'.$post->id, [])->assertForbidden();
            $this->delete('/mural/'.$post->id)->assertForbidden();
        }
    }

    public function test_validation_rejects_script_links_invalid_dates_and_reverse_ranges(): void
    {
        $this->actingAs($this->person('Admin'));
        $valid = ['title' => 'Encontro', 'body' => 'Descrição', 'kind' => 'atividade', 'publish' => 'published'];
        $this->postJson('/mural', $valid + ['external_url' => 'javascript:alert(1)'])->assertUnprocessable()->assertJsonValidationErrors('external_url');
        $this->postJson('/mural', $valid + ['starts_at' => '2026-02-30T10:30'])->assertUnprocessable()->assertJsonValidationErrors('starts_at');
        $this->postJson('/mural', $valid + ['starts_at' => '2026-12-01T20:00', 'ends_at' => '2026-12-01T19:00'])->assertUnprocessable()->assertJsonValidationErrors('ends_at');
        $this->assertDatabaseCount('announcements', 0);
    }

    public function test_edit_preserves_publication_date_and_escapes_html(): void
    {
        $admin = $this->person('Admin');
        $post = $this->notice($admin, ['published_at' => '2026-11-01 12:00:00']);
        $this->actingAs($admin)->put('/mural/'.$post->id, ['title' => 'Edição', 'body' => '<script>unsafe()</script>', 'kind' => 'comunicado', 'publish' => 'published'])->assertRedirect('/mural/'.$post->id);
        $this->assertSame('2026-11-01 12:00:00', $post->fresh()->published_at->format('Y-m-d H:i:s'));
        $this->get('/mural/'.$post->id)->assertSee('&lt;script&gt;unsafe()&lt;/script&gt;', false)->assertDontSee('<script>unsafe()', false);
    }

    public function test_calendar_contains_verified_weekly_schedule_with_ebd_confirmation(): void
    {
        $member = $this->person();
        $from = CarbonImmutable::parse('2026-11-29', 'America/Sao_Paulo');
        $entries = app(ChurchCalendar::class)->entries($member, $from, $from->endOfDay());
        $this->assertCount(2, $entries);
        $this->assertSame(['09:15', '10:30'], $entries->pluck('starts_at')->map->format('H:i')->all());
        $this->assertNotEmpty($entries->first()['confirmation']);
        $this->actingAs($member)->get('/calendario?month=2026-11')->assertOk()->assertSee('Confirmar EBD')->assertSee('Horário de São Paulo')->assertHeader('Cache-Control', 'no-store, private');
        $this->get('/calendario?month=2026-13')->assertSessionHasErrors('month');
    }

    public function test_calendar_renders_events_spanning_month_boundary_in_local_time(): void
    {
        $member = $this->person();
        $this->notice($member, ['title' => 'Retiro de passagem', 'kind' => 'atividade', 'starts_at' => '2026-11-30 19:00:00', 'ends_at' => '2026-12-01 23:00:00']);
        $this->actingAs($member)->get('/calendario?month=2026-12')->assertOk()->assertSee('Retiro de passagem')->assertSee('19:00');
    }

    public function test_confirmed_event_replaces_the_usual_slot_without_duplication(): void
    {
        $member = $this->person();
        $this->notice($member, ['kind' => 'culto', 'title' => 'Culto com transmissão', 'starts_at' => '2026-11-29 10:30:00']);
        $from = CarbonImmutable::parse('2026-11-29', 'America/Sao_Paulo');
        $entries = app(ChurchCalendar::class)->entries($member, $from, $from->endOfDay());
        $this->assertCount(2, $entries);
        $this->assertCount(1, $entries->where('kind', 'culto'));
        $this->assertFalse($entries->last()['usual']);
    }

    public function test_view_switch_preserves_wall_filters_and_calendar_month(): void
    {
        $admin = $this->person('Admin');
        foreach (['/mural?type=culto&search=domingo&page=2#conteudo', '/calendario?month=2026-12#conteudo'] as $url) {
            $this->actingAs($admin)->post('/visualizacao/membro', ['return_to' => $url])->assertRedirect($url);
            $this->delete('/visualizacao/membro', ['return_to' => $url])->assertRedirect($url);
        }
        $draft = $this->notice($admin, ['published_at' => null]);
        $this->post('/visualizacao/membro', ['return_to' => '/mural/'.$draft->id])->assertRedirect('/mural');
    }

    public function test_video_preview_accepts_only_real_youtube_hosts_and_id_shapes(): void
    {
        $this->assertSame('abcdefghijk', YouTubeLink::id('https://www.youtube.com/live/abcdefghijk?si=tracking'));
        $this->assertSame('abcdefghijk', YouTubeLink::id('https://youtu.be/abcdefghijk'));
        foreach (['https://youtube.com.evil.test/watch?v=abcdefghijk', 'javascript:abcdefghijk', 'https://www.youtube.com/watch?v[]=abcdefghijk', 'https://youtube.com/watch?v=bad', 'https://user:pass@youtube.com/watch?v=abcdefghijk'] as $url) {
            $this->assertNull(YouTubeLink::id($url));
        }
    }

    public function test_cover_image_is_private_and_draft_rules_apply_to_its_binary(): void
    {
        Storage::fake('local');
        $admin = $this->person('Admin');
        $image = UploadedFile::fake()->createWithContent('capa.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+aP1sAAAAASUVORK5CYII='));
        $this->actingAs($admin)->post('/mural', ['title'=>'Cartaz', 'body'=>'Descrição', 'kind'=>'comunicado', 'publish'=>'draft', 'cover_image'=>$image])->assertSessionHasNoErrors()->assertRedirect();
        $post = Announcement::firstOrFail();
        Storage::disk('local')->assertExists($post->cover_image_path);
        $this->get('/mural/'.$post->id.'/imagem')->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->actingAs($this->person())->get('/mural/'.$post->id.'/imagem')->assertForbidden();
        $this->actingAs($admin)->withSession(['member_view_user_id'=>$admin->id])->get('/mural/'.$post->id.'/imagem')->assertForbidden();
    }

    public function test_cover_can_be_removed_without_deleting_the_original_image(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('mural/portadas/original.png','preserved original');
        $admin = $this->person('Admin');
        $post = $this->notice($admin, ['cover_image_path'=>'mural/portadas/original.png']);
        $this->actingAs($admin)->put('/mural/'.$post->id, ['title'=>'Cartaz', 'body'=>'Descrição', 'kind'=>'comunicado', 'publish'=>'published', 'remove_cover'=>1])->assertSessionHasNoErrors();
        $this->assertNull($post->fresh()->cover_image_path);
        Storage::disk('local')->assertExists('mural/portadas/original.png');
        $this->get('/mural/'.$post->id.'/imagem')->assertNotFound();
    }

    public function test_image_source_is_not_duplicated_and_video_links_have_thumbnails_before_playback(): void
    {
        $member = $this->person();
        $this->notice($member, ['cover_image_path'=>'materiais/cartaz.png']);
        Arquivo::create(['user_id'=>$member->id,'name'=>'Cartaz na biblioteca','category'=>'comunhao','path'=>'materiais/cartaz.png','mime_type'=>'image/png']);
        $this->assertSame(1, app(CommunityWall::class)->query($member)->count());
        $video = Arquivo::create(['user_id'=>$member->id,'name'=>'Vídeo de teste','category'=>'pregacoes','external_url'=>'https://youtu.be/abcdefghijk']);
        $this->actingAs($member)->get('/mural')->assertOk()->assertSee('wall-cover')->assertSee('https://i.ytimg.com/vi/abcdefghijk/hqdefault.jpg',false)->assertDontSee('youtube-nocookie.com/embed',false);
        $this->get('/materiais/'.$video->id)->assertOk()->assertSee('data-video-play',false);
        $this->get('/materiais?category=pregacoes')->assertOk()->assertSee('data-video-thumbnail',false);
    }

    public function test_cover_upload_rejects_non_images(): void
    {
        $this->actingAs($this->person('Admin'))->post('/mural', ['title'=>'Cartaz','body'=>'Descrição','kind'=>'comunicado','publish'=>'published','cover_image'=>UploadedFile::fake()->create('unsafe.svg',1,'image/svg+xml')])->assertSessionHasErrors('cover_image');
        $this->assertDatabaseCount('announcements',0);
    }

    public function test_member_home_opens_wall_while_admin_keeps_dashboard(): void
    {
        $member = $this->person();
        $leader = $this->person('Líder');
        $admin = $this->person('Admin');
        $this->actingAs($member)->get('/dashboard')->assertRedirect('/mural');
        $this->actingAs($leader)->get('/dashboard')->assertRedirect('/mural');
        $this->actingAs($admin)->get('/dashboard')->assertOk()->assertSee('Áreas da comunidade');
        $this->post('/visualizacao/membro', ['return_to'=>'/dashboard'])->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertRedirect('/mural');
    }
}
