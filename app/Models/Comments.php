<?php

namespace App\Models;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['comment', 'likes', 'user_id', 'post_id', 'parent_id'])]
class Comments extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    public function likedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'comment_likes',
            'comment_id',
            'user_id'
        )
        ->using(CommentLikes::class)
        ->withTimestamps();
    }

    public function parentComment() : BelongsTo
    {
        return $this->belongsTo(Comments::class, 'parent_id');
    }

    public function replies() : HasMany
    {
        return $this->hasMany(Comments::class, 'parent_id');
    }

    public function allReplies() : HasMany
    {
        return $this->replies()->with('allReplies');
    }

    /**
     * Eager loads para renderizar a thread inteira (filhos dos filhos...)
     * sem N+1: autor + curtida do usuário-ponte em cada nível, até $depth,
     * mais o catch-all allReplies para níveis mais profundos.
     *
     * @return array<int|string, mixed>
     */
    public static function threadLoads(?int $bridgeUserId, int $depth = 6): array
    {
        $onlyMe = function ($query) use ($bridgeUserId) {
            if ($bridgeUserId) {
                $query->where('users.id', $bridgeUserId);
            } else {
                $query->whereRaw('1 = 0');
            }
        };

        // Catch-all allReplies (a relação já é recursiva) + autor/curtida
        // explícitos por nível até $depth (teto da validação).
        $loads = [
            'user',
            'likedByUsers' => $onlyMe,
            'allReplies',
        ];

        $prefix = 'allReplies';
        for ($i = 0; $i < $depth; $i++) {
            $loads[] = $prefix.'.user';
            $loads[$prefix.'.likedByUsers'] = $onlyMe;
            $prefix .= '.allReplies';
        }

        return $loads;
    }
}
