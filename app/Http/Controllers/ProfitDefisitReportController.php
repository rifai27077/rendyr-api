<?php

namespace App\Http\Controllers;


use App\Models\CashFlow;
use App\Models\Po;
use App\Models\Payroll;
use App\Models\Expense;
use App\Models\ExpenseCategory;
// use GuzzleHttp\Psr7\Request;
// use Laravel\Lumen\Http\Request;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class ProfitDefisitReportController extends Controller
{
    public function index(Request $req)
    {

        if($req->date_type == "days"){
            $dateStart =Carbon::now()->subDays(7)->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->format('Y-m-d H:i:s');

            $data = DB::select("SELECT 
            A.transaction_date      AS 'Tanggal',
            B.product_id            AS 'ProdukID',
            B.product_name          AS 'Produk',
            D.name                  AS 'Kategori',
            A.order_type_name       AS 'JenisOrder',
            B.quantity              AS 'Jumlah',
            C.sales_price           AS 'HargaJual',
            B.total_amount          AS 'TotalHargaJual',
                (IFNULL((SELECT 
                            @modal := SUM(total_unit_price) 
                            FROM product_x_product_material E 
                            WHERE E.product_id = B.product_id ), 0))    AS 'HargaBeli',
            @total_modal := (@modal * B.quantity)                       AS 'TotalHargaBeli',
            (B.total_amount - @total_modal)                             AS 'UntungRugi',
            (SELECT
                 SUM(amount)
             FROM cash_flows
             WHERE
                 outlet_id = $req->id
                 AND transaction_date BETWEEN '2020-12-03 00:00:00' AND '2020-12-10 23:59:59'
                 AND is_debit = 0
             ) AS 'BebanLainnya'
        FROM `orders` A
        INNER JOIN order_details B ON B.order_id = A.id
        INNER JOIN products C ON C.id = B.product_id
        INNER JOIN product_categories D on D.id = C.product_category_id
        WHERE 
            A.outlet_id = $req->id
            AND A.workstate_id = 2 #sudah bayar
            AND C.selling_type_id = 1 #filter by official product
            AND transaction_date BETWEEN '$dateStart' AND '$dateEnd'
        
            ");

            return response()->json($data);
        }else if($req->date_type == "thisMonth"){
            $dateStart =Carbon::now()->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->format('Y-m-d H:i:s');

            $data = DB::select("SELECT 
            A.transaction_date    AS 'Tanggal',
            B.product_id           AS 'ProdukID',
            B.product_name         AS 'Produk',
            D.name                AS 'Kategori',
            A.order_type_name     AS 'JenisOrder',
            B.quantity            AS 'Jumlah',
            C.sales_price        AS 'HargaJual',
            B.total_amount         AS 'TotalHargaJual',
                (IFNULL((SELECT 
                            @modal := SUM(total_unit_price) 
                            FROM product_x_product_material E 
                            WHERE E.product_id = B.product_id ), 0))     AS 'HargaBeli',
            @total_modal := (@modal * B.quantity)                         AS 'TotalHargaBeli',
            (B.total_amount - @total_modal)                             AS 'UntungRugi',
            (SELECT
                 SUM(amount)
             FROM cash_flows
             WHERE
                 outlet_id = $req->id
                 AND transaction_date BETWEEN '2020-12-03 00:00:00' AND '2020-12-10 23:59:59'
                 AND is_debit = 0
             ) AS 'BebanLainnya'
        FROM `orders` A
        INNER JOIN order_details B ON B.order_id = A.id
        INNER JOIN products C ON C.id = B.product_id
        INNER JOIN product_categories D on D.id = C.product_category_id
        WHERE 
            A.outlet_id = $req->id
            AND A.workstate_id = 2 #sudah bayar
            AND C.selling_type_id = 1 #filter by official product
            AND transaction_date BETWEEN '$dateStart' AND '$dateEnd'
        
            ");

            return response()->json($data);
        }else if($req->date_type == "lastMonth"){
            $dateStart =Carbon::now()->subMonth(1)->firstOfMonth()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->subMonth(1)->endOfMonth()->format('Y-m-d H:i:s');

            $data = DB::select("SELECT 
            A.transaction_date    AS 'Tanggal',
            B.product_id           AS 'ProdukID',
            B.product_name         AS 'Produk',
            D.name                AS 'Kategori',
            A.order_type_name     AS 'JenisOrder',
            B.quantity            AS 'Jumlah',
            C.sales_price        AS 'HargaJual',
               B.total_amount         AS 'TotalHargaJual',
                (IFNULL((SELECT 
                            @modal := SUM(total_unit_price) 
                            FROM product_x_product_material E 
                            WHERE E.product_id = B.product_id ), 0))     AS 'HargaBeli',
            @total_modal := (@modal * B.quantity)                         AS 'TotalHargaBeli',
            (B.total_amount - @total_modal)                             AS 'UntungRugi',
            (SELECT
                 SUM(amount)
             FROM cash_flows
             WHERE
                 outlet_id = $req->id
                 AND transaction_date BETWEEN '2020-12-03 00:00:00' AND '2020-12-10 23:59:59'
                 AND is_debit = 0
             ) AS 'BebanLainnya'
        FROM `orders` A
        INNER JOIN order_details B ON B.order_id = A.id
        INNER JOIN products C ON C.id = B.product_id
        INNER JOIN product_categories D on D.id = C.product_category_id
        WHERE 
            A.outlet_id = $req->id
            AND A.workstate_id = 2 #sudah bayar
            AND C.selling_type_id = 1 #filter by official product
            AND transaction_date BETWEEN '$dateStart' AND '$dateEnd'
        
            ");

            return response()->json($data);
        }else if($req->date_type == "year"){
            $dateStart =Carbon::now()->firstOfYear()->format('Y-m-d H:i:s');
            $dateEnd =  Carbon::now()->endOfYear()->format('Y-m-d H:i:s');
            
            $data = DB::select("SELECT 
            A.transaction_date    AS 'Tanggal',
            B.product_id           AS 'ProdukID',
            B.product_name         AS 'Produk',
            D.name                AS 'Kategori',
            A.order_type_name     AS 'JenisOrder',
            B.quantity            AS 'Jumlah',
            C.sales_price        AS 'HargaJual',
            B.total_amount         AS 'TotalHargaJual',
                (IFNULL((SELECT 
                            @modal := SUM(total_unit_price) 
                            FROM product_x_product_material E 
                            WHERE E.product_id = B.product_id ), 0))     AS 'HargaBeli',
            @total_modal := (@modal * B.quantity)                         AS 'TotalHargaBeli',
            (B.total_amount - @total_modal)                             AS 'UntungRugi',
            (SELECT
                 SUM(amount)
             FROM cash_flows
             WHERE
                 outlet_id = $req->id
                 AND transaction_date BETWEEN '2020-12-03 00:00:00' AND '2020-12-10 23:59:59'
                 AND is_debit = 0
             ) AS 'BebanLainnya'
        FROM `orders` A
        INNER JOIN order_details B ON B.order_id = A.id
        INNER JOIN products C ON C.id = B.product_id
        INNER JOIN product_categories D on D.id = C.product_category_id
        WHERE 
            A.outlet_id = $req->id
            AND A.workstate_id = 2 #sudah bayar
            AND C.selling_type_id = 1 #filter by official product
            AND transaction_date BETWEEN '$dateStart' AND '$dateEnd'
        
            ");

            return response()->json($data);
        }else if($req->date_type == "custom"){
            $dateStart = Carbon::parse($req->dateStart)
            ->startOfDay()        
            ->toDateTimeString();

            $dateEnd = Carbon::parse($req->dateEnd)
            ->endOfDay()         
            ->toDateTimeString();
       
            
            $data = DB::select("SELECT 
            A.transaction_date    AS 'Tanggal',
            B.product_id           AS 'ProdukID',
            B.product_name         AS 'Produk',
            D.name                AS 'Kategori',
            A.order_type_name     AS 'JenisOrder',
            B.quantity            AS 'Jumlah',
            C.sales_price        AS 'HargaJual',
            B.total_amount         AS 'TotalHargaJual',
                (IFNULL((SELECT 
                            @modal := SUM(total_unit_price) 
                            FROM product_x_product_material E 
                            WHERE E.product_id = B.product_id ), 0))     AS 'HargaBeli',
            @total_modal := (@modal * B.quantity)                         AS 'TotalHargaBeli',
            (B.total_amount - @total_modal)                             AS 'UntungRugi',
            (SELECT
                 SUM(amount)
             FROM cash_flows
             WHERE
                 outlet_id = $req->id
                 AND transaction_date BETWEEN '2020-12-03 00:00:00' AND '2020-12-10 23:59:59'
                 AND is_debit = 0
             ) AS 'BebanLainnya'
        FROM `orders` A
        INNER JOIN order_details B ON B.order_id = A.id
        INNER JOIN products C ON C.id = B.product_id
        INNER JOIN product_categories D on D.id = C.product_category_id
        WHERE 
            A.outlet_id = $req->id
            AND A.workstate_id = 2 #sudah bayar
            AND C.selling_type_id = 1 #filter by official product
            AND transaction_date BETWEEN '$dateStart' AND '$dateEnd'
        
            ");

            return response()->json($data);
        }
        
    }


   
}