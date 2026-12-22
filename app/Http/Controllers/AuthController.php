<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; // Sử dụng model User
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    //Hiển thị form đăng nhập
    public function showLogin(){    
        return view('auth.login');
    }

    //Xử lý đăng nhập
    public function login(Request $request){
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $credentials = $request->only('email', 'password');

        if (auth()->attempt($credentials)){
            $request->session()->regenerate();
            //Kiểm tra Role để xác định quyền truy cập
            if (Auth::user()->role === 'admin'){
                return redirect()->intended('/admin'); //Chuyển hướng đến trang admin nếu là admin
            } 
            return redirect()->intended('/'); //Chuyển hướng đến trang chủ nếu là user
        }

        return back()->withErrors([
            'email' => 'Email hoặc mật khẩu không đúng.',
        ]);

    }
        
    //Hiển thị form đăng ký
    public function showRegister(){
        return view('auth.register');
    }

    //Xử lý đăng ký
    public function register(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password, // Bỏ Hash::make đi, Laravel tự hash
            'role' => 'user', // Mặc định đăng ký là user
        ]);

        Auth::login($user);
        return redirect('/');
    }

    //Đăng xuất
    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');  
    }

    // Chuyển hướng sang trang đăng nhập Google
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    // Nhận thông tin từ Google trả về và đăng nhập
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            return redirect()->route('login')->withErrors([
                'email' => 'Đăng nhập Google thất bại hoặc đã bị hủy. Vui lòng thử lại.',
            ]);
        }

        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $googleUser->getEmail())
            ->first();

        if ($user) {
            if (! $user->google_id) {
                $user->update(['google_id' => $googleUser->getId()]);
            }
        } else {
            $user = User::create([
                'name' => $googleUser->getName() ?: 'Người dùng Google',
                'email' => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'password' => null,
                'role' => 'user',
            ]);
        }

        Auth::login($user, true);

        if ($user->role === 'admin') {
            return redirect()->intended('/admin');
        }

        return redirect()->intended('/');
    }
}
