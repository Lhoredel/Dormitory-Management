<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_sign_in(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_user_can_sign_in_and_open_dashboard(): void
    {
        $user = \App\Models\User::factory()->create(['role' => 'admin']);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect('/dashboard');

        $this->get('/dashboard')->assertOk()->assertSee('Dashboard');
    }

    public function test_authenticated_user_can_create_a_room(): void
    {
        $user = \App\Models\User::factory()->create(['role' => 'staff']);

        $this->actingAs($user)->post('/rooms', [
            'room_number' => 'A-101',
            'building' => 'North',
            'floor' => 1,
            'capacity' => 4,
            'monthly_rate' => 250.00,
            'status' => 'available',
        ])->assertRedirect('/rooms');

        $this->assertDatabaseHas('rooms', ['room_number' => 'A-101', 'capacity' => 4]);
    }

    public function test_authenticated_management_pages_render(): void
    {
        $admin = \App\Models\User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        foreach ([
            '/dashboard', '/rooms', '/rooms/create', '/residents', '/residents/create',
            '/beds', '/beds/create', '/reservations', '/reservations/create',
            '/allocations', '/allocations/create', '/payments', '/payments/create',
            '/expenses', '/expenses/create', '/maintenance', '/maintenance/create',
            '/reports', '/users', '/users/create',
        ] as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_staff_cannot_manage_user_accounts(): void
    {
        $staff = \App\Models\User::factory()->create(['role' => 'staff']);

        $this->actingAs($staff)->get('/users')->assertForbidden();
    }

    public function test_resident_is_redirected_to_limited_portal_and_cannot_access_management(): void
    {
        $resident = \App\Models\User::factory()->create(['role' => 'resident']);

        $this->post('/login', [
            'email' => $resident->email,
            'password' => 'password',
        ])->assertRedirect('/resident-portal');

        $this->get('/resident-portal')->assertOk()->assertSee('Your account is ready');
        $this->get('/dashboard')->assertForbidden();
        $this->get('/residents')->assertForbidden();
        $this->get('/payments')->assertForbidden();
    }

    public function test_database_seeder_creates_requested_accounts(): void
    {
        $this->seed();

        foreach ([
            ['admin@dormitory.com', 'Admin123!', 'admin'],
            ['staff@dormitory.com', 'Staff123!', 'staff'],
            ['resident@dormitory.com', 'Resident123!', 'resident'],
        ] as [$email, $password, $role]) {
            $user = \App\Models\User::where('email', $email)->firstOrFail();
            $this->assertSame($role, $user->role);
            $this->assertTrue(\Illuminate\Support\Facades\Hash::check($password, $user->password));
        }
    }

    public function test_active_allocation_marks_bed_occupied_and_rejects_double_booking(): void
    {
        $staff = \App\Models\User::factory()->create(['role' => 'staff']);
        $room = \App\Models\Room::create([
            'room_number' => 'B-204',
            'floor' => 2,
            'capacity' => 2,
            'monthly_rate' => 300,
            'status' => 'available',
        ]);
        $bed = \App\Models\Bed::create(['room_id' => $room->id, 'bed_number' => '1']);
        $resident = \App\Models\Resident::create(['first_name' => 'Sam', 'last_name' => 'Resident', 'status' => 'active']);
        $this->actingAs($staff);

        $payload = [
            'resident_id' => $resident->id,
            'bed_id' => $bed->id,
            'start_date' => now()->toDateString(),
            'status' => 'active',
        ];
        $this->post('/allocations', $payload)->assertRedirect('/allocations');
        $this->assertDatabaseHas('beds', ['id' => $bed->id, 'status' => 'occupied']);

        $this->from('/allocations/create')->post('/allocations', $payload)
            ->assertRedirect('/allocations/create')
            ->assertSessionHasErrors('bed_id');
        $this->assertDatabaseCount('allocations', 1);

        $allocation = \App\Models\Allocation::firstOrFail();
        $this->put('/allocations/'.$allocation->id, array_merge($payload, [
            'end_date' => now()->toDateString(),
            'status' => 'ended',
        ]))->assertRedirect('/allocations');
        $this->assertDatabaseHas('beds', ['id' => $bed->id, 'status' => 'available']);
    }
}
