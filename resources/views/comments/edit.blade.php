<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Comment</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h1>Edit Comment</h1>

    <div class="card">

        <div class="card-body">

            <form action="{{ route('comments.update', $comment->id) }}"
                  method="POST">

                @csrf

                <div class="mb-3">

                    <label class="form-label">
                        Comment
                    </label>

                    <textarea
                        name="content"
                        class="form-control"
                        rows="5"
                        required>{{ $comment->content }}</textarea>

                </div>

                <button type="submit"
                        class="btn btn-primary">
                    Update Comment
                </button>

                <a href="{{ url()->previous() }}"
                   class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>
