<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
class RbacSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)
            ->forgetCachedPermissions();
        $createPost = Permission::findOrCreate(
            'createPost',
            'web'
        );
        $updatePost = Permission::findOrCreate(
            'updatePost',
            'web'
        );
        $updateOwnPost = Permission::findOrCreate(
            'updateOwnPost',
            'web'
        );
        $createModel = Permission::findOrCreate(
            'createModel',
            'web'
        );
        $updateModel = Permission::findOrCreate(
            'updateModel',
            'web'
        );
        $updateOwnModel = Permission::findOrCreate(
            'updateOwnModel',
            'web'
        );
        $author = Role::findOrCreate('author', 'web');
        $author->syncPermissions([
            $createPost,
            $updateOwnPost,
            $updateOwnModel
        ]);
        $admin = Role::findOrCreate('admin', 'web');
        $admin->syncPermissions([
            $createPost,
            $updatePost,
            $updateOwnPost,
            $createModel,
            $updateModel,
            $updateOwnModel
        ]);
    }
}
