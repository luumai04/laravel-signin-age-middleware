<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    // Trả về view SignIn
    public function signIn()
    {
        return view('signin');
    }

    // Kiểm tra dữ liệu form
    public function checkSignIn(Request $request)
    {
        $username = $request->username;
        $password = $request->password;
        $repass   = $request->repass;
        $mssv     = $request->mssv;
        $lop      = $request->lopmonhoc;
        $gioitinh = $request->gioitinh;

        // Thông tin sinh viên làm bài (fix cứng theo đề)
        if (
            $username === 'LuuNgocMai' &&
            $password === '123456' &&
            $repass === '123456' &&
            $mssv === '0136367' &&
            $lop === '67PM2' &&
            $gioitinh === 'Nữ'
        ) {
            return "Đăng ký thành công!";
        }

        return "Đăng ký thất bại";
    }
}
