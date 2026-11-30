<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $groups = [
            'view dashboard', 'view users', 'create users', 'edit users', 'delete users', 'manage roles', 'manage permissions',
            'view services', 'view managed services', 'create services', 'edit services', 'delete services', 'view clients', 'create clients', 'edit clients', 'delete clients',
            'view bookings', 'create events', 'view events', 'edit events', 'delete events', 'confirm bookings', 'reject bookings',
            'view schedules', 'create schedules', 'edit schedules', 'delete schedules', 'view crew', 'create crew', 'edit crew', 'delete crew', 'assign crew',
            'view tasks', 'create tasks', 'edit tasks', 'delete tasks', 'update own tasks', 'view payments', 'create payments', 'edit payments', 'verify payments', 'reject payments',
            'view documentations', 'upload documentations', 'delete documentations', 'view own event documentations', 'view reports', 'export reports',
            'view own events', 'view own schedules', 'view own payments', 'create bookings', 'view own bookings', 'edit own profile',
            'view assigned events', 'view assigned schedules', 'view own tasks',
        ];
        foreach ($groups as $name) {
            Permission::findOrCreate($name, 'web');
        }
        foreach (['admin', 'organizer', 'crew', 'client'] as $name) {
            Role::findOrCreate($name, 'web');
        }
        Role::findByName('admin')->syncPermissions(Permission::all());
        Role::findByName('organizer')->syncPermissions(array_diff($groups, [
            'manage roles', 'manage permissions', 'delete users', 'create users', 'edit users',
            'create bookings', 'view own bookings', 'view own events', 'view own schedules', 'view own payments', 'view own event documentations',
        ]));
        Role::findByName('crew')->syncPermissions(['view dashboard', 'view assigned events', 'view assigned schedules', 'view own tasks', 'update own tasks', 'upload documentations', 'edit own profile']);
        Role::findByName('client')->syncPermissions(['view dashboard', 'view services', 'create bookings', 'view own bookings', 'view own events', 'view own schedules', 'view own payments', 'view own event documentations', 'edit own profile']);
    }
}
