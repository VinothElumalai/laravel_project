<?php

namespace App\Http\Controllers;

use App\Mail\WelcomeEmail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;



class AuthController extends Controller
{
    public function login()
    {
        return view('Auth.login');
    }

    public function authenticate(Request $request)
    {
       $credentials = $request->validate(
    [
        'email' => 'required|email|exists:users,email',
        'password' => 'required',
    ],
    [
        'email.required' => 'Please enter your email.',
        'email.email' => 'Please enter a valid email address.',
        'email.exists' => 'Invalid Email address.',
        'password.required' => 'Please enter your password.',

    ]
    );
    $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()
                ->withErrors([
                    'email.exists' => 'Email not found.',
                ])
                ->withInput();
        }

        // Check password
        if (!Hash::check($request->password, $user->password)) {
            return back()
                ->withErrors([
                    'password' => 'Incorrect password.',
                ])
                ->withInput();
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect('/');
        }

        // return back()->withErrors([
        //     'email' => 'The provided credentials do not match our records.',
        // ])->onlyInput('email');
    }

    public function register()
    {
        return view('Auth.register');
    }

    public function store(Request $request)
    {
        // $data = $request->validate([
        //     'name' => ['required', 'string', 'max:255'],
        //     'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
        //     'password' => ['required', 'string', 'min:8', 'confirmed'],
        // ]);
         $data =  $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:8|confirmed',

    ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);

        // Mail::to($user->email)->send(new WelcomeEmail);

        return redirect('/');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        return Redirect('login');
    }
     public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    // Send Reset Link
    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email.',
            'email.exists' => 'Email not found.',
        ]);
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()
                ->withErrors([
                    'email.exists' => 'Email not found.',
                ])
                ->withInput();
        }

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with('success', 'Password reset link has been sent to your email.')
            : back()->withErrors(['email' => __($status)]);
    }

    // Reset Password Page
    public function showResetPassword(Request $request,$token)
    {
        return view('auth.reset-password', [
            'token' => $token,
             'email' => $request->email,
        ]);
    }

    // Update Password
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:8',
        ]);

        $status = Password::reset(
            $request->only(
                'email',
                'password',
                'password_confirmation',
                'token'
            ),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect('/login')->with('success', 'Password reset successfully.')
            : back()->withErrors(['email' => __($status)]);
    }
}
