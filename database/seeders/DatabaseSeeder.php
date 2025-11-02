<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // أولًا: الأدوار والصلاحيات
            RolesTableSeeder::class,
            PermissionsTableSeeder::class,

            // ثانيًا: المستخدمين المرتبطين بالأدوار
            UsersTableSeeder::class,

            // ثالثًا: المخزون والعملاء والموردين
            ProductsTableSeeder::class,
            CustomersTableSeeder::class,
            SuppliersTableSeeder::class,

            // رابعًا: المبيعات والمشتريات وعناصرها
            SalesTableSeeder::class,
            SaleItemsTableSeeder::class,
            PurchasesTableSeeder::class,
            PurchaseItemsTableSeeder::class,

            // خامسًا: المعاملات المالية (Transactions)
            TransactionsTableSeeder::class,
        ]);
    }
}
