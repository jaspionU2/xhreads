<?php

namespace App\Http\Services;

use App\Models\User;
use App\Notifications\VerifyEmailNotification;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ProfileService
{
    public function update(
        User $user,
        array $data,
        ?UploadedFile $image = null
    ): bool {
        $oldImagePath = $user->path_image;
        $newImagePath = $image?->store('profile-images', 'public');
        $emailChanged = array_key_exists('email', $data) && $data['email'] !== $user->email;

        if ($image !== null && $newImagePath === false) {
            throw new \RuntimeException('Não foi possível armazenar a foto de perfil.');
        }

        if ($newImagePath !== null) {
            $data['path_image'] = $newImagePath;
        }

        $user->fill($data);

        if ($emailChanged) {
            $user->email_verified_at = null;
        }

        if (! $user->save()) {
            if (is_string($newImagePath)) {
                Storage::disk('public')->delete($newImagePath);
            }

            return false;
        }

        if ($newImagePath !== null && $oldImagePath) {
            Storage::disk('public')->delete($oldImagePath);
        }

        if ($emailChanged) {
            $user->notify(new VerifyEmailNotification);
        }

        return true;
    }
}
