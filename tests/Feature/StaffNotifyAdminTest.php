<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Complaint;

class StaffNotifyAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_update_resolved_creates_admin_broadcast_notification()
    {
        // Create an admin who accepts system notifications
        $admin = User::create([
            'name' => 'Site Admin',
            'email' => 'admin@example.test',
            'password' => bcrypt('secret'),
            'user_type' => 'admin',
            'system_notifications' => true,
        ]);

        // Create a staff user
        $staff = User::create([
            'name' => 'Staff User',
            'email' => 'staff@example.test',
            'password' => bcrypt('secret'),
            'user_type' => 'staff',
        ]);

        // Create a complaint assigned to the staff
        $complaint = Complaint::create([
            'student_id' => 'STU-001',
            'title' => 'Leaky faucet',
            'description' => 'The faucet is leaking',
            'category' => 'Facility',
            'status' => 'in_progress',
            'assigned_to' => (string) $staff->id,
        ]);

        // Staff resolves the complaint and requests admin notification
        $response = $this->actingAs($staff)
            ->post(route('staff.complaints.update', ['id' => $complaint->complaint_id]), [
                'status' => 'resolved',
                'notify_admin' => '1',
            ]);

        $response->assertRedirect(route('staff.dashboard'));

        $this->assertDatabaseHas('notifications', [
            'student_id' => null,
            'user_id' => null,
            'is_read' => false,
        ]);

        $note = \DB::table('notifications')
            ->whereNull('student_id')
            ->whereNull('user_id')
            ->first();

        $this->assertNotNull($note);
        $this->assertStringContainsString('status changed to', $note->message);
    }
}
