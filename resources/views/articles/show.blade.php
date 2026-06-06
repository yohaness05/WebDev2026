<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $article->title }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('articles.index') }}"
       class="btn btn-secondary mb-3">
        Back to Articles
    </a>

    <div class="card mb-4">

        <div class="card-body">

            <h1>{{ $article->title }}</h1>

            <p class="text-muted">
                Category:
                <strong>
                    {{ $article->category?->name ?? 'No Category' }}
                </strong>
            </p>

            <hr>

            <p>
                {{ $article->content }}
            </p>

        </div>

    </div>

    <h3>
        Comments ({{ $article->comments->count() }})
    </h3>

    @forelse($article->comments as $comment)

        <div class="card mt-3">

            <div class="card-body">

                <h6>
                    {{ $comment->author }}
                </h6>

                <p>
                    {{ $comment->content }}
                </p>

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-muted d-block">
                            Created:
                            {{ $comment->created_at }}
                        </small>

                        @if($comment->updated_at != $comment->created_at)

                            <small class="text-primary d-block">
                                Last Updated:
                                {{ $comment->updated_at }}
                            </small>

                        @endif

                    </div>

                    <div class="d-flex gap-2">

                        <a href="{{ route('comments.edit', $comment->id) }}"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('comments.delete', $comment->id) }}"
                              method="POST">

                            @csrf

                            <button
                                type="submit"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete this comment?')">
                                Delete
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    @empty

        <div class="alert alert-warning mt-3">
            No comments found.
        </div>

    @endforelse

</div>

</body>
</html>
