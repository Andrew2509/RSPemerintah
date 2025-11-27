<?php

namespace App\Livewire;

use Livewire\Component;

class GovernmentBridge extends Component
{
    public array $serviceStatus = [];

    private array $definitions = [
        'bpjs' => [
            'label' => 'BPJS VClaim',
            'description' => 'Peserta, klaim, dan monitoring klaim BPJS.',
            'required' => ['base_url', 'consumer_key', 'consumer_secret', 'user_key'],
        ],
        'sisrute' => [
            'label' => 'SISRUTE',
            'description' => 'Manajemen rujukan masuk, keluar, dan update status.',
            'required' => ['base_url', 'api_key', 'secret_key'],
        ],
        'satusehat' => [
            'label' => 'SATUSEHAT',
            'description' => 'FHIR resources (Patient, Encounter, Condition, dll.).',
            'required' => ['base_url', 'client_id', 'client_secret', 'organization_id'],
        ],
    ];

    public function mount(): void
    {
        $configs = config('government-bridge.services', []);

        foreach ($this->definitions as $key => $definition) {
            $config = $configs[$key] ?? [];
            $missing = array_values(array_filter(
                $definition['required'],
                fn (string $field) => empty($config[$field] ?? null)
            ));

            $this->serviceStatus[] = [
                'label' => $definition['label'],
                'description' => $definition['description'],
                'status' => empty($missing) ? 'Connected' : 'Perlu konfigurasi',
                'status_badge_classes' => empty($missing)
                    ? 'text-emerald-700 bg-emerald-50'
                    : 'text-amber-700 bg-amber-50',
                'missing' => $missing,
                'base_url' => $config['base_url'] ?? null,
            ];
        }
    }

    public function render()
    {
        return view('livewire.government-bridge');
    }
}

