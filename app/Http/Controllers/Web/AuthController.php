<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Validate input
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Call API login safely
        try {
            $response = Http::timeout(5)->post(
                'http://127.0.0.1/laravelpelatihan/api/login',
                $credentials
            );
        } catch (\Exception $e) {
            return back()->withErrors([
                'email' => 'API server is not reachable'
            ]);
        }

        // 3️⃣ Handle failed login
        if ($response->failed()) {
            return back()->withErrors([
                'email' => 'Invalid email or password'
            ]);
        }
        
        $data = $response->json();

        // 5️⃣ Store session locally (WEB ONLY)
        session([
            'api_token' => $data['token'],
            'user' => $data['user'],
            'logged_in' => true,
        ]);

        return redirect()->route('home');
    }

    public function logout()
    {
        session()->flush();
        return redirect('/login');
    }

    
}
