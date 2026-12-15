<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
// use Database\Factories\UserFactory;
use Illuminate\Auth\MustVerifyEmail as MustVerifyEmailTrait;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

#[Fillable(['name', 'email', 'password', 'path_image', 'bio'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, MustVerifyEmailTrait, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'created_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function postComments(): HasMany
    {
        return $this->hasMany(Comments::class);
    }

    public function likedPosts(): BelongsToMany
    {
        return $this->belongsToMany(
            Post::class,
            'post_likes',
            'user_id',
            'post_id'
        )
            ->using(PostLikes::class)
            ->withTimestamps();
    }

    public function likedComments(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'comment_likes',
            'user_id',
            'comment_id'
        )
            ->using(CommentLikes::class)
            ->withTimestamps();
    }

    protected function initialName(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes) => !empty($attributes['name'])
            ? mb_substr($attributes['name'], 0, 1, 'UTF-8')
            : '?'
        );
    }

    protected function memberSince(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes) => !empty($attributes['name'])
                ? (string) $this->created_at->year
                : '--/--'
        );
    }

    protected function avatarUrl(): Attribute
    {
        return Attribute::make(
            get: function () {

                if ($this->path_image && Storage::disk('public')->exists($this->path_image)) {
                    return Storage::url($this->path_image);
                }

                return null;
            }
        );
    }
}
