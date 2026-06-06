<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Article;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'article_id',
        'author',
        'content'
    ];

    public function article()
    {
        return $this->belongsTo(Article::class);
    }
}
