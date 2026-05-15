<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            ['slug' => 'manage-clients', 'name' => 'Manage Clients', 'description' => 'Create, edit, delete and import clients'],
            ['slug' => 'manage-mails', 'name' => 'Manage Mails', 'description' => 'Create, edit and delete email templates'],
            ['slug' => 'manage-smtp', 'name' => 'Manage SMTP', 'description' => 'Add and configure SMTP settings'],
            ['slug' => 'send-campaigns', 'name' => 'Send Campaigns', 'description' => 'Send email campaigns to clients'],
            ['slug' => 'view-reports', 'name' => 'View Reports', 'description' => 'View campaign reports and statistics'],
            ['slug' => 'manage-tickets', 'name' => 'Manage Tickets', 'description' => 'Manage support tickets'],
            ['slug' => 'use-smtp', 'name' => 'Use Custom SMTP', 'description' => 'Select a custom SMTP for sending emails'],
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['slug' => $perm['slug']], $perm);
        }
    }
}
