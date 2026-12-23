<?php

namespace App\Filament\Pages;

use App\Http\Controllers\FacebookImportController;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;

class FacebookImport extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowUpTray;

    protected static ?string $navigationLabel = 'Import Facebook';

    protected static ?int $navigationSort = 2;

    protected static ?string $title = 'Import Facebook Comments';

    protected string $view = 'filament.pages.facebook-import';

    public array $data = [
        'csv_file' => null,
    ];

    public array $previewRows = [];
    public array $previewErrors = [];

    public function mount(): void
    {
        $this->form->fill($this->data);
        $this->previewRows = session('facebook_preview_rows', []);
        $this->previewErrors = session('facebook_preview_errors', []);
    }

    public function form(Schema $form): Schema
    {
        return $form
            ->statePath('data')
            ->components([
                FileUpload::make('csv_file')
                    ->label('Facebook comments CSV')
                    ->acceptedFileTypes([
                        'text/csv',
                        'text/plain',
                        'application/vnd.ms-excel',
                    ])
                    ->maxSize(10240)
                    ->disk('local')
                    ->directory('facebook-import-temp')
                    ->storeFiles(false)
                    ->required()
                    ->columnSpanFull(),
            ]);
    }

    public function previewCsv(): void
    {
        $data = $this->form->getState();
        $file = $data['csv_file'] ?? null;

        if (is_array($file)) {
            $file = reset($file) ?: null;
        }

        if (! $file) {
            $this->addError('data.csv_file', 'Please upload a CSV file.');
            return;
        }

        try {
            if ($file instanceof UploadedFile) {
                $uploadedFile = $file;
            } elseif (method_exists($file, 'getRealPath') && $file->getRealPath()) {
                $uploadedFile = new UploadedFile(
                    $file->getRealPath(),
                    method_exists($file, 'getClientOriginalName') ? $file->getClientOriginalName() : 'comments.csv',
                    'text/csv',
                    null,
                    true,
                );
            } elseif (is_string($file)) {
                $path = storage_path('app/' . ltrim($file, '/'));
                if (! is_file($path)) {
                    $path = storage_path('app/livewire-tmp/' . ltrim($file, '/'));
                }
                if (! is_file($path)) {
                    throw new \RuntimeException('The uploaded CSV could not be found.');
                }
                $uploadedFile = new UploadedFile($path, basename($file), 'text/csv', null, true);
            } else {
                throw new \RuntimeException('Invalid CSV upload.');
            }

            $request = Request::create('/import/facebook/preview', 'POST');
            $request->setLaravelSession(app('session')->driver());
            $request->files->set('csv_file', $uploadedFile);

            app(FacebookImportController::class)->preview($request);

            $this->previewRows = session('facebook_preview_rows', []);
            $this->previewErrors = session('facebook_preview_errors', []);
        } catch (ValidationException $exception) {
            $this->addError('data.csv_file', collect($exception->errors())->flatten()->first() ?: 'Invalid CSV file.');
        } catch (\Throwable $exception) {
            report($exception);
            $this->addError('data.csv_file', 'The CSV could not be processed. ' . $exception->getMessage());
        }
    }

    public function savePreview(): mixed
    {
        $rows = $this->previewRows;
        if ($rows === []) {
            $this->addError('data.csv_file', 'Preview a CSV file before saving.');
            return null;
        }

        $request = Request::create('/import/facebook/save', 'POST', [
            'rows' => $rows,
        ]);

        return app(FacebookImportController::class)->save($request);
    }
}
