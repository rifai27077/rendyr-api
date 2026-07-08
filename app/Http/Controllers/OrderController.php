<?php

namespace App\Http\Controllers;

use App\Helpers\CashierHelper;
use App\Helpers\Constant;
use App\Helpers\EmployeeCommissionHelper;
use App\Helpers\OrderHelper;
use App\Models\Order;
use App\Models\OrderDelivery;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\OrderDetail;
use App\Models\OrderService;
use App\Models\OrderTable;
use App\Models\Payment;
use App\Models\ProductXProductVariance;
use App\Models\StockJournal;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Yajra\DataTables\Facades\DataTables;
use App\Models\OrderReservation;
use App\Models\Outlet;
use App\Models\Struct;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{

    // Website Use Return DataTables JSON
    // special condition for OUTLET ID 1575
    // FOR STAFF, HIDE ALL TRANSACTION MADE BY OWNER
    public function getSavedOrder(Request $req)
    {
        $user = Auth::user();
        $outletId = $req->has('outlet_id') ? $req->outlet_id : 0;
        $whereArr = [['outlet_id', $outletId]];
        if ($outletId == Constant::$OUTLET_CEMPAKA99FOOD && $user->id != Constant::$OWNER_CEMPAKA99FOOD)
            array_push($whereArr, ['user_id', '!=', Constant::$OWNER_CEMPAKA99FOOD]);
        $data = Order::where($whereArr)
            ->whereNull('source_input')
            ->with(
                'payment:order_id,user_id,user_name,payment_code,change_amount,payment_amount,payment_method_name,created_at,e_wallet_id,bank_id,payment_method_id,is_void',
                'outlet:id,address,first_printer_name,second_printer_name,first_printer_is_disabled,second_printer_is_disabled,struct_text',
                'customer:id,name,email,address,phone',
                'customer.membership:customer_id,id',
                'membershipType:id,amount,max_amount,is_percent,name',
                'orderDetails:order_id,product_id,product_name,quantity',
                'orderDetails.product',
                'orderTables.table:id,name',
                'orderDelivery',
                'orderPickup',
                'orderService',
                'orderReservation'
            );
        // filter periode
        if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
            $data->whereDate('transaction_date', '>=', date('Y-m-d', strtotime($req->startDate)))
                ->whereDate('transaction_date', '<=', date('Y-m-d', strtotime($req->endDate)));
        }
        // filter workstate
        if ($req->has('workstate_id') && $req->workstate_id != '' && $req->workstate_id != 0)
            $data = $data->where('workstate_id', $req->workstate_id);
        // filter order type
        if ($req->has('order_type_id') && $req->order_type_id != '')
            $data = $data->where('order_type_id', $req->order_type_id);
        $data = $data->orderBy('workstate_id', 'ASC')->orderBy('created_at', 'DESC');
        return DataTables::eloquent($data)
            ->filter(function ($query) use ($req) {
                if ($search = $req->input('search.value')) {
                    // Filter tetap dibungkus orWhere supaya tidak bentrok dengan filter lain
                    $query->where(function ($q) use ($search) {
                        $q->where('customer_name', 'like', "%{$search}%")
                            ->orWhereHas('orderDetails', function ($q2) use ($search) {
                                $q2->where('product_name', 'like', "%{$search}%");
                            });
                    });
                }
            })
            ->addIndexColumn()
            ->editColumn('final_amount', function ($data) {
                return 'Rp ' .  number_format($data->final_amount, 0, null, '.');
            })
            ->addColumn('int_final_amount', function ($data) {
                return $data->final_amount;
            })
            ->editColumn('transaction_date', function ($data) {
                return date('d-m-Y H:i', strtotime($data->transaction_date));
            })
            ->editColumn('payment.payment_code', function ($data) {
                return $data->code;
            })
            ->addColumn('printer', function ($data) {
                $arr = [];
                foreach ($data->orderDetails as $value) {
                    $roomType = $value->product->room_type;
                    if (in_array(1, $arr) && in_array(2, $arr))
                        break;
                    if (!in_array(1, $arr) && $roomType == 1)
                        array_push($arr, $roomType);
                    if (!in_array(2, $arr) && $roomType == 2)
                        array_push($arr, $roomType);
                }
                return $arr;
            })
            ->addColumn('order_items', function ($data) {
                return OrderHelper::getOrderItems($data);
            })
            ->make(true);
    }

    public function sumAmountByCustomerId($customerId)
    {
        $outletId = Auth::user()->outlet_id;
        $amount = Order::where([
            ['outlet_id', $outletId],
            ['customer_id', $customerId],
            ['workstate_id', Constant::$ORDER_PAID]
        ])->sum('final_amount_after_quote');
        return response()->json(['amount' => $amount]);
    }

    // get by id
    public function getById(Request $req, $id)
    {
        $data = Order::whereNull('source_input')
            ->with('orderDetails', 'payment', 'orderDelivery', 'orderService', 'orderPickup', 'orderPickup.workstate', 'orderPickup.itemType')
            ->has('workstate')
            ->whereHas('orderDetails.product', function (Builder $query) {
                $query->where('selling_type_id', 1);
            })->find($id);
        $data->customer_email = $data->customer_id == 1 ? '-' : $data->customer_email;
        $phone = $data->customer_id == 1 ? '-' : $data->customer->phone ?? '';
        if ($phone == '08970582713' || $phone == '0' || strtolower($phone) == 'null') $phone = '-';
        $data->customer_phone = $phone;
        $data->customer_address = $data->customer_id == 1 ? '-' : $data->customer->address ?? '';
        return response()->json($data);
    }

    // fetch order
    public function fetchSavedOrder(Request $req)
    {
        $data = Order::where('outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0)
            ->whereNull('source_input')
            ->with(
                'customer:id,outlet_id,customer_type_id,name,email,phone,address',
                'customer.membership:customer_id,id',
                'membershipType:id,amount,max_amount,is_percent,name',
                'orderTables.table',
                'orderDetails',
                'orderDetails.product',
                'payment',
                'orderDelivery',
                'orderService',
                'orderPickup',
                'orderPickup.workstate',
                'orderPickup.itemType'
            )
            ->has('workstate')
            ->whereHas('orderDetails.product', function (Builder $query) {
                $query->where('selling_type_id', 1);
            });
        // filter time
        if ($req->has('time_filter_id') && $req->time_filter_id != Constant::$ORDER_CUSTOM_CALENDAR && (!$req->has('startDate') || !$req->has('endDate'))) {
            $timeFilter = $req->time_filter_id;
            if ($timeFilter == Constant::$ORDER_TODAY) {
                $data->whereDate('transaction_date', date('Y-m-d'));
            } else if ($timeFilter == Constant::$ORDER_YESTERDAY) {
                $data->whereDate('transaction_date', date('Y-m-d', strtotime('-1 days')));
            } else if ($timeFilter == Constant::$ORDER_THIS_WEEK) {
                $data->whereDate('transaction_date', '>=', date('Y-m-d', strtotime('-7 days')))
                    ->whereDate('transaction_date', '<=', date('Y-m-d'));
            } else if ($timeFilter == Constant::$ORDER_THIS_MONTH) {
                $data->whereDate('transaction_date', '>=', Carbon::now()->firstOfMonth()->format('Y-m-d'))
                    ->whereDate('transaction_date', '<=', date('Y-m-d'));
            }
        }
        // filter custom date
        if ($req->has('startDate') && $req->startDate != '') {
            $data->whereDate('transaction_date', '>=', $req->startDate);
        }
        if ($req->has('endDate') && $req->endDate != '') {
            $data->whereDate('transaction_date', '<=', $req->endDate);
        }
        // filter customer name
        if ($req->has('search_customer') && $req->search_customer != '') {
            $data->where('customer_name', 'LIKE', "%$req->search_customer%");
        }
        // filter type
        if ($req->has('type_all') && $req->type_all != "true") {
            $arr = [];
            // type order
            if ($req->type_order == "true")
                array_push($arr, 1);
            // type bungkus
            if ($req->type_bungkus == "true")
                array_push($arr, 2);
            // type ojek
            if ($req->type_ojek == "true")
                array_push($arr, 4);
            // type service
            if ($req->type_service == "true")
                array_push($arr, 5);
            // type delivery
            if ($req->type_delivery == "true")
                array_push($arr, 3);
            // type reservation
            if ($req->type_reservation == "true")
                array_push($arr, 6);
            if ($req->type_pickup == "true")
                array_push($arr, 7);
            $data->whereIn('order_type_id', $arr);
        }
        // filter workstate
        if ($req->has('workstate_id') && $req->workstate_id != '' && $req->workstate_id != 0)
            $data->where('workstate_id', $req->workstate_id);
        // get count
        $count = $data->count();
        // paginate
        $req->page == 1 ? $skip = 0 : $skip = ($req->page - 1) * $req->limit;
        $data = $data->skip($skip)->take($req->limit);
        $data = $data->orderBy('workstate_id', 'ASC')
            ->orderBy('created_at', 'DESC')->get();
        $data->transform(function ($item) {

            if ($item->payment) {
                $item->payment->payment_code = $item->code;
            }

            $item['customer_email'] = $item->customer_id == 1 ? '-' : $item->customer_email;
            $phone = $item->customer_id == 1 ? '-' : $item->customer->phone ?? '';
            if ($phone == '08970582713' || $phone == '0' || strtolower($phone) == 'null') $phone = '-';
            $item['customer_phone'] = $phone;
            $item['customer_address'] = $item->customer_id == 1 ? '-' : $item->customer->address ?? '';
            $item['first_printer_name'] = $item->outlet->first_printer_name ?? 'Dapur';
            $item['second_printer_name'] = $item->outlet->second_printer_name ?? 'Bar';
            $item['first_printer_is_disabled'] = $item->outlet->first_printer_is_disabled ?? 1;
            $item['second_printer_is_disabled'] = $item->outlet->second_printer_is_disabled ?? 1;
            $item['order_items'] = OrderHelper::getOrderItems($item);
            return collect($item)
                ->forget('outlet');
        });
        return response()->json([
            'total_row' => $count,
            'data' => $data
        ]);
    }

    // Get Order Delivery
    public function getDeliveryOrder(Request $req)
    {
        $data = Order::where([
            ['outlet_id', $req->outlet_id],
            ['order_type_id', 3]
        ])->whereNull('source_input');
        // filter periode
        if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
            $data->whereDate('transaction_date', '>=', date('Y-m-d', strtotime($req->startDate)))
                ->whereDate('transaction_date', '<=', date('Y-m-d', strtotime($req->endDate)));
        }
        // filter workstate
        if ($req->has('workstate_id') && $req->workstate_id != '')
            $data = $data->whereHas("orderDelivery", function (Builder $query) use ($req) {
                $query->where("workstate_id", $req->workstate_id);
            });
        // if role = agent delivery
        if ($req->has('role_id') && $req->role_id == 3) {
            $data = $data->whereHas('orderDelivery', function (Builder $query) use ($req) {
                $query->where('agent_id', $req->user_id);
            });
        }
        return DataTables::eloquent($data->orderBy('created_at', 'DESC'))
            ->addIndexColumn()
            ->editColumn('customer_name', function ($data) {
                return $data->orderDelivery->recipient_name ?? '';
            })
            ->addColumn('items', function ($data) {
                return OrderHelper::getOrderItems($data);
            })
            ->addColumn('phone', function ($data) {
                return $data->orderDelivery->phone ?? '';
            })
            ->addColumn('address', function ($data) {
                return $data->orderDelivery->address ?? '';
            })
            ->addColumn('agent_name', function ($data) {
                return $data->orderDelivery->agent_name ?? '';
            })
            ->addColumn('vehicle_name', function ($data) {
                return $data->orderDelivery->vehicle_name ?? '';
            })
            ->addColumn('delivery_status', function ($data) {
                return $data->orderDelivery->workstate_id ?? '';
            })
            ->editColumn('workstate_name', function ($data) {
                return $data->orderDelivery->workstate_name ?? '';
            })
            ->addColumn('payment_status', function ($data) {
                return $data->workstate_name ?? '';
            })
            ->editColumn('transaction_date', function ($data) {
                return date('d-m-Y H:i', strtotime($data->transaction_date));
            })
            ->make(true);
    }

    // General Use return JSON
    public function fetchDeliveryOrder(Request $req)
    {
        $data = Order::where([
            ['outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
            ['order_type_id', 3]
        ])
            ->whereNull('source_input')
            ->with('orderDetails', 'payment', 'orderDelivery')
            ->has('workstate')
            ->has('orderDelivery')
            ->whereHas('orderDetails.product', function (Builder $query) {
                $query->where('selling_type_id', 1);
            });
        // filter time
        if ($req->has('time_filter_id') && $req->time_filter_id != Constant::$ORDER_CUSTOM_CALENDAR && (!$req->has('startDate') || !$req->has('endDate'))) {
            $timeFilter = $req->time_filter_id;
            if ($timeFilter == Constant::$ORDER_TODAY) {
                $data = $data->whereDate('transaction_date', date('Y-m-d'));
            } else if ($timeFilter == Constant::$ORDER_YESTERDAY) {
                $data = $data->whereDate('transaction_date', date('Y-m-d', strtotime('-1 days')));
            } else if ($timeFilter == Constant::$ORDER_THIS_WEEK) {
                $data = $data->whereDate('transaction_date', '>=', date('Y-m-d', strtotime('-7 days')))
                    ->whereDate('transaction_date', '<=', date('Y-m-d'));
            } else if ($timeFilter == Constant::$ORDER_THIS_MONTH) {
                $data = $data->whereDate('transaction_date', '>=', Carbon::now()->firstOfMonth()->format('Y-m-d'))
                    ->whereDate('transaction_date', '<=', date('Y-m-d'));
            }
        }
        // filter custom date
        if ($req->has('startDate') && $req->startDate != '')
            $data = $data->whereDate('transaction_date', '>=', $req->startDate);
        if ($req->has('endDate') && $req->endDate != '')
            $data = $data->whereDate('transaction_date', '<=', $req->endDate);
        // filter customer name
        if ($req->has('search_customer') && $req->search_customer != '')
            $data = $data->where('customer_name', 'LIKE', "%$req->search_customer%");
        // filter workstate
        if ($req->has('workstate_id') && $req->workstate_id != '' && $req->workstate_id != 0)
            $data = $data->whereHas("orderDelivery", function (Builder $query) use ($req) {
                $query->where("workstate_id", $req->workstate_id);
            });
        // check role
        if ($req->role_id == 3)
            $data = $data->whereHas('orderDelivery', function (Builder $query) use ($req) {
                $query->where('agent_id', $req->user_id);
            });
        // get count
        $count = $data->count();
        // paginate
        $req->page == 1 ? $skip = 0 : $skip = ($req->page - 1) * $req->limit;
        $data = $data->skip($skip)->take($req->limit);
        $data = $data->orderBy('workstate_id', 'ASC')
            ->orderBy('created_at', 'DESC')
            ->get();
        $data->transform(function ($item) {
            $item['customer_name'] = $item->orderDelivery->recipient_name ?? '';
            $item['phone'] = $item->orderDelivery->phone ?? '';
            $item['address'] = $item->orderDelivery->address ?? '';
            $item['agent_name'] = $item->orderDelivery->agent_name ?? '';
            $item['vehicle_name'] = $item->orderDelivery->vehicle_name ?? '';
            $item['delivery_status'] = $item->orderDelivery->workstate_id ?? '';
            $item['payment_status'] = $item->workstate_name;
            $item['workstate_name'] = $item->orderDelivery->workstate_name ?? '';
            $item['order_items'] = OrderHelper::getOrderItems($item);
            return collect($item);
        });
        return response()->json([
            'total_row' => $count,
            'data' => $data
        ]);
    }

    // Get Delivery Order Detail
    public function getDeliveryOrderDetail(Request $req, $id)
    {
        try {
            $data = Order::whereId($id)
                ->whereNull('source_input')
                ->whereHas('orderDelivery', function (Builder $query) use ($req) {
                    $query->where('agent_id', $req->user_id);
                })->with('orderDelivery', 'orderDetails')->first();
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Mark Delivery Done
    public function markDeliveryDone(Request $req, $id)
    {
        try {
            // Set Order Delivery Workstate Id
            OrderDelivery::where('order_id', $id)->update([
                'workstate_id' => '4',
                'workstate_name' => 'Selesai'
            ]);
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Pengiriman Selesai!',
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get Service Order
    public function getServiceOrder(Request $req)
    {
        $data = Order::where('outlet_id', $req->outlet_id)
            ->where('order_type_id', 5)
            ->whereNull('source_input')
            ->whereHas('orderDetails.product', function (Builder $query) {
                $query->where('selling_type_id', 1);
            })
            ->with('payment:order_id,payment_code,change_amount,payment_amount,payment_method_name,created_at,e_wallet_id,bank_id,payment_method_id')
            ->with('outlet:id,address,first_printer_name,second_printer_name,first_printer_is_disabled,second_printer_is_disabled')
            ->with('customer:customer_id,name,address,phone')
            ->with('customer.membership:customer_id,id')
            ->with('orderService');
        // filter periode
        if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
            $data->whereDate('transaction_date', '>=', date('Y-m-d', strtotime($req->startDate)))
                ->whereDate('transaction_date', '<=', date('Y-m-d', strtotime($req->endDate)));
        }
        // filter workstate
        if ($req->has('workstate_id') && $req->workstate_id != '')
            $data = $data->whereHas('orderService', function (Builder $query) use ($req) {
                $query->where('workstate_id', $req->workstate_id);
            });
        return DataTables::eloquent($data->orderBy('created_at', 'DESC'))
            ->addIndexColumn()
            ->addColumn('receiver_name', function ($data) {
                return $data->orderService->receiver_name ?? '';
            })
            ->addColumn('items', function ($data) {
                return OrderHelper::getOrderItems($data);
            })
            ->addColumn('taker_name', function ($data) {
                return $data->orderService->taker_name;
            })
            ->addColumn('receive_time', function ($data) {
                return date('d-m-Y H:i', strtotime($data->orderService->receive_time));
            })
            ->addColumn('take_time', function ($data) {
                return $data->orderService->take_time ?? null;
            })
            ->addColumn('finish_time', function ($data) {
                return $data->orderService->finish_time ?? null;
            })
            ->editColumn('workstate_name', function ($data) {
                return $data->orderService->workstate_name;
            })
            ->addColumn('payment_status', function ($data) {
                return $data->workstate_name;
            })
            ->editColumn('transaction_date', function ($data) {
                return date('d-m-Y H:i', strtotime($data->transaction_date));
            })
            ->make(true);
    }

    // fetch service order
    public function fetchServiceOrder(Request $req)
    {
        $data = Order::where([
            ['outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
            ['order_type_id', 5]
        ])
            ->whereNull('source_input')
            ->with('orderDetails', 'payment', 'orderService')
            ->has('workstate')
            ->has('orderService')
            ->whereHas('orderDetails.product', function (Builder $query) {
                $query->where('selling_type_id', 1);
            });
        // filter time
        if ($req->has('time_filter_id') && $req->time_filter_id != Constant::$ORDER_CUSTOM_CALENDAR && (!$req->has('startDate') || !$req->has('endDate'))) {
            $timeFilter = $req->time_filter_id;
            if ($timeFilter == Constant::$ORDER_TODAY) {
                $data = $data->whereDate('transaction_date', date('Y-m-d'));
            } else if ($timeFilter == Constant::$ORDER_YESTERDAY) {
                $data = $data->whereDate('transaction_date', date('Y-m-d', strtotime('-1 days')));
            } else if ($timeFilter == Constant::$ORDER_THIS_WEEK) {
                $data = $data->whereDate('transaction_date', '>=', date('Y-m-d', strtotime('-7 days')))
                    ->whereDate('transaction_date', '<=', date('Y-m-d'));
            } else if ($timeFilter == Constant::$ORDER_THIS_MONTH) {
                $data = $data->whereDate('transaction_date', '>=', Carbon::now()->firstOfMonth()->format('Y-m-d'))
                    ->whereDate('transaction_date', '<=', date('Y-m-d'));
            }
        }
        // filter custom date
        if ($req->has('startDate') && $req->startDate != '')
            $data = $data->whereDate('transaction_date', '>=', $req->startDate);
        if ($req->has('endDate') && $req->endDate != '')
            $data = $data->whereDate('transaction_date', '<=', $req->endDate);
        // filter customer name
        if ($req->has('search_customer') && $req->search_customer != '')
            $data = $data->whereHas('orderService', function (Builder $query) use ($req) {
                $query->where('receiver_name', 'LIKE', "%$req->search_customer%");
            });
        // filter workstate
        if ($req->has('workstate_id') && $req->workstate_id != '' && $req->workstate_id != 0)
            $data = $data->whereHas('orderService', function (Builder $query) use ($req) {
                $query->where('workstate_id', $req->workstate_id);
            });
        // get count
        $count = $data->count();
        // paginate
        $req->page == 1 ? $skip = 0 : $skip = ($req->page - 1) * $req->limit;
        $data = $data->skip($skip)->take($req->limit);
        $data = $data->orderBy('workstate_id', 'ASC')
            ->orderBy('created_at', 'DESC')
            ->get();
        $data->map(function ($item) {
            $item['customer_email'] = $item->customer_id == 1 ? '-' : $item->customer_email;
            $phone = $item->customer_id == 1 ? '-' : $item->customer->phone ?? '';
            if ($phone == '08970582713' || $phone == '0' || strtolower($phone) == 'null') $phone = '-';
            $item['customer_phone'] = $phone;
            $item['customer_address'] = $item->customer_id == 1 ? '-' : $item->customer->address ?? '';
            $item['first_printer_name'] = $item->outlet->first_printer_name ?? 'Dapur';
            $item['second_printer_name'] = $item->outlet->second_printer_name ?? 'Bar';
            $item['first_printer_is_disabled'] = $item->outlet->first_printer_is_disabled ?? 1;
            $item['second_printer_is_disabled'] = $item->outlet->second_printer_is_disabled ?? 1;
            $item['taker_name'] = $item->orderService->taker_name ?? '';
            $item['receiver_name'] = $item->orderService->receiver_name ?? '';
            $item['receive_time'] = $item->orderService->receive_time;
            $item['take_time'] = $item->orderService->take_time;
            $item['finish_time'] = $item->orderService->finish_time;
            $item['payment_status'] = $item['workstate_name'];
            $item['workstate_name'] = $item->orderService->workstate_name;
            $item['order_items'] = OrderHelper::getOrderItems($item);
            return collect($item)
                ->forget('outlet');
        });
        return response()->json([
            'total_row' => $count,
            'data' => $data
        ]);
    }

    // get detailed data (for detail page)
    public function getDetailedData(Request $req, $id)
    {
        $order = Order::with(
            'payment',
            'orderDetails',
            'orderDetails.product:id,image',
            'orderTables',
            'orderTables.table:id,name',
            'orderService',
            'orderDelivery',
            'orderReservation'
        )->find($id);
        if (!$order)
            return response()->make('', 204);
        $outlet = Outlet::select('id', 'qr_code_url', 'struct_id', 'struct_image', 'address')->find($req->outlet_id);
        $struct = Struct::find($outlet->struct_id);
        if ($struct) {
            $struct->qr_code = base64_encode(QrCode::format('png')->size(60)->style('round')->generate(env('APP_FRONTEND_URL') . '/order?id=' . $order->id . '&code=' . $order->code));
            $struct->mobile_qr_code = env('APP_FRONTEND_URL') . '/order?id=' . $order->id . '&code=' . $order->code;
            $struct->custom_mobile_qr_code = $outlet->qr_code_url == "" ? env('APP_FRONTEND_URL') : $outlet->qr_code_url;
            $struct->custom_qr_code = base64_encode(QrCode::format('png')->size(60)->style('round')->generate($outlet->qr_code_url == "" ? env('APP_FRONTEND_URL') : $outlet->qr_code_url));
            $struct->image = $outlet->struct_image ?? 'kasair/image/struct-logo/logo-placeholder.png';
            $struct->outlet_address = $outlet->address;
            $order->struct = $struct;
        }
        $order->qr_code = base64_encode(QrCode::format('png')
            ->size(300)
            ->style('round')
            ->generate(env('APP_FRONTEND_URL') . '/order?id=' . $order->id . '&code=' . $order->code));
        // response
        return response()->json($order);
    }

    // Get Saved Order Details
    public function getSavedOrderDetail($orderId)
    {
        $data = OrderDetail::whereHas('order', function (Builder $query) use ($orderId) {
            $query->where('id', $orderId);
        })->with(
            'product',
            'product.productXProductMaterialsWithTrashed',
            'orderDetailXProductVariance.productVariance.variantCategory'
        )->get()->transform(function (OrderDetail $item) {
            $arr = [];
            $isExpired = false;
            $expiredDate = null;
            $manageStock = 0;
            if ($item->product->is_bundle == 0) {
                foreach ($item->product->productXProductMaterials as $productXProductMaterial) {
                    if ($productXProductMaterial->product->maintain_stock == 1) {
                        $manageStock = 1;
                        if ($item->product->is_retail == 1) {
                            $invQuantity = $productXProductMaterial->productMaterial->inventory->quantity;
                            if (fmod($invQuantity, 1) == 0.00) {
                                array_push($arr, intval($invQuantity));
                            } else {
                                array_push($arr, number_format($productXProductMaterial->productMaterial->inventory->quantity, 2));
                            }
                        } else {
                            $stock = floor($productXProductMaterial->productMaterial->inventory->quantity / $productXProductMaterial->quantity);
                            array_push($arr, $stock);
                        }
                    }
                    $currentExpiredDate = $productXProductMaterial->productMaterial->expired_date;
                    if ($currentExpiredDate != null) {
                        $expiredDate = date('d-m-Y', strtotime($currentExpiredDate));
                        $isExpired = true;
                    }
                }
            } else if ($item->product->is_bundle == 1) {
                foreach ($item->product->parentProductBundle as $value) {
                    foreach ($value->contentProduct->productXProductMaterials as $productXProductMaterial) {
                        if ($productXProductMaterial->product->maintain_stock == 1) {
                            $manageStock = 1;
                            $stock = floor($productXProductMaterial->productMaterial->inventory->quantity / $productXProductMaterial->quantity);
                            array_push($arr, ($stock / $value->quantity));
                        }
                        $currentExpiredDate = $productXProductMaterial->productMaterial->expired_date;
                        if ($currentExpiredDate != null) {
                            $expiredDate = date('d-m-Y', strtotime($currentExpiredDate));
                            $isExpired = true;
                        }
                    }
                }
            }
            if ($item->promo) {
                if (date('Y-m-d') > date('Y-m-d', strtotime($item->product->promo->end_date))) {
                    $promoExpired = true;
                    $item->promo->amount = 0;
                } else {
                    $promoExpired = false;
                }
            } else $promoExpired = false;
            $item['uom_id'] = $item['product']['uom_id'];
            $item['is_promo_expired'] = $promoExpired;
            $item['is_expired'] = $isExpired;
            $item['manage_stock'] = $manageStock;
            $item['is_bundle'] = $item->product->is_bundle;
            // $item['product_x_variance_id'] = ProductXProductVariance::where([
            //     ['product_id', $item['product_id']],
            //     ['product_variance_id', $item['product_variance_id']]
            // ])->first()->id ?? '';
            $item['product_variances'] = $item->orderDetailXProductVariance->map(function ($variance) {
                return [
                    'product_variance_id' => $variance->product_variance_id,
                    'product_variance_name' => $variance->productVariance->name ?? '',
                    'additional_price' => $variance->additional_price
                ];
            })->values();
            $item['expired_date'] = round((strtotime($expiredDate) - strtotime(date('Y-m-d'))) / (60 * 60 * 24));
            if ($manageStock) {
                $item['stock'] = min($arr);
            }
            // product commission
            $employees = [];
            if ($item->is_employee_commission == 1) {
                if ($item->employees_id == '[]') {
                    $employees = User::whereHas('employeeCommission', function (Builder $query) use ($item) {
                        $query->where('order_detail_id', $item['id']);
                    })->get()->makeHidden(['absence_pin']);
                    $item['employees'] = $employees;
                } else {
                    $item['employees'] = json_decode($item->employees_id);
                }
            } else {
                $item['employees'] = json_decode($item->employees_id);
            }
            return collect($item)
                ->forget('product')
                ->forget('promo')
                ->forget('orderDetailXProductVariance');
        });
        // response
        return response()->json($data);
    }

    // get qr code
    public function getQrCode(Request $req, $orderId)
    {
        $order = Order::find($orderId);
        if (!$order) {
            return null;
        }
        return response()->json([
            'qr_code' => base64_encode(QrCode::format('png')->size(100)->generate($req->url . '/cashier?id=' . $req->order_id . '&code=' . $order->code))
        ], 200);
    }

    // Get Order Table Data
    public function getOrderTableData($id)
    {
        $data = OrderTable::where('order_id', $id)
            ->with('table')
            ->get();
        return response()->json($data);
    }

    // Void Order
    public function void(Request $req, $id)
    {
        return DB::transaction(function () use ($req, $id) {
            if (EmployeeCommissionHelper::checkUserBalance($id))
                return response()->json([
                    'title' => 'Gagal melakukan void',
                    'message' => 'Sisa saldo komisi pegawai tidak cukup untuk void'
                ], 500);
            // void order
            $order = Order::find($id);
            $order->workstate_id = Constant::$ORDER_VOID;
            $order->workstate_name = 'Batal';
            if ($req->notes != '')
                $order->description = $req->notes;
            $order->save();
            // delete table usage
            $orderTable = OrderTable::select('id', 'order_id', 'table_id')->where('order_id', $id);
            $tableIds = $orderTable->get()->pluck('table_id');
            if (count($tableIds) > 0)
                DB::table('tables')
                    ->whereIn('id', $tableIds)
                    ->update(['is_available' => 1]);
            $orderTable->delete();
            // void payment, commission, & stock
            if ($req->has('workstate_id') && $req->workstate_id == Constant::$ORDER_PAID) {
                $payment = Payment::where('order_id', $order->id)->first();
                $payment->is_void = 1;
                $payment->save();
                foreach ($order->orderDetails as $orderDetail) {
                    EmployeeCommissionHelper::void($orderDetail);
                    if ($orderDetail->product->maintain_stock == 1)
                        CashierHelper::restoreStock($orderDetail);
                }
            }
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Membatalkan Order!'
            ]);
        });
    }

    // Split Order
    public function splitOrder(Request $req, $id)
    {
        try {
            DB::transaction(function () use ($req, $id) {
                $originOrder = Order::find($id);
                $originOrder->total_amount = str_replace(['.', ','], ['', ''], $req->origin_total);
                $originOrder->total_promo_amount = str_replace(['.', ','], ['', ''], $req->origin_total_promo);
                $originOrder->final_amount = (str_replace(['.', ','], ['', ''], $req->origin_final_total) + $req->origin_tax_amount);
                $originOrder->tax_amount = $req->origin_tax_amount;
                $originOrder->tax_percentage = $req->origin_tax_percentage;
                $originOrder->save();
                $order = new Order;
                $order->outlet_id = $originOrder->outlet_id;
                $order->customer_type_id = 1;
                $order->customer_id = 1;
                $order->coupon_id = 1;
                $order->workstate_id = 1;
                $order->user_id = $originOrder->user_id;
                $order->order_type_id = $originOrder->order_type_id;
                $order->code = CashierHelper::generateCode($req);
                $order->transaction_date = date("Y-m-d H:i:s");
                $order->is_customer_member = $originOrder->is_customer_member;
                $order->customer_type_name = $originOrder->customer_type_name;
                $order->customer_name = $originOrder->customer_name;
                $order->user_name = $originOrder->user_name;
                $order->coupon_name = 'Tanpa Kupon';
                $order->total_amount = str_replace(['.', ','], ['', ''], $req->new_total);
                $order->total_promo_amount = str_replace(['.', ','], ['', ''], $req->new_total_promo);
                $order->final_amount = str_replace(['.', ','], ['', ''], $req->new_final_total + $req->new_tax_amount);
                $order->membership_discount_amount = 0;
                $order->tax_amount = $req->new_tax_amount;
                $order->tax_percentage = $req->new_tax_percentage;
                $order->coupon_amount = 0;
                $order->workstate_name = $originOrder->workstate_name;
                $order->order_type_name = $originOrder->order_type_name;
                $order->order_type_description = $originOrder->order_type_description;
                $order->description = $originOrder->description;
                $order->save();
                // insert split result order detail
                $req->merge([
                    'tax_amount' => $req->new_tax_amount,
                    'tax_percentage' => $req->new_tax_percentage
                ]);
                CashierHelper::storeOrderDetails($req, $order, 'save_order', false, $order->customer_id, 'split_order');
                // delete old origin order detail
                OrderDetail::where('order_id', $originOrder->id)->forceDelete();
                // insert origin order detail                
                $req->merge([
                    'request' => $req->origin_order_items,
                    'tax_amount' => $req->origin_tax_amount,
                    'tax_percentage' => $req->origin_tax_percentage
                ]);
                CashierHelper::storeOrderDetails($req, $originOrder, 'save_order', false, $originOrder->customer_id, 'split_order');
            });
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Memisah Order!'
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Divide Order
    public function divideOrder(Request $req, $id)
    {
        try {
            DB::transaction(function () use ($req, $id) {
                $originOrder = Order::find($id);
                $originOrder->total_amount = str_replace(['.', ','], ['', ''], $req->origin_total);
                $originOrder->total_promo_amount = str_replace(['.', ','], ['', ''], $req->origin_total_promo);
                $originOrder->final_amount = (str_replace(['.', ','], ['', ''], $req->origin_final_total) + $req->origin_tax_amount);
                $originOrder->tax_amount = $req->origin_tax_amount;
                $originOrder->tax_percentage = $req->origin_tax_percentage;
                $originOrder->save();
                $order = new Order;
                $order->outlet_id = $originOrder->outlet_id;
                $order->customer_type_id = 1;
                $order->customer_id = 1;
                $order->coupon_id = 1;
                $order->order_type_id = 1;
                $order->user_id = $originOrder->user_id;
                $order->workstate_id = $originOrder->workstate_id;
                $order->code = CashierHelper::generateCode($req);
                $order->transaction_date = date("Y-m-d H:i:s");
                $order->is_customer_member = $originOrder->is_customer_member;
                $order->customer_type_name = $originOrder->customer_type_name;
                $order->customer_name = $originOrder->customer_name;
                $order->user_name = $originOrder->user_name;
                $order->coupon_name = 'Tanpa Kupon';
                $order->total_amount = str_replace(['.', ','], ['', ''], $req->new_total);
                $order->total_promo_amount = str_replace(['.', ','], ['', ''], $req->new_total_promo);
                $order->final_amount = str_replace(['.', ','], ['', ''], $req->new_final_total + $req->new_tax_amount);
                $order->membership_discount_amount = 0;
                $order->tax_amount = $req->new_tax_amount;
                $order->tax_percentage = $req->new_tax_percentage;
                $order->coupon_amount = 0;
                $order->workstate_name = $originOrder->workstate_name;
                $order->order_type_name = $originOrder->order_type_name;
                $order->order_type_description = $originOrder->order_type_description;
                $order->description = $originOrder->description;
                $order->save();
                // save old request items
                $originOrderRequest = $req['request'];
                $newOrderRequest = $req['request'];
                // Query Insert Data To `order_details` Table
                $req->merge([
                    'tax_amount' => $req->new_tax_amount,
                    'tax_percentage' => $req->new_tax_percentage
                ]);
                foreach ($newOrderRequest as $key => $field) {
                    $newOrderRequest[$key]['quantity'] = $field['divided_quantity'];
                }
                $req->merge([
                    'request' => $newOrderRequest
                ]);
                CashierHelper::storeOrderDetails(
                    $req,
                    $order,
                    'save_order',
                    false,
                    $order->customer_id,
                    'divide_order',
                );
                // Query Insert Data To `order_details` Table
                $req->merge([
                    'request' => $originOrderRequest,
                    'tax_amount' => $req->origin_tax_amount,
                    'tax_percentage' => $req->origin_tax_percentage
                ]);
                CashierHelper::storeOrderDetails(
                    $req,
                    $originOrder,
                    'save_order',
                    false,
                    $originOrder->customer_id,
                    'divide_order',
                );
            });
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Memecah Order!'
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Update Order Service
    public function updateOrderService(Request $req, $id)
    {
        // Validate
        $validator = Validator::make($req->all(), [
            'customer_id' => 'nullable|numeric',
            'workstate_id' => 'required|exists:App\Models\Workstate,id',
            'customer_name' => 'required',
            'receive_date' => 'required|date',
            'receive_time' => 'required',
            'taker_name' => 'nullable',
            'finish_date' => [Rule::requiredIf($req->workstate_id == 7 || $req->workstate_id == 8), 'date'],
            'finish_time' => [Rule::requiredIf($req->workstate_id == 7 || $req->workstate_id == 8)],
            'take_date' => [Rule::requiredIf($req->workstate_id == 8), 'date'],
            'take_time' => [Rule::requiredIf($req->workstate_id == 8)],
        ], [
            'required' => ':attribute tidak boleh kosong',
            'numeric' => ':attribute harus berupa angka',
        ], [
            'workstate_id' => 'Status',
            'customer_name' => 'Penerima',
            'receive_date' => 'Tgl diterima',
            'receive_time' => 'Waktu diterima',
            'finish_date' => 'Tgl selesai',
            'finish_time' => 'Waktu selesai',
            'take_date' => 'Tgl diambil',
            'take_time' => 'Waktu diambil'
        ]);
        if ($validator->fails())
            return response()->json($validator->errors(), 422);
        try {
            CashierHelper::storeOrderService($req, $req, $id, 'update');
            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menyimpan Data!'
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get Order Service Detail
    public function getOrderService(Request $req, $orderId)
    {
        $data = OrderService::where([
            ['order_id', $orderId],
            ['outlet_id', $req->outlet_id]
        ])->first();
        return response()->json($data, 200);
    }

    // Get Order Delivery Detail
    public function getOrderDelivery(Request $req, $orderId)
    {
        $data = OrderDelivery::where([
            ['order_id', $orderId],
            ['outlet_id', $req->outlet_id]
        ])->first();
        return response()->json($data, 200);
    }

    // Get Order Reservation Detail
    public function getOrderReservation(Request $req, $orderId)
    {
        $data = OrderReservation::where([
            ['order_id', $orderId],
            ['outlet_id', $req->outlet_id]
        ])->first();
        return response()->json($data, 200);
    }

    // Get Order Detail
    public function getOrderDetail(Request $req, $orderId)
    {
        $data = OrderDetail::where('order_id', $orderId)->with('product');
        // Return DataTable
        return DataTables::of($data->orderBy('created_at', 'DESC')->get())
            ->addIndexColumn()
            ->make(true);
    }

    // Get order detail by id
    public function getOrderDetailById($id)
    {
        try {

            // Query Data
            $data = OrderDetail::find($id);

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // get detail order for purchase order material
    public function getDetailOrder(Request $req, $orderId)
    {
        $data = OrderDetail::where([
            ['order_id', $orderId],
            ['outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0]
        ]);
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->editColumn('final_amount', function ($data) {
                return 'Rp ' .  number_format($data->final_amount, 0, null, '.');
            })
            ->editColumn('quantity', function ($data) {
                if (fmod($data->quantity, 1) == 0.00) return intval($data->quantity);
                else return number_format($data->quantity, 2);
            })
            ->addColumn('source_name', function ($data) {
                $stockJournal = StockJournal::where('reference_id', $data->order_id)->where('in_out', 1)->first();
                $source_ref = '';
                $source_name = '';
                if ($stockJournal) {
                    $source_ref = $stockJournal->source_ref;
                    if ($source_ref == 0) {
                        $source_name = "Purchase Order";
                    } else if ($source_ref == 1) {
                        $source_name = "Sales Order";
                    } else if ($source_ref == 2) {
                        $source_name = "Kasir";
                    }
                }
                return $source_name;
            })
            ->make(true);
    }

    // Check New Order
    public function checkNewOrder(Request $req)
    {
        try {
            $order = Order::where([
                ['outlet_id', $req->outlet_id],
                ['order_type_id', 1],
                ['order_type_name', 'Self Service']
            ])->whereNull('source_input')->count();
            if ($order > $req->count) {
                return response()->json([
                    'result' => '1',
                    'count' => $order
                ], 200);
            }
            return response()->json([
                'result' => '0',
                'count' => $order
            ], 200);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Get All Data
    public function lookUp(Request $req, $outletId)
    {
        try {
            // Query Data

            // $data = Order::where('outlet_id', $outletId);
            // $posts = Post::whereHas('comments', function (Builder $query) {
            //     $query->where('content', 'like', 'code%');
            // })->get();
            $data = Order::whereHas('invoices', function (Builder $query) use ($outletId) {
                return $query->where('status', 1);
            })->where('outlet_id', $outletId)->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function ($data) use ($req) {
                    $url = 'order';
                    $outlet_id = $req->outlet_id;
                    $purpose = $req->purpose;
                    return view('component.product_category_action_column', compact('data', 'url', 'outlet_id', 'purpose'))->render();
                })
                ->editColumn('customer_name', function ($data) {
                    return $data->customer_name;
                })
                ->editColumn('final_amount', function ($data) {
                    return 'Rp ' .  number_format($data->final_amount, 0, null, '.');
                })
                ->editColumn('customer_email', function ($data) {
                    $data->customer_id == 1 ? $email = '-' : $email = $data->customer->email;
                    return $email;
                })
                ->editColumn('workstate_name', function ($data) {
                    return $data->workstate->name ?? '';
                })
                ->editColumn('transaction_date', function ($data) {
                    return date('d-m-Y H:i', strtotime($data->transaction_date));
                })
                ->addColumn('order_type_name', function ($data) {
                    return $data->order_type_name;
                })
                ->addColumn('order_services', function ($data) {
                    return $data->orderService;
                })
                ->addColumn('order_items', function ($data) {
                    return OrderHelper::getOrderItems($data);
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // get saved order print data
    public function getSavedOrderPrintData(Request $req, $id)
    {
        $data = Order::find($id);
        $data->outlet_address = $data->outlet->address ?? '';
        $structDate = date('d-m-Y H:i', strtotime($data->created_at));
        $paymentMethodName = "Belum lunas";
        $structNumber = $data->code;
        if ($data->workstate_id == 2) {
            $structDate = date('d-m-Y H:i', strtotime($data->payment->created_at));
            $paymentMethodName = $data->payment->payment_method_name;
            $structNumber = $data->payment->payment_code;
        }
        $data->payment_method_name = $paymentMethodName;
        $data->payment_amount = $data->payment->payment_amount ?? 0;
        $data->change_amount = $data->payment->change_amount ?? 0;
        $data->struct_date = $structDate;
        $data->struct_number = $structNumber;
        $data->voucher_name = $data->coupon_name;
        $data->notes = $data->description ?? '';
        $data->total_after_discount = $data->final_amount ?? 0;
        return response()->json(
            collect($data)
                ->forget('outlet')
                ->forget('payment'),
            200
        );
    }
}
