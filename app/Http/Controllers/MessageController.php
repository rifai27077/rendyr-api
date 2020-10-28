<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use App\Models\UserXRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MessageController extends Controller
{


    // Validation
    public function validation($req)
    {
        return Validator::make($req->all(), [
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'from' => 'required|numeric|exists:App\Models\User,id',
            'to' => 'required|numeric|exists:App\Models\User,id',
            'message' => 'required',
            
        ]);
    }

    // get all user where 
    public function getUserVendor($id)
    {
        try{
            $data = UserXRole::where("outlet_id",$id)->with(["user","role"])->get();

            return response()->json([$data],200);
        }catch(\Exception $e){

            return response()->json($e->getMessage(),500);
        }
        
    }

    // get outlet message
    public function getOutletMessage($id_outlet,$id_from,$id_to)
    {
        try{
            $data = Message::where([
                ["outlet_id" => $id_outlet],
                ["from" => $id_from],
                ["to"=> $id_to]
            ])->get();

            return response()->json($data,200);

        }catch(\Exception $e){

            return response()->json($e->getMessage(),500);

        }
        

        
    }

    // get all data message
    public function index(Request $req){
        try{

            $data = Message::where("outlet_id",$req->outlet)
                            ->where(function($query) use ($req) {
                                $query->where("from" , $req->from)
                                      ->orWhere("from" , $req->to);
                            })->where(function($query) use ($req) {
                                $query->where("to" , $req->from)
                                      ->orWhere("to" , $req->to);
                            })->get();
                        

            return response()->json($data);
        }
        catch(\Exception $e)
        {
            return response()->json($e->getMessage(),500);
        }
    }


    // Get 1 Data
    public function get($id)
    {
        try {

            // Query Data
            $data = Message::findOrFail($id)->load('vehicleType');

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }

    // Store Data
    public function store(Request $req)
    {
        // Validasi Data
        $validator = $this->validation($req);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Berhasil
        try {

            // Query Insert Data
            $message = Message::create($req->all());

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $message->id
            ]);

        } catch (\Exception $e) {
            
            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }
    
    // Delete Data
    public function delete($id)
    {
        try {

            // Delete Data
            Message::whereId($id)->delete();

            // Return Success Message
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menghapus Data!'
            ]);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
            
        }
    }

}
