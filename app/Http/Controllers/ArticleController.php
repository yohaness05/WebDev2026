<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use App\Models\Comment;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::with('category');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('content', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->sort == 'asc') {
            $query->orderBy('title', 'asc');
        } elseif ($request->sort == 'desc') {
            $query->orderBy('title', 'desc');
        } else {
            $query->latest();
        }

        $articles = $query->get();

        return view('articles.index', compact('articles'));
    }

    public function show($slug)
    {
        $article = Article::with([
            'category',
            'comments'
        ])
        ->where('slug', $slug)
        ->firstOrFail();

        return view('articles.show', compact('article'));
    }

    public function deleteComment($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->delete();
        return back()->with('success', 'Comment deleted successfully.');
    }

    public function editComment($id)
    {
        $comment = Comment::findOrFail($id);
        return view('comments.edit', compact('comment'));
    }

    public function updateComment(Request $request, $id)
    {
        $request->validate([
        'content' => 'required'
        ]);
        $comment = Comment::findOrFail($id);
        $comment->update([
        'content' => $request->content
        ]);
        return redirect()
        ->route('articles.show', $comment->article->slug)
        ->with('success', 'Comment updated successfully.');
    }
}
