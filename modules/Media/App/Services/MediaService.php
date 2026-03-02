<?php

namespace Modules\Media\App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MediaService
{
    public function upload(UploadedFile $file, ?string $folder = null, ?string $collection = 'default'): string
    {
        $path = $folder ? "uploads/{$folder}" : 'uploads';

        if ($this->isImage($file)) {
            $this->optimizeImage($file);
        }

        return $file->store($path, 'public');
    }

    public function optimizeImage(UploadedFile $file): void
    {
        $maxWidth = 1920;
        $maxHeight = 1080;
        $quality = 85;

        try {
            $manager = new ImageManager(new Driver());
            $image = $manager->read($file->getPathname());

            $width = $image->width();
            $height = $image->height();

            if ($width > $maxWidth || $height > $maxHeight) {
                $image->scaleDown($maxWidth, $maxHeight);
            }

            $image->toJpeg($quality)->save($file->getPathname());
        } catch (\Exception $e) {
            // If optimization fails, continue with original file
            report($e);
        }
    }

    public function isImage(UploadedFile $file): bool
    {
        return str_starts_with($file->getMimeType(), 'image/');
    }

    public function delete(string $path): bool
    {
        return Storage::disk('public')->delete($path);
    }

    public function getAllMedia(array $filters = [])
    {
        $query = Media::query()->latest();

        if (! empty($filters['search'])) {
            $query->where('name', 'like', "%{$filters['search']}%")
                ->orWhere('file_name', 'like', "%{$filters['search']}%");
        }

        if (! empty($filters['type'])) {
            $query->where('mime_type', 'like', "{$filters['type']}%");
        }

        return $query->paginate($filters['per_page'] ?? 24);
    }

    public function getMediaById(int $id): ?Media
    {
        return Media::find($id);
    }

    public function deleteMedia(int $id): bool
    {
        $media = Media::find($id);
        if ($media) {
            $media->delete();
            return true;
        }
        return false;
    }
}
