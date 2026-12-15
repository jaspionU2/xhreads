<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\VerifyEmailNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_edit_form_shows_saved_profile_fields_and_profile_uses_initials_without_photo(): void
    {
        $user = User::factory()->create([
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.test',
            'bio' => 'Matemática e escritora.',
        ]);

        $this->actingAs($user)
            ->get('/profile/edit')
            ->assertOk()
            ->assertSee('value="Ada Lovelace"', false)
            ->assertSee('value="ada@example.test"', false)
            ->assertSee('Matemática e escritora.');

        $this->get('/profile')
            ->assertOk()
            ->assertSee('>A</span>', false);
    }

    public function test_edit_form_uses_an_empty_fallback_when_bio_is_null(): void
    {
        $user = User::factory()->create(['bio' => null]);

        $this->actingAs($user)
            ->get('/profile/edit')
            ->assertOk()
            ->assertSee('id="profile-bio"', false)
            ->assertSee('></textarea>', false);
    }

    public function test_profile_views_receive_the_image_url_from_the_controller(): void
    {
        Storage::fake('public');
        $imagePath = 'profile-images/avatar.png';
        Storage::disk('public')->put($imagePath, 'image-data');
        $user = User::factory()->create(['path_image' => $imagePath]);
        $expectedUrl = Storage::disk('public')->url($imagePath);

        $this->actingAs($user)
            ->get('/profile/edit')
            ->assertOk()
            ->assertViewHas('profileImageUrl', $expectedUrl)
            ->assertSee('src="'.$expectedUrl.'"', false);

        $this->get('/profile')
            ->assertOk()
            ->assertViewHas('profileImageUrl', $expectedUrl)
            ->assertSee('src="'.$expectedUrl.'"', false);
    }

    public function test_profile_update_persists_fields_and_uploads_image(): void
    {
        Storage::fake('public');
        $oldPath = 'profile-images/old-avatar.png';
        Storage::disk('public')->put($oldPath, 'old-image');
        $user = User::factory()->create(['path_image' => $oldPath]);

        $response = $this->actingAs($user)->from('/profile/edit')->put('/profile/edit', [
            'name' => 'Grace Hopper',
            'email' => $user->email,
            'bio' => 'Engenheira de computação.',
            'profile_picture' => UploadedFile::fake()->image('avatar.png')->size(100),
        ]);

        $response->assertRedirect('/profile/edit');
        $response->assertSessionHas('status', 'Perfil atualizado com sucesso!');

        $updatedUser = $user->fresh();
        $this->assertSame('Grace Hopper', $updatedUser->name);
        $this->assertSame($user->email, $updatedUser->email);
        $this->assertSame('Engenheira de computação.', $updatedUser->bio);
        $this->assertNotNull($updatedUser->path_image);
        Storage::disk('public')->assertExists($updatedUser->path_image);
        Storage::disk('public')->assertMissing($oldPath);

        $this->get('/profile')
            ->assertOk()
            ->assertSee(Storage::disk('public')->url($updatedUser->path_image), false);
    }

    public function test_profile_update_replaces_existing_photo_when_removal_and_new_upload_are_requested_together(): void
    {
        Storage::fake('public');
        $oldPath = 'profile-images/old-avatar.png';
        Storage::disk('public')->put($oldPath, 'old-image');
        $user = User::factory()->create(['path_image' => $oldPath]);

        $response = $this->actingAs($user)->from('/profile/edit')->put('/profile/edit', [
            'name' => $user->name,
            'email' => $user->email,
            'bio' => $user->bio,
            'remove_profile_picture' => '1',
            'profile_picture' => UploadedFile::fake()->image('new-avatar.png')->size(100),
        ]);

        $response->assertRedirect('/profile/edit');
        $response->assertSessionHas('status', 'Perfil atualizado com sucesso!');

        $updatedUser = $user->fresh();
        $this->assertNotNull($updatedUser->path_image);
        $this->assertNotSame($oldPath, $updatedUser->path_image);
        Storage::disk('public')->assertExists($updatedUser->path_image);
        Storage::disk('public')->assertMissing($oldPath);
    }

    public function test_changing_email_requires_verification_of_the_new_address(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $response = $this->actingAs($user)->from('/profile/edit')->put('/profile/edit', [
            'name' => $user->name,
            'email' => 'new-address@example.test',
            'bio' => $user->bio,
        ]);

        $response->assertRedirect(route('verification.notice'));
        $updatedUser = $user->fresh();
        $this->assertSame('new-address@example.test', $updatedUser->email);
        $this->assertNull($updatedUser->email_verified_at);
        Notification::assertSentTo($updatedUser, VerifyEmailNotification::class);
    }

    public function test_profile_update_rejects_an_email_owned_by_another_user(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $this->actingAs($user)->from('/profile/edit')->put('/profile/edit', [
            'name' => $user->name,
            'email' => $otherUser->email,
            'bio' => $user->bio,
        ])->assertRedirect('/profile/edit')->assertSessionHasErrors('email');

        $this->assertSame($user->email, $user->fresh()->email);
    }

    public function test_profile_update_keeps_existing_photo_when_no_new_file_is_uploaded(): void
    {
        Storage::fake('public');
        $path = 'profile-images/current.png';
        Storage::disk('public')->put($path, 'existing-image');
        $user = User::factory()->create([
            'path_image' => $path,
            'bio' => 'Bio para remover.',
        ]);

        $this->actingAs($user)->put('/profile/edit', [
            'name' => $user->name,
            'email' => $user->email,
            'bio' => 'Bio atualizada.',
        ])->assertSessionHas('status');

        $this->assertSame($path, $user->fresh()->path_image);
        Storage::disk('public')->assertExists($path);
    }

    public function test_profile_update_removes_photo_when_requested(): void
    {
        Storage::fake('public');
        $path = 'profile-images/current.png';
        Storage::disk('public')->put($path, 'existing-image');
        $user = User::factory()->create(['path_image' => $path]);

        $this->actingAs($user)->put('/profile/edit', [
            'name' => $user->name,
            'email' => $user->email,
            'bio' => '',
            'remove_profile_picture' => '1',
        ])->assertSessionHas('status');

        $this->assertNull($user->fresh()->path_image);
        $this->assertNull($user->fresh()->bio);
        Storage::disk('public')->assertMissing($path);

        $this->get('/profile')
            ->assertOk()
            ->assertSee('aria-hidden="true"', false)
            ->assertSee($user->initial_name);
    }

    public function test_profile_update_rejects_images_larger_than_two_megabytes(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['bio' => 'Bio original.']);

        $response = $this->actingAs($user)->from('/profile/edit')->put('/profile/edit', [
            'name' => $user->name,
            'email' => $user->email,
            'bio' => 'Bio enviada.',
            'profile_picture' => UploadedFile::fake()->image('avatar.png')->size(2049),
        ]);

        $response->assertRedirect('/profile/edit')->assertSessionHasErrors([
            'profile_picture' => 'A imagem selecionada excede o limite de 2 MB.',
        ]);
        $this->assertSame('Bio original.', $user->fresh()->bio);
        $this->assertNull($user->fresh()->path_image);

        $this->get('/profile/edit')
            ->assertSee('value="'.$user->name.'"', false)
            ->assertSee('value="'.$user->email.'"', false)
            ->assertSee('Bio enviada.');
    }

    public function test_profile_update_rejects_an_invalid_image_type_with_a_friendly_message(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $response = $this->actingAs($user)->from('/profile/edit')->put('/profile/edit', [
            'name' => $user->name,
            'email' => $user->email,
            'bio' => $user->bio,
            'profile_picture' => UploadedFile::fake()->create('avatar.gif', 100, 'image/gif'),
        ]);

        $response->assertRedirect('/profile/edit')->assertSessionHasErrors([
            'profile_picture' => 'Tipo de arquivo inválido. Escolha uma imagem JPEG, PNG ou WebP.',
        ]);
        $this->assertNull($user->fresh()->path_image);
    }

    public function test_profile_edit_shows_a_preview_target_for_the_selected_image(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/profile/edit')
            ->assertOk()
            ->assertSee('id="profile-picture-preview"', false)
            ->assertSee('id="profile-picture-feedback"', false)
            ->assertSee('image/jpeg,image/png,image/webp', false);
    }
}
