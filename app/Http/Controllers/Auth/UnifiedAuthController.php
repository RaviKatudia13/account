<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Employee;
use App\Models\Vendor;
use App\Models\SubscriptionClientList;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UnifiedAuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'user_type' => 'in:admin',
        ]);

        $credentials = $request->only('email', 'password');
        $userType = 'admin';

        // Authenticate based on user type
        if ($this->authenticateUser($credentials, $userType)) {
            $userData = $this->getUserData($credentials['email'], $userType);
            
            // Debug: Log the authentication success
            \Log::info('Unified Auth Success', [
                'user_type' => $userType,
                'user_id' => $userData->id,
                'email' => $userData->email,
            ]);
            
            // Store user type and user data in session for OTP verification
            session(['user_type' => $userType]);
            session(['user_data' => $userData]);
            session(['otp_user_id' => $userData->id]);
            
            // Generate and send OTP
            $code = rand(100000, 999999);
            
            // Store OTP in DB
            \Illuminate\Support\Facades\DB::table('login_otps')->updateOrInsert(
                ['user_id' => $userData->id],
                ['code' => $code, 'expires_at' => now()->addMinutes(10), 'created_at' => now(), 'updated_at' => now()]
            );
            
            // Send OTP email
            \Illuminate\Support\Facades\Mail::to($userData->email)->send(new \App\Mail\LoginOtpMail($code));
            
            // Redirect to OTP form
            return redirect()->route('auth.otp.form');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->withInput($request->only('email', 'user_type'));
    }

    protected function authenticateUser($credentials, $userType)
    {
        $user = User::where('email', $credentials['email'])->first();
        return $user && Hash::check($credentials['password'], $user->password);
    }

    protected function getUserData($email, $userType)
    {
        return User::where('email', $email)->first();
    }

    protected function redirectToDashboard($userType)
    {
        return redirect()->intended('/dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('landing');
    }
}
