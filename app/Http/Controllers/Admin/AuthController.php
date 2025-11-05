<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'username'=>'required',
            'password'=>'required',
        ]);

        // Simple throttle: max 5 attempts per 10 minutes per ip+username
        $ip = $request->ip();
        $key = 'admin_login:' . $ip . ':' . $data['username'];
        $attempts = Cache::get($key, 0);
        if ($attempts >= 5) {
            return back()->withErrors(['username' => 'Muitas tentativas. Tente novamente mais tarde.']);
        }

        $admin = Admin::where('username', $data['username'])->first();
        if ($admin && Hash::check($data['password'], $admin->password)) {
            // successful login
            $request->session()->regenerate();
            $request->session()->put('admin_logged', true);
            $request->session()->put('admin_id', $admin->id);
            // clear attempts
            Cache::forget($key);
            // redirect to intended or dashboard
            $intended = $request->session()->pull('url.intended', route('admin.dashboard'));
            return redirect()->to($intended);
        }

        // failed login: increment attempts
        Cache::put($key, $attempts + 1, now()->addMinutes(10));
        return back()->withErrors(['username'=>'Credenciais inválidas']);
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['admin_logged','admin_id']);
        return redirect()->route('admin.login');
    }
}
