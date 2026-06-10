<?php

namespace App\FormFields;

use Filament\Forms\Components\BaseFileUpload;
use Filament\Forms\Components\FileUpload as ComponentsFileUpload;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Livewire\TemporaryUploadedFile;

class FileUpload extends ComponentsFileUpload
{
  protected function setUp(): void
  {
      parent::setUp();

      $this->afterStateHydrated(function (BaseFileUpload $component, string | array | null $state): void {
          if (blank($state)) {
              $component->state([]);

              return;
          }

          $files = collect(Arr::wrap($state))
              ->mapWithKeys(fn (string $file): array => [(string) Str::uuid() => $file])
              ->toArray();

          $component->state($files);
      });

      $this->afterStateUpdated(function (BaseFileUpload $component, $state) {
          if (blank($state)) {
              return;
          }

          if (is_array($state)) {
              return;
          }

          $component->state([(string) Str::uuid() => $state]);
      });

      $this->beforeStateDehydrated(function (BaseFileUpload $component): void {
          $component->saveUploadedFiles();
      });

      $this->dehydrateStateUsing(function (BaseFileUpload $component, ?array $state): string | array | null {
          $files = array_values($state ?? []);

          if ($component->isMultiple()) {
              return $files;
          }

          return $files[0] ?? null;
      });

      $this->getUploadedFileUrlUsing(function (BaseFileUpload $component, string $file): string {
          /** @var FilesystemAdapter $storage */
          $storage = $component->getDisk();

          // An ugly mess as we need to support both Flysystem v1 and v3.
          $storageAdapter = method_exists($storage, 'getAdapter') ? $storage->getAdapter() : (method_exists($storage->getDriver(), 'getAdapter') ? $storage->getDriver()->getAdapter() : null);
          $supportsTemporaryUrls = method_exists($storageAdapter, 'getTemporaryUrl');

          if ($component->getVisibility() == 'private') {
              return $storage->temporaryUrl(
                  $file,
                  now()->addMinutes(5),
              );
          }

          return $storage->url($file);
      });

      $this->saveUploadedFileUsing(function (BaseFileUpload $component, TemporaryUploadedFile $file): string {
          $storeMethod = $component->getVisibility() === 'public' ? 'storePubliclyAs' : 'storeAs';

          $filename = $component->shouldPreserveFilenames() ? $file->getClientOriginalName() : $file->getFilename();

          return $file->{$storeMethod}($component->getDirectory(), $filename, $component->getDiskName());
      });
  }
}