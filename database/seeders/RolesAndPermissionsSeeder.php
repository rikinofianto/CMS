<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Core\App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Define permissions grouped by module
        $permissions = [
            // Users & Roles
            'users.view', 'users.create', 'users.edit', 'users.delete',
            'roles.manage',

            // Settings
            'settings.manage',

            // Media
            'media.view', 'media.upload', 'media.delete',

            // Pages
            'pages.view', 'pages.create', 'pages.edit', 'pages.delete', 'pages.publish',

            // Blog
            'blog.view', 'blog.create', 'blog.edit', 'blog.delete', 'blog.publish',

            // Services
            'services.view', 'services.create', 'services.edit', 'services.delete', 'services.publish',

            // Portfolio
            'portfolio.view', 'portfolio.create', 'portfolio.edit', 'portfolio.delete', 'portfolio.publish',

            // Contact / Form Submissions
            'submissions.view', 'submissions.manage', 'submissions.delete',

            // SEO
            'seo.manage',

            // Marketing
            'marketing.popups', 'marketing.banners', 'marketing.leads', 'marketing.landing_pages',

            // Notifications
            'notifications.manage',

            // Activity Log
            'activity_log.view',

            // Backup
            'backup.manage',

            // Maintenance
            'maintenance.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Create roles
        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $admin = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $editor = Role::firstOrCreate(['name' => 'Editor', 'guard_name' => 'web']);
        $author = Role::firstOrCreate(['name' => 'Author', 'guard_name' => 'web']);

        // Super Admin gets all permissions (handled by Gate::before in AuthServiceProvider)
        // But we still sync all for display purposes
        $superAdmin->syncPermissions(Permission::all());

        // Admin: everything except roles.manage and backup
        $admin->syncPermissions(Permission::whereNotIn('name', [
            'roles.manage', 'backup.manage',
        ])->get());

        // Editor: content management
        $editor->syncPermissions([
            'media.view', 'media.upload',
            'pages.view', 'pages.create', 'pages.edit', 'pages.publish',
            'blog.view', 'blog.create', 'blog.edit', 'blog.publish',
            'services.view', 'services.create', 'services.edit', 'services.publish',
            'portfolio.view', 'portfolio.create', 'portfolio.edit', 'portfolio.publish',
            'submissions.view',
            'seo.manage',
        ]);

        // Author: can create but not publish
        $author->syncPermissions([
            'media.view', 'media.upload',
            'blog.view', 'blog.create', 'blog.edit',
            'pages.view',
            'services.view',
            'portfolio.view',
        ]);

        // Create default super admin user
        $user = User::firstOrCreate(
            ['email' => 'admin@vibecms.com'],
            [
                'name' => 'Super Admin',
                'password' => bcrypt('password'),
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );
        $user->assignRole('Super Admin');
    }
}
