<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Outlet;
use App\Models\Struct;
use \Barryvdh\DomPDF\Facade as PDF;

class StructController extends Controller
{

    public function getStruct(Request $req)
    {
        try {

            $structs = Struct::all();
            $structUsedByOutlet = Outlet::whereId($req->outlet_id)->first()->struct_id;
            $outlet = Outlet::whereId($req->outlet_id)->first();
            $outletImage = $outlet->image;

            $arr = [
                'data' => []
            ];
            foreach ($structs as $struct) {
                $data['name'] = $struct->name;
                $data['id'] = $struct->id;
                $data['dom'] = view('struct.' . $struct->name, compact('outletImage'))->render();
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

            $outlet = Outlet::whereId($req->outlet_id)->first();
            $structName = $outlet->struct->name;
            $outletImage = $outlet->image;
            $request = $req;

            $pdf = PDF::loadview('struct.' . $structName, compact('request', 'outletImage'));
            $pdf->setPaper([0, 210, 58], 'portrait');
            return $pdf->download('struct.pdf');

            // return view('struct.' . $structName, compact('request', 'outletImage'));

        } catch (\Exception $e) {
            
            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }

}