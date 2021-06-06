<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use App\Models\Outlet;
use App\Models\PaymentMethod;
use App\Models\Struct;
use Illuminate\Database\Eloquent\Builder;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class StructController extends Controller
{

    public function getStruct(Request $req)
    {
        try {
            return Struct::all()->transform(function (Struct $item) use ($req) {
                $outlet = Outlet::whereId($req->outlet_id)->first();
                $item['used_struct'] = $outlet->struct_id ?? 0;
                $item['qr_code'] = base64_encode(QrCode::format('png')->size(60)->generate('Make me a QrCode!'));
                $item['custom_qr_code'] = base64_encode(QrCode::format('png')->size(60)->generate($outlet->qr_code_url ?? 'http://kasair.id'));
                return $item;
            });
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function oldGetStruct(Request $req)
    {
        try {
            $structs = Struct::all();
            $structUsedByOutlet = Outlet::whereId($req->outlet_id)->first()->struct_id;
            $outlet = Outlet::whereId($req->outlet_id)->first();
            $outletImage = $outlet->image;
            $arr = [
                'data' => [],
            ];
            $draft = null;
            $imgDir = $req->img_dir;
            foreach ($structs as $struct) {
                $data['name'] = $struct->name;
                $data['id'] = $struct->id;
                $data['dom'] = view('struct.' . $struct->name, compact('outletImage', 'imgDir', 'draft'))->render();
                array_push($arr['data'], $data);
            }
            $arr['usedStruct'] = $structUsedByOutlet;
            return response()->json($arr);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    public function changeStruct(Request $req)
    {
        try {
            $data = Outlet::whereId($req->outlet_id)->first();
            $data->struct_id = $req->struct_id;
            $data->save();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menerapkan Struk!',
                'id' => $data->id
            ]);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    public function printStruct(Request $req)
    {
        try {
            $req->changeAmount == 'Tidak Cukup' ? $req->changeAmount = 0 : false;
            $outlet = Outlet::find($req->outlet_id);
            $selectedStructId = Outlet::whereId($req->outlet_id)->first()->struct_id ?? 0;
            $struct = Struct::whereId($selectedStructId)->get()->transform(function (Struct $item) use ($outlet, $req) {
                $item['qr_code'] = base64_encode(QrCode::format('png')->size(60)->generate('http://kasair.id/app/cashier?order_id=' . $req->order_id . '&code=' . $req->structNumber));
                $item['mobile_qr_code'] = 'http://kasair.id/app/cashier?order_id=' . $req->order_id . '&code=' . $req->structNumber;
                $item['custom_mobile_qr_code'] = $outlet->qr_code_url ?? 'http://kasair.id';
                $item['custom_qr_code'] = base64_encode(QrCode::format('png')->size(60)->generate($outlet->qr_code_url ?? 'http://kasair.id'));
                return $item;
            })[0];
            $paymentMethodName = $req->paymentMethodName;
            if ($req->paymentMethodName == 'EDC') {
                $paymentMethodName = Bank::whereId($req->bank_id)->first()->name ?? '';
            }
            else if ($req->paymentMethodName == 'E-Wallet') {
                $paymentMethodName = PaymentMethod::where([
                    ['is_e_wallet', 1],
                    ['id', $req->e_wallet_id],
                ])->first()->name ?? '';
            } else if ($req->paymentMethodName == 'Lainnya') {
                $paymentMethodName = Bank::whereId($req->bank_id)->first()->name ?? '';
            }
            return response()->json([
                'data' => $req->all(),
                'struct' => $struct,
                'printer_name' => $outlet->cashier_printer_name,
                'printer_address' => $outlet->cashier_printer_address,
                'outlet_image' => $outlet->image ?? 'default-store.png',
                'payment_method_name' => $paymentMethodName
            ], 200);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }


    public function oldPrintStruct(Request $req)
    {
        try {
            if ($req->changeAmount == 'Tidak Cukup') {
                $req->changeAmount = 0;
            }
            $outlet = Outlet::whereId($req->outlet_id)->first();
            $structName = $outlet->struct->name;
            $outletImage = $outlet->image;
            $request = $req;
            $draft = $req->draft;
            $imgDir = $req->img_dir;
            $bankName = '';
            $eWalletName = '';
            $otherPaymentName = '';
            if ($req->paymentMethodName == 'EDC') {
                $bankName = Bank::whereId($req->bank_id)->first()->name;
            } else if ($req->paymentMethodName == 'E-Wallet') {
                $eWalletName = PaymentMethod::where([
                    ['is_e_wallet', 1],
                    ['id', $req->e_wallet_id],
                ])->first()->name;
            } else if ($req->paymentMethodName == 'Lainnya') {
                $otherPaymentName = PaymentMethod::whereId($req->other_payment_method)->first()->name;
            }
            return response()->json([
                'view' => view('struct.' . $structName, compact('request', 'outletImage', 'imgDir', 'bankName', 'eWalletName', 'otherPaymentName', 'draft'))->render(),
                'data' => $request->all(),
                'bankName' => $bankName,
                'eWalletName' => $eWalletName,
                'otherPaymentName' => $otherPaymentName,
            ]);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function printDraftProductKitchen(Request $req)
    {
        try {
            $order = Order::find($req->order_id);
            $outlet = Outlet::find($req->outlet_id);
            $orderDetail = OrderDetail::whereHas('product', function (Builder $query) {
                $query->where('room_type', 1);
            })->where('order_id', $req->order_id)->get();
            $structDate = $order->created_at ? date('H:i', strtotime($order->created_at)) : '';
            $purpose = 'PESANAN PRODUKSI DAPUR';
            return response()->json([
                'data' => $req->all(),
                'order' => $order,
                'items' => $orderDetail,
                'printer_name' => $outlet->first_printer_name ?? '',
                'printer_address' => $outlet->first_printer_address ?? '',
                'struct_date' => $structDate,
                'purpose' => $purpose
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function oldPrintDraftProductKitchen(Request $req)
    {
        try {
            $outlet = Outlet::whereId($req->outlet_id)->first();
            $order = Order::whereId($req->order_id)->first();
            $orderDetail = OrderDetail::whereHas('product', function (Builder $query) {
                $query->where('room_type', 1);
            })->where('order_id', $req->order_id)->get();
            $structNumber = $order->code ?? '';
            $structDate = $order->created_at ? date('H:i', strtotime($order->created_at)) : '';
            $request = $orderDetail;
            $purpose = 'PESANAN PRODUKSI DAPUR';
            return response()->json([
                'view' => view('struct.draft', compact('request', 'structDate', 'structNumber', 'purpose'))->render(),
                'order' => $order,
                'items' => $orderDetail,
                'structDate' => $structDate,
                'structNumber' => $structNumber,
                'purpose' => $purpose
            ]);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function printDraftProductBar(Request $req)
    {
        try {
            $order = Order::find($req->order_id);
            $outlet = Outlet::find($req->outlet_id);
            $orderDetail = OrderDetail::whereHas('product', function (Builder $query) {
                $query->where('room_type', 2);
            })->where('order_id', $req->order_id)->get();
            $structDate = $order->created_at ? date('H:i', strtotime($order->created_at)) : '';
            $purpose = 'PESANAN PRODUKSI BAR';
            return response()->json([
                'data' => $req->all(),
                'order' => $order,
                'items' => $orderDetail,
                'printer_name' => $outlet->second_printer_name ?? '',
                'printer_address' => $outlet->second_printer_address ?? '',
                'struct_date' => $structDate,
                'purpose' => $purpose
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function oldPrintDraftProductBar(Request $req)
    {
        try {
            $outlet = Outlet::whereId($req->outlet_id)->first();
            $order = Order::whereId($req->order_id)->first();
            $orderDetail = OrderDetail::whereHas('product', function (Builder $query) {
                $query->where('room_type', 2);
            })->where('order_id', $req->order_id)->get();
            $structNumber = $order->code ?? '';
            $structDate = $order->created_at ? date('H:i', strtotime($order->created_at)) : '';
            $request = $orderDetail;
            $purpose = 'PESANAN PRODUKSI BAR';
            return response()->json([
                'view' => view('struct.draft', compact('request', 'structDate', 'structNumber', 'purpose'))->render(),
                'order' => $order,
                'items' => $orderDetail,
                'structDate' => $structDate,
                'structNumber' => $structNumber,
                'purpose' => $purpose
            ]);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    public function printDraftProductStatus(Request $req)
    {
        try {
            $order = Order::find($req->order_id);
            $outlet = Outlet::find($req->outlet_id);
            $orderDetail = OrderDetail::where('order_id', $req->order_id)->get();
            $structDate = $order->created_at ? date('H:i', strtotime($order->created_at)) : '';
            $purpose = 'PESANAN PRODUKSI BAR';
            $printerName = $outlet->first_printer_name;
            $printerAddress = $outlet->first_printer_address;
            if ($req->room_type == 'kitchen') {
                $printerName = $outlet->first_printer_name;
                $printerAddress = $outlet->first_printer_type;
            } else if ($req->room_type == 'bar') {
                $printerName = $outlet->second_printer_name;
                $printerAddress = $outlet->second_printer_type;
            }
            return response()->json([
                'data' => $req->all(),
                'order' => $order,
                'items' => $orderDetail,
                'printer_name' => $printerName,
                'printer_address' => $printerAddress,
                'struct_date' => $structDate,
                'purpose' => $purpose
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function oldPrintDraftProductStatus(Request $req)
    {
        try {
            $outlet = Outlet::whereId($req->outlet_id)->first();
            $order = Order::whereId($req->order_id)->first();
            $orderDetail = OrderDetail::where('order_id', $req->order_id)->get();
            $structNumber = $order->code ?? '';
            $structDate = $order->created_at ? date('H:i', strtotime($order->created_at)) : '';
            $request = $orderDetail;
            return response()->json([
                'view' => view('struct.draft', compact('request', 'structDate', 'structNumber'))->render(),
                'order' => $order,
                'items' => $orderDetail,
                'structDate' => $structDate,
                'structNumber' => $structNumber,
            ]);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

}
