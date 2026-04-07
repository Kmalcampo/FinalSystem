<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $roles = [
            ['name' => 'Admin', 'slug' => 'admin', 'description' => 'Manage users and full system access'],
            ['name' => 'Lawyer', 'slug' => 'lawyer', 'description' => 'Handles legal cases and billing'],
            ['name' => 'Paralegal', 'slug' => 'paralegal', 'description' => 'Supports case preparation and scheduling'],
            ['name' => 'Client', 'slug' => 'client', 'description' => 'Views own cases and uploads documents'],
            ['name' => 'Judge', 'slug' => 'judge', 'description' => 'Reviews case filings and hearings'],
            ['name' => 'Court Clerk', 'slug' => 'court-clerk', 'description' => 'Maintains court-side schedules and status'],
        ];

        foreach ($roles as $roleData) {
            Role::updateOrCreate(['slug' => $roleData['slug']], $roleData);
        }

        $permissions = [
            'cases.view', 'cases.create', 'cases.update', 'cases.delete',
            'documents.view', 'documents.create', 'documents.update', 'documents.delete',
            'hearings.view', 'hearings.create', 'hearings.update', 'hearings.delete',
            'invoices.view', 'invoices.create', 'invoices.update', 'invoices.delete',
            'case-notes.view', 'case-notes.create', 'case-notes.update', 'case-notes.delete',
            'case-assignments.view', 'case-assignments.create', 'case-assignments.update', 'case-assignments.delete',
            'rbac.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(
                ['slug' => $permission],
                ['name' => ucfirst(str_replace(['.', '-'], ' ', $permission)), 'slug' => $permission]
            );
        }

        $adminRole = Role::where('slug', 'admin')->first();
        $lawyerRole = Role::where('slug', 'lawyer')->first();
        $clientRole = Role::where('slug', 'client')->first();

        $adminRole?->permissions()->sync(Permission::pluck('id')->all());

        $lawyerRole?->permissions()->sync(
            Permission::whereIn('slug', [
                'cases.view', 'cases.create', 'cases.update',
                'documents.view', 'documents.create', 'documents.update',
                'hearings.view', 'hearings.create', 'hearings.update',
                'invoices.view', 'invoices.create', 'invoices.update',
                'case-notes.view', 'case-notes.create', 'case-notes.update',
                'case-assignments.view', 'case-assignments.create', 'case-assignments.update',
            ])->pluck('id')->all()
        );

        $clientRole?->permissions()->sync(
            Permission::whereIn('slug', [
                'cases.view',
                'documents.view', 'documents.create',
                'invoices.view',
                'hearings.view',
                'case-notes.view',
            ])->pluck('id')->all()
        );

        $admin = User::updateOrCreate(
            ['email' => 'admin@lcms.test'],
            ['name' => 'System Admin', 'password' => Hash::make('password'), 'is_active' => true]
        );
        if ($adminRole) {
            $admin->roles()->syncWithoutDetaching([$adminRole->id]);
        }

        $lawyer = User::updateOrCreate(
            ['email' => 'lawyer@lcms.test'],
            ['name' => 'Default Lawyer', 'password' => Hash::make('password'), 'is_active' => true]
        );
        if ($lawyerRole) {
            $lawyer->roles()->syncWithoutDetaching([$lawyerRole->id]);
        }

        $client = User::updateOrCreate(
            ['email' => 'client@lcms.test'],
            ['name' => 'Default Client', 'password' => Hash::make('password'), 'is_active' => true]
        );
        if ($clientRole) {
            $client->roles()->syncWithoutDetaching([$clientRole->id]);
        }
    }
}
