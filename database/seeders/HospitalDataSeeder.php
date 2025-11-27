<?php

namespace Database\Seeders;

use App\Enums\DrugStatus;
use App\Enums\IsolationType;
use App\Enums\LabStatus;
use App\Enums\LabType;
use App\Enums\PatientCategory;
use App\Enums\PatientClass;
use App\Enums\PrescriptionStatus;
use App\Enums\RoomType;
use App\Enums\ServiceType;
use App\Enums\StaffLevel;
use App\Enums\StaffType;
use App\Models\Bed;
use App\Models\Compounding;
use App\Models\CompoundingIngredient;
use App\Models\Drug;
use App\Models\DrugInteraction;
use App\Models\DrugStock;
use App\Models\Lab;
use App\Models\LabOrder;
use App\Models\LabResult;
use App\Models\LabSample;
use App\Models\LabTest;
use App\Models\MedicalEquipment;
use App\Models\MedicalMaterial;
use App\Models\MedicalProcedure;
use App\Models\Patient;
use App\Models\PayrollEntry;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Models\Room;
use App\Models\ShiftSchedule;
use App\Models\Staff;
use App\Models\SterilizationRecord;
use App\Models\TriageRecord;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class HospitalDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $adminUser = User::firstOrCreate(
                ['email' => 'admin@rsxyz.test'],
                [
                    'name' => 'Admin RS XYZ',
                    'password' => 'SuperSecure123!',
                ]
            );

            $staff = $this->seedStaff();
            $rooms = $this->seedRooms();
            $this->seedBeds($rooms);
            $rooms = $this->refreshRooms($rooms);
            $labs = $this->seedLabs();
            $labTests = $this->seedLabTests();
            $drugs = $this->seedDrugs();
            $patients = $this->seedPatients($rooms, $staff, $adminUser);
            $this->seedTriageRecords($patients, $adminUser);
            $this->seedShiftSchedules($staff);
            $this->seedLabWorkflow($patients, $labs, $labTests, $staff);
            $this->seedPrescriptions($patients, $drugs, $staff);
            $this->seedMedicalAssets($patients, $staff);
            $this->seedPayroll($staff);
        });
    }

    private function seedStaff(): Collection
    {
        $records = [
            [
                'employee_number' => 'DOC-1001',
                'name' => 'Dr. Arief Kresna',
                'type' => StaffType::DOCTOR->value,
                'level' => StaffLevel::SENIOR->value,
                'specialization' => 'Kardiologi Intervensi',
                'sub_specialization' => 'Intervensi Koroner',
                'license_number' => 'SIP-2023-1001',
                'license_issued_at' => Carbon::now()->subYears(2),
                'license_expires_at' => Carbon::now()->addYear(),
                'departments' => ['icu', 'er'],
                'is_on_call' => true,
                'phone' => '081234560001',
                'email' => 'arief.kresna@rsxyz.test',
                'address' => 'Jl. Sehat No.1, Kota XYZ',
                'is_active' => true,
            ],
            [
                'employee_number' => 'DOC-1002',
                'name' => 'Dr. Dita Maharani',
                'type' => StaffType::DOCTOR->value,
                'level' => StaffLevel::MIDDLE->value,
                'specialization' => 'Penyakit Dalam',
                'sub_specialization' => 'Geriatri',
                'license_number' => 'SIP-2023-1002',
                'license_issued_at' => Carbon::now()->subYears(1),
                'license_expires_at' => Carbon::now()->addMonths(8),
                'departments' => ['ward', 'outpatient'],
                'is_on_call' => false,
                'phone' => '081234560002',
                'email' => 'dita.maharani@rsxyz.test',
                'address' => 'Jl. Cempaka Putih 12, Kota XYZ',
                'is_active' => true,
            ],
            [
                'employee_number' => 'NUR-2001',
                'name' => 'Siti Rahmawati',
                'type' => StaffType::NURSE->value,
                'level' => StaffLevel::SENIOR->value,
                'specialization' => 'Perawat ICU',
                'license_number' => 'STR-2022-4001',
                'license_issued_at' => Carbon::now()->subYears(3),
                'license_expires_at' => Carbon::now()->addYears(2),
                'departments' => ['icu', 'isolation'],
                'is_on_call' => true,
                'phone' => '081234560101',
                'email' => 'siti.rahmawati@rsxyz.test',
                'address' => 'Jl. Flamboyan 3, Kota XYZ',
                'is_active' => true,
            ],
            [
                'employee_number' => 'NUR-2002',
                'name' => 'Rina Handayani',
                'type' => StaffType::NURSE->value,
                'level' => StaffLevel::JUNIOR->value,
                'specialization' => 'Perawat IGD',
                'license_number' => 'STR-2023-4002',
                'license_issued_at' => Carbon::now()->subYears(1),
                'license_expires_at' => Carbon::now()->addYears(1),
                'departments' => ['er', 'ward'],
                'is_on_call' => false,
                'phone' => '081234560102',
                'email' => 'rina.handayani@rsxyz.test',
                'address' => 'Jl. Anggrek 4, Kota XYZ',
                'is_active' => true,
            ],
            [
                'employee_number' => 'PHARM-3001',
                'name' => 'Aulia Pratama',
                'type' => StaffType::NURSE->value,
                'level' => StaffLevel::MIDDLE->value,
                'specialization' => 'Apoteker Klinik',
                'license_number' => 'STR-2021-5001',
                'license_issued_at' => Carbon::now()->subYears(4),
                'license_expires_at' => Carbon::now()->addYears(3),
                'departments' => ['outpatient'],
                'is_on_call' => false,
                'phone' => '081234560201',
                'email' => 'aulia.pratama@rsxyz.test',
                'address' => 'Jl. Melati 7, Kota XYZ',
                'is_active' => true,
            ],
        ];

        return collect($records)->mapWithKeys(function (array $record) {
            $staff = Staff::updateOrCreate(
                ['employee_number' => $record['employee_number']],
                $record
            );
            return [$staff->employee_number => $staff];
        });
    }

    private function seedRooms(): Collection
    {
        $records = [
            'icu' => [
                'room_number' => 'ICU-01',
                'room_name' => 'ICU Regional',
                'room_type' => RoomType::ICU->value,
                'isolation_type' => IsolationType::NONE->value,
                'has_negative_pressure' => true,
                'has_positive_pressure' => false,
                'total_beds' => 0,
                'available_beds' => 0,
                'daily_rate' => 1_500_000,
                'status' => 'active',
                'notes' => 'ICU utama dengan monitoring IoT',
            ],
            'isolation' => [
                'room_number' => 'ISO-01',
                'room_name' => 'Ruang Isolasi Airborne',
                'room_type' => RoomType::ISOLATION->value,
                'isolation_type' => IsolationType::AIRBORNE->value,
                'has_negative_pressure' => true,
                'has_positive_pressure' => true,
                'total_beds' => 0,
                'available_beds' => 0,
                'daily_rate' => 1_750_000,
                'status' => 'active',
                'notes' => 'Ruang tekanan negatif untuk kasus infeksi berat',
            ],
            'surgery_emergency' => [
                'room_number' => 'UGD-EMG-1',
                'room_name' => 'Bed UGD Emergency',
                'room_type' => RoomType::SURGERY_EMERGENCY->value,
                'isolation_type' => IsolationType::NONE->value,
                'has_negative_pressure' => false,
                'has_positive_pressure' => true,
                'total_beds' => 0,
                'available_beds' => 0,
                'daily_rate' => 1_250_000,
                'status' => 'active',
                'notes' => 'Zona cepat untuk pasien UGD dan rujukan SISRUTE',
            ],
            'ward' => [
                'room_number' => 'WARD-12',
                'room_name' => 'Kelas 2 Rawat Inap',
                'room_type' => RoomType::WARD->value,
                'isolation_type' => IsolationType::NONE->value,
                'has_negative_pressure' => false,
                'has_positive_pressure' => false,
                'total_beds' => 0,
                'available_beds' => 0,
                'daily_rate' => 850_000,
                'status' => 'active',
                'notes' => 'Kelas 2 dengan ventilasi laminar dan monitoring dasar',
            ],
            'outpatient' => [
                'room_number' => 'OPD-01',
                'room_name' => 'Rawat Jalan Premium',
                'room_type' => RoomType::OUTPATIENT->value,
                'isolation_type' => IsolationType::NONE->value,
                'has_negative_pressure' => false,
                'has_positive_pressure' => false,
                'total_beds' => 0,
                'available_beds' => 0,
                'daily_rate' => 600_000,
                'status' => 'active',
                'notes' => 'Bed observasi untuk pasien telemedis atau program pemerintah',
            ],
        ];

        return collect($records)->mapWithKeys(function (array $record) {
            $room = Room::updateOrCreate(
                ['room_number' => $record['room_number']],
                $record
            );
            return [$record['room_type'] => $room];
        });
    }

    private function seedBeds(Collection $rooms): void
    {
        $bedPlans = [
            'icu' => ['ICU-1', 'ICU-2', 'ICU-3'],
            'isolation' => ['ISO-1', 'ISO-2', 'ISO-3'],
            'surgery_emergency' => ['UGD-1', 'UGD-2', 'UGD-3'],
            'ward' => ['WARD-1', 'WARD-2', 'WARD-3'],
            'outpatient' => ['OPD-1', 'OPD-2'],
        ];

        foreach ($rooms as $room) {
            if (!$room) {
                continue;
            }

            $roomType = $this->getRoomTypeValue($room);
            foreach ($bedPlans[$roomType] ?? ['BED-1'] as $bedNumber) {
                Bed::updateOrCreate(
                    ['room_id' => $room->id, 'bed_number' => $bedNumber],
                    [
                        'status' => 'available',
                    ]
                );
            }
            $this->syncRoomBedCounts($room);
        }
    }

    private function refreshRooms(Collection $rooms): Collection
    {
        return $rooms->mapWithKeys(function (Room $room) {
            $fresh = $room->refresh();
            return [$this->getRoomTypeValue($fresh) => $fresh];
        });
    }

    private function getRoomTypeValue(Room $room): string
    {
        return $room->room_type instanceof RoomType ? $room->room_type->value : (string) $room->room_type;
    }

    private function syncRoomBedCounts(Room $room): void
    {
        $room->total_beds = $room->beds()->count();
        $room->available_beds = $room->beds()->where('status', 'available')->count();
        $room->saveQuietly();
    }

    private function seedLabs(): Collection
    {
        $records = [
            'LABINT01' => [
                'lab_code' => 'LABINT01',
                'lab_name' => 'Laboratorium Klinik Internal Utama',
                'lab_type' => LabType::INTERNAL->value,
                'address' => 'Jl. Medika 3, Kota XYZ',
                'phone' => '021-55667788',
                'email' => 'klinik.internal@rsxyz.test',
                'is_active' => true,
                'notes' => 'Hematologi, Kimia Klinik, dan Mikrobiologi',
            ],
            'LABINT02' => [
                'lab_code' => 'LABINT02',
                'lab_name' => 'Laboratorium Patologi Anatomi',
                'lab_type' => LabType::INTERNAL->value,
                'address' => 'Jl. Medika 3, Kota XYZ',
                'phone' => '021-55667799',
                'email' => 'patologi@rsxyz.test',
                'is_active' => true,
                'notes' => 'Patologi dan patologi molekuler internal',
            ],
            'LABEXT01' => [
                'lab_code' => 'LABEXT01',
                'lab_name' => 'Laboratorium Rujukan Kemenkes',
                'lab_type' => LabType::EXTERNAL->value,
                'address' => 'Jl. Kemenkes 1, Jakarta',
                'phone' => '021-88990011',
                'email' => 'lab.ext@kemenkes.go.id',
                'api_endpoint' => 'https://api.kemenkes.test/labs',
                'api_key' => 'LABEXT-API-KEY-123',
                'api_config' => ['protocol' => 'https', 'version' => 'v1', 'timeout' => 30],
                'is_active' => true,
                'notes' => 'Pengujian PCR eksternal untuk bridging nasional',
            ],
        ];

        return collect($records)->mapWithKeys(function (array $record) {
            $lab = Lab::updateOrCreate(
                ['lab_code' => $record['lab_code']],
                $record
            );
            return [$lab->lab_code => $lab];
        });
    }

    private function seedLabTests(): Collection
    {
        $records = [
            'CBC' => [
                'test_code' => 'CBC',
                'test_name' => 'Complete Blood Count',
                'description' => 'Hitung lengkap eritrosit, leukosit, trombosit',
                'category' => 'Hematologi',
                'specimen_type' => 'Darah EDTA',
                'normal_range' => '4.5-11.0 g/dL',
                'unit' => 'g/dL',
                'price' => 125_000,
                'processing_time_hours' => 2,
                'requires_fasting' => false,
                'preparation_instructions' => 'Tidak perlu puasa',
                'is_active' => true,
            ],
            'CRP' => [
                'test_code' => 'CRP',
                'test_name' => 'C-Reactive Protein',
                'description' => 'Penanda inflamasi akut',
                'category' => 'Kimia Klinik',
                'specimen_type' => 'Serum',
                'normal_range' => '<5 mg/L',
                'unit' => 'mg/L',
                'price' => 150_000,
                'processing_time_hours' => 4,
                'requires_fasting' => true,
                'preparation_instructions' => 'Puasa minimal 8 jam',
                'is_active' => true,
            ],
            'PCR' => [
                'test_code' => 'PCR',
                'test_name' => 'RT-PCR SARS-CoV-2',
                'description' => 'Deteksi RNA virus COVID-19',
                'category' => 'Mikrobiologi',
                'specimen_type' => 'Swab Nasofaring',
                'normal_range' => 'Negatif',
                'unit' => '-',
                'price' => 500_000,
                'processing_time_hours' => 24,
                'requires_fasting' => false,
                'preparation_instructions' => 'Tidak makan/minum 2 jam sebelum swab',
                'is_active' => true,
            ],
        ];

        return collect($records)->mapWithKeys(function (array $record) {
            $test = LabTest::updateOrCreate(
                ['test_code' => $record['test_code']],
                $record
            );
            return [$test->test_code => $test];
        });
    }

    private function seedDrugs(): Collection
    {
        $records = [
            'PARA' => [
                'drug_code' => 'PARA-500',
                'name' => 'Paracetamol',
                'generic_name' => 'Paracetamol',
                'description' => 'Anti nyeri dan antipiretik',
                'manufacturer' => 'PT. Sehat Selalu',
                'form' => 'Tablet',
                'strength' => '500 mg',
                'unit' => 'tablet',
                'price' => 3000,
                'status' => DrugStatus::AVAILABLE->value,
                'requires_prescription' => true,
                'is_controlled' => false,
                'is_compounding' => false,
                'contraindications' => 'Kelainan hati berat',
                'side_effects' => 'Gangguan hati jika konsumsi >4 g/hari',
                'storage_conditions' => 'Suhu ruang',
                'expiry_date' => Carbon::now()->addMonths(12),
                'is_active' => true,
            ],
            'CEFT' => [
                'drug_code' => 'CEFT-1G',
                'name' => 'Ceftriaxone',
                'generic_name' => 'Ceftriaxone Sodium',
                'description' => 'Antibiotik sefalosporin generasi tiga',
                'manufacturer' => 'PT. Farma Prima',
                'form' => 'Kapsul',
                'strength' => '1 g',
                'unit' => 'vial',
                'price' => 120_000,
                'status' => DrugStatus::OUT_OF_STOCK->value,
                'requires_prescription' => true,
                'is_controlled' => true,
                'is_compounding' => false,
                'contraindications' => 'Riwayat alergi sefalosporin',
                'side_effects' => 'Reaksi hipersensitif',
                'storage_conditions' => 'Suhu 20-25°C',
                'expiry_date' => Carbon::now()->addMonths(6),
                'is_active' => true,
            ],
            'SALP' => [
                'drug_code' => 'SALP-02',
                'name' => 'Salep Steril',
                'generic_name' => 'Base Salep Steril',
                'description' => 'Base untuk racikan kulit',
                'manufacturer' => 'PT. Medika Herbal',
                'form' => 'Ointment',
                'strength' => '30 gram',
                'unit' => 'tube',
                'price' => 45_000,
                'status' => DrugStatus::AVAILABLE->value,
                'requires_prescription' => true,
                'is_controlled' => false,
                'is_compounding' => true,
                'contraindications' => 'Iritasi kontak ringan',
                'side_effects' => 'Kemerahan lokal',
                'storage_conditions' => 'Suhu kamar',
                'expiry_date' => Carbon::now()->addMonths(18),
                'is_active' => true,
            ],
            'ANTI' => [
                'drug_code' => 'ANTI-125',
                'name' => 'Antihistamine Oral',
                'generic_name' => 'Cetirizine',
                'description' => 'Antihistamin oral untuk alergi',
                'manufacturer' => 'PT. Alergi Nusantara',
                'form' => 'Tablet',
                'strength' => '10 mg',
                'unit' => 'tablet',
                'price' => 7500,
                'status' => DrugStatus::AVAILABLE->value,
                'requires_prescription' => false,
                'is_controlled' => false,
                'is_compounding' => false,
                'contraindications' => 'Hamil trimester pertama konsultasi dokter',
                'side_effects' => 'Mengantuk',
                'storage_conditions' => 'Suhu 15-25°C',
                'expiry_date' => Carbon::now()->addMonths(24),
                'is_active' => true,
            ],
        ];

        $collection = collect($records)->mapWithKeys(function (array $record) {
            $drug = Drug::updateOrCreate(
                ['drug_code' => $record['drug_code']],
                $record
            );
            return [$drug->drug_code => $drug];
        });

        $this->seedDrugStocks($collection);
        $this->seedDrugInteractions($collection);

        return $collection;
    }

    private function seedDrugStocks(Collection $drugs): void
    {
        $quantities = [
            'PARA-500' => 200,
            'CEFT-1G' => 0,
            'SALP-02' => 60,
            'ANTI-125' => 120,
        ];

        foreach ($drugs as $drug) {
            $quantity = $quantities[$drug->drug_code] ?? 20;
            DrugStock::updateOrCreate(
                ['drug_id' => $drug->id, 'batch_number' => "BATCH-{$drug->drug_code}-001"],
                [
                    'expiry_date' => $drug->expiry_date,
                    'quantity' => $quantity,
                    'reserved_quantity' => 0,
                    'minimum_stock' => 10,
                    'maximum_stock' => 500,
                    'purchase_price' => $drug->price * 0.8,
                    'purchase_date' => Carbon::now()->subWeeks(1),
                    'supplier' => 'Distributor Nasional',
                ]
            );
        }
    }

    private function seedDrugInteractions(Collection $drugs): void
    {
        if (!$drugs->has('CEFT-1G') || !$drugs->has('PARA-500')) {
            return;
        }

        DrugInteraction::updateOrCreate(
            ['drug1_id' => $drugs->get('CEFT-1G')->id, 'drug2_id' => $drugs->get('PARA-500')->id],
            [
                'severity' => 'moderate',
                'description' => 'Ceftriaxone dapat meningkatkan risiko reaksi alergi jika pasien sensitif terhadap Paracetamol.',
                'mechanism' => 'Mempengaruhi metabolisme di hati, perlu monitoring fungsi hepatik.',
                'management' => 'Pantau enzim hati, kurangi dosis jika fungsi liver menurun.',
                'references' => 'IDAI 2024, Pedoman Antibiotik RSXYZ',
                'is_active' => true,
            ]
        );
    }

    private function seedPatients(Collection $rooms, Collection $staff, User $creator): Collection
    {
        $doctor1 = $staff->get('DOC-1001');
        $doctor2 = $staff->get('DOC-1002');
        $nurse1 = $staff->get('NUR-2001');
        $nurse2 = $staff->get('NUR-2002');

        $definitions = [
            'umum' => [
                'nik' => '3201234500001001',
                'name' => 'Andi Pratama',
                'gender' => 'L',
                'birth_date' => Carbon::now()->subYears(45),
                'birth_place' => 'Bandung',
                'address' => 'Jl. Mawar No.5, Bandung',
                'phone' => '081234567899',
                'email' => 'andi.pratama@example.com',
                'occupation' => 'Wiraswasta',
                'category' => PatientCategory::UMUM->value,
                'service_type' => ServiceType::URI->value,
                'patient_class' => PatientClass::CLASS_2->value,
                'assigned_doctor_id' => $doctor2?->id,
                'assigned_nurse_id' => $nurse2?->id,
                'insurance_company' => 'Asuransi Sehat Sejahtera',
                'insurance_policy_number' => 'PPPK-889900',
                'insurance_card_number' => 'CARD-5588',
                'family_name' => 'Siti Prameswari',
                'family_relationship' => 'Istri',
                'family_phone' => '081298765432',
                'family_address' => 'Jl. Mawar No.5',
                'family_nik' => '3201234500001002',
                'emergency_contact_name' => 'Siti Prameswari',
                'emergency_contact_relationship' => 'Istri',
                'emergency_contact_phone' => '081298765432',
                'emergency_contact_phone2' => '081298765433',
                'medical_history' => 'Pernah menjalani bypass 2019, sedang kontrol gula.',
                'chronic_diseases' => 'Hipertensi, Diabetes tipe 2',
                'allergies' => 'Penicillin',
                'allergy_details' => 'Reaksi urtikaria dalam 2 jam',
                'notes' => 'Pasien kelas 2 rawat inap reguler.',
                'status' => 'active',
                'room_key' => 'ward',
                'created_by' => $creator->id,
                'updated_by' => $creator->id,
            ],
            'bpjs' => [
                'nik' => '3201234500002001',
                'name' => 'Rita Wulandari',
                'gender' => 'P',
                'birth_date' => Carbon::now()->subYears(34),
                'birth_place' => 'Jakarta',
                'address' => 'Jl. Melati 7, Jakarta',
                'phone' => '081299988877',
                'category' => PatientCategory::BPJS->value,
                'service_type' => ServiceType::URJ->value,
                'patient_class' => PatientClass::CLASS_1->value,
                'bpjs_number' => '000112233445566',
                'bpjs_class' => '1',
                'bpjs_active_until' => Carbon::now()->addMonths(6),
                'family_name' => 'Eka Wulandari',
                'family_relationship' => 'Saudara',
                'family_phone' => '081288877766',
                'family_address' => 'Jl. Melati 7',
                'family_nik' => '3201234500002002',
                'emergency_contact_name' => 'Eka Wulandari',
                'emergency_contact_relationship' => 'Saudara',
                'emergency_contact_phone' => '081288877766',
                'medical_history' => 'Asma kronis, pernah dirawat 2024.',
                'chronic_diseases' => 'Asma',
                'allergies' => 'Debu, bulu binatang',
                'allergy_details' => 'Sesak napas bila terpapar debu',
                'notes' => 'Pasien BPJS kelas 1 perlu observasi rawat jalan darurat.',
                'status' => 'active',
                'assigned_doctor_id' => $doctor1?->id,
                'assigned_nurse_id' => $nurse1?->id,
                'room_key' => 'icu',
                'created_by' => $creator->id,
                'updated_by' => $creator->id,
            ],
            'asuransi' => [
                'nik' => '3201234500003001',
                'name' => 'Bima Yudhistira',
                'gender' => 'L',
                'birth_date' => Carbon::now()->subYears(28),
                'birth_place' => 'Surabaya',
                'address' => 'Jl. Dahlia 9, Surabaya',
                'phone' => '081255566677',
                'category' => PatientCategory::ASURANSI_SWASTA->value,
                'service_type' => ServiceType::URI->value,
                'patient_class' => PatientClass::VIP->value,
                'insurance_company' => 'Asuransi Proteksi Prima',
                'insurance_policy_number' => 'PPPK-558877',
                'insurance_card_number' => 'CARD-55880011',
                'family_name' => 'Nora Lestari',
                'family_relationship' => 'Istri',
                'family_phone' => '081255566688',
                'family_address' => 'Jl. Dahlia 9',
                'family_nik' => '3201234500003002',
                'emergency_contact_name' => 'Nora Lestari',
                'emergency_contact_relationship' => 'Istri',
                'emergency_contact_phone' => '081255566688',
                'medical_history' => 'Radang sendi, awal 2025.',
                'chronic_diseases' => 'Arthritis ringan',
                'allergies' => 'Seafood',
                'allergy_details' => 'Gatal dan bengkak bila makan seafood',
                'notes' => 'Pasien VIP di ruang isolasi karena infeksi airborne.',
                'status' => 'active',
                'assigned_doctor_id' => $doctor1?->id,
                'assigned_nurse_id' => $nurse1?->id,
                'room_key' => 'isolation',
                'created_by' => $creator->id,
                'updated_by' => $creator->id,
            ],
            'program' => [
                'nik' => '3201234500004001',
                'name' => 'Siti Nurhaliza',
                'gender' => 'P',
                'birth_date' => Carbon::now()->subYears(31),
                'birth_place' => 'Yogyakarta',
                'address' => 'Jl. Merpati 3, Yogyakarta',
                'phone' => '081266644433',
                'category' => PatientCategory::PROGRAM_PEMERINTAH->value,
                'service_type' => ServiceType::URJ->value,
                'patient_class' => PatientClass::CLASS_3->value,
                'government_program' => 'jamkesda',
                'government_program_number' => 'JAMP-2025-332',
                'family_name' => 'Rohman',
                'family_relationship' => 'Suami',
                'family_phone' => '081266644434',
                'family_address' => 'Jl. Merpati 3',
                'family_nik' => '3201234500004002',
                'emergency_contact_name' => 'Rohman',
                'emergency_contact_relationship' => 'Suami',
                'emergency_contact_phone' => '081266644434',
                'medical_history' => 'Pernah rawat ginjal akut 2023.',
                'chronic_diseases' => 'Riwayat ginjal ringan',
                'allergies' => 'Obat anti-nyeri tertentu',
                'allergy_details' => 'Gatal bila konsumsi ibuprofen',
                'notes' => 'Program Jamkesda, rawat jalan kelas 3.',
                'status' => 'active',
                'assigned_doctor_id' => $doctor2?->id,
                'assigned_nurse_id' => $nurse2?->id,
                'room_key' => 'outpatient',
                'created_by' => $creator->id,
                'updated_by' => $creator->id,
            ],
            'sisrute' => [
                'nik' => '3201234500005001',
                'name' => 'Bambang Hartono',
                'gender' => 'L',
                'birth_date' => Carbon::now()->subYears(60),
                'birth_place' => 'Semarang',
                'address' => 'Jl. Kenanga 12, Semarang',
                'phone' => '081233344455',
                'category' => PatientCategory::SISRUTE->value,
                'service_type' => ServiceType::UGD->value,
                'patient_class' => PatientClass::VIP->value,
                'referral_number' => 'SISRUTE-20251125-0099',
                'referring_hospital' => 'RSUD Kabupaten Sehat',
                'referral_reason' => 'Trauma kepala dan tekanan darah tinggi',
                'referral_date' => Carbon::now()->subHours(2),
                'family_name' => 'Belum hadir',
                'family_relationship' => 'Tidak hadir',
                'family_phone' => '000000000000',
                'family_address' => 'Tidak tersedia',
                'family_nik' => '0000000000000000',
                'emergency_contact_name' => 'Tim UGD',
                'emergency_contact_relationship' => 'Perawat',
                'emergency_contact_phone' => '081200011122',
                'medical_history' => 'Hipertensi kronis, riwayat stroke ringan',
                'chronic_diseases' => 'Hipertensi',
                'allergies' => 'Tidak diketahui',
                'allergy_details' => 'Perlu evaluasi lanjutan',
                'notes' => 'Pasien kritis rujukan digital tanpa keluarga.',
                'status' => 'active',
                'assigned_doctor_id' => $doctor1?->id,
                'assigned_nurse_id' => $nurse2?->id,
                'room_key' => 'surgery_emergency',
                'created_by' => $creator->id,
                'updated_by' => $creator->id,
            ],
            'telemed' => [
                'nik' => '3201234500006001',
                'name' => 'Fiona Hapsari',
                'gender' => 'P',
                'birth_date' => Carbon::now()->subYears(37),
                'birth_place' => 'Bandung',
                'address' => 'Jl. Teratai 14, Bandung',
                'phone' => '081299900011',
                'category' => PatientCategory::TELEMEDIS->value,
                'service_type' => ServiceType::UGD->value,
                'patient_class' => PatientClass::VIP->value,
                'is_telemedicine' => true,
                'telemedicine_platform' => 'Video Konsultasi RS XYZ',
                'telemedicine_notes' => 'Rujukan digital dari telemed kardiologi',
                'telemedicine_referral_received_at' => Carbon::now()->subHours(3),
                'telemedicine_expected_arrival' => Carbon::now()->subHours(3)->addHours(2),
                'telemedicine_actual_arrival' => Carbon::now()->subHours(1),
                'telemedicine_arrival_status' => 'on_time',
                'telemedicine_arrival_notes' => 'Datang tepat waktu ke UGD',
                'family_name' => 'Rina Hapsari',
                'family_relationship' => 'Adik',
                'family_phone' => '081299900022',
                'family_address' => 'Jl. Teratai 14',
                'family_nik' => '3201234500006002',
                'emergency_contact_name' => 'Rina Hapsari',
                'emergency_contact_relationship' => 'Adik',
                'emergency_contact_phone' => '081299900022',
                'medical_history' => 'Riwayat migrain dan hipertensi ringan',
                'chronic_diseases' => 'Hipertensi ringan',
                'allergies' => 'Latex',
                'allergy_details' => 'Gatal parah jika kontak latex',
                'notes' => 'Telemedis datang sebelum 2 jam sesuai ketentuan.',
                'status' => 'active',
                'assigned_doctor_id' => $doctor1?->id,
                'assigned_nurse_id' => $nurse1?->id,
                'room_key' => 'surgery_emergency',
                'created_by' => $creator->id,
                'updated_by' => $creator->id,
            ],
        ];

        return collect($definitions)->mapWithKeys(function (array $definition, string $key) use ($rooms) {
            $roomKey = $definition['room_key'] ?? null;
            unset($definition['room_key']);
            $data = $this->preparePatientData($definition);

            $patient = Patient::updateOrCreate(
                ['nik' => $definition['nik']],
                $data
            );

            $room = $roomKey ? $rooms->get($roomKey) : null;
            $this->assignPatientToRoom($patient, $room);
            return [$key => $patient];
        });
    }

    private function assignPatientToRoom(Patient $patient, ?Room $room): void
    {
        if (!$room || !$room->hasAvailableBed()) {
            return;
        }

        $bed = $room->getAvailableBed();
        if (!$bed) {
            return;
        }

        $bed->assignPatient($patient->id);
        $patient->current_room_id = $room->id;
        $patient->current_bed_id = $bed->id;
        $patient->admitted_at = Carbon::now();
        $patient->saveQuietly();
    }

    private function preparePatientData(array $data): array
    {
        if (empty($data['medical_record_number'])) {
            $data['medical_record_number'] = Patient::generateMedicalRecordNumber();
        }

        if (empty($data['national_mrn'])) {
            $data['national_mrn'] = Patient::generateNationalMRN();
        }

        return $data;
    }

    private function seedTriageRecords(Collection $patients, User $operator): void
    {
        $records = [
            'umum' => [
                'esi_level' => 3,
                'priority' => 'urgent',
                'gcs_eye' => 4,
                'gcs_verbal' => 5,
                'gcs_motor' => 6,
                'gcs_total' => 15,
                'systolic_bp' => 140,
                'diastolic_bp' => 90,
                'heart_rate' => 88,
                'respiratory_rate' => 20,
                'oxygen_saturation' => 96,
                'temperature' => 36.8,
                'vital_sign_score' => 68,
                'has_critical_allergy' => true,
                'critical_allergy_details' => 'Penicillin',
                'consent_emergency_protocol' => false,
                'chief_complaint' => 'Nyeri dada ringan',
                'triage_notes' => 'Monitoring gula dan tekanan untuk pasien kelas 2.',
                'status' => 'active',
            ],
            'bpjs' => [
                'esi_level' => 3,
                'priority' => 'less_urgent',
                'gcs_eye' => 4,
                'gcs_verbal' => 5,
                'gcs_motor' => 5,
                'gcs_total' => 14,
                'systolic_bp' => 130,
                'diastolic_bp' => 85,
                'heart_rate' => 82,
                'respiratory_rate' => 18,
                'oxygen_saturation' => 97,
                'temperature' => 37.2,
                'vital_sign_score' => 60,
                'has_critical_allergy' => true,
                'critical_allergy_details' => 'Reaksi debu ekstrim',
                'consent_emergency_protocol' => false,
                'chief_complaint' => 'Sesak saat terpapar debu',
                'triage_notes' => 'Asma kronis, butuh inhaler dan monitoring.',
                'status' => 'active',
            ],
            'sisrute' => [
                'esi_level' => 2,
                'priority' => 'emergent',
                'gcs_eye' => 3,
                'gcs_verbal' => 3,
                'gcs_motor' => 4,
                'gcs_total' => 10,
                'systolic_bp' => 170,
                'diastolic_bp' => 100,
                'heart_rate' => 110,
                'respiratory_rate' => 28,
                'oxygen_saturation' => 88,
                'temperature' => 37.8,
                'vital_sign_score' => 45,
                'has_critical_allergy' => false,
                'consent_emergency_protocol' => true,
                'consent_reason' => 'Keluarga belum tiba, pasien kritis tanpa pendamping.',
                'consent_issued_at' => Carbon::now()->subHours(2),
                'chief_complaint' => 'Trauma kepala dan nyeri hebat',
                'triage_notes' => 'Pasien rujukan SISRUTE ditandai protokol emergency.',
                'status' => 'active',
            ],
            'telemed' => [
                'esi_level' => 2,
                'priority' => 'emergent',
                'gcs_eye' => 4,
                'gcs_verbal' => 5,
                'gcs_motor' => 5,
                'gcs_total' => 14,
                'systolic_bp' => 145,
                'diastolic_bp' => 95,
                'heart_rate' => 105,
                'respiratory_rate' => 24,
                'oxygen_saturation' => 91,
                'temperature' => 38.2,
                'vital_sign_score' => 58,
                'has_critical_allergy' => true,
                'critical_allergy_details' => 'Latex',
                'consent_emergency_protocol' => false,
                'chief_complaint' => 'Demam tinggi dan sesak',
                'triage_notes' => 'Pasien telemedis masuk UGD, butuh observasi vital sign IoT.',
                'status' => 'active',
            ],
        ];

        foreach ($records as $key => $data) {
            $patient = $patients->get($key);
            if (!$patient) {
                continue;
            }

            TriageRecord::updateOrCreate(
                ['patient_id' => $patient->id],
                [
                    'patient_id' => $patient->id,
                    'triage_by' => $operator->id,
                    'triage_time' => Carbon::now()->subHours(2),
                ] + $data
            );
        }
    }

    private function seedShiftSchedules(Collection $staff): void
    {
        $records = [
            [
                'staff_key' => 'DOC-1001',
                'shift_type' => 'morning',
                'department' => 'icu',
                'start_time' => '07:00',
                'end_time' => '15:00',
                'is_rotated' => false,
                'notes' => 'Jadwal tetap ICU',
            ],
            [
                'staff_key' => 'DOC-1002',
                'shift_type' => 'afternoon',
                'department' => 'ward',
                'start_time' => '15:00',
                'end_time' => '23:00',
                'is_rotated' => false,
                'notes' => 'Pengawasan rawat inap kelas 2',
            ],
            [
                'staff_key' => 'NUR-2001',
                'shift_type' => 'night',
                'department' => 'isolation',
                'start_time' => '23:00',
                'end_time' => '07:00',
                'is_rotated' => true,
                'notes' => 'Rotasi sebelum shift pagi ICU',
            ],
            [
                'staff_key' => 'PHARM-3001',
                'shift_type' => 'afternoon',
                'department' => 'outpatient',
                'start_time' => '13:00',
                'end_time' => '21:00',
                'is_rotated' => false,
                'notes' => 'Validasi resep dan farmasi telemed',
            ],
        ];

        foreach ($records as $record) {
            $staffMember = $staff->get($record['staff_key']);
            if (!$staffMember) {
                continue;
            }

            ShiftSchedule::updateOrCreate(
                [
                    'staff_id' => $staffMember->id,
                    'shift_date' => Carbon::today()->toDateString(),
                    'shift_type' => $record['shift_type'],
                ],
                [
                    'department' => $record['department'],
                    'start_time' => $record['start_time'],
                    'end_time' => $record['end_time'],
                    'is_rotated' => $record['is_rotated'],
                    'notes' => $record['notes'],
                    'is_active' => true,
                ]
            );
        }
    }

    private function seedLabWorkflow(Collection $patients, Collection $labs, Collection $labTests, Collection $staff): void
    {
        $patientSisrute = $patients->get('sisrute');
        $patientTelemed = $patients->get('telemed');
        $doctor = $staff->get('DOC-1001');
        $nurse = $staff->get('NUR-2001');
        $internalLab = $labs->get('LABINT01');
        $externalLab = $labs->get('LABEXT01');
        $cbc = $labTests->get('CBC');
        $crp = $labTests->get('CRP');
        $pcr = $labTests->get('PCR');

        if ($patientSisrute && $doctor && $internalLab && $cbc && $crp) {
            $order = LabOrder::updateOrCreate(
                ['order_number' => 'LAB-20251126-0001'],
                [
                    'patient_id' => $patientSisrute->id,
                    'doctor_id' => $doctor->id,
                    'lab_id' => $internalLab->id,
                    'order_type' => 'urgent',
                    'status' => LabStatus::VERIFIED->value,
                    'ordered_at' => Carbon::now()->subHours(5),
                    'collected_at' => Carbon::now()->subHours(4),
                    'expected_result_at' => Carbon::now()->addHours(1),
                    'completed_at' => Carbon::now()->subHours(1),
                    'clinical_notes' => 'Kebutuhan RBC dan CRP untuk pasien trauma kepala.',
                    'ordered_by' => $doctor->id,
                ]
            );

            foreach ([$cbc, $crp] as $test) {
                $sample = LabSample::updateOrCreate(
                    ['lab_order_id' => $order->id, 'lab_test_id' => $test->id],
                    [
                        'sample_barcode' => LabSample::generateBarcode(),
                        'tube_type' => $test->test_code === 'CBC' ? 'EDTA' : 'Serum',
                        'status' => LabStatus::COMPLETED->value,
                        'collected_at' => Carbon::now()->subHours(4),
                        'sent_at' => Carbon::now()->subHours(3),
                        'received_at' => Carbon::now()->subHours(3)->addMinutes(30),
                        'processed_at' => Carbon::now()->subHours(2),
                        'collection_notes' => 'Pengambilan dilakukan di UGD oleh perawat ICU.',
                        'collected_by' => $nurse?->id,
                    ]
                );

                LabResult::updateOrCreate(
                    ['lab_order_id' => $order->id, 'lab_test_id' => $test->id],
                    [
                        'lab_sample_id' => $sample->id,
                        'result_value' => $test->test_code === 'CBC' ? '13.5' : '8.2',
                        'result_unit' => $test->test_code === 'CBC' ? 'g/dL' : 'mg/L',
                        'result_text' => $test->test_code === 'CBC' ? 'Normal' : 'Sedikit meningkat',
                        'result_status' => $test->test_code === 'CBC' ? 'normal' : 'abnormal',
                        'reference_range' => $test->normal_range,
                        'interpretation' => 'Perlu pantau kembali setelah terapi antibiotik',
                        'result_date' => Carbon::now()->subHours(1),
                        'verified_at' => Carbon::now()->subMinutes(45),
                        'verified_by' => $doctor->id,
                        'is_verified' => true,
                        'notes' => 'Hasil dicatat otomatis di HIS dashboard.',
                        'raw_data' => [
                            'cbc' => '13.5 g/dL',
                            'crp' => '8.2 mg/L',
                            'source' => 'internal-lab',
                        ],
                    ]
                );
            }
        }

        if ($patientTelemed && $doctor && $externalLab && $pcr) {
            $order = LabOrder::updateOrCreate(
                ['order_number' => 'LAB-20251126-0002'],
                [
                    'patient_id' => $patientTelemed->id,
                    'doctor_id' => $doctor->id,
                    'lab_id' => $externalLab->id,
                    'order_type' => 'routine',
                    'status' => LabStatus::COMPLETED->value,
                    'ordered_at' => Carbon::now()->subHours(4),
                    'collected_at' => Carbon::now()->subHours(3),
                    'expected_result_at' => Carbon::now()->addHours(2),
                    'completed_at' => Carbon::now()->subMinutes(45),
                    'clinical_notes' => 'Penilaian PCR untuk pasien telemedis IGD.',
                    'ordered_by' => $doctor->id,
                ]
            );

            $sample = LabSample::updateOrCreate(
                ['lab_order_id' => $order->id, 'lab_test_id' => $pcr->id],
                [
                    'sample_barcode' => LabSample::generateBarcode(),
                    'tube_type' => 'Swab',
                    'status' => LabStatus::COMPLETED->value,
                    'collected_at' => Carbon::now()->subHours(3),
                    'sent_at' => Carbon::now()->subHours(2),
                    'received_at' => Carbon::now()->subHours(2)->addMinutes(20),
                    'processed_at' => Carbon::now()->subHours(1),
                    'collection_notes' => 'Swab oleh perawat ER sebelum dipindahkan ke lab eksternal.',
                    'collected_by' => $nurse?->id,
                ]
            );

            LabResult::updateOrCreate(
                ['lab_order_id' => $order->id, 'lab_test_id' => $pcr->id],
                [
                    'lab_sample_id' => $sample->id,
                    'result_value' => 'Positif',
                    'result_unit' => '-',
                    'result_text' => 'RNA SARS-CoV-2 terdeteksi',
                    'result_status' => 'critical',
                    'reference_range' => $pcr->normal_range,
                    'interpretation' => 'Pasien telemed membutuhkan isolasi dan monitoring IoT ventilator.',
                    'result_date' => Carbon::now()->subMinutes(50),
                    'verified_at' => Carbon::now()->subMinutes(30),
                    'verified_by' => $doctor->id,
                    'is_verified' => true,
                    'notes' => 'Hasil bridging melalui API eksternal tercatat otomatis.',
                    'raw_data' => [
                        'ct_value' => '28.5',
                        'hash' => strtoupper(uniqid('PCR')),
                        'source' => 'lab-partner',
                    ],
                ]
            );
        }
    }

    private function seedPrescriptions(Collection $patients, Collection $drugs, Collection $staff): void
    {
        $patient = $patients->get('sisrute');
        $doctor = $staff->get('DOC-1001');
        $pharmacist = $staff->get('PHARM-3001');

        if (!$patient || !$doctor || !$pharmacist) {
            return;
        }

        $prescription = Prescription::updateOrCreate(
            ['prescription_number' => 'RX20251126-0001'],
            [
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'pharmacist_id' => $pharmacist->id,
                'prescription_date' => Carbon::today(),
                'status' => PrescriptionStatus::VALIDATED->value,
                'diagnosis' => 'Trauma kepala dengan risiko infeksi',
                'notes' => 'Butuh antibiotik dan analgesik.',
                'pharmacy_notes' => 'Pantau interaksi antibiotik-paracetamol.',
                'allergy_checked' => true,
                'interaction_checked' => true,
                'has_interactions' => true,
                'has_allergy_risk' => true,
                'validated_at' => Carbon::now()->subHours(2),
                'dispensed_at' => Carbon::now()->subHour(),
            ]
        );

        $items = [
            [
                'drug_key' => 'PARA-500',
                'quantity' => 10,
                'unit' => 'tablet',
                'dosage' => '1x3',
                'instructions' => 'Setiap 8 jam setelah makan',
                'dispensed_quantity' => 10,
                'is_compounding' => false,
                'stock_status' => 'available',
                'external_purchase' => false,
            ],
            [
                'drug_key' => 'CEFT-1G',
                'quantity' => 3,
                'unit' => 'vial',
                'dosage' => '1 vial/hari',
                'instructions' => 'Infus 30 menit',
                'dispensed_quantity' => 0,
                'is_compounding' => false,
                'stock_status' => 'out_of_stock',
                'external_purchase' => true,
                'notes' => 'Klaim pembelian luar diperlukan.',
            ],
            [
                'drug_key' => 'SALP-02',
                'quantity' => 1,
                'unit' => 'tube',
                'dosage' => 'Oles tipis 2x sehari',
                'instructions' => 'Racikan antiseptik kulit kepala',
                'dispensed_quantity' => 1,
                'is_compounding' => true,
                'stock_status' => 'available',
                'external_purchase' => false,
                'notes' => 'Racikan diolah di farmasi internal.',
            ],
        ];

        $salpItem = null;

        foreach ($items as $item) {
            $drug = $drugs->get($item['drug_key']);
            if (!$drug) {
                continue;
            }

            $entry = [
                'quantity' => $item['quantity'],
                'unit' => $item['unit'],
                'dosage' => $item['dosage'],
                'instructions' => $item['instructions'],
                'dispensed_quantity' => $item['dispensed_quantity'],
                'is_compounding' => $item['is_compounding'],
                'stock_status' => $item['stock_status'],
                'external_purchase' => $item['external_purchase'],
                'notes' => $item['notes'] ?? null,
            ];

            $prescriptionItem = PrescriptionItem::updateOrCreate(
                [
                    'prescription_id' => $prescription->id,
                    'drug_id' => $drug->id,
                ],
                $entry
            );

            if ($item['drug_key'] === 'SALP-02') {
                $salpItem = $prescriptionItem;
            }
        }

        if ($salpItem) {
            $compounding = Compounding::updateOrCreate(
                ['compounding_number' => 'COMP-20251126-01'],
                [
                    'prescription_item_id' => $salpItem->id,
                    'patient_id' => $patient->id,
                    'form' => 'Salep',
                    'quantity' => '1 tube',
                    'instructions' => 'Oleskan tipis 2x sehari setelah membersihkan area.',
                    'status' => 'ready',
                    'prepared_by' => $staff->get('NUR-2001')->id ?? null,
                    'prepared_at' => Carbon::now()->subHours(3),
                    'ready_at' => Carbon::now()->subHours(2),
                    'dispensed_at' => Carbon::now()->subHour(),
                    'notes' => 'Racikan antiseptik untuk daerah luka.',
                ]
            );

            $salpItem->update(['compounding_id' => $compounding->id]);

            if ($drugs->has('ANTI-125')) {
                CompoundingIngredient::updateOrCreate(
                    [
                        'compounding_id' => $compounding->id,
                        'drug_id' => $drugs->get('ANTI-125')->id,
                    ],
                    [
                        'batch_number' => 'CMP-ANTI-001',
                        'quantity' => 5,
                        'unit' => 'ml',
                        'notes' => 'Cetirizine ditambahkan untuk kontrol alergi sistemik.',
                    ]
                );
            }
        }
    }

    private function seedMedicalAssets(Collection $patients, Collection $staff): void
    {
        $patient = $patients->get('sisrute');
        $nurse = $staff->get('NUR-2001');
        if (!$patient) {
            return;
        }

        $materials = $this->seedMedicalMaterials();

        $ventilator = MedicalEquipment::updateOrCreate(
            ['equipment_code' => 'VENT-1001'],
            [
                'barcode' => 'EQP-VENT-1001',
                'name' => 'Ventilator Seri V-500',
                'equipment_type' => 'ventilator',
                'brand' => 'MediAir',
                'model' => 'V-500',
                'serial_number' => 'SN-V500-2025',
                'is_iot_enabled' => true,
                'iot_device_id' => 'IOT-VENT-1001',
                'status' => 'available',
                'notes' => 'Ventilator ICU terintegrasi IoT untuk monitoring saturasi.',
            ]
        );

        $infusPump = MedicalEquipment::updateOrCreate(
            ['equipment_code' => 'INF-2001'],
            [
                'barcode' => 'EQP-INF-2001',
                'name' => 'Infus Pump Dual Channel',
                'equipment_type' => 'infusion_pump',
                'brand' => 'MediPump',
                'model' => 'IP-2001',
                'serial_number' => 'SN-IP2001-2025',
                'is_iot_enabled' => true,
                'iot_device_id' => 'IOT-INF-2001',
                'status' => 'available',
                'notes' => 'Monitoring infus dan volume cairan otomatis.',
            ]
        );

        foreach ([$ventilator, $infusPump] as $device) {
            $device->attachToPatient($patient->id);
        }

        $ventilator->updateIoTData([
            'heart_rate' => 92,
            'oxygen_saturation' => 94,
            'airway_pressure' => 12,
        ]);

        $infusPump->updateIoTData([
            'flow_rate' => 45,
            'volume_remaining' => 120,
        ]);

        $sterilization = SterilizationRecord::updateOrCreate(
            ['batch_number' => 'ST-20251126-01'],
            [
                'sterilization_method' => 'Autoclave Cycle B',
                'sterilization_date' => Carbon::now()->subHours(6),
                'expiry_date' => Carbon::now()->addDays(2),
                'equipment_items' => [$ventilator->equipment_code, $infusPump->equipment_code],
                'sterilized_by' => $nurse?->id,
                'status' => 'sterilized',
                'returned_to_cssd_at' => Carbon::now()->addHours(3),
                'notes' => 'Batch ventilator dan infus pump siap digunakan kembali.',
            ]
        );

        MedicalProcedure::updateOrCreate(
            ['procedure_code' => 'PROC-20251126-ICU-01'],
            [
                'patient_id' => $patients->get('umum')->id ?? null,
                'doctor_id' => $staff->get('DOC-1001')->id ?? null,
                'procedure_name' => 'Intubasi dan ventilator monitoring',
                'procedure_date' => Carbon::now()->subHours(4),
                'procedure_type' => 'emergency',
                'procedure_notes' => 'Ventilasi invasif dengan monitoring IoT dan sterilisasi',
                'status' => 'completed',
                'doctor_signature' => 'DrArief-DigitalSig',
                'signed_at' => Carbon::now()->subHours(3),
                'materials_used' => [
                    $materials->get('MAT-IV-001')?->material_code ?? 'MAT-IV-001',
                    $materials->get('MAT-SYR-001')?->material_code ?? 'MAT-SYR-001',
                ],
                'equipment_used' => [$ventilator->equipment_code, $infusPump->equipment_code],
                'requires_sterilization' => true,
                'sterilization_record_id' => $sterilization->id,
            ]
        );

        $procedure = MedicalProcedure::where('procedure_code', 'PROC-20251126-ICU-01')->first();
        if ($procedure) {
            $procedure->signature_hash = $procedure->generateSignatureHash();
            $procedure->saveQuietly();
        }
    }

    private function seedMedicalMaterials(): Collection
    {
        $records = [
            'iv_set' => [
                'material_code' => 'MAT-IV-001',
                'barcode' => 'IVSET0001',
                'name' => 'IV Set Single Use',
                'category' => 'Infus',
                'unit' => 'set',
                'stock_quantity' => 120,
                'min_stock' => 20,
                'unit_price' => 25_000,
                'supplier' => 'PT. Medika Supply',
                'expiry_date' => Carbon::now()->addMonths(12),
                'batch_number' => 'MATIV-202511',
                'status' => 'available',
                'notes' => 'Set infus dengan RFID untuk tracking penggunaan.',
            ],
            'syringe' => [
                'material_code' => 'MAT-SYR-001',
                'barcode' => 'SYR0001',
                'name' => 'Syringe 10 ml',
                'category' => 'Suntikan',
                'unit' => 'buah',
                'stock_quantity' => 300,
                'min_stock' => 60,
                'unit_price' => 4_500,
                'supplier' => 'PT. Alat Medis Indonesia',
                'expiry_date' => Carbon::now()->addMonths(24),
                'batch_number' => 'MATSYR-202511',
                'status' => 'available',
                'notes' => 'Syringe steril sekali pakai.',
            ],
        ];

        return collect($records)->mapWithKeys(function (array $record) {
            $material = MedicalMaterial::updateOrCreate(
                ['material_code' => $record['material_code']],
                $record
            );
            return [$record['material_code'] => $material];
        });
    }

    private function seedPayroll(Collection $staff): void
    {
        $entries = [
            [
                'staff_key' => 'DOC-1001',
                'attendance_days' => 22,
                'direct_actions' => 18,
                'assist_actions' => 6,
                'department_shifts' => 5,
                'bpjs_claims' => 2,
                'attendance_amount' => 5_000_000,
                'direct_amount' => 2_500_000,
                'assist_amount' => 800_000,
                'department_bonus' => 1_200_000,
                'bpjs_bonus' => 500_000,
            ],
            [
                'staff_key' => 'DOC-1002',
                'attendance_days' => 20,
                'direct_actions' => 12,
                'assist_actions' => 5,
                'department_shifts' => 4,
                'bpjs_claims' => 1,
                'attendance_amount' => 4_800_000,
                'direct_amount' => 1_800_000,
                'assist_amount' => 600_000,
                'department_bonus' => 900_000,
                'bpjs_bonus' => 250_000,
            ],
            [
                'staff_key' => 'NUR-2001',
                'attendance_days' => 26,
                'direct_actions' => 22,
                'assist_actions' => 8,
                'department_shifts' => 6,
                'bpjs_claims' => 0,
                'attendance_amount' => 4_200_000,
                'direct_amount' => 1_200_000,
                'assist_amount' => 400_000,
                'department_bonus' => 600_000,
                'bpjs_bonus' => 0,
            ],
            [
                'staff_key' => 'PHARM-3001',
                'attendance_days' => 24,
                'direct_actions' => 10,
                'assist_actions' => 4,
                'department_shifts' => 4,
                'bpjs_claims' => 1,
                'attendance_amount' => 3_800_000,
                'direct_amount' => 900_000,
                'assist_amount' => 200_000,
                'department_bonus' => 400_000,
                'bpjs_bonus' => 150_000,
            ],
        ];

        foreach ($entries as $entry) {
            $staffMember = $staff->get($entry['staff_key']);
            if (!$staffMember) {
                continue;
            }

            $total = $entry['attendance_amount'] +
                $entry['direct_amount'] +
                $entry['assist_amount'] +
                $entry['department_bonus'] +
                $entry['bpjs_bonus'];

            PayrollEntry::updateOrCreate(
                ['staff_id' => $staffMember->id, 'period' => '2025-11'],
                [
                    'attendance_days' => $entry['attendance_days'],
                    'direct_actions' => $entry['direct_actions'],
                    'assist_actions' => $entry['assist_actions'],
                    'department_shifts' => $entry['department_shifts'],
                    'bpjs_claims' => $entry['bpjs_claims'],
                    'attendance_amount' => $entry['attendance_amount'],
                    'direct_amount' => $entry['direct_amount'],
                    'assist_amount' => $entry['assist_amount'],
                    'department_bonus' => $entry['department_bonus'],
                    'bpjs_bonus' => $entry['bpjs_bonus'],
                    'total_compensation' => $total,
                    'notes' => 'Payroll otomatis bulan November 2025.',
                ]
            );
        }
    }
}
