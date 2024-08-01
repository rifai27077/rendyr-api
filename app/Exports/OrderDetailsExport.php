<?php

namespace App\Exports;

use App\Models\OrderDetail;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class OrderDetailsExport implements FromCollection, WithHeadings
{
    private $startDate;
    private $endDate;
    private $outletId;

    public function __construct($startDate = '', $endDate = '', $outletId = 0)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->outletId = $outletId;
    }

    public function collection()
    {
        $data = OrderDetail::selectRaw("
            orders.transaction_date,
            orders.due_date,
            orders.code,
            orders.workstate_name as order_workstate_name,
            orders.customer_name,
            customers.phone as customer_phone,
            orders.final_amount_after_quote as order_final_amount,
            order_details.product_name,
            order_details.quantity,
            order_details.final_amount_after_quote as detail_final_amount
        ")
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->join('customers', 'orders.customer_id', '=', 'customers.id')
            ->where([
                ['order_details.outlet_id', $this->outletId],
                ['orders.transaction_date', '>=', $this->startDate],
                ['orders.transaction_date', '<=', $this->endDate]
            ])
            ->orderBy('orders.transaction_date')
            ->get();
        return $data->map(function ($item) {
            return [
                'Tanggal transaksi' => Carbon::parse($item->transaction_date)->format('d-m-Y H:i'),
                'Tanggal tempo' => $item->due_date != null ? Carbon::parse($item->due_date)->format('d-m-Y H:i') : '-',
                'Nomor transaksi' => $item->code,
                'Status transaksi' => $item->order_workstate_name,
                'Nama pelanggan' => $item->customer_name,
                'No. HP pelanggan' => $item->customer_phone,
                'Produk' => $item->product_name,
                'Jumlah' => $item->quantity,
                'Subtotal produk' => number_format($item->detail_final_amount, 2, '.', ''),
                'Total transaksi' => number_format($item->detail_final_amount, 2, '.', ''),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Tanggal transaksi',
            'Tanggal tempo',
            'Nomor transaksi',
            'Status transaksi',
            'Nama pelanggan',
            'No. HP pelanggan',
            'Produk',
            'Jumlah',
            'Subtotal produk',
            'Total transaksi',
        ];
    }
}
