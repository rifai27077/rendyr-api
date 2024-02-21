<?php

namespace Database\Seeders;

use App\Models\InventoryXReset;
use App\Models\OrderDelivery;
use App\Models\OrderDetail;
use App\Models\OrderReservation;
use App\Models\OrderService;
use App\Models\OrderTable;
use App\Models\ProductXBundle;
use App\Models\Quotation;
use App\Models\QuotationDetail;
use App\Models\Region;
use App\Models\Reset;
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

        // truncate not seeded table
        Quotation::truncate();
        QuotationDetail::truncate();
        OrderTable::truncate();
        OrderDelivery::truncate();
        OrderService::truncate();
        OrderDetail::truncate();
        OrderReservation::truncate();
        ProductXBundle::truncate();
        Reset::truncate();
        InventoryXReset::truncate();
        Region::truncate();

        // master configuration
        $this->call(RegionSeeder::class);
        $this->call(StructSeeder::class);
        $this->call(MembershipTypeSeeder::class);
        $this->call(CompanySeeder::class);
        $this->call(OutletSeeder::class);
        $this->call(LoginSplashScreenSeeder::class);
        $this->call(UomSeeder::class);
        $this->call(OutletXUomSeeder::class);
        $this->call(WorkstateTypeSeeder::class);
        $this->call(WorkstateSeeder::class);
        $this->call(SubscriptionPackageSeeder::class);
        $this->call(SellingTypeSeeder::class);
        $this->call(RoleXPermissionSeeder::class);
        $this->call(RoleSeeder::class);
        $this->call(PermissionSeeder::class);
        $this->call(BankSeeder::class);
        $this->call(PaymentMethodSeeder::class);
        $this->call(MenuTypeSeeder::class);
        $this->call(ModeSeeder::class);
        $this->call(MenuGroupSeeder::class);
        $this->call(ModeXMenuGroupSeeder::class);
        $this->call(ModeXOrderTypeSeeder::class);
        $this->call(FeaturePresetSeeder::class);
        $this->call(MenuSeeder::class);
        $this->call(NavbarMenuSeeder::class);
        $this->call(MenuXRoleSeeder::class);
        $this->call(OutletMenuAccessSeeder::class);

        // master data
        $this->call(VehicleTypeSeeder::class);
        $this->call(VehicleSeeder::class);
        $this->call(UserSeeder::class);
        $this->call(EmployeeSeeder::class);
        $this->call(PayrollSeeder::class);
        $this->call(UserXRoleSeeder::class);
        $this->call(TableSeeder::class);
        $this->call(PromoTypeSeeder::class);
        $this->call(PromoSeeder::class);
        $this->call(ProductCategorySeeder::class);
        $this->call(ProductMaterialSeeder::class);
        $this->call(ProductXProductMaterialSeeder::class);
        $this->call(ProductSeeder::class);
        $this->call(ExpenseCategorySeeder::class);
        $this->call(ExpenseCategoryAdvanceSeeder::class);
        $this->call(ExpenseSeeder::class);
        $this->call(CustomerTypeSeeder::class);
        $this->call(CustomerSeeder::class);
        $this->call(CouponSeeder::class);
        $this->call(InventorySeeder::class);
        $this->call(OrderTypeSeeder::class);
        $this->call(SupplierSeeder::class);
        $this->call(PoSeeder::class);
        $this->call(CashFlowSeeder::class);
        $this->call(ProductStatusSeeder::class);
        $this->call(ProductVarianceSeeder::class);
        $this->call(InteractionCategorySeeder::class);
        $this->call(OnlineResellerSeeder::class);
        $this->call(XenditPaymentMethodSeeder::class);
        $this->call(XenditTextSeeder::class);
        $this->call(PickupItemTypeSeeder::class);
        $this->call(BillingSeeder::class);
    }
}
