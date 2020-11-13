<?php

namespace App\Http\Controllers;


use App\Models\Tables;
use Illuminate\Http\Request;
use GuzzleHttp\Psr7\Response;
use Illuminate\View\Component;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;

class TablesController extends Controller
{

    // Validation
    public function validation($req)
    {
        return Validator::make($req->all(), [
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'table_name' => 'required|min:3',
            'table_amount' => 'required'
        ]);
    }

    // list table
    public function list($id)
    {
        try{
            // Query Data
            $data = Tables::where('outlet_id',$id)->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($data) {
                    $url = 'table';
                    return view('component.action_column', compact('data', 'url'))->render();
                })
                ->removeColumn('id')
                ->rawColumns(['action'])
                ->make(true);

        }catch(\Exception $e){

            return response()->json($e->getMessage(),500);
        }
    }

    // Get all tables
    public function index(){
        try{
            $data = Tables::all();

            return response()->json($data);
        }catch(\Exception $e){
            return response()->json($e->getMessage(),500);
        }
    }

    public function get($id)
    {
        try {

            // Query Data
            $data = Tables::findOrFail($id);

            // Return JSON
            return response()->json($data);

        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
            
        }
    }

    // store table
    public function store(Request $req)
    {
        // Validasi Data
        $validator = $this->validation($req);

        // Gagal
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        
        try{

            if(isset($req->floor_name)){
                for($i = 1;$i<=$req->table_amount;$i++){
                    $table = new Tables;
                    $table->outlet_id = $req->outlet_id;
                    $table->name = $req->table_name.' '.$i;
                    $table->floor = $req->floor_name;
                    $table->save();
                }
            }else{
                for($i = 1;$i<=$req->table_amount;$i++){
                $table = new Tables;
                    $table->outlet_id = $req->outlet_id;
                    $table->name = $req->table_name.' '.$i;
                    $table->save();
                }
            }
            

            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data'
            ],200);
            
            
        }catch(\Exception $e){
            return response()->json($e->getMessage(),500);
        }
    }

    public function update(Request $req,$id)
    {
        try{
            $tables = Tables::where('id',$id)->get();
            $tables->update($req->except('_method'));

            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $tables->id
            ],200);
            
        }catch(\Exception $e){
            return response()->json($e->getMessage(),500);
        }
        
    }

    public function delete($id)
    {
        try{
            $tables = Tables::where('id',$id);
            $tables->delete();
    
            return response()->json([
                    'title' => 'success',
                    'message' => 'Berhasil Menghapus Data!',
            ],200);
        }catch(\Exception $e){
            return response()->json($e->getMessage(),500);
        }
    }



}