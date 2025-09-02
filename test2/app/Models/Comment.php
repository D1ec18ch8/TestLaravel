<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Comment extends Model
{
    use HasFactory;
    protected $fillable = ['user_id','post_id','content'];

    public function commentPost(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    public function commentUser(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
