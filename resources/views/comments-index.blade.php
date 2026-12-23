z<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Imported Comments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; }
        .sidebar { min-height: 100vh; background: #31291f; }
        .sidebar a { color: white; text-decoration: none; }
        .sidebar .active { background: #f97316; border-radius: 6px; }
        .comment-text { max-width: 360px; white-space: normal; }
        .row-number { width: 70px; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <aside class="col-md-2 sidebar p-3">
            <h5 class="text-white text-center mb-4">Selangor Public Feedback</h5>
            <a href="{{ route('dashboard') }}" class="d-block p-2 mb-2">Dashboard</a>
            <a href="{{ route('import.facebook') }}" class="d-block p-2 mb-2">Import Facebook</a>
            <a href="{{ route('comments.index') }}" class="d-block p-2 mb-2 active">Comments</a>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="btn btn-outline-light w-100">Log out</button>
            </form>
        </aside>

        <main class="col-md-10 p-4">
            <h2>Imported Facebook Comments</h2>

            @if (session('comment_message'))
                <div class="alert alert-success">{{ session('comment_message') }}</div>
            @endif

            <div class="d-flex justify-content-end mb-3">
                <form method="POST" action="{{ route('comments.destroy-all') }}"
                    onsubmit="return confirm('Delete all imported comments? This action cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger"
                        @disabled($comments->total() === 0)>
                        Delete All Comments
                    </button>
                </form>
            </div>

            <form method="GET" class="card card-body mb-3">
                <div class="row g-2">
                    <div class="col-md-4">
                        <label class="form-label">Sentiment</label>
                        <select name="sentiment" class="form-select">
                            <option value="">All</option>
                            @foreach (['positive', 'neutral', 'negative', 'unlabelled'] as $sentiment)
                                <option value="{{ $sentiment }}" @selected(request('sentiment') === $sentiment)>
                                    {{ ucfirst($sentiment) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">Post category</label>
                        <select name="category" class="form-select">
                            <option value="">All categories</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category }}" @selected(request('category') === $category)>
                                    {{ $category }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-dark w-100">Filter</button>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-striped table-bordered align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th class="row-number">No.</th>
                            <th>ID</th>
                            <th>Comment</th>
                            <th>Date (UTC)</th>
                            <th>Source post</th>
                            <th>Category</th>
                            <th>Sentiment</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($comments as $comment)
                            <tr>
                                <td class="fw-bold">{{ $comments->firstItem() + $loop->index }}</td>
                                <td>{{ $comment->facebook_comment_id }}</td>
                                <td class="comment-text">{{ $comment->comment_text }}</td>
                                <td>
                                    {{ $comment->comment_date?->utc()->format('Y-m-d H:i:s') ?? '—' }}
                                </td>
                                <td>
                                    @if ($comment->post_url)
                                        <a href="{{ $comment->post_url }}" target="_blank" rel="noopener">
                                            Open original post
                                        </a>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>{{ $comment->post_category ?? '—' }}</td>
                                <td>
                                    @if ($comment->sentiment)
                                        <span class="badge text-bg-{{ $comment->sentiment === 'positive' ? 'success' : ($comment->sentiment === 'negative' ? 'danger' : 'secondary') }}">
                                            {{ ucfirst($comment->sentiment) }}
                                        </span>
                                    @else
                                        <span class="badge text-bg-warning text-dark">Unlabelled</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex flex-column gap-2">
                                        <form method="POST" action="{{ route('comments.sentiment', $comment) }}" class="d-flex gap-2">
                                            @csrf
                                            <select name="sentiment" class="form-select form-select-sm" required>
                                                <option value="">Select</option>
                                                <option value="positive" @selected($comment->sentiment === 'positive')>Positive</option>
                                                <option value="neutral" @selected($comment->sentiment === 'neutral')>Neutral</option>
                                                <option value="negative" @selected($comment->sentiment === 'negative')>Negative</option>
                                            </select>
                                            <button type="submit" class="btn btn-sm btn-danger">Save</button>
                                        </form>
                                        <form method="POST" action="{{ route('comments.destroy', $comment) }}"
                                            onsubmit="return confirm('Delete this comment? This action cannot be undone.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger w-100">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">No comments have been imported.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $comments->links() }}
        </main>
    </div>
</div>
</body>
</html>
