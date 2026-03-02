<?php

namespace Modules\Media\App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Storage;
use Modules\Media\App\Services\MediaService;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

#[Layout('core::layouts.admin')]
#[Title('Media Manager')]
class MediaManager extends Component
{
    use WithFileUploads, WithPagination;

    public $uploads = [];
    public string $search = '';
    public string $viewMode = 'grid';
    public string $filterType = '';
    public bool $showUploadModal = false;
    public bool $showDetailModal = false;
    public ?int $selectedMediaId = null;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFilterType(): void
    {
        $this->resetPage();
    }

    public function uploadFiles(): void
    {
        $this->validate([
            'uploads.*' => 'required|file|max:10240', // 10MB max
        ]);

        $service = app(MediaService::class);

        foreach ($this->uploads as $file) {
            $path = $service->upload($file);
        }

        $this->uploads = [];
        $this->showUploadModal = false;
        session()->flash('success', count($this->uploads) > 0 ? 'File berhasil diupload!' : 'File berhasil diupload!');
    }

    public function selectMedia(int $id): void
    {
        $this->selectedMediaId = $id;
        $this->showDetailModal = true;
    }

    public function deleteMedia(int $id): void
    {
        $media = Media::find($id);
        if ($media) {
            $media->delete();
            $this->showDetailModal = false;
            $this->selectedMediaId = null;
            session()->flash('success', 'File berhasil dihapus.');
        }
    }

    public function deleteSelected(): void
    {
        if ($this->selectedMediaId) {
            $this->deleteMedia($this->selectedMediaId);
        }
    }

    public function getSelectedMediaProperty(): ?Media
    {
        if ($this->selectedMediaId) {
            return Media::find($this->selectedMediaId);
        }
        return null;
    }

    public function render()
    {
        $service = app(MediaService::class);
        $media = $service->getAllMedia([
            'search' => $this->search,
            'type' => $this->filterType,
        ]);

        return view('media::livewire.admin.media-manager', [
            'mediaItems' => $media,
        ]);
    }
}
