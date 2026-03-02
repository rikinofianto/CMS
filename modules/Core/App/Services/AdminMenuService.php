<?php

namespace Modules\Core\App\Services;

use Illuminate\Support\Facades\Auth;

class AdminMenuService
{
    protected array $items = [];

    public function register(string $key, array $config): void
    {
        $this->items[$key] = $config;
    }

    public function getItems(): array
    {
        $items = collect($this->items)
            ->filter(fn ($item) => $this->canAccess($item))
            ->sortBy(fn ($item) => $item['priority'] ?? $item['order'] ?? 50)
            ->map(function ($item) {
                if (isset($item['children'])) {
                    $item['children'] = collect($item['children'])
                        ->filter(fn ($child) => $this->canAccess($child))
                        ->sortBy(fn ($child) => $child['priority'] ?? $child['order'] ?? 50)
                        ->toArray();
                }

                return $item;
            })
            ->toArray();

        return $items;
    }

    protected function canAccess(array $item): bool
    {
        $user = Auth::user();

        if (!$user) {
            return false;
        }

        // Super Admin bypasses all permission checks
        if ($user->hasRole('Super Admin')) {
            return true;
        }

        if (isset($item['permission'])) {
            return $user->can($item['permission']);
        }

        return true;
    }
}
