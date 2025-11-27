<?php

namespace App\Livewire;

use App\Services\HealthReportService;
use Carbon\Carbon;
use Livewire\Component;

class HealthReport extends Component
{
    public Carbon $from;
    public Carbon $to;
    public array $mortality = [];
    public array $bor = [];
    public array $icu = [];

    public function mount()
    {
        $this->from = Carbon::now()->startOfMonth();
        $this->to = Carbon::now();
    }

    public function updatedFrom(): void
    {
        $this->refreshReports();
    }

    public function updatedTo(): void
    {
        $this->refreshReports();
    }

    public function render(HealthReportService $reportService)
    {
        $this->refreshReports($reportService);

        return view('livewire.health-report');
    }

    private function refreshReports(?HealthReportService $reportService = null): void
    {
        $reportService ??= app(HealthReportService::class);

        $this->mortality = $reportService->mortalityReport($this->from, $this->to);
        $this->bor = $reportService->borReport();
        $this->icu = $reportService->icuReport();
    }
}
