<x-filament-panels::page>
    <div class="space-y-6">
        @php
            $previewRows = $this->previewRows;
            $previewErrors = $this->previewErrors;
            $savedMessage = session('facebook_saved_message');
        @endphp

        @if ($savedMessage)
            <x-filament::section>
                <p class="text-sm text-success-700">{{ $savedMessage }}</p>
            </x-filament::section>
        @endif

        <x-filament::section heading="Upload Facebook comments CSV">
            <div class="facebook-import-upload space-y-5">
                {{ $this->form }}

                <div class="flex flex-wrap gap-3">
                    <x-filament::button wire:click="previewCsv" icon="heroicon-o-eye">
                        Preview CSV
                    </x-filament::button>
                    <x-filament::button
                        tag="a"
                        href="/samples/apify-facebook-comments-sample.csv"
                        download
                        color="gray"
                        icon="heroicon-o-arrow-down-tray"
                    >
                        Download sample CSV
                    </x-filament::button>
                </div>
            </div>
        </x-filament::section>

        @if ($previewRows)
            @if ($previewErrors)
                <x-filament::section heading="Preview warnings" color="warning">
                    <div class="space-y-1 text-sm">
                        @foreach ($previewErrors as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </x-filament::section>
            @endif

            <div class="preview-card rounded-xl border border-gray-200 bg-white shadow-sm dark:border-white/10 dark:bg-gray-900">
                <div class="preview-card-toolbar flex items-center justify-between border-b border-gray-200 px-6 py-5 dark:border-white/10">
                    <h3 class="text-xl font-bold text-gray-950 dark:text-white">
                        {{ count($previewRows) }} comments ready to review
                    </h3>
                    <x-filament::button wire:click="savePreview" color="success" icon="heroicon-o-check">
                        Save All
                    </x-filament::button>
                </div>

                <div class="preview-table-wrap overflow-x-auto p-4">
                    <table class="preview-table w-full table-fixed text-left text-sm">
                        <thead class="preview-table-header">
                            <tr>
                                <th class="w-12 px-3 py-3">No.</th>
                                <th class="comment-column px-3 py-3">Comment</th>
                                <th class="category-column px-3 py-3">Category</th>
                                <th class="sentiment-column px-3 py-3">Sentiment</th>
                                <th class="date-column px-3 py-3">Date (UTC)</th>
                                <th class="status-column px-3 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($previewRows as $index => $row)
                                <tr
                                    class="preview-comment-row {{ $index % 2 === 0 ? 'preview-row-white' : 'preview-row-gray' }}"
                                    title="{{ $row['comment_text'] ?: 'Missing comment text' }}"
                                >
                                    <td class="px-3 py-4 align-middle text-center font-semibold text-gray-500">
                                        {{ $index + 1 }}
                                    </td>
                                    <td class="comment-column px-3 py-4 align-middle">
                                        <div class="comment-preview leading-5 text-gray-950 dark:text-gray-100">
                                            {{ $row['comment_text'] ?: 'Missing comment text' }}
                                        </div>
                                    </td>
                                    <td class="px-3 py-4 align-middle">
                                        <select
                                            wire:model="previewRows.{{ $index }}.post_category"
                                            class="preview-select fi-select-input w-full"
                                        >
                                            @foreach (\App\Http\Controllers\FacebookImportController::CATEGORIES as $category)
                                                <option value="{{ $category }}" @selected($row['post_category'] === $category)>
                                                    {{ $category }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="px-3 py-4 align-middle">
                                        <select
                                            wire:model="previewRows.{{ $index }}.sentiment"
                                            class="preview-select fi-select-input w-full"
                                        >
                                            <option value="positive" @selected($row['sentiment'] === 'positive')>Positive</option>
                                            <option value="neutral" @selected($row['sentiment'] === 'neutral')>Neutral</option>
                                            <option value="negative" @selected($row['sentiment'] === 'negative')>Negative</option>
                                        </select>
                                    </td>
                                    <td class="px-3 py-4 align-middle whitespace-nowrap text-xs text-gray-600 dark:text-gray-300">
                                        {{ $row['comment_date'] ? \Carbon\Carbon::parse($row['comment_date'])->utc()->format('Y-m-d H:i:s') : '—' }}
                                    </td>
                                    <td class="px-3 py-4 align-middle">
                                        @if ($row['duplicate'])
                                            <x-filament::badge color="warning">Duplicate</x-filament::badge>
                                        @elseif ($row['errors'])
                                            <x-filament::badge color="danger">Review</x-filament::badge>
                                        @else
                                            <x-filament::badge color="success">Ready</x-filament::badge>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        @endif

        <style>
            .facebook-import-upload [data-field-wrapper],
            .facebook-import-upload .fi-fo-file-upload { width: 100%; }
            .facebook-import-upload .fi-fo-file-upload,
            .facebook-import-upload .fi-fo-file-upload > div,
            .facebook-import-upload [class*="dropzone"],
            .facebook-import-upload .fi-input-wrp { min-height: 220px; }
            .preview-card {
                width: 100%;
                overflow: hidden;
                border-radius: 1rem;
                box-shadow: 0 10px 30px rgb(0 0 0 / 0.06);
            }
            .preview-card-toolbar { background: rgb(249 250 251); }
            .dark .preview-card-toolbar { background: rgb(31 41 55); }
            .preview-table-header { background: linear-gradient(135deg, #374151, #1f2937); color: #fff; }
            .preview-table-header th {
                border-bottom: 3px solid #f59e0b;
                padding-top: 1rem;
                padding-bottom: 1rem;
                font-size: 0.8125rem;
                letter-spacing: 0.04em;
                text-transform: uppercase;
            }
            .preview-table-wrap { min-width: 0; }
            .preview-table { min-width: 980px; border-collapse: separate; border-spacing: 0 8px; }
            .preview-table thead th { border: 0; }
            .preview-table-header th:first-child { border-radius: 0.5rem 0 0 0.5rem; }
            .preview-table-header th:last-child { border-radius: 0 0.5rem 0.5rem 0; }
            .preview-comment-row { transition: background-color 120ms ease, box-shadow 120ms ease; }
            .preview-row-white { background: #fff; }
            .preview-row-gray { background: #f3f4f6; }
            .dark .preview-row-white { background: rgb(17 24 39); }
            .dark .preview-row-gray { background: rgb(31 41 55); }
            .preview-comment-row td { border-top: 1px solid rgb(229 231 235); border-bottom: 1px solid rgb(229 231 235); }
            .dark .preview-comment-row td { border-color: rgb(55 65 81); }
            .preview-comment-row td:first-child { border-left: 1px solid rgb(229 231 235); border-radius: 0.65rem 0 0 0.65rem; }
            .preview-comment-row td:last-child { border-right: 1px solid rgb(229 231 235); border-radius: 0 0.65rem 0.65rem 0; }
            .dark .preview-comment-row td:first-child { border-left-color: rgb(55 65 81); }
            .dark .preview-comment-row td:last-child { border-right-color: rgb(55 65 81); }
            .preview-comment-row:hover { background: rgb(255 251 235); box-shadow: 0 4px 14px rgb(0 0 0 / 0.06); }
            .dark .preview-comment-row:hover { background: rgb(55 65 81); }
            .preview-table .comment-column { width: 44%; }
            .preview-table .category-column { width: 17%; }
            .preview-table .sentiment-column { width: 15%; }
            .preview-table .date-column { width: 14%; }
            .preview-table .status-column { width: 8%; }
            .comment-preview { max-width: 520px; display: -webkit-box; overflow: hidden; -webkit-box-orient: vertical; -webkit-line-clamp: 2; overflow-wrap: anywhere; word-break: normal; white-space: normal; }
            .preview-select { min-height: 42px; border: 1px solid rgb(209 213 219); border-radius: 0.5rem; background: #fff; padding: 0.55rem 2.25rem 0.55rem 0.75rem; color: rgb(17 24 39); font-size: 0.875rem; font-weight: 600; box-shadow: 0 1px 2px rgb(0 0 0 / 0.04); }
            .preview-select:focus { border-color: rgb(245 158 11); outline: none; box-shadow: 0 0 0 3px rgb(245 158 11 / 0.18); }
            .dark .preview-select { border-color: rgb(75 85 99); background: rgb(31 41 55); color: rgb(243 244 246); }
            @media (max-width: 1200px) {
                .preview-table { min-width: 900px; }
                .preview-table .comment-column { width: 42%; }
            }
        </style>
    </div>
</x-filament-panels::page>
