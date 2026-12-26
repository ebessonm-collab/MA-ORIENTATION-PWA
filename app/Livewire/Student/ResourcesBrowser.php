<?php

namespace App\Livewire\Student;

use App\Models\Resource;
use Livewire\Component;
use Livewire\WithPagination;

class ResourcesBrowser extends Component
{
    use WithPagination;

    public $search = '';

    public $category = '';

    public $type = '';

    public $kind = '';

    protected $paginationTheme = 'tailwind';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCategory(): void
    {
        $this->resetPage();
    }

    public function updatingType(): void
    {
        $this->resetPage();
    }

    public function updatingKind(): void
    {
        $this->resetPage();
    }

    public function setKind(string $kind): void
    {
        $this->kind = $this->kind === $kind ? '' : $kind;
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'category', 'type', 'kind']);
        $this->resetPage();
    }

    public function render()
    {
        $query = Resource::where('is_published', true);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%'.$this->search.'%')
                    ->orWhere('description', 'like', '%'.$this->search.'%');
            });
        }

        if ($this->category) {
            $query->where('category', $this->category);
        }

        if ($this->type) {
            $query->where('type', $this->type);
        }

        if ($this->kind) {
            $this->applyKindFilter($query, $this->kind);
        }

        $resources = $query->latest()->paginate(8);
        $categories = Resource::query()
            ->where('is_published', true)
            ->whereNotNull('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $published = Resource::query()->where('is_published', true)->get();
        $kindCounts = [
            'bourses' => $published->filter(fn (Resource $resource) => $resource->opportunityKind() === 'bourses')->count(),
            'concours' => $published->filter(fn (Resource $resource) => $resource->opportunityKind() === 'concours')->count(),
            'stages' => $published->filter(fn (Resource $resource) => $resource->opportunityKind() === 'stages')->count(),
            'guides' => $published->filter(fn (Resource $resource) => $resource->opportunityKind() === 'guides')->count(),
        ];
        $activeFilterCount = collect([$this->search, $this->category, $this->type, $this->kind])->filter()->count();

        return view('livewire.student.resources-browser', compact(
            'resources',
            'categories',
            'kindCounts',
            'activeFilterCount'
        ));
    }

    private function applyKindFilter($query, string $kind): void
    {
        $query->where(function ($inner) use ($kind) {
            match ($kind) {
                'bourses' => $inner->whereRaw('LOWER(title) like ?', ['%bourse%'])
                    ->orWhereRaw('LOWER(description) like ?', ['%bourse%']),
                'concours' => $inner->whereRaw('LOWER(title) like ?', ['%concours%'])
                    ->orWhereRaw('LOWER(description) like ?', ['%concours%']),
                'stages' => $inner->whereRaw('LOWER(title) like ?', ['%stage%'])
                    ->orWhereRaw('LOWER(description) like ?', ['%stage%']),
                'guides' => $inner->whereIn('category', ['orientation', 'formation', 'competence'])
                    ->whereRaw('LOWER(title) not like ?', ['%bourse%'])
                    ->whereRaw('LOWER(title) not like ?', ['%concours%'])
                    ->whereRaw('LOWER(title) not like ?', ['%stage%']),
                default => $inner,
            };
        });
    }
}
