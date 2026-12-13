<?php

namespace App\Models;

use App\Models\Comments;
use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

#[Table(incrementing: true, timestamps: true)]
class CommentLikes extends Pivot
{
    public function comment(): BelongsTo
    {
        return $this->belongsTo(Comments::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
