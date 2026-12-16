<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\PageStatus;
use App\Models\Page;
use App\Models\Portfolio;
use App\Models\Service;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CmsService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function createPage(array $data): Page
    {
        return DB::transaction(function () use ($data): Page {
            $slugSource = ! empty($data['slug']) ? (string) $data['slug'] : (string) $data['title'];

            return Page::create([
                'title' => $data['title'],
                'slug' => Str::slug($slugSource),
                'content' => $data['content'],
                'status' => $data['status'] ?? PageStatus::PUBLISHED->value,
            ]);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updatePage(Page $page, array $data): Page
    {
        return DB::transaction(function () use ($page, $data): Page {
            $slugSource = ! empty($data['slug']) ? (string) $data['slug'] : (string) $data['title'];

            $page->update([
                'title' => $data['title'],
                'slug' => Str::slug($slugSource),
                'content' => $data['content'],
                'status' => $data['status'] ?? $page->status->value,
            ]);

            return $page->refresh();
        });
    }

    public function togglePageStatus(Page $page): Page
    {
        $nextStatus = $page->status === PageStatus::PUBLISHED
            ? PageStatus::DRAFT
            : PageStatus::PUBLISHED;

        $page->update([
            'status' => $nextStatus->value,
        ]);

        return $page->refresh();
    }

    public function deletePage(Page $page): void
    {
        DB::transaction(function () use ($page): void {
            $page->delete();
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createService(array $data): Service
    {
        return DB::transaction(function () use ($data): Service {
            return Service::create([
                'name' => $data['name'],
                'description' => $data['description'],
                'icon' => $data['icon'] ?? null,
            ]);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateService(Service $service, array $data): Service
    {
        return DB::transaction(function () use ($service, $data): Service {
            $service->update([
                'name' => $data['name'],
                'description' => $data['description'],
                'icon' => $data['icon'] ?? null,
            ]);

            return $service->refresh();
        });
    }

    public function deleteService(Service $service): void
    {
        DB::transaction(function () use ($service): void {
            $service->delete();
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createPortfolio(array $data, UploadedFile $image): Portfolio
    {
        return DB::transaction(function () use ($data, $image): Portfolio {
            $path = $image->store('portfolios', 'public');

            return Portfolio::create([
                'title' => $data['title'],
                'category' => $data['category'],
                'description' => $data['description'] ?? null,
                'image' => $path,
            ]);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updatePortfolio(Portfolio $portfolio, array $data, ?UploadedFile $newImage = null): Portfolio
    {
        return DB::transaction(function () use ($portfolio, $data, $newImage): Portfolio {
            $imagePath = $portfolio->image;

            if ($newImage !== null) {
                $this->deleteStoredFileIfManaged($portfolio->image);
                $imagePath = $newImage->store('portfolios', 'public');
            }

            $portfolio->update([
                'title' => $data['title'],
                'category' => $data['category'],
                'description' => $data['description'] ?? null,
                'image' => $imagePath,
            ]);

            return $portfolio->refresh();
        });
    }

    public function deletePortfolio(Portfolio $portfolio): void
    {
        DB::transaction(function () use ($portfolio): void {
            $this->deleteStoredFileIfManaged($portfolio->image);
            $portfolio->delete();
        });
    }

    private function deleteStoredFileIfManaged(?string $path): void
    {
        if (! $path || str_starts_with($path, 'images/') || str_starts_with($path, 'http')) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
