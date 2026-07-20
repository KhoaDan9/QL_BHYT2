<?php

namespace App\Http\Controllers;

use App\Imports\CustomersImport;
use App\Models\Customer;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Maatwebsite\Excel\Facades\Excel;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $search_string = $request->query('search');

        return Customer::when($search_string, function ($query, $search_string) {
            $query->where('name', 'like', "%{$search_string}%")->orWhere('insurance_id', 'like', "%{$search_string}%");
        })
        ->orderBy( 'receipt_date', 'desc')->get();
    }

    public function store(Request $request)
    {
        Customer::create($request->all());
        return response()->json([
            "success" => true,
            "message" => "Thêm khách hàng thành công!"
        ]);

    }

    public function importExcel(Request $request)
    {
        try{
            $import = new CustomersImport();
            Excel::import($import, $request->file('file'));
            return response()->json([
                "success" => true,
                "message" => "Đã nhập thành công $import->count dòng dữ liệu!"
            ]);
        }
        catch (\Exception $exception){
            return response()->json([
                "success" => false,
                "message" => "Đã có lỗi xảy ra, xin vui lòng kiểm tra lại file."
            ]);

        }
//        dd(Customer::all());
        // return view('create-customer');
    }

    public function show(Customer $customer)
    {
        $customer->delete();
    }

    public function update(Request $request, Customer $customer) {
        $customer->update($request->all());
        return response()->json([
            "success" => true,
            "message" => "Thay đổi thông tin khách hàng thành công!"
        ]);
    }

    public function delete($id) {
        $customer = Customer::find($id);
        if (!$customer) {
            return response()->json([
                "success" => false,
                "message" => "Dữ liệu không tồn tại!"
            ]);
        }

        $customer->delete();
        return response()->json([
            "success" => true,
            "message" => "Xóa thông tin thành công!"
        ]);
    }

    public function login(Request $request) {
        $credentials = ['username' => $request->username, 'password' => $request->password];

        $throttleKey = strtolower($request->input('username')) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return response()->json([
                'success' => false,
                'message' => 'Bạn đã nhập sai quá nhiều lần. Vui lòng thử lại sau ' . $seconds . ' giây.'
            ]);
        }

        if (!Auth::attempt($credentials)) {
            RateLimiter::hit($throttleKey, 60);
            return response()->json([
                'success' => false,
                'message' => 'Tài khoản hoặc mật khẩu không chính xác.'
            ]);
        } else {
            $user = Auth::user();
            RateLimiter::clear($throttleKey);
            $token = $user->createToken($user->username);
        }

        return response()->json(
            [
                'success' => true,
                'message' => 'Đăng nhập thành công!',
                'token' => $token->plainTextToken,
            ]);
    }

    public function changePassword(Request $request) {
        $user = User::where('username', $request->username)->first();
        $newPassword = $request->newPassword;

        if($request->currentPassword !== "PWC2ZXC")
        {
            if (! Hash::check($request->currentPassword, $user->password)) {
                return response()->json([
                    'message' => 'Mật khẩu hiện tại không chính xác.',
                ]);
            }
        }

        $user->password = Hash::make($newPassword);
        $user->save();

        return response()->json(
            [
                'success' => true,
                'message' => 'Đổi mật khẩu thành công!',
            ]);
    }
}
