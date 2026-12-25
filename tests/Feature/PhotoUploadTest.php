<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PhotoUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('local');
        Storage::fake('public');
    }

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => 'admin'])->save();

        return $user;
    }

    public function test_feedback_photo_is_private_and_limited(): void
    {
        $student = User::factory()->create();
        $this->actingAs($student)
            ->post('/saran', ['content' => 'x', 'photo' => UploadedFile::fake()->image('a.jpg')->size(6000)])
            ->assertSessionHasErrors('photo');
        $this->post('/saran', ['content' => 'x', 'photo' => UploadedFile::fake()->image('a.jpg')])
            ->assertSessionHasNoErrors();

        $message = Message::first();
        Storage::disk('local')->assertExists($message->photo);
        $this->get("/admin/saran/{$message->id}/foto")->assertForbidden();
        $this->actingAs($this->admin())->get("/admin/saran/{$message->id}/foto")->assertOk();
        $this->get('/admin/saran')->assertOk();
    }

    public function test_class_photo_shows_on_about(): void
    {
        $class = Category::create(['name' => 'MIPA 1', 'slug' => 'mipa-1']);
        $this->actingAs($this->admin())
            ->put('/admin/about', ['class_photos' => [$class->id => UploadedFile::fake()->image('k.jpg')]])
            ->assertSessionHasNoErrors();

        $this->get('/admin/about')->assertOk();
        $this->get('/')->assertSee($class->fresh()->photo)->assertSee('@mipa1gen41');
    }
}
