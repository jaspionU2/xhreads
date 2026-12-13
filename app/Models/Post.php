<?php

namespace App\Models;

use App\Models\PostLikes;
use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable(['title', 'excerpt', 'slug' ,'body', 'image_binary','status', 'user_id'])]
class Post extends Model
{
    /** @use HasFactory<\Database\Factories\PostFactory> */
    use HasFactory;

    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function comments() : HasMany
    {
        return $this->hasMany(Comments::class);
    }

    public function likedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'post_likes',
            'post_id',
            'user_id'
        )
        ->using(PostLikes::class)
        ->withTimestamps();
    }

    public static function generateExcerpt(string $body)
    {
        return Str::excerpt($body);
    }

    public static function generateUniqueSlug(string $title)
    {
        do {
            $slug = Str::slug($title) . '-' . Str::random(8);
        } while (Post::query()->where('slug', $slug)->exists());

        return $slug;
    }

    protected function initialComments(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value) => $this->relationLoaded('comments')
            ? $this->comments
            : collect()
        );
    }

    protected function topTotal(): Attribute
    {
        return Attribute::make(
            get: fn(mixed $value, array $attributes) => $attributes['top_level_total']
                ?? $attributes['comments_count']
                ?? $this->initial_comments->count()
        );
    }

    protected function totalComments(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value) => $attributes['comments_count'] ?? $this->top_total
        );
    }

    protected function remainingComments(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value) => max(0, $this->top_total - $this->initial_comments->count())
        );
    }
}
