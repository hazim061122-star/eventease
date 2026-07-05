<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['username' => 'admin',      'full_name' => 'System Administrator', 'email' => 'admin@eventease.test',   'role' => 'Admin',      'department' => 'IT'],
            ['username' => 'daniel.c',   'full_name' => 'Daniel Chong',         'email' => 'daniel.c@eventease.test','role' => 'GM',         'department' => 'Management'],
            ['username' => 'sarah.lim',  'full_name' => 'Sarah Lim Hui Ying',   'email' => 'sarah.lim@eventease.test','role' => 'Sales',      'department' => 'Sales & Marketing'],
            ['username' => 'aisha.r',    'full_name' => 'Aisha Rahman',         'email' => 'aisha.r@eventease.test', 'role' => 'Accounts',   'department' => 'Finance'],
            ['username' => 'nadia.h',    'full_name' => 'Nadia Hassan',         'email' => 'nadia.h@eventease.test', 'role' => 'Operations', 'department' => 'Operations'],
            ['username' => 'ahmad.f',    'full_name' => 'Ahmad Faizal bin Ali', 'email' => 'ahmad.f@eventease.test', 'role' => 'Operations', 'department' => 'F&B'],
            ['username' => 'aminah.y',   'full_name' => 'Aminah Yusof',         'email' => 'aminah.y@eventease.test','role' => 'Operations', 'department' => 'Housekeeping'],
            ['username' => 'raj.k',      'full_name' => 'Raj Kumar a/l Suresh', 'email' => 'raj.k@eventease.test',   'role' => 'Operations', 'department' => 'Banquet'],
            ['username' => 'lee.cw',     'full_name' => 'Lee Chong Wei',        'email' => 'lee.cw@eventease.test',  'role' => 'Operations', 'department' => 'Engineering'],
        ];

        foreach ($users as $u) {
            User::create([
                ...$u,
                'password' => Hash::make('password123'),
                'is_active' => true,
            ]);
        }
    }
}
