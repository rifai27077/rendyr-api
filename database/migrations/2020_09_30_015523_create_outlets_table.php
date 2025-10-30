<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Schema;

class CreateOutletsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('outlets', function (Blueprint $table) {
            $dateStart = date('Y-m-d');
            $dateEnd = date('Y-m-d', strtotime($dateStart . ' + 14 days'));
            $table->id();
            $table->integer('company_id');
            $table->integer('province_id');
            $table->integer('city_id');
            $table->integer('struct_id')->nullable();
            $table->string('name');
            $table->string('store_type');
            $table->string('cashier_printer_name')->default('Kasir')->nullable();
            $table->integer('cashier_printer_width')->default(48);
            $table->integer('cashier_printer_type')->default(1);
            $table->string('cashier_printer_address')->nullable();
            $table->string('first_printer_name')->default('Dapur')->nullable();
            $table->integer('first_printer_width')->default(48);
            $table->integer('first_printer_type')->default(1);
            $table->string('first_printer_address')->nullable();
            $table->integer('first_printer_is_disabled')->default(1);
            $table->string('second_printer_name')->default('Bar')->nullable();
            $table->integer('second_printer_width')->default(48);
            $table->integer('second_printer_type')->default(1);
            $table->string('second_printer_address')->nullable();
            $table->integer('second_printer_is_disabled')->default(1);
            $table->integer('auto_print_is_disabled')->default(0);
            $table->string('qr_code_url')->nullable();
            $table->string('code', 5);
            $table->string('phone');
            $table->string('tax_name')->default('PPN 11%');
            $table->decimal('tax_amount')->default(11);
            $table->integer('back_office_enable_tax')->default(0);
            $table->decimal('back_office_tax_amount')->default(0);
            $table->decimal('membership_discount')->default(0);
            $table->integer('enable_tax')->default(0);
            $table->text('address')->default('');
            $table->string('longitude')->default('');
            $table->string('latitude')->default('');
            $table->string('struct_image')->default('kasair/image/struct-logo/logo-placeholder.png');
            $table->string('struct_text')->nullable();
            $table->string('image')->default('kasair/image/outlet/dummy-img.png');
            $table->string('splash_screen')->default('');
            $table->integer('is_open')->default(0);
            $table->string('outlet_pin')->default(Crypt::encrypt('112233'));
            $table->string('marque');
            $table->longText('website_image');
            $table->longText('feature_setting');
            $table->integer('is_suspended')->default(0);
            $table->date('start_date')->default($dateStart);
            $table->date('end_date')->default($dateEnd);
            $table->integer('active_period')->default(0);
            $table->text('description')->default('');
            $table->integer('feature_preset');
            $table->integer('mode_id')->default(1);
            $table->string('interaction_status')->default('[]');
            $table->integer('is_sent_wa_after_register')->default(0);
            $table->string('register_source')->nullable();
            $table->string('product_order_by')->nullable();
            $table->string('product_sort_by')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('companies');
    }
}
