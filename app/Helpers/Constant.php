<?php

namespace App\Helpers;

class Constant
{
    // SPECIAL CONDITION OUTLETS
    public static $OUTLET_CEMPAKA99FOOD = 1575;
    public static $OWNER_CEMPAKA99FOOD = 2235;

    // order time filter
    public static $ORDER_TODAY = 1;
    public static $ORDER_YESTERDAY = 2;
    public static $ORDER_THIS_WEEK = 3;
    public static $ORDER_THIS_MONTH = 4;
    public static $ORDER_CUSTOM_CALENDAR = 5;

    // time range
    public static $MONTHLY = 1;
    public static $ANNUAL = 2;

    // group type
    public static $PRODUCT = 1;
    public static $CATEGORY = 2;

    // table invoices status & delivery_status
    public static $INVOICE_UNPAID = 0;
    public static $INVOICE_PAID = 1;
    public static $INVOICE_VOID = 2;
    public static $INVOICE_NOT_SENT = 0;
    public static $INVOICE_SENT = 1;

    // user company referal code discount
    public static $COMPANY_REFERAL_DISCOUNT = 10;
    public static $COMPANY_REFERAL_FEE = 40000;

    public static $COMPANY_REFERAL_LENGTH = 5;

    // payment methods
    public static $PAYMENT_CASH = 1;
    public static $PAYMENT_TRANSFER = 2;
    public static $PAYMENT_EDC = 3;
    public static $PAYMENT_EWALLET = 4;
    public static $PAYMENT_OTHER = 5;

    // order workstate
    public static $ORDER_UNPAID = 1;
    public static $ORDER_PAID = 2;
    public static $ORDER_VOID = 15;

    // stock journal source ref
    public static $REF_STOCK_IN = 0;
    public static $REF_STOCK_OUT = 1;
    public static $REF_CASHIER = 2;

    // role
    public static $ROLE_OWNER = 1;
    public static $ROLE_CASHIER = 2;
    public static $ROLE_STAFF = 3;
    public static $ROLE_VENDOR = 4;
    public static $ROLE_PRODUCTION_STAFF = 5;
    public static $ROLE_ADMIN = 6;

    // menu group
    public static $GROUP_DASHBOARD = '1';
    public static $GROUP_BISNIS = '2';
    public static $GROUP_PRODUK = '3';
    public static $GROUP_RESEP = '4';
    public static $GROUP_PENJUALAN = '5';
    public static $GROUP_MEMBERSHIP = '6';
    public static $GROUP_PRODUKSI = '7';
    public static $GROUP_KEUANGAN = '8';
    public static $GROUP_SELF_SERVICE = '9';
    public static $GROUP_LAPORAN = '10';
    public static $GROUP_OUTLET = '11';
    public static $GROUP_PENGATURAN = '12';
    public static $GROUP_OTHER = '13';

    // menu group (vendor)
    public static $GROUP_MANAGEMENT_CLIENT = '14';
    public static $GROUP_PENGATURAN_VENDOR = '15';

    // sign in
    public static $AUTH_LOGIN = false;
    public static $AUTH_ACTIVATION = true;

    // KASAIR URL
    public static $KASAIR_URL = "https://kasair.id";

    // unused menu_id
    public static $UNUSED_MENU_IDS = [11];

    // pickup order default image
    public static $PICKUP_DEFAULT_FILEPATH = "kasair/image/pickup-list/default-image.svg";

    // default uom
    public static $UOM_ID = 4;
    public static $UOM_NAME = "Pcs";

    // uom square meter
    public static $UOM_SQUARE_METER_ID = 28;
    public static $UOM_SQUARE_METER_NAME = "Mtr2";
}
