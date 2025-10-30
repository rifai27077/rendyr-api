<?php

namespace App\Http\Controllers;

use App\Helpers\Constant;
use App\Helpers\StorageHelper;
use App\Http\Requests\UserRequest;
use App\Models\CommissionXEmployee;
use App\Models\CommissionXProduct;
use App\Models\User;
use App\Models\UserXRole;
use Illuminate\Http\Request;
use App\Models\Employee;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManagerStatic as Image;

class UserController extends Controller
{

    private $filePath = "kasair/image/profile/default-profile.svg";

    // get cashier
    public function getCashierDataTable(Request $req)
    {
        $data = User::with('userXRole.role')->where([
            ['outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
            ['is_owner', 0]
        ])->whereHas('userXRole', function (Builder $query) {
            $query->where('role_id', Constant::$ROLE_CASHIER);
        });
        return DataTables::eloquent($data->orderBy('created_at', 'DESC'))
            ->addIndexColumn()
            ->addColumn('user_role_name', function ($data) {
                return $data->userXRole->role->name ?? '';
            })
            ->make(true);
    }

    // get delivery agent datatable
    public function getDeliveryAgentDataTable(Request $req)
    {
        $data = User::with('userXRole.role')->where([
            ['outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
            ['is_owner', 0]
        ])->whereHas('userXRole', function (Builder $query) {
            $query->where('role_id', Constant::$ROLE_STAFF);
        });
        return DataTables::eloquent($data->orderBy('created_at', 'DESC'))
            ->addIndexColumn()
            ->addColumn('user_role_name', function ($data) {
                return $data->userXRole->role->name ?? '';
            })
            ->make(true);
    }

    // datatable
    public function datatable(Request $req)
    {
        $data = User::with('role:role_id,name')
            ->select('users.*')
            ->where('outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0)->where('id', '!=', 2);
        // filter role_id
        if ($req->has('role_id') && $req->role_id != '')
            $data = $data->whereHas('userXRole', function (Builder $query) use ($req) {
                $query->where('role_id', $req->role_id);
            });
        // return datatable
        return DataTables::eloquent($data->orderBy('created_at', 'DESC'))
            ->addIndexColumn()
            ->make(true);
    }

    // Index Page
    public function index(Request $req)
    {
        $data = User::where([
            ['outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
            ['is_owner', 0]
        ]);
        $excepts = [$req->user_id, 2];
        if ($req->has('excepts') && $req->excepts != '')
            $excepts = array_merge($req->excepts, $excepts);
        $data = $data->whereNotIn('id', $excepts);
        if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '')
            $data = $data->whereBetween('created_at', [$req->startDate, $req->endDate]);
        if ($req->has('products') && $req->products != '') {
            $data = $data->whereDoesntHave('commissionXProduct', function (Builder $query) use ($req) {
                $query->whereIn('product_id', $req->products);
                if ($req->has('commission_id') && $req->commission_id != '')
                    $query = $query->where('commission_x_product.commission_id', '!=', $req->commission_id);
            });
        }
        if ($req->has('commission_id') && $req->commission_id != '' && !$req->has('purpose'))
            $data = $data->whereDoesntHave('commissionXEmployees', function (Builder $query) use ($req) {
                $query->where('commission_id', '!=', $req->commission_id);
            });
        // return datatable
        $data = $data->orderBy('created_at', 'DESC')->get();
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('user_role_name', function ($data) {
                return $data->userXRole->role->name ?? '';
            })
            ->editColumn('created_at', function ($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->make(true);
    }

    public function allRole(Request $req)
    {
        $data = User::where([
            ['outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
        ]);
        $excepts = [2, 3];
        
        if ($req->has('excepts') && $req->excepts != '')
            $excepts = array_merge($req->excepts, $excepts);
        $data = $data->whereNotIn('id', $excepts);
        if ($req->has('startDate') && $req->has('endDate') && $req->startDate != '' && $req->endDate != '')
            $data = $data->whereBetween('created_at', [$req->startDate, $req->endDate]);
        if ($req->has('products') && $req->products != '') {
            $data = $data->whereDoesntHave('commissionXProduct', function (Builder $query) use ($req) {
                $query->whereIn('product_id', $req->products);
                if ($req->has('commission_id') && $req->commission_id != '')
                    $query = $query->where('commission_x_product.commission_id', '!=', $req->commission_id);
            });
        }
        if ($req->has('commission_id') && $req->commission_id != '' && !$req->has('purpose'))
            $data = $data->whereDoesntHave('commissionXEmployees', function (Builder $query) use ($req) {
                $query->where('commission_id', '!=', $req->commission_id);
            });
        // return datatable
        $data = $data->orderBy('created_at', 'DESC')->get();
        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('user_role_name', function ($data) {
                return $data->userXRole->role->name ?? '';
            })
            ->editColumn('created_at', function ($data) {
                return date('d-m-Y', strtotime($data->created_at));
            })
            ->make(true);
    }

    // create
    public function store(UserRequest $req)
    {
        return DB::transaction(function () use ($req) {
            $user = new User;
            $filePath = $this->filePath;
            if ($req->hasFile('profile_image')) {
                $image = $req->file('profile_image');
                $imageName = time() . Str::slug($req->name) . '.' . $image->getClientOriginalExtension();
                $compressedImg = Image::make($image->getRealPath());
                $compressedImg->encode('jpg', 50);
                try {
                    // upload image s3
                    $filePath = StorageHelper::store("/images/profile/", $imageName, $compressedImg, true);
                } catch (\Exception $e) {
                    return response()->json([
                        'title' => 'warning',
                        'message' => 'Proses upload gambar gagal, harap coba lagi atau hubungi developer',
                        'exception' => $e->getMessage()
                    ], 422);
                }
            }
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
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Menambah Data!',
                'id' => $user->id
            ]);
        });
    }

    // update
    public function update(UserRequest $req, $id)
    {
        return DB::transaction(function () use ($req, $id) {
            $user = User::find($id);
            if (!$user)
                return response()->make('', 204);
            if ($req->hasFile('profile_image')) {
                // delete old image
                if ($user->profile_image !== $this->filePath) {
                    if (Storage::disk('s3')->exists($user->profile_image)) {
                        Storage::disk('s3')->delete($user->profile_image);
                    }
                }
                $image = $req->file('profile_image');
                $imageName = time() . Str::slug($req->name) . '.' . $image->getClientOriginalExtension();
                $compressedImg = Image::make($image->getRealPath());
                $compressedImg->encode('jpg', 50);
                try {
                    // upload image s3
                    $filePath = StorageHelper::store("/images/profile/", $imageName, $compressedImg, true);
                } catch (\Exception $e) {
                    return response()->json([
                        'title' => 'warning',
                        'message' => 'Proses upload gambar gagal, harap coba lagi atau hubungi developer',
                        'exception' => $e->getMessage()
                    ], 422);
                }
                $user->profile_image = $filePath;
            }
            // update user
            $user->outlet_id = $req->outlet_id;
            $user->name = $req->name;
            $user->email = $req->email;
            $user->phone = $req->has('phone') ? $req->phone : '';
            if ($req->has('password') && $req->password != "")
                $user->password = Hash::make($req->password);
            if ($req->has('absence_pin') && $req->absence_pin != "")
                $user->absence_pin = $req->absence_pin;
            $user->save();
            // update salary
            $employee = Employee::where('user_id', $user->id)->first();
            if ($employee) {
                $employee->salary = str_replace(['.', ','], ['', ''], $req->salary);;
                $employee->save();
            }
            // update role
            $userXRole = UserXRole::where('user_id', $id)->first();
            if ($userXRole) {
                $userXRole->outlet_id = $req->outlet_id;
                $userXRole->user_id = $user->id;
                $userXRole->role_id = $req->role_id;
                $userXRole->save();
            }
            // response
            return response()->json([
                'title' => 'success',
                'message' => 'Berhasil Mengubah Data!',
                'id' => $user->id
            ]);
        });
    }

    // set user fcm_token
    public function setFcmToken(Request $req, $id)
    {
        $user = User::find($id);
        if (!$user)
            return response()->make('', 204);
        $user->fcm_token = $req->has('fcm_token') ? $req->fcm_token : '';
        $user->save();
        // response
        return response()->json([
            'title' => 'success',
            'message' => 'Berhasil mengubah fcm token'
        ]);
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
            if ($user->profile_image != $this->filePath) {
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
        $data = User::with('role')->where('outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0);
        // search filter
        if ($req->has('search') && $req->search != '')
            $data = $data->where('name', 'LIKE', "%$req->search%");
        // role_id filter
        if ($req->has('role_id') && $req->role_id != '')
            $data = $data->whereHas('userXRole', function (Builder $query) use ($req) {
                $query->where('role_id', $req->role_id);
            });
        // get count
        $count = $data->count();
        // paginate
        if ($req->has('paginate') && $req->paginate == "true") {
            $req->page == 1 ? $skip = 0 : $skip = ($req->page - 1) * $req->limit;
            $data = $data->skip($skip)->take($req->limit)->get();
        } else {
            $data = $data->get();
        }
        // response
        return response()->json([
            'total_row' => $count,
            'data' => $data
        ]);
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
            ->addColumn('role_name', function ($data) {
                return $data->userXRole->role->name ?? '';
            })
            ->addColumn('salary', function ($data) {
                return $data->employee->salary ?? '';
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

    public function getName($id)
    {
        $data = User::select('id', 'name')->find($id);
        if (!$data)
            return response()->json(null, 204);
        return response()->json($data);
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
        $commissionXProduct = CommissionXProduct::where('product_id', $productId)
            ->whereHas('commission', function (Builder $query) {
                $query->where('is_online_reseller', 0);
            })
            ->get()
            ->pluck('commission_id');
        if (!$commissionXProduct)
            return response()->make('', 204);
        $commissionXEmployee = CommissionXEmployee::whereIn('commission_id', $commissionXProduct)
            ->whereHas('employee')
            ->with('employee')
            ->get()
            ->pluck('employee');
        return DataTables::of($commissionXEmployee)
            ->addIndexColumn()
            ->addColumn('role_name', function ($item) {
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
        $commissionXEmployee = CommissionXEmployee::whereIn('commission_id', $commissionXProduct)->whereHas('employee')->with('employee');
        if ($req->has('paginate') && $req->paginate == "true") {
            $req->page == 1 ? $skip = 0 : $skip = ($req->page - 1) * $req->limit;
            $commissionXEmployee = $commissionXEmployee->skip($skip)->take($req->limit)->get();
        } else {
            $commissionXEmployee = $commissionXEmployee->get();
        }
        // Return JSON
        return response()->json($commissionXEmployee->pluck('employee'));
    }

    public function fetchByCommissionProduct($productId, Request $req)
    {
        $commissionXProduct = CommissionXProduct::select('commission_id')
            ->where('product_id', $productId)->whereHas('commission', function (Builder $query) {
                $query->where('is_online_reseller', 0);
            })->get()->pluck('commission_id');
        $commissionXEmployee = CommissionXEmployee::select('employee_id')
            ->whereIn('commission_id', $commissionXProduct)->whereHas('employee')
            ->get()->pluck('employee_id');
        $data = User::with(
            'userXRole',
            'userXRole.role'
        )->whereIn('id', $commissionXEmployee);
        if ($req->has('search') && $req->search != '')
            $data = $data->where('name', 'like', "%$req->search%");
        $count = $data->count();
        if ($req->has('paginate') && $req->paginate == "true") {
            $req->page == 1 ? $skip = 0 : $skip = ($req->page - 1) * $req->limit;
            $data = $data->skip($skip)->take($req->limit)->get();
        } else
            $data = $data->get();
        $data = $data->transform(function ($item) {
            $item['role_name'] = $item->userXRole->role->name ?? '-';
            return collect($item)->forget('user_x_role');
        });
        // response
        return response()->json([
            'total_row' => $count,
            'data' => $data
        ]);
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
        $count = $data->count();
        if ($req->has('paginate') && $req->paginate == "true") {
            $req->page == 1 ? $skip = 0 : $skip = ($req->page - 1) * $req->limit;
            $data = $data->skip($skip)->take($req->limit)->get();
        } else
            $data = $data->get();
        $data = $data->transform(function ($item) {
            $item['role_name'] = $item->userXRole->role->name ?? '-';
            return collect($item)->forget('user_x_role');
        });
        // response
        return response()->json([
            'total_row' => $count,
            'data' => $data
        ]);
    }


    // fetch delivery agent
    public function fetchDeliveryAgent(Request $req)
    {
        $data = User::where([
            ['outlet_id', $req->has('outlet_id') ? $req->outlet_id : 0],
            ['is_owner', 0]
        ])
            ->whereHas('userXRole', function (Builder $query) {
                $query->where('role_id', Constant::$ROLE_STAFF);
            });
        // search
        if ($req->has('search') && $req->search != '')
            $data = $data->where('name', 'LIKE', "%$req->search%");
        // get count
        $count = $data->count();
        // paginate
        if ($req->has('paginate') && $req->paginate == "true") {
            $req->page == 1 ? $skip = 0 : $skip = ($req->page - 1) * $req->limit;
            $data = $data->skip($skip)->take($req->limit)->get();
        } else {
            $data = $data->get();
        }
        // response
        return response()->json([
            'total_row' => $count,
            'data' => $data
        ]);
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
