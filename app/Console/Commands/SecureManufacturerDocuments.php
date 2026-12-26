<?php

namespace App\Console\Commands;

use App\Enums\ManufacturerDocumentType;
use App\Models\ManufacturerDocument;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

/**
 * Identity and tax documents used to be saved on the public disk, where anyone with the
 * address could open them. New uploads are private; this moves the older files.
 */
class SecureManufacturerDocuments extends Command
{
    protected $signature = 'manufacturers:secure-documents {--dry-run : List the files without moving them}';

    protected $description = 'Move supplier identity and tax documents from public to private storage';

    public function handle(): int
    {
        $public = Storage::disk('public');
        $private = Storage::disk('local');
        $moved = $missing = $failed = 0;

        $documents = ManufacturerDocument::query()
            ->where('disk', 'public')
            ->where('document_type', '!=', ManufacturerDocumentType::FactoryImage->value);

        foreach ($documents->lazyById() as $document) {
            $path = $document->file_path;

            // An earlier run was interrupted after moving the file: only the record is left to correct.
            if ($path && ! $public->exists($path) && $private->exists($path) && ! $this->option('dry-run')) {
                $document->update(['disk' => 'local']);
                $moved++;

                continue;
            }

            if (! $path || ! $public->exists($path)) {
                $this->warn("Missing file: {$path} (document {$document->id})");
                $missing++;

                continue;
            }

            if ($this->option('dry-run')) {
                $this->line("Would move {$path}");
                $moved++;

                continue;
            }

            // The public copy goes only once the private one is complete.
            if (! $private->writeStream($path, $public->readStream($path)) || $private->size($path) !== $public->size($path)) {
                $this->error("Could not copy {$path}; it was left where it is.");
                $failed++;

                continue;
            }

            if (! $public->delete($path)) {
                $this->error("Could not delete the public copy of {$path}; run this again once the file can be deleted.");
                $failed++;

                continue;
            }

            $document->update(['disk' => 'local']);
            $moved++;
        }

        $this->info(($this->option('dry-run') ? 'To move' : 'Moved').": {$moved}. Missing: {$missing}. Failed: {$failed}.");

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }
}
