<?php

namespace App\Livewire;

use App\Services\HealthMetricsService;
use Livewire\Component;

class HealthDashboard extends Component
{
    public array $summary = [];
    public array $triageTrend = [];

    public function mount(HealthMetricsService $metricsService)
    {
        $this->summary = $metricsService->valuesSummary();
        $this->triageTrend = $metricsService->triageTrend(7);
    }

    public function render()
    {
        return view('livewire.health-dashboard');
    }
}
