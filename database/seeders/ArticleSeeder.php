<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Article;
use App\Models\Comment;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        Category::create(['name' => 'Technology']);
        Category::create(['name' => 'Education']);
        Category::create(['name' => 'Business']);

        $articles = Article::factory(30)->create();

        foreach ($articles as $article) {

            Comment::factory(
                rand(10, 20)
            )->create([
                'article_id' => $article->id
            ]);
        }
    }
}
