<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use App\Models\Outlet;
use App\Models\PaymentMethod;
use App\Models\Struct;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Intervention\Image\ImageManagerStatic as Image;
use Ramsey\Uuid\Uuid;

class StructController extends Controller
{

    public function getStruct(Request $req)
    {
        try {
            $outlet = Outlet::whereId($req->outlet_id)->first();
            $structs = Struct::all()->transform(function (Struct $item) use ($outlet) {
                $item['used_struct'] = $outlet->struct_id ?? 0;
                $item['logo'] = $outlet->struct_image ?? 'logo-placeholder.png';
                $item['qr_code'] = base64_encode(QrCode::format('png')->size(60)->generate('Make me a QrCode!'));
                $item['custom_qr_code'] = base64_encode(QrCode::format('png')->size(60)->generate($outlet->qr_code_url ?? env('APP_FRONTEND_URL')));
                return $item;
            });
            return response()->json([
                'structs' => $structs,
                'struct_text' => $outlet->struct_text
            ]);
        } catch (\Exception $e) {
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

    public function setLogo(Request $req, $outlet_id)
    {
        $validator = Validator::make($req->all(), [
            'struct_image' => 'nullable|file|mimes:png,jpg,jpeg,svg|max:512',
            'struct_text' => 'nullable'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        try {
            $outlet = Outlet::find($outlet_id);
            $result = false;
            $filePath = $outlet->struct_image;
            if ($req->hasFile('struct_image')) {
                // delete old image
                if ($outlet->struct_image != 'kasair/image/struct-logo/logo-placeholder.png') {
                    if (Storage::disk('s3')->exists($outlet->struct_image)) {
                        Storage::disk('s3')->delete($outlet->struct_image);
                    }
                }
                $dt = Carbon::now();
                $year = Carbon::parse($dt)->format('Y');
                $month = Carbon::parse($dt)->format('m');
                $uuid = Uuid::uuid4();
                $structImage = $req->file('struct_image');
                $imageName = $uuid->toString() . '_' . $structImage->getClientOriginalName();
                $resizedImage = Image::make($structImage->getRealPath());
                $resizedImage->resize(null, 211, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })->encode('jpg', 80);
                $filePath = "kasair/" . $year . "/" . $month . "/images/struct-logo/" . $imageName;
                Storage::disk('s3')->put($filePath, $resizedImage);
                $outlet->struct_image = $filePath;
                $result = true;
            }
            // if ($req->filled('struct_text')) {
                $outlet->struct_text = $req->has('struct_text') ? $req->struct_text : $outlet->struct_text;
                $outlet->save();
                $result = true;
            // }
            return response()->json([
                'title' => $result ? 'success' : 'error',
                'message' => $result ? 'Perubahan Diterapkan' : 'Gagal Menerapkan Perubahan',
                'struct_image' => $filePath,
                'struct_text' => $outlet->struct_text
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function prepareStruct(Request $req)
    {
        $outlet = Outlet::select('struct_id', 'struct_text', 'struct_image', 'qr_code_url')->find($req->has('outlet_id') ? $req->outlet_id : 0);
        if (!$outlet)
            return response()->make('', 204);
        $struct = Struct::find($outlet->struct_id);
        if (!$struct)
            return response()->make('', 204);
        $qrCode = QrCode::format('png')->size(60)->style('round');
        $struct->qr_code = base64_encode($qrCode->generate(env('APP_FRONTEND_URL') . '/cashier?order_id=' . $req->order_id . '&code=' . $req->struct_number));
        $struct->mobile_qr_code = env('APP_FRONTEND_URL') . '/order?id=' . $req->order_id . '&code=' . $req->struct_number;
        $struct->custom_qr_code = base64_encode($qrCode->generate($outlet->qr_code_url ?? env('APP_FRONTEND_URL')));
        $struct->custom_mobile_qr_code = ($outlet->qr_code_url || $outlet->qr_code_url != '') ? $outlet->qr_code_url : env('APP_FRONTEND_URL');
        $struct->image = $outlet->struct_image;
        $struct->struct_text = $outlet->struct_text;
        // response
        return response()->json($struct);
    }

    public function printStruct(Request $req)
    {
        try {
            $req->changeAmount == 'Tidak Cukup' ? $req->changeAmount = 0 : false;
            $outlet = Outlet::find($req->outlet_id);
            $selectedStructId = Outlet::whereId($req->outlet_id)->first()->struct_id ?? 0;
            $struct = Struct::whereId($selectedStructId)->get()->transform(function (Struct $item) use ($outlet, $req) {
                $item['qr_code'] = base64_encode(QrCode::format('png')->size(60)->generate(env('APP_FRONTEND_URL') . '/cashier?order_id=' . $req->order_id . '&code=' . $req->structNumber));
                $item['mobile_qr_code'] = env('APP_FRONTEND_URL') . '/cashier?order_id=' . $req->order_id . '&code=' . $req->structNumber;
                $item['custom_mobile_qr_code'] = $outlet->qr_code_url ?? env('APP_FRONTEND_URL');
                $item['custom_qr_code'] = base64_encode(QrCode::format('png')->size(60)->generate($outlet->qr_code_url ?? env('APP_FRONTEND_URL')));
                return $item;
            })[0];
            $paymentMethodName = $req->paymentMethodName;
            if ($req->paymentMethodName == 'EDC') {
                $paymentMethodName = Bank::whereId($req->bank_id)->first()->name ?? '';
            } else if ($req->paymentMethodName == 'E-Wallet') {
                $paymentMethodName = PaymentMethod::where([
                    ['is_e_wallet', 1],
                    ['id', $req->e_wallet_id],
                ])->first()->name ?? '';
            } else if ($req->paymentMethodName == 'Lainnya') {
                $paymentMethodName = PaymentMethod::find($req->payment_method_id)->name ?? '';
            }
            return response()->json([
                'data' => $req->all(),
                'struct' => $struct,
                'printer_type' => $outlet->cashier_printer_type,
                'printer_address' => $outlet->cashier_printer_address,
                'outlet_image' => $outlet->image ?? 'kasair/image/outlet/dummy-img.png',
                'struct_image' => $outlet->struct_image ?? 'kasair/image/struct-logo/logo-placeholder.png',
                'payment_method_name' => $paymentMethodName
            ], 200);
        } catch (\Exception $e) {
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
                'printer_type' => $outlet->first_printer_type ?? 1,
                'printer_address' => $outlet->first_printer_address ?? '',
                'struct_date' => $structDate,
                'purpose' => $purpose
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    public function printDraftStruct(Request $req)
    {
        try {
            $outlet = Outlet::find($req->outlet_id);
            $order = Order::where([
                ['id', $req->order_id],
                ['outlet_id', $req->outlet_id]
            ])->first();
            if ($order != null) {
                $orderDetail = OrderDetail::where('order_id', $req->order_id)->get()->transform(function ($item) {
                    $item['product_price'] = $item['amount'];
                    return $item;
                });
                $selectedStructId = Outlet::whereId($req->outlet_id)->first()->struct_id ?? 0;
                $struct = Struct::whereId($selectedStructId)->get()->transform(function (Struct $item) use ($outlet, $req) {
                    $item['qr_code'] = base64_encode(QrCode::format('png')->size(60)->generate(env('APP_FRONTEND_URL') . '/cashier?id=' . $req->order_id . '&code=' . $item->code));
                    $item['mobile_qr_code'] = env('APP_FRONTEND_URL') . '/cashier?id=' . $req->order_id . '&code=' . $item->code;
                    $item['custom_mobile_qr_code'] = $outlet->qr_code_url ?? env('APP_FRONTEND_URL');
                    $item['custom_qr_code'] = base64_encode(QrCode::format('png')->size(60)->generate($outlet->qr_code_url ?? env('APP_FRONTEND_URL')));
                    return $item;
                })[0];
                $data = [
                    'couponIsPercent' => $order->coupon->is_percent ?? 1,
                    'couponAmount' => 0,
                    'draft' => true,
                    'outletName' => $outlet->name ?? '',
                    'outletPhone' => $outlet->phone ?? '',
                    'outletAddress' => $outlet->address ?? '',
                    'structNumber' => $order->code ?? '',
                    'structDate' => date('d-m-Y', strtotime($order->created_at)) ?? '',
                    'cashierName' => $req->cashierName,
                    'voucherName' => $order->coupon_name ?? '',
                    'notes' => $order->description ?? '',
                    'total' => $order->total_amount,
                    'total_promo' => $order->total_promo_amount,
                    'tax' => $order->tax_amount,
                    'totalAfterDiscount' => $order->final_amount,
                    'paymentAmount' => 0,
                    'changeAmount' => 0,
                    'items' => $orderDetail,
                ];
                return response()->json([
                    'data' => $data,
                    'order' => $order,
                    'struct' => $struct,
                    'printer_type' => $outlet->cashier_printer_type,
                    'printer_address' => $outlet->cashier_printer_address,
                    'outlet_image' => $outlet->image ?? 'kasair/image/outlet/dummy-img.png',
                    'struct_image' => $outlet->struct_image ?? 'kasair/image/struct-logo/logo-placeholder.png',
                    'qr_code' => base64_encode(QrCode::format('png')
                        ->size(300)
                        ->style('round')
                        ->generate($req->url . '/cashier?id=' . $req->order_id . '&code=' . $order->code)),
                    'payment_method_name' => 'Belum Lunas'
                ]);
            } else {
                return response()->json([], 200);
            }
        } catch (\Exception $e) {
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
                'printer_type' => $outlet->second_printer_type ?? 1,
                'printer_address' => $outlet->second_printer_address ?? '',
                'struct_date' => $structDate,
                'purpose' => $purpose
            ]);
        } catch (\Exception $e) {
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
            $printerType = $outlet->first_printer_type;
            $printerAddress = $outlet->first_printer_address;
            if ($req->room_type == 'kitchen') {
                $printerType = $outlet->first_printer_type;
                $printerAddress = $outlet->first_printer_type;
            } else if ($req->room_type == 'bar') {
                $printerType = $outlet->second_printer_type;
                $printerAddress = $outlet->second_printer_type;
            }
            return response()->json([
                'data' => $req->all(),
                'order' => $order,
                'items' => $orderDetail,
                'printer_type' => $printerType,
                'printer_address' => $printerAddress,
                'struct_date' => $structDate,
                'purpose' => $purpose
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }
}
