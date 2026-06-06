@php
use Illuminate\Support\Str;
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Article List</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h1 class="mb-4">Article List</h1>

    <!-- Search & Sort -->
    <form method="GET" action="{{ route('articles.index') }}" class="mb-4">

        <div class="row g-2">

            <div class="col-md-6">
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Search article..."
                    value="{{ request('search') }}"
                >
            </div>

            <div class="col-md-3">
                <select name="sort" class="form-select">

                    <option value="">
                        Latest
                    </option>

                    <option value="asc"
                        {{ request('sort') == 'asc' ? 'selected' : '' }}>
                        Title A-Z
                    </option>

                    <option value="desc"
                        {{ request('sort') == 'desc' ? 'selected' : '' }}>
                        Title Z-A
                    </option>

                </select>
            </div>

            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">
                    Search
                </button>
            </div>

        </div>

    </form>

    <!-- List Article -->
    <div class="row">

        @forelse($articles as $article)

            <div class="col-md-4 mb-4">

                <div class="card h-100 shadow-sm">

                    <div class="card-body">

                        <h5 class="card-title">
                            {{ $article->title }}
                        </h5>

                        <p class="text-muted mb-2">
                            Category:
                            <strong>
                                {{ $article->category?->name ?? 'No Category' }}
                            </strong>
                        </p>

                        <p class="card-text">
                            {{ Str::limit($article->content, 120) }}
                        </p>

                        <a href="{{ route('articles.show', $article->slug) }}"
                           class="btn btn-primary">
                            Read More
                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="alert alert-warning">
                    No articles found.
                </div>

            </div>

        @endforelse

    </div>

</div>

</body>
</html>
