<?php

namespace App\Console\Commands;

use App\Jobs\BridgeToGovernmentJob;
use Illuminate\Console\Command;
use RuntimeException;

class DispatchBridge extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bridge:dispatch
        {service : nama layanan (bpjs|sisrute|satusehat)}
        {action : fungsi yang dijalankan oleh service}
        {--parameters= : JSON array berisi parameter (contoh: ["no_kartu","2025-01-01"])}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Dispatch job untuk panggil service government bridge.';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $service = $this->argument('service');
        $action = $this->argument('action');
        $parameters = $this->parseParameters($this->option('parameters'));

        BridgeToGovernmentJob::dispatch($service, $action, $parameters);

        $this->info("Job bridge untuk service {$service} action {$action} berhasil dikirim ke queue.");
    }

    protected function parseParameters(?string $raw): array
    {
        if (empty($raw)) {
            return [];
        }

        $decoded = json_decode($raw, true);

        if (json_last_error() !== JSON_ERROR_NONE || ! is_array($decoded)) {
            throw new RuntimeException('Parameter harus berbentuk JSON array.');
        }

        return array_values($decoded);
    }
}
