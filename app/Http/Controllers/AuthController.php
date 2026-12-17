<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function form(Request $request)
    {
        if ($request->filled('jadwal')) {
            $request->session()->put('pending_schedule', Schedule::findOrFail($request->integer('jadwal'))->id);
        }

        return view($request->routeIs('register') ? 'auth.register' : 'auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email', 'password' => 'required|string', 'role' => 'required|in:pemesan,petugas',
        ]);
        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages(['email' => 'Email, password, atau peran tidak sesuai.']);
        }
        $request->session()->regenerate();
        $schedule = $request->session()->pull('pending_schedule');
        $staff = $request->user()->isStaff();
        $intended = $request->session()->get('url.intended', '');
        if (str_starts_with($intended, url('/petugas').'/') !== $staff) {
            $request->session()->forget('url.intended');
        }
        if ($staff) {
            return redirect()->intended(route('staff.transactions'));
        }

        return $schedule ? to_route('bookings.create', $schedule) : redirect()->intended(route('schedules.index'));
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'identity_number' => ['required', 'regex:/^[0-9]{16}$/', 'unique:users'],
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|max:72',
            'terms' => 'accepted',
        ], ['identity_number.regex' => 'Nomor identitas harus terdiri dari 16 digit.']);
        unset($data['terms']);
        User::create($data);

        return to_route('login')->with('success', 'Registrasi berhasil, silakan masuk')->withInput($request->only('email'));
    }

    public function forgot(Request $request)
    {
        $email = $request->validate(['email' => 'required|email']);
        Password::sendResetLink($email);

        return to_route('login')->with('success', 'Jika email terdaftar, tautan reset telah dikirim.');
    }

    public function reset(Request $request)
    {
        $data = $request->validate(['email' => 'required|email', 'token' => 'required|string', 'password' => 'required|string|min:8|max:72|confirmed']);
        $status = Password::reset($data, function (User $user, string $password) {
            $user->password = $password;
            $user->setRememberToken(Str::random(60));
            $user->save();
            event(new PasswordReset($user));
        });

        return $status === Password::PasswordReset
            ? to_route('login')->with('success', 'Password berhasil diubah.')
            : back()->withErrors(['email' => 'Tautan tidak valid atau sudah kedaluwarsa.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('login');
    }
}
