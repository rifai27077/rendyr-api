<?php

namespace Database\Seeders;

use App\Models\Billing;
use App\Models\MenuType;
use App\Models\MenuXRole;
use App\Models\Order;
use App\Models\OrderDelivery;
use App\Models\OrderDetail;
use App\Models\OrderReservation;
use App\Models\OrderService;
use App\Models\OrderTable;
use App\Models\Payment;
use App\Models\SubscriptionPackage;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        
        Order::truncate();
        OrderTable::truncate();
        OrderDetail::truncate();
        OrderDelivery::truncate();
        OrderService::truncate();
        OrderReservation::truncate();
        Payment::truncate();
        MenuXRole::truncate();
        MenuType::truncate();
        Billing::truncate();
        SubscriptionPackage::truncate();
        

        $this->call(LoginSplashScreenSeeder::class);
        $this->call(CompanySeeder::class);
        $this->call(OutletSeeder::class);
        $this->call(SubscriptionPackageSeeder::class);

        $this->call(VehicleTypeSeeder::class);
        $this->call(VehicleSeeder::class);

        $this->call(TableSeeder::class);
        $this->call(WorkstateTypeSeeder::class);
        $this->call(WorkstateSeeder::class);
        $this->call(PermissionSeeder::class);
        $this->call(RoleSeeder::class);
        $this->call(RoleXPermissionSeeder::class);
        $this->call(UserSeeder::class);
        $this->call(UserXRoleSeeder::class);

        $this->call(CustomerTypeSeeder::class);
        $this->call(CustomerSeeder::class);

        $this->call(ProductCategorySeeder::class);
        $this->call(UomSeeder::class);
        $this->call(ProductMaterialSeeder::class);
        $this->call(ProductXProductMaterialSeeder::class);
        $this->call(ProductSeeder::class);

        $this->call(CouponSeeder::class);

        $this->call(BankSeeder::class);
        $this->call(PaymentMethodSeeder::class);
        // $this->call(PaymentSeeder::class);

        $this->call(SellingTypeSeeder::class);

        $this->call(InventorySeeder::class);

        $this->call(PromoTypeSeeder::class);
        $this->call(PromoSeeder::class);

        $this->call(PoSeeder::class);

        // $this->call(OrderSeeder::class);
        // $this->call(OrderDetailSeeder::class);
        // $this->call(OrderDeliverySeeder::class);
        $this->call(OrderTypeSeeder::class);

        $this->call(ProductImageSeeder::class);

        $this->call(MenuSeeder::class);
        
        $this->call(CashFlowSeeder::class);
        $this->call(MenuTypeSeeder::class);
        $this->call(menuXRoleSeeder::class);
        $this->call(ExpenseCategorySeeder::class);
        $this->call(ExpenseSeeder::class);
       
    }
}
