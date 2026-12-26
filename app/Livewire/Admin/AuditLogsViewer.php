<?php

namespace App\Livewire\Admin;

use App\Models\AuditLog;
use Livewire\Component;
use Livewire\WithPagination;

class AuditLogsViewer extends Component
{
    use WithPagination;

    public $search = '';

    public $actionFilter = '';

    protected $paginationTheme = 'tailwind';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingActionFilter(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $logs = AuditLog::with('user')
            ->when($this->search, function ($query) {
                $search = '%'.$this->search.'%';
                $query->where(function ($inner) use ($search) {
                    $inner->where('action', 'like', $search)
                        ->orWhere('details', 'like', $search)
                        ->orWhereHas('user', fn ($user) => $user->where('name', 'like', $search));
                });
            })
            ->when($this->actionFilter, fn ($query) => $query->where('action', $this->actionFilter))
            ->latest()
            ->paginate(20);

        $actions = AuditLog::query()->distinct()->orderBy('action')->pluck('action');

        return view('livewire.admin.audit-logs-viewer', compact('logs', 'actions'));
    }
}
