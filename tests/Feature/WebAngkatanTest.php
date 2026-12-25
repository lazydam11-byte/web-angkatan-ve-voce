<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Media;
use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebAngkatanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => 'admin'])->save();

        return $user;
    }

    private function menfess(): Message
    {
        return Message::create(['user_id' => User::factory()->create()->id, 'type' => 'menfess', 'content' => 'halo-menfess']);
    }

    public function test_guest_pages_and_login_walls(): void
    {
        $msg = $this->menfess();
        $this->get('/')->assertOk();
        $this->get('/menfess')->assertOk()->assertSee('halo-menfess');
        $this->get('/saran')->assertRedirect('/login');
        $this->post("/menfess/{$msg->id}/like")->assertRedirect('/login');
    }

    public function test_about_and_gallery_filtering(): void
    {
        $category = Category::create(['name' => 'MIPA 1', 'slug' => 'mipa-1']);
        $base = ['type' => 'photo', 'source' => 'photos/a.jpg', 'uploaded_by' => $this->admin()->id];
        Media::create($base + ['title' => 'foto-pilihan', 'is_featured' => true]);
        Media::create($base + ['title' => 'foto-kelas', 'category_id' => $category->id]);

        $this->get('/')->assertSee('foto-pilihan')->assertDontSee('foto-kelas');
        $this->get('/gallery')->assertDontSee('foto-kelas');
        $this->get('/gallery?kategori=mipa-1')->assertSee('foto-kelas')->assertDontSee('foto-pilihan');
    }

    public function test_like_toggles(): void
    {
        $msg = $this->menfess();
        $this->actingAs(User::factory()->create());
        $this->post("/menfess/{$msg->id}/like");
        $this->assertSame(1, $msg->likes()->count());
        $this->get('/menfess')->assertOk();
        $this->post("/menfess/{$msg->id}/like");
        $this->assertSame(0, $msg->likes()->count());
    }

    public function test_three_reports_hide_and_restore_resets(): void
    {
        $msg = $this->menfess();
        foreach (User::factory(3)->create() as $user) {
            $this->actingAs($user)->post("/menfess/{$msg->id}/report");
        }
        $this->assertNotNull($msg->fresh()->hidden_at);

        $this->actingAs($this->admin())->get('/admin/moderasi')->assertOk();
        $this->patch("/admin/moderasi/{$msg->id}/restore");
        $this->assertNull($msg->fresh()->hidden_at);
        $this->assertSame(0, $msg->fresh()->report_count);
    }

    public function test_admin_area_and_redirects(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get('/admin/media')->assertForbidden();
        $this->get('/dashboard')->assertRedirect('/');
        $this->actingAs($this->admin())->get('/dashboard')->assertRedirect('/admin/media');
    }

    public function test_non_youtube_video_is_rejected(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/media', ['type' => 'video', 'title' => 'x', 'video_url' => 'https://example.com/v'])
            ->assertSessionHasErrors('video_url');
    }
}
