<?php

namespace App\Livewire;

use App\Models\BridgeLog;
use Livewire\Component;

class BridgeMonitor extends Component
{
    public array $logs = [];

    public function mount(): void
    {
        $this->refreshLogs();
    }

    public function refreshLogs(): void
    {
        $this->logs = BridgeLog::latest('created_at')->limit(25)->get()->toArray();
    }

    public function render()
    {
        return view('livewire.bridge-monitor', [
            'logs' => $this->logs,
        ]);
    }
}
