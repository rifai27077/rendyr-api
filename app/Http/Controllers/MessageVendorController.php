<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Outlet;
use App\Models\User;
use App\Models\UserXRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Carbon;

class MessageVendorController extends Controller
{


    // Validation
    public function validation($req)
    {
        return Validator::make($req->all(), [
            'outlet_id_from' => 'required|numeric',
            'outlet_id_to' => 'required|numeric',
            'from' => 'required|numeric|exists:App\Models\User,id',
            'to' => 'required|numeric|exists:App\Models\User,id',
            'message' => 'required',
            
        ]);
    }

    // ================== vendor ==============
    public function findUser(Request $req)
    {
        try{
            $data = UserXRole::where('outlet_id',$req->id)->with(['user','role'])->get();
            return response()->json($data);
        }catch(\Exception $e)
        {
            return response()->json($e->getMessage(),500);
        }
    }

    public function getLatestMessage()
    {
        try{
            // $data = Message::where('outlet_id_to',1)->where('is_read',0)->with(["user"])->get();
            $dateStart = Carbon::now()->subDay(3)->startOfDay()->format('Y-m-d H:i:s');
                $dateEnd = Carbon::now()->endOfDay()->format('Y-m-d H:i:s');
            $data = Message::where('outlet_id_to',1)->whereBetween('created_at',[$dateStart,$dateEnd])->with(["user"])->get();

            return response()->json($data); 
        }catch(\Exception $e){
            return response()->json($e->getMessage(),500);
        }
        
    }

    // get all user where 
    public function getUserVendor($id)
    {
        try{
            $data = UserXRole::where("outlet_id",$id)->with(["user","role"])
                                ->orWhere("outlet_id",1)->with(["user","role"])->get();

            return response()->json([$data],200);
        }catch(\Exception $e){

            return response()->json($e->getMessage(),500);
        }
        
    }

    // get all user where 
    public function getUsername($id)
    {
        try{
            $data = UserXRole::where("user_id",$id)->with(["user","role","outlet"])->get();
           
            return response()->json([$data],200);
        }catch(\Exception $e){

            return response()->json($e->getMessage(),500);
        }
        
    }
    
    // get all user where 
    public function getUserOutlet($id)
    {
        try{
            $data = UserXRole::where("outlet_id",$id)->with(["user","role"])->get();

            return response()->json([$data],200);
        }catch(\Exception $e){

            return response()->json($e->getMessage(),500);
        }
        
    }

    // get outlet message
    public function getOutletMessage($outlet_from,$outlet_to,$id_from,$id_to)
    {
        try{
            $data = Message::where([
                ["outlet_from" => $outlet_from],
                ["outlet_to" => $outlet_to],
                ["from" => $id_from],
                ["to"=> $id_to]
            ])->get();

            return response()->json($data,200);

        }catch(\Exception $e){

            return response()->json($e->getMessage(),500);

        }
    }

    // get unique user for notification specific
    public function notifUser(Request $req)
    {
        try
        {
            $data = Message::where("is_read",0)->where("to",$req->user)->distinct()->get(["from","to"]);
            return response()->json($data,200);
        }
        catch(\Exception $e)
        {
            return response()->json($e->getMessage(),500);
        }
    }

    // get outlets
    public function getOutlet()
    {
        try{
            $data = Outlet::where('id','!=',1)->get();

            return response()->json($data,200);
        }catch(\Exception $e){
            return response()->json($e->getMessage(),500);
        }
    }

    public function getIsRead($id)
    {
        try{
            $data = Message::where('is_read',0)->where('to',$id)->get()->count();

            return response()->json($data);
        }catch(\Exception $e){
            return response()->json($e->getMessage(),500);
        }
    }

    
    // get all data message
    public function index(Request $req){
        try{
        
            $data = Message::where(function($query) use ($req) {
                                $query->where("outlet_id_from" , $req->outlet_from)
                                      ->orWhere("outlet_id_from" , $req->outlet_to);
                            })->where(function($query) use ($req) {
                                $query->where("outlet_id_to" , $req->outlet_to)
                                      ->orWhere("outlet_id_to" , $req->outlet_from);
                            })->where(function($query) use ($req) {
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
            $message = new Message;
            $message->outlet_id_from = $req->outlet_id_from;
            $message->outlet_id_to = $req->outlet_id_to;
            $message->from = $req->from;
            $message->to = $req->to;
            $message->message = $req->message;
            $message->is_read = $req->is_read;
            $message->save();
            

            // Return Success Message
            return response()->json([],200);

        } catch (\Exception $e) {
            
            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }

    // Update Data
    public function update(Request $req)
    {

        // Berhasil
        try {

            // Query Insert Data
           
                $res = Message::where("from",$req->user_id)
                                ->where("is_read",0)
                                ->update(array('is_read' => 1));
            
            // Return Success Message
            return response()->json($res,200);

        } catch (\Exception $e) {
            
            // Return Exception Message
            return response()->json($e->getMessage(), 500);

        }
    }
    
    // Delete Data
    // public function delete($id)
    // {
    //     try {

    //         // Delete Data
    //         Message::whereId($id)->delete();

    //         // Return Success Message
    //         return response()->json([
    //             'title' => 'success',
    //             'message' => 'Berhasil Menghapus Data!'
    //         ]);

    //     } catch (\Exception $e) {

    //         // Return Exception Message
    //         return response()->json($e->getMessage(), 500);
            
    //     }
    // }

}
