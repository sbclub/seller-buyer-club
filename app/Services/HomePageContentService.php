<?php

namespace App\Services;

use App\Models\HomePageSection;
use App\Support\HomePageSections;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

/**
 * Home page text and pictures: what staff saved, on top of the originals.
 */
class HomePageContentService
{
    /**
     * Every section, ready for the public page.
     *
     * @return array<string, array<string, mixed>>
     */
    public function forPage(): array
    {
        // The home page must open even if this table cannot be read, for example when new
        // code is live a moment before its migration has run. It then shows the originals.
        $saved = rescue(fn () => $this->saved(), collect());
        $hours = (string) config('sbc.returns.report_window_hours');

        return collect(HomePageSections::all())->map(function (array $definition, string $key) use ($saved, $hours) {
            $row = $saved->get($key);
            $content = $this->content($key, $row);

            array_walk_recursive($content, function (&$text) use ($hours) {
                $text = str_replace('{return_hours}', $hours, (string) $text);
            });

            return [
                ...$content,
                'is_visible' => ! $definition['hideable'] || ($row->is_visible ?? true),
                'image_url' => $this->imageUrl($key, $row),
                'has_own_image' => filled($row?->image),
            ];
        })->all();
    }

    /** @return Collection<string, HomePageSection> */
    public function saved(): Collection
    {
        return HomePageSection::query()->get()->keyBy('section');
    }

    public function find(string $section): HomePageSection
    {
        return HomePageSection::query()->firstOrNew(['section' => $section]);
    }

    /**
     * The saved text over the originals, so a field added later always has a value.
     *
     * @return array<string, mixed>
     */
    public function content(string $section, ?HomePageSection $row): array
    {
        $content = HomePageSections::defaults($section);

        foreach (HomePageSections::all()[$section]['fields'] as $name => $field) {
            $value = $row?->content[$name] ?? null;

            if ($value === null) {
                continue;
            }

            $content[$name] = $field['type'] === 'items'
                ? array_map(fn (array $item) => [...array_fill_keys(array_keys($field['fields']), ''), ...$item], $value)
                : $value;
        }

        return $content;
    }

    public function imageUrl(string $section, ?HomePageSection $row): ?string
    {
        $image = HomePageSections::all()[$section]['image'];

        return $image === null ? null : (storage_public_url($row?->image) ?? marketplace_image($image['default']));
    }

    /**
     * @param  array<string, mixed>  $data  validated by HomePageSectionRequest
     */
    public function update(string $section, array $data): HomePageSection
    {
        $definition = HomePageSections::all()[$section];
        $defaults = HomePageSections::defaults($section);
        $upload = $data['image'] ?? null;
        $storedImage = null;

        try {
            return DB::transaction(function () use ($section, $data, $definition, $defaults, $upload, &$storedImage) {
                $row = $this->find($section);
                $oldImage = $row->image;
                $content = array_map(fn ($value) => is_array($value) ? array_values($value) : (string) $value, array_intersect_key($data, $defaults));
                array_walk_recursive($content, fn (&$text) => $text = (string) $text);

                if ($definition['image'] && $upload instanceof UploadedFile) {
                    $storedImage = $upload->store('home-page', 'public') ?: throw new RuntimeException('Unable to store the home page picture.');
                    $row->image = $storedImage;
                } elseif (! empty($data['remove_image'])) {
                    $row->image = null;
                }

                // The description belongs to one picture: a different picture must not keep the old one.
                if (isset($defaults['image_alt']) && $row->image !== $oldImage && $content['image_alt'] === $this->content($section, $row)['image_alt']) {
                    $content['image_alt'] = $row->image === null ? $defaults['image_alt'] : '';
                }

                // Text identical to the original is not stored, so it keeps following the original.
                $row->content = $content == $defaults ? null : $content;
                $row->is_visible = ! $definition['hideable'] || (bool) ($data['is_visible'] ?? true);
                $row->save();

                $this->deleteAfterCommit($oldImage !== $row->image ? $oldImage : null);

                return $row;
            });
        } catch (Throwable $exception) {
            // Don't leave an orphaned upload behind when the save fails.
            if ($storedImage) {
                Storage::disk('public')->delete($storedImage);
            }

            throw $exception;
        }
    }

    /** Back to the original text and picture, and visible. */
    public function reset(string $section): void
    {
        DB::transaction(function () use ($section) {
            $row = $this->find($section);

            if ($row->exists) {
                $row->delete();
                $this->deleteAfterCommit($row->image);
            }
        });
    }

    private function deleteAfterCommit(?string $image): void
    {
        if ($image) {
            DB::afterCommit(fn () => Storage::disk('public')->delete($image));
        }
    }
}
