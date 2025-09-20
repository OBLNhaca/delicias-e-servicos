<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        \App\Models\User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin'),
        ]);

        \App\Models\User::factory()->create([
            'name' => 'Vendedor',
            'email' => 'vendedor@gmail.com',
            'password' => Hash::make('vendedor'),
        ]);

        $adminRole = Role::create(['name' => 'admin']);
        $sellerRole = Role::create(['name' => 'seller']);

        //Permissions about products

        $createProduct  = Permission::create(['name' => 'create product']);
        $editProduct    = Permission::create(['name' => 'edit product']);
        $deleteProduct  = Permission::create(['name' => 'delete product']);
        $readProduct    = Permission::create(['name' => 'read product']);
        $restoreProduct = Permission::create(['name' => 'restore product']);


        //permissions about categories
        $createCategory  = Permission::create(['name' => 'create category']);
        $editCategory    = Permission::create(['name' => 'edit category']);
        $deleteCategory  = Permission::create(['name' => 'delete category']);
        $readCategory    = Permission::create(['name' => 'read category']);
        $restoreCategory = Permission::create(['name' => 'restore category']);

        //Permissions about stocks
        $createStock  = Permission::create(['name' => 'create stock']);
        $editStock    = Permission::create(['name' => 'edit stock']);
        $deleteStock  = Permission::create(['name' => 'delete stock']);
        $readStock    = Permission::create(['name' => 'read stock']);
        $restoreStock = Permission::create(['name' => 'restore stock']);

        //Permissions about expenses
        $createExpense  = Permission::create(['name' => 'create expense']);
        $editExpense    = Permission::create(['name' => 'edit expense']);
        $deleteExpense  = Permission::create(['name' => 'delete expense']);
        $readExpense    = Permission::create(['name' => 'read expense']);
        $restoreExpense = Permission::create(['name' => 'restore expense']);

        //Permissions about sales
        $createSale  = Permission::create(['name' => 'create sale']);
        $historySale = Permission::create(['name' => 'show sale history']); 
        $receiptSale = Permission::create(['name' => 'print sale receipt']);
        $readSale    = Permission::create(['name' => 'read sale']);

        $user = User::find(1);
        $user->assignRole('admin');
        $adminRole->syncPermissions(Permission::all());

        $user = User::find(2);
        $user->assignRole('seller');
        $sellerRole->givePermissionTo([
            $createSale,
            $historySale,
            $receiptSale,
            $readSale
        ]);


    }
}
