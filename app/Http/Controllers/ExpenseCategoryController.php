<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExpenseCategoryRequest;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ExpenseCategoryController extends Controller
{

    // datatable
    public function index(Request $req)
    {
        $data = ExpenseCategory::where([
            ['outlet_id', $req->outlet_id],
            ['is_general', 1]
        ]);
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->make(true);
    }

    public function fetch()
    {
        // Query Data
        $data = ExpenseCategory::all();
        // Return JSON
        return response()->json($data);
    }

    public function fetchByOutletId($outletId)
    {
        // Query Data
        $data = ExpenseCategory::where('outlet_id', $outletId)->get();
        // Return JSON
        return response()->json($data);
    }

    // get by id
    public function get(Request $req)
    {
        $data = ExpenseCategory::where('id', $req->id)->get();
        return response()->json($data);
    }

    // get by id
    public function getById(Request $req, $id)
    {
        $data = ExpenseCategory::where('is_general', 1)->find($id);
        if (!$data) {
            return response()->make('', 204);
        }
        return response()->json($data);
    }

    // fetch general expense_categories
    public function fetchGeneralCategories($outletId)
    {
        $data = ExpenseCategory::where([
            ['outlet_id', $outletId],
            ['is_general', 1]
        ])->get();
        return response()->json($data);
    }

    // store
    public function store(ExpenseCategoryRequest $req)
    {
        $data = new ExpenseCategory;
        $data->outlet_id = $req->outlet_id;
        $data->is_general = 1;
        $data->name = $req->name;
        $data->description = $req->description;
        $data->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menambah Data!',
            'id' => $data->id
        ]);
    }

    // update
    public function update(ExpenseCategoryRequest $req, $id)
    {
        $data = ExpenseCategory::find($id);
        if (!$data)
            return response()->make('', 204);
        $data->name = $req->name;
        $data->description = $req->description;
        $data->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Mengubah Data!',
            'id' => $data->id
        ]);
    }

    // delete
    public function delete($id)
    {
        $data = ExpenseCategory::find($id);
        if (!$data)
            return response()->make('', 204);
        $data->delete();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menghapus Data!'
        ]);
    }

}
