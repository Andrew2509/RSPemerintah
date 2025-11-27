<?php

namespace App\Livewire;

use App\Models\Staff;
use App\Services\PayrollService;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class PayrollManager extends Component
{
    use WithPagination;

    public string $period;
    public ?int $selectedStaff = null;
    public int $attendance_days = 0;
    public int $direct_actions = 0;
    public int $assist_actions = 0;
    public int $department_shifts = 0;
    public int $bpjs_claims = 0;
    public string $notes = '';

    public array $entries = [];

    protected $rules = [
        'selectedStaff' => 'required|exists:staff,id',
        'period' => 'required|string',
        'attendance_days' => 'integer|min:0',
        'direct_actions' => 'integer|min:0',
        'assist_actions' => 'integer|min:0',
        'department_shifts' => 'integer|min:0',
        'bpjs_claims' => 'integer|min:0',
    ];

    public function mount()
    {
        $this->period = Carbon::now()->format('Y-m');
        $this->refreshEntries();
    }

    public function render(PayrollService $payrollService)
    {
        $paginatedStaff = Staff::active()->paginate(10);

        $summary = $payrollService->summaryForPeriod(Carbon::createFromFormat('Y-m', $this->period));

        return view('livewire.payroll-manager', [
            'staffList' => $paginatedStaff,
            'summary' => $summary,
        ]);
    }

    public function updatedPeriod(): void
    {
        $this->refreshEntries();
    }

    public function store(PayrollService $payrollService): void
    {
        $this->validate();

        $staff = Staff::findOrFail($this->selectedStaff);
        $periodDate = Carbon::createFromFormat('Y-m', $this->period);

        $entry = $payrollService->calculateForPeriod($staff, $periodDate);
        $entry->update([
            'attendance_days' => $this->attendance_days,
            'direct_actions' => $this->direct_actions,
            'assist_actions' => $this->assist_actions,
            'department_shifts' => $this->department_shifts,
            'bpjs_claims' => $this->bpjs_claims,
            'notes' => $this->notes,
        ]);

        $this->resetInput();
        $this->refreshEntries();
    }

    protected function resetInput(): void
    {
        $this->attendance_days = 0;
        $this->direct_actions = 0;
        $this->assist_actions = 0;
        $this->department_shifts = 0;
        $this->bpjs_claims = 0;
        $this->notes = '';
    }

    protected function refreshEntries(): void
    {
        $summary = app(PayrollService::class)->summaryForPeriod(
            Carbon::createFromFormat('Y-m', $this->period)
        );

        $this->entries = $summary['entries']->toArray();
    }
}
