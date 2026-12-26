<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\AuditLog;

class AuditLogsViewer extends Component
{
    public function render()
    {
        $logs = AuditLog::with('user')->latest()->take(100)->get();
        return view('livewire.admin.audit-logs-viewer', compact('logs'));
    }
}
