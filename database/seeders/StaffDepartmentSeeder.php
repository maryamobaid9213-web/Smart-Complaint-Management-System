<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

/**
 * Assigns a department to existing staff users that do not have one yet.
 * Safe to run multiple times.
 */
class StaffDepartmentSeeder extends Seeder
{
    /**
     * @return void
     */
    public function run()
    {
        if (! Schema::hasColumn('users', 'department')) {
            $this->command?->warn('Skipping StaffDepartmentSeeder: users.department column is missing. Run migrations first.');

            return;
        }

        $labels = array_keys(User::staffDepartmentOptions());

        $staff = User::where('user_type', 'staff')
            ->where(function ($q) {
                $q->whereNull('department')->orWhere('department', '');
            })
            ->orderBy('id')
            ->get();

        foreach ($staff as $index => $user) {
            $user->update([
                'department' => $labels[$index % count($labels)],
            ]);
        }

        $this->command?->info('StaffDepartmentSeeder: updated ' . $staff->count() . ' staff record(s).');
    }
}
