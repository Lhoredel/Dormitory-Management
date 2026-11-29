<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Room;
use App\Models\Bed;
use App\Models\Resident;
use App\Models\Allocation;
use App\Models\Reservation;
use App\Models\Payment;
use App\Models\Expense;
use App\Models\Maintenance;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            // =========================
            // USERS
            // =========================

            $users = [
                ['admin@example.com', 'Dormitory Administrator', 'password', 'admin'],
                ['admin@dormitory.com', 'Dormitory Administrator', 'Admin123!', 'admin'],
                ['staff@dormitory.com', 'Dormitory Staff', 'Staff123!', 'staff'],
                ['resident@dormitory.com', 'Dormitory Resident', 'Resident123!', 'resident'],
            ];

            foreach ($users as $user) {
                User::firstOrCreate(
                    ['email' => $user[0]],
                    [
                        'name' => $user[1],
                        'password' => $user[2],
                        'role' => $user[3],
                    ]
                );
            }

            // =========================
            // ROOMS
            // =========================

            $roomData = [
                ['101', 'Building A', 1, 4, 3500],
                ['102', 'Building A', 1, 4, 3500],
                ['103', 'Building A', 1, 4, 3500],
                ['104', 'Building A', 1, 4, 3500],
                ['201', 'Building A', 2, 4, 4000],
                ['202', 'Building A', 2, 4, 4000],
                ['203', 'Building A', 2, 4, 4000],
                ['204', 'Building A', 2, 4, 4000],
                ['301', 'Building B', 3, 2, 5000],
                ['302', 'Building B', 3, 2, 5000],
            ];

            $rooms = [];
            $beds = [];

            foreach ($roomData as $data) {
                $room = Room::firstOrCreate(
                    ['room_number' => $data[0]],
                    [
                        'building' => $data[1],
                        'floor' => $data[2],
                        'capacity' => $data[3],
                        'monthly_rate' => $data[4],
                        'status' => 'available',
                        'description' => 'Sample dormitory room',
                    ]
                );

                $rooms[$data[0]] = $room;

                for ($i = 1; $i <= $room->capacity; $i++) {
                    $bed = Bed::firstOrCreate(
                        [
                            'room_id' => $room->id,
                            'bed_number' => 'B' . $i,
                        ],
                        [
                            'status' => 'available',
                        ]
                    );

                    $beds[] = $bed;
                }
            }

            // =========================
            // RESIDENTS
            // =========================

            $residentData = [
                ['Juan', 'Dela Cruz', 'juan.delacruz@example.com', '09171234501', 'Male'],
                ['Maria', 'Santos', 'maria.santos@example.com', '09171234502', 'Female'],
                ['Pedro', 'Reyes', 'pedro.reyes@example.com', '09171234503', 'Male'],
                ['Ana', 'Garcia', 'ana.garcia@example.com', '09171234504', 'Female'],
                ['Mark', 'Mendoza', 'mark.mendoza@example.com', '09171234505', 'Male'],
                ['Sofia', 'Ramos', 'sofia.ramos@example.com', '09171234506', 'Female'],
                ['Carlo', 'Flores', 'carlo.flores@example.com', '09171234507', 'Male'],
                ['Angela', 'Torres', 'angela.torres@example.com', '09171234508', 'Female'],
                ['Miguel', 'Aquino', 'miguel.aquino@example.com', '09171234509', 'Male'],
                ['Bea', 'Castillo', 'bea.castillo@example.com', '09171234510', 'Female'],
                ['Daniel', 'Villanueva', 'daniel.villanueva@example.com', '09171234511', 'Male'],
                ['Nicole', 'Fernandez', 'nicole.fernandez@example.com', '09171234512', 'Female'],
                ['Gabriel', 'Lopez', 'gabriel.lopez@example.com', '09171234513', 'Male'],
                ['Trisha', 'Martinez', 'trisha.martinez@example.com', '09171234514', 'Female'],
                ['Joshua', 'Perez', 'joshua.perez@example.com', '09171234515', 'Male'],
                ['Camille', 'Bautista', 'camille.bautista@example.com', '09171234516', 'Female'],
                ['Francis', 'Navarro', 'francis.navarro@example.com', '09171234517', 'Male'],
                ['Joy', 'Domingo', 'joy.domingo@example.com', '09171234518', 'Female'],
                ['Kevin', 'Rivera', 'kevin.rivera@example.com', '09171234519', 'Male'],
                ['Patricia', 'Gonzales', 'patricia.gonzales@example.com', '09171234520', 'Female'],
                ['Ryan', 'Salazar', 'ryan.salazar@example.com', '09171234521', 'Male'],
                ['Erica', 'Manalo', 'erica.manalo@example.com', '09171234522', 'Female'],
                ['Nathan', 'Ocampo', 'nathan.ocampo@example.com', '09171234523', 'Male'],
                ['Christine', 'Sy', 'christine.sy@example.com', '09171234524', 'Female'],
                ['Adrian', 'Lim', 'adrian.lim@example.com', '09171234525', 'Male'],
            ];

            $residents = [];

            foreach ($residentData as $index => $data) {
                $resident = Resident::firstOrCreate(
                    ['email' => $data[2]],
                    [
                        'first_name' => $data[0],
                        'last_name' => $data[1],
                        'phone' => $data[3],
                        'gender' => $data[4],
                        'date_of_birth' => '2000-01-01',
                        'emergency_contact_name' => 'Emergency Contact ' . ($index + 1),
                        'emergency_contact_phone' => '099812345' . str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT),
                        'address' => 'Philippines',
                        'status' => 'active',
                    ]
                );

                $residents[] = $resident;
            }

            // =========================
            // ALLOCATIONS
            // =========================

            // 15 active resident allocations

            for ($i = 0; $i < 15; $i++) {
                $resident = $residents[$i];
                $bed = $beds[$i];

                Allocation::firstOrCreate(
                    [
                        'resident_id' => $resident->id,
                        'bed_id' => $bed->id,
                        'status' => 'active',
                    ],
                    [
                        'start_date' => now()->subMonths(2)->toDateString(),
                        'end_date' => null,
                        'notes' => 'Sample active dormitory allocation',
                    ]
                );

                $bed->update(['status' => 'occupied']);
            }

            // =========================
            // RESERVATIONS
            // =========================

            for ($i = 15; $i < 20; $i++) {
                $resident = $residents[$i];
                $bed = $beds[$i];

                Reservation::firstOrCreate(
                    [
                        'resident_id' => $resident->id,
                        'bed_id' => $bed->id,
                        'status' => 'pending',
                    ],
                    [
                        'start_date' => now()->addDays(7)->toDateString(),
                        'end_date' => now()->addMonths(6)->toDateString(),
                        'notes' => 'Sample reservation request',
                    ]
                );

                $bed->update(['status' => 'available']);
            }

            // =========================
            // PAYMENTS
            // =========================

            for ($i = 0; $i < 15; $i++) {
                $resident = $residents[$i];

                Payment::firstOrCreate(
                    [
                        'reference' => 'PAY-' . str_pad((string)($i + 1), 4, '0', STR_PAD_LEFT),
                    ],
                    [
                        'resident_id' => $resident->id,
                        'amount' => $i % 2 === 0 ? 3500 : 4000,
                        'payment_date' => now()->subDays($i)->toDateString(),
                        'payment_method' => $i % 3 === 0
                            ? 'cash'
                            : ($i % 3 === 1 ? 'mobile_money' : 'bank_transfer'),
                        'period' => now()->format('F Y'),
                        'status' => $i < 12 ? 'paid' : 'pending',
                        'notes' => 'Sample monthly rent payment',
                    ]
                );
            }

            // =========================
            // EXPENSES
            // =========================

            $expenseData = [
                ['Utilities', 'Electricity bill', 8500, 'Electric Company'],
                ['Utilities', 'Water bill', 2500, 'Water Provider'],
                ['Maintenance', 'Plumbing repair', 1500, 'Local Plumber'],
                ['Supplies', 'Cleaning materials', 1200, 'Supply Store'],
                ['Maintenance', 'Door repair', 1800, 'Repair Contractor'],
                ['Supplies', 'Common area supplies', 1000, 'Local Store'],
                ['Utilities', 'Internet subscription', 2000, 'Internet Provider'],
                ['Maintenance', 'Paint and repairs', 3200, 'Hardware Store'],
            ];

            foreach ($expenseData as $index => $data) {
                Expense::firstOrCreate(
                    [
                        'reference' => 'EXP-' . str_pad((string)($index + 1), 4, '0', STR_PAD_LEFT),
                    ],
                    [
                        'category' => $data[0],
                        'description' => $data[1],
                        'amount' => $data[2],
                        'expense_date' => now()->subDays($index)->toDateString(),
                        'vendor' => $data[3],
                    ]
                );
            }

            // =========================
            // MAINTENANCE
            // =========================

            $maintenanceData = [
                [
                    'room' => '101',
                    'title' => 'Leaking Faucet',
                    'description' => 'Bathroom faucet needs repair.',
                    'priority' => 'high',
                    'status' => 'open',
                    'cost' => null,
                ],
                [
                    'room' => '102',
                    'title' => 'Broken Light',
                    'description' => 'Replace room light bulb.',
                    'priority' => 'medium',
                    'status' => 'in_progress',
                    'cost' => 500,
                ],
                [
                    'room' => '201',
                    'title' => 'Air Conditioning',
                    'description' => 'Air conditioning unit needs inspection.',
                    'priority' => 'medium',
                    'status' => 'open',
                    'cost' => null,
                ],
                [
                    'room' => '301',
                    'title' => 'Window Repair',
                    'description' => 'Repair damaged window.',
                    'priority' => 'low',
                    'status' => 'completed',
                    'cost' => 1200,
                ],
                [
                    'room' => '202',
                    'title' => 'Door Lock',
                    'description' => 'Replace defective door lock.',
                    'priority' => 'urgent',
                    'status' => 'open',
                    'cost' => null,
                ],
                [
                    'room' => '103',
                    'title' => 'Ceiling Inspection',
                    'description' => 'Check ceiling for water damage.',
                    'priority' => 'low',
                    'status' => 'completed',
                    'cost' => 800,
                ],
            ];

            foreach ($maintenanceData as $index => $data) {
                $room = $rooms[$data['room']];

                Maintenance::firstOrCreate(
                    [
                        'room_id' => $room->id,
                        'title' => $data['title'],
                    ],
                    [
                        'description' => $data['description'],
                        'priority' => $data['priority'],
                        'status' => $data['status'],
                        'reported_at' => now()->subDays($index + 1)->toDateString(),
                        'completed_at' => $data['status'] === 'completed'
                            ? now()->toDateString()
                            : null,
                        'cost' => $data['cost'],
                        'assigned_to' => 'Maintenance Staff',
                    ]
                );
            }

            // =========================
            // UPDATE ROOM STATUS
            // =========================

            foreach ($rooms as $room) {
                $occupiedCount = $room->beds()
                    ->where('status', 'occupied')
                    ->count();

                if ($occupiedCount >= $room->capacity) {
                    $room->update(['status' => 'occupied']);
                } elseif ($occupiedCount > 0) {
                    $room->update(['status' => 'occupied']);
                } else {
                    $room->update(['status' => 'available']);
                }
            }

        });

        $this->command->info('Dormitory sample data created successfully!');
    }
}
