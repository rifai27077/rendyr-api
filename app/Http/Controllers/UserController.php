<?php

namespace App\Http\Controllers;

use App\Helpers\Constant;
use App\Models\CommissionXEmployee;
use App\Models\CommissionXProduct;
use App\Models\User;
use App\Models\UserXRole;
use Illuminate\Http\Request;
use App\Models\Employee;
use Carbon\Carbon;
use App\Models\Commission;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Intervention\Image\ImageManagerStatic as Image;

class UserController extends Controller
{

    private $pengantarRoleId = 3;

    // Validation
    private function validation($req, $id = null)
    {
        $rules = [
            'outlet_id' => 'required|numeric|exists:App\Models\Outlet,id',
            'role_id' => 'required|exists:App\Models\Role,id',
            'profile_image' => 'nullable|mimes:jpeg,jpg,png|max:3072',
            'name' => 'required|min:3',
            'email' => 'required|email:rfc,dns|unique:users,email,NULL,id,deleted_at,NULL',
            'password' => 'required|min:3',
            'absence_pin' => 'required|digits:6',
            'salary' => Rule::requiredIf($req->has('role_id') && $req->role_id != 1),
            'phone' => 'required|numeric',
            'description' => 'nullable'
        ];
        if ($id) {
            $rules['email'] = 'required|email:rfc,dns|unique:users,email,' . $id . ',id,deleted_at,NULL';
            $rules['password'] = 'nullable';
            $rules['absence_pin'] = 'nullable';
        }
        return Validator::make($req->all(), $rules, [
            'required' => 'Kolom :attribute tidak boleh kosong',
            'min' => 'Kolom :attribute minimal 3 digit',
            'numeric' => 'Kolom :attribute harus berupa angka',
            'email' => 'Email tidak valid',
            'unique' => 'Email sudah terdaftar',
            'digits' => 'Kolom :attribute harus 6 digit',
            'mimes' => ':attribute harus berformat JPEG, JPG, PNG',
            'profile_image.max' => 'Ukuran maksimal :attribute 3Mb'
        ], [
            'name' => 'nama',
            'role_id' => 'peran',
            'profile_image' => 'foto profil',
            'absence_pin' => 'pin absensi',
            'salary' => 'gaji',
            'phone' => 'telepon'
        ]);
    }

    // Get Agent DataTable
    public function getDeliveryAgentDataTable(Request $req)
    {
        try {
            $data = User::where([
                ['outlet_id', $req->outlet_id],
                ['is_owner', 0]
            ])->whereHas('userXRole', function (Builder $query) {
                $query->where('role_id', 3);
            });
            return DataTables::eloquent($data->orderBy('created_at', 'DESC'))
                ->addIndexColumn()
                ->addColumn('user_role_name', function ($data) {
                    return $data->userXRole->role->name ?? '';
                })
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Index Page
    public function index(Request $req)
    {
        try {
            $data = User::where([
                ['outlet_id', $req->outlet_id],
                ['id', '!=', $req->user_id],
                ['is_owner', 0]
            ]);
            // filter date
            if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '') {
                $data->whereBetween('created_at', [$req->startDate, $req->endDate]);
            }
            if ($req->has('excepts') && $req->excepts != '') {
                $data = $data->whereNotIn('id', $req->excepts);
            }
            if ($req->has('products') && $req->products != '') {
                $data = $data->whereDoesntHave('commissionXProduct', function (Builder $query) use ($req) {
                    $query->whereIn('product_id', $req->products);
                });
            }
            // return datatable
            return DataTables::of($data->orderBy('created_at', 'DESC')->get())
                ->addIndexColumn()
                ->addColumn('user_role_name', function ($data) {
                    return $data->userXRole->role->name ?? '';
                })
                ->editColumn('created_at', function ($data) {
                    return date('d-m-Y', strtotime($data->created_at));
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }


    // create
    public function store(Request $req)
    {
        $validator = $this->validation($req);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        try {
            $user = new User;
            $filePath = "kasair/image/profile/default-profile.svg";
            // upload image s3
            $dt = Carbon::now();
            $year = Carbon::parse($dt)->format('Y');
            $month = Carbon::parse($dt)->format('m');
            if ($req->hasFile('profile_image')) {
                $image = $req->file('profile_image');
                $imageName = time() . Str::slug($req->name) . '.' . $image->getClientOriginalExtension();
                $compressedImg = Image::make($image->getRealPath());
                $compressedImg->encode('jpg', 50);
                $filePath = "kasair/" . $year . "/" . $month . "/images/profile/" . $imageName;
                Storage::disk('s3')->put($filePath, $compressedImg);
            }
            $user = DB::transaction(function () use ($user, $req, $filePath) {
                // insert user
                $user->outlet_id = $req->outlet_id;
                $user->is_owner = 0;
                $user->name = $req->name;
                $user->email = $req->email;
                $user->phone = $req->phone;
                $user->password = Hash::make($req->password);
                $user->absence_pin = $req->absence_pin;
                $user->is_active = 1;
                $user->profile_image = $filePath;
                $user->save();

                // insert salary
                if ($req->role_id != Constant::$ROLE_OWNER) {
                    $employee = new Employee;
                    $employee->user_id = $user->id;
                    $employee->npwp = Str::random(6);
                    $employee->salary = str_replace(['.', ','], ['', ''], $req->has('salary') ? $req->salary : 0);
                    $employee->save();
                }

                // insert role
                $userXRole = new UserXRole;
                $userXRole->outlet_id = $req->outlet_id;
                $userXRole->user_id = $user->id;
                $userXRole->role_id = $req->role_id;
                $userXRole->save();
                return $user;
            });
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $user->id
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // update
    public function update(Request $req, $id)
    {

        $validator = $this->validation($req, $id);
        if ($validator->fails()) return response()->json($validator->errors(), 422);
        try {
            $user = User::findOrFail($id);
            $filePath = $user->profile_image;
            // upload image s3
            if ($req->hasFile('profile_image')) {
                // delete old image
                if ($filePath !== 'kasair/image/profile/default-profile.svg') {
                    if (Storage::disk('s3')->exists($filePath)) {
                        Storage::disk('s3')->delete($filePath);
                    }
                }
                $dt = Carbon::now();
                $year = Carbon::parse($dt)->format('Y');
                $month = Carbon::parse($dt)->format('m');
                $image = $req->file('profile_image');
                $imageName = time() . Str::slug($req->name) . '.' . $image->getClientOriginalExtension();
                $user->profile_image = $imageName;
                $compressedImg = Image::make($image->getRealPath());
                $compressedImg->encode('jpg', 50);
                $filePath = "kasair/" . $year . "/" . $month . "/images/profile/" . $imageName;
                Storage::disk('s3')->put($filePath, $compressedImg);
            }
            $user = DB::transaction(function () use ($user, $req, $id, $filePath) {
                // update user
                $user->outlet_id = $req->outlet_id;
                $user->name = $req->name;
                $user->email = $req->email;
                $user->phone = $req->has('phone') ? $req->phone : '';
                $user->profile_image = $filePath;
                $user->save();

                // update salary
                $employee = Employee::where('user_id', $user->id)->first();
                $employee->salary = str_replace(['.', ','], ['', ''], $req->salary);;
                $employee->save();

                // update role
                $userXRole = UserXRole::where('user_id', $id)->first();
                $userXRole->outlet_id = $req->outlet_id;
                $userXRole->user_id = $user->id;
                $userXRole->role_id = $req->role_id;
                $userXRole->save();
                return $user;
            });
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $user->id
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // delete
    public function delete(Request $req, $id)
    {
        DB::transaction(function () use ($id) {
            $user = User::find($id);
            if (!$user) {
                return response()->make('', 204);
            }
            // delete image
            if ($user->profile_image != 'kasair/image/profile/default-profile.svg') {
                if (Storage::disk('s3')->exists($user->profile_image)) {
                    Storage::disk('s3')->delete($user->profile_image);
                }
            }
            // delete salary
            $employee = Employee::where('user_id', $id);
            if ($employee) $employee->delete();
            // delete role
            $userXRole = UserXRole::where('user_id', $id);
            if ($userXRole) $userXRole->delete();
            // delete user
            $user->delete();
        });
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil Menghapus Data!',
        ]);
    }

    // Get All User Based on `outlet_id`
    public function fetch(Request $req)
    {
        try {

            // Query Data
            $data = User::where('outlet_id', $req->outlet_id)->get();

            // Return JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // get user for payroll
    public function getForPayrollDatatable(Request $req)
    {
        $data = User::with('userXRole.role:id,name')
            ->select('id', 'name', 'profile_image')
            ->where('outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0)
            ->whereHas('userXRole', function (Builder $query) {
                $query->where('role_id', '!=', 1);
            })
            ->whereDoesntHave('payroll', function (Builder $query) use ($req) {
                if ($req->has('payroll_date') && $req->payroll_date != "") {
                    $query->whereMonth('period', date('m', strtotime($req->payroll_date)))
                        ->whereYear('period', date('Y', strtotime($req->payroll_date)));
                }
            });
        return DataTables::eloquent($data)
            ->addIndexColumn()
            ->addColumn('role_name', function($data) {
                return $data->userXRole->role->name ?? '';
            })
            ->addColumn('salary', function($data) {
                return $data->employee->salary;
            })
            ->make(true);

    }

    // Get User Who is not Paid Yet This Month
    public function getUserToPaid(Request $req)
    {
        try {

            // Get User
            $data = User::where('outlet_id', $req->outlet_id)->whereHas('userXRole', function (Builder $query) {
                // Where Role Is Not Owner
                $query->where('role_id', '!=', 1);
            })->whereDoesntHave('payroll', function (Builder $query) use ($req) {
                $query->whereMonth('period', date('m', strtotime($req->period)))
                    ->whereYear('period', date('Y', strtotime($req->period)));
            })->select('name', 'id')->with('userXRole.role:id,name')->get();

            // Return Response JSON
            return response()->json($data);
        } catch (\Exception $e) {

            // Return Exception Message
            return response()->json($e->getMessage(), 500);
        }
    }

    // get
    public function get($id)
    {
        try {
            $data = User::with('userXRole:user_id,role_id', 'employee:user_id,salary', 'userXRole.role')->find($id);
            if (!$data) {
                return response()->make('', 204);
            }
            // response
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // get employee datatable
    public function getEmployeeDataTable(Request $req)
    {
        // query
        $data = User::where([
            ['outlet_id', $req->outlet_id],
            ['is_owner', 0]
        ])->whereHas('userXRole', function (Builder $query) {
            $query->where('role_id', '!=', 1);
        });
        return DataTables::of($data->get())
            ->addIndexColumn()
            ->addColumn('role_name', function ($item) {
                return $item->userXRole->role->name ?? 'Kesalahan';
            })
            ->make(true);
    }

    // get user employee for product commission datatable
    public function getCommissionByProduct($productId)
    {
        $commissionXProduct = CommissionXProduct::where('product_id', $productId)->whereHas('commission', function (Builder $query) {
            $query->where('is_online_reseller', 0);
        })->get()->pluck('commission_id');
        if (!$commissionXProduct) {
            return response()->make('', 204);
        }
        $commissionXEmployee = CommissionXEmployee::whereIn('commission_id', $commissionXProduct)
            ->with('employee')->get()->pluck('employee');
        return DataTables::of($commissionXEmployee)
            ->addIndexColumn()
            ->addColumn('role_name', function (User $item) {
                return $item->userXRole->role->name ?? 'Kesalahan';
            })
            ->make(true);
    }

    // fetch user employee for product commission
    public function fetchCommissionByProduct($productId, Request $req)
    {
        $commissionXProduct = CommissionXProduct::where('product_id', $productId)->whereHas('commission', function (Builder $query) {
            $query->where('is_online_reseller', 0);
        })->get()->pluck('commission_id');
        $commissionXEmployee = CommissionXEmployee::whereIn('commission_id', $commissionXProduct)->with('employee');
        if ($req->has('paginate') && $req->paginate == "true") {
            $req->page == 1 ? $skip = 0 : $skip = ($req->page - 1) * $req->limit;
            $commissionXEmployee = $commissionXEmployee->skip($skip)->take($req->limit)->get();
        } else {
            $commissionXEmployee = $commissionXEmployee->get();
        }
        // Return JSON
        return response()->json($commissionXEmployee->pluck('employee'));
    }

    // fetch all employee
    public function fetchEmployee(Request $req)
    {
        // query
        $data = User::where([
            ['outlet_id', $req->outlet_id],
            ['name', 'LIKE', "%$req->search%"],
            ['is_owner', 0]
        ])->whereHas('userXRole', function (Builder $query) {
            $query->where('role_id', '!=', 1);
        });
        if ($req->has('paginate') && $req->paginate == "true") {
            $req->page == 1 ? $skip = 0 : $skip = ($req->page - 1) * $req->limit;
            $data = $data->skip($skip)->take($req->limit)->get();
        } else {
            $data = $data->get();
        }
        // Return JSON
        return response()->json($data->transform(function ($item) {
            $item['role_name'] = $item->userXRole->role->name ?? 'kesalahan';
            return collect($item)->forget('user_x_role');
        }));
    }


    // fetch delivery agent
    public function fetchDeliveryAgent(Request $req)
    {
        try {
            $data = User::where([
                ['outlet_id', $req->outlet_id],
                ['name', 'LIKE', "%$req->search%"]
            ])->whereHas('userXRole', function (Builder $query) {
                $query->where('role_id', $this->pengantarRoleId);
            });
            // get count
            $count = $data->count();
            // paginate
            if ($req->has('paginate') && $req->paginate == "true") {
                $req->page == 1 ? $skip = 0 : $skip = ($req->page - 1) * $req->limit;
                $data = $data->skip($skip)->take($req->page)->get();
            } else {
                $data = $data->get();
            }
            // Return JSON
            return response()->json([
                'total_row' => $count,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

    // Index Page
    public function getByEmployee(Request $req)
    {
        try {
            $data = User::where([
                ['outlet_id', $req->outlet_id],
            ])->has('employee');

            // Query Data
            return DataTables::of($data->orderBy('created_at', 'DESC')->get())
                ->addIndexColumn()
                // ->addColumn('action', function ($data) use ($req) {
                //     $url = 'user';
                //     $outlet_id = $req->outlet_id;
                //     return view('component.user_management_action_column', compact('data', 'url', 'outlet_id'))->render();
                // })
                ->addColumn('name', function ($data) {
                    return $data->name;
                })
                ->addColumn('role_name', function ($data) {
                    return $data->userXRole->role->name;
                })
                ->make(true);
        } catch (\Exception $e) {
            return response()->json($e->getMessage(), 500);
        }
    }

}
