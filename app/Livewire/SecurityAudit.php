<?php

namespace App\Livewire;

use App\Models\AccessLog;
use Livewire\Component;
use Livewire\WithPagination;

class SecurityAudit extends Component
{
    use WithPagination;

    public string $search = '';
    public ?string $routeFilter = null;
    public string $logType = 'access';

    protected $queryString = [
        'search' => ['except' => ''],
        'routeFilter' => ['except' => null],
        'logType' => ['except' => 'access'],
    ];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $logs = AccessLog::with(['user'])
            ->when($this->logType, fn ($query) => $query->where('log_type', $this->logType))
            ->when($this->routeFilter, fn ($query) => $query->where('route_name', $this->routeFilter))
            ->when($this->search, fn ($query) => $query->where(function ($inner) {
                $inner->where('path', 'like', "%{$this->search}%")
                    ->orWhere('method', 'like', "%{$this->search}%");
            }))
            ->orderByDesc('created_at')
            ->paginate(15);

        $routes = AccessLog::select('route_name')
            ->whereNotNull('route_name')
            ->distinct()
            ->pluck('route_name');

        return view('livewire.security-audit', [
            'logs' => $logs,
            'routes' => $routes,
        ]);
    }
}
