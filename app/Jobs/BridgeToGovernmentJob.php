<?php

namespace App\Jobs;

use App\Services\BPJSVClaimService;
use App\Services\SISRUTEService;
use App\Services\SatuSehatService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use RuntimeException;

class BridgeToGovernmentJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public string $service,
        public string $action,
        public array $parameters = [],
    ) {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $instance = $this->resolveService();

        if (! method_exists($instance, $this->action)) {
            throw new RuntimeException("Action {$this->action} tidak tersedia untuk service {$this->service}.");
        }

        $instance->{$this->action}(...$this->parameters);
    }

    protected function resolveService(): object
    {
        return match ($this->service) {
            'bpjs' => app(BPJSVClaimService::class),
            'sisrute' => app(SISRUTEService::class),
            'satusehat' => app(SatuSehatService::class),
            default => throw new RuntimeException("Layanan bridge {$this->service} tidak dikenali."),
        };
    }
}
