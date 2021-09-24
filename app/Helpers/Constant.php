<?php

namespace App\Helpers;

class Constant
{

    public static $ORDER_TODAY = 1;
    public static $ORDER_YESTERDAY = 2;
    public static $ORDER_THIS_WEEK = 3;
    public static $ORDER_THIS_MONTH = 4;
    public static $ORDER_CUSTOM_CALENDAR = 5;

    // table invoices status & delivery_status
    public static $INVOICE_UNPAID = 0;
    public static $INVOICE_PAID = 1;
    public static $INVOICE_VOID = 2;
    public static $INVOICE_NOT_SENT = 0;
    public static $INVOICE_SENT = 1;

}
