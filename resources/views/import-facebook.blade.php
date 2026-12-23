<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Import Facebook Comments</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; }
        .sidebar { min-height: 100vh; background: #31291f; }
        .sidebar a { color: white; text-decoration: none; }
        .sidebar .active { background: #f97316; border-radius: 6px; }
        .comment-text { min-width: 260px; }
        .table-wrap { overflow-x: auto; }
        .preview-row-highlight { background: #fff3cd !important; }
        .row-number { width: 70px; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <aside class="col-md-2 sidebar p-3">
            <h5 class="text-white text-center mb-4">Selangor Public Feedback</h5>
            <a href="{{ route('dashboard') }}" class="d-block p-2 mb-2">Dashboard</a>
            <a href="{{ route('import.facebook') }}" class="d-block p-2 mb-2 active">Import Facebook</a>
            <a href="{{ route('comments.index') }}" class="d-block p-2 mb-2">Comments</a>
            <a href="#" class="d-block p-2 mb-2">Import YouTube</a>
            <a href="#" class="d-block p-2 mb-2">Import TikTok</a>
            <a href="#" class="d-block p-2 mb-2">Cleanup</a>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="btn btn-outline-light w-100">Log out</button>
            </form>
        </aside>

        <main class="col-md-10 p-4">
            <h2>Import Facebook Comments</h2>
            <p class="text-muted">Preview, review and save comments from a CSV file.</p>

            @if ($savedMessage)
                <div class="alert alert-success">{{ $savedMessage }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="card mb-4">
                <div class="card-header fw-bold">CSV field mapping</div>
                <div class="card-body">
                    <div class="alert alert-info">
                        This project uses Apify Actor
                        <strong>apify/facebook-comments-scraper</strong>.
                        Supported Apify fields: commentId, postUrl, postTitle, text and timestamp.
                        <a href="/samples/apify-facebook-comments-sample.csv" download>Download sample CSV</a>.
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            @foreach (['facebook_comment_id', 'post_url', 'post_title', 'comment_text'] as $field)
                                <div class="d-flex justify-content-between border-bottom py-2">
                                    <span>{{ $field }}</span>
                                    <span class="text-muted">→ {{ $field }}</span>
                                </div>
                            @endforeach
                        </div>
                        <div class="col-md-6">
                            @foreach (['comment_date', 'post_category'] as $field)
                                <div class="d-flex justify-content-between border-bottom py-2">
                                    <span>{{ $field }}</span>
                                    <span class="text-muted">→ {{ $field }}</span>
                                </div>
                            @endforeach
                            <div class="d-flex justify-content-between border-bottom py-2">
                                <span>sentiment</span>
                                <span class="text-muted">→ AI generated automatically</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('import.facebook.preview') }}" enctype="multipart/form-data" class="card mb-4">
                @csrf
                <div class="card-body d-flex align-items-end gap-3">
                    <div style="width: 320px">
                        <label for="post_category" class="form-label">Post category</label>
                        <select id="post_category" name="post_category" class="form-select" required>
                            @foreach ($categories as $category)
                                <option value="{{ $category }}" @selected(old('post_category') === $category)>
                                    {{ $category }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex-grow-1">
                        <label for="csv_file" class="form-label">Facebook comments CSV</label>
                        <input id="csv_file" name="csv_file" type="file" accept=".csv,text/csv" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-danger">Preview CSV</button>
                </div>
            </form>

            @if ($previewRows)
                @if ($previewErrors)
                    <div class="alert alert-warning">
                        @foreach ($previewErrors as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('import.facebook.save') }}">
                    @csrf
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong>{{ count($previewRows) }} comments ready to review</strong>
                        <div class="d-flex align-items-center gap-2">
                            <label for="preview_row_search" class="form-label mb-0">Go to row</label>
                            <input id="preview_row_search" type="number" min="1" class="form-control"
                                style="width: 110px" placeholder="Row no.">
                            <button type="button" id="preview_row_search_button" class="btn btn-dark">Search</button>
                            <button type="submit" class="btn btn-success">Save All</button>
                        </div>
                    </div>

                    <div class="card table-wrap">
                        <table class="table table-striped align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="row-number">No.</th>
                                    <th>Comment text</th>
                                    <th>Post title</th>
                                    <th>Post category</th>
                                    <th>Sentiment (AI)</th>
                                    <th>Comment date (UTC)</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($previewRows as $index => $row)
                                    <tr id="preview-row-{{ $row['line_number'] }}" data-line-number="{{ $row['line_number'] }}">
                                        <td class="fw-bold">{{ $row['line_number'] }}</td>
                                        <td class="comment-text">
                                            {{ $row['comment_text'] ?: 'Missing comment text' }}
                                            <input type="hidden" name="rows[{{ $index }}][comment_text]" value="{{ $row['comment_text'] }}">
                                            <input type="hidden" name="rows[{{ $index }}][facebook_comment_id]" value="{{ $row['facebook_comment_id'] }}">
                                            <input type="hidden" name="rows[{{ $index }}][post_url]" value="{{ $row['post_url'] }}">
                                            <input type="hidden" name="rows[{{ $index }}][post_title]" value="{{ $row['post_title'] }}">
                                            <input type="hidden" name="rows[{{ $index }}][comment_date]" value="{{ $row['comment_date'] }}">
                                        </td>
                                        <td>{{ $row['post_title'] ?: '—' }}</td>
                                        <td>
                                            <select name="rows[{{ $index }}][post_category]" class="form-select">
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category }}" @selected($row['post_category'] === $category)>
                                                        {{ $category }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <input type="hidden" name="rows[{{ $index }}][auto_sentiment]" value="{{ $row['sentiment'] }}">
                                            <select name="rows[{{ $index }}][sentiment]" class="form-select" aria-label="AI generated sentiment">
                                                <option value="positive" @selected($row['sentiment'] === 'positive')>Positive</option>
                                                <option value="neutral" @selected($row['sentiment'] === 'neutral')>Neutral</option>
                                                <option value="negative" @selected($row['sentiment'] === 'negative')>Negative</option>
                                            </select>
                                        </td>
                                        <td>
                                            {{ $row['comment_date'] ? \Carbon\Carbon::parse($row['comment_date'])->utc()->format('Y-m-d H:i:s') : '—' }}
                                        </td>
                                        <td>
                                            @if ($row['duplicate'])
                                                <span class="badge text-bg-warning">Duplicate</span>
                                            @elseif ($row['errors'])
                                                <span class="badge text-bg-danger">Review</span>
                                            @else
                                                <span class="badge text-bg-success">Ready</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </form>
            @endif
        </main>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('preview_row_search');
        const searchButton = document.getElementById('preview_row_search_button');

        function goToPreviewRow() {
            if (!searchInput) {
                return;
            }

            const lineNumber = searchInput.value.trim();
            if (!lineNumber) {
                searchInput.focus();
                return;
            }

            document.querySelectorAll('.preview-row-highlight')
                .forEach(row => row.classList.remove('preview-row-highlight'));

            const row = document.querySelector('[data-line-number="' + CSS.escape(lineNumber) + '"]');
            if (!row) {
                alert('Row ' + lineNumber + ' was not found in this preview.');
                return;
            }

            row.scrollIntoView({ behavior: 'smooth', block: 'center' });
            row.classList.add('preview-row-highlight');
        }

        if (searchButton) {
            searchButton.addEventListener('click', goToPreviewRow);
        }
        if (searchInput) {
            searchInput.addEventListener('keydown', function (event) {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    goToPreviewRow();
                }
            });
        }
    });
</script>
</body>
</html>