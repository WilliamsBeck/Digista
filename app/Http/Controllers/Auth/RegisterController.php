<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\School;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function show()
    {
        return view('auth.register');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'school_id'   => ['required', Rule::exists('schools', 'id')],
            'class_level' => ['required', Rule::in(['10', '11', '12'])],
            'major'       => ['required', Rule::in(['IPA', 'IPS', 'Bahasa', 'Kejuruan/SMK', 'Lainnya'])],
            'email'       => ['required', 'email', 'max:255', 'unique:users,email'],
            'whatsapp'    => ['required', 'string', 'max:20'],
            'interest'    => ['required', Rule::in(['SI', 'TI', 'unsure'])],
            'password'    => ['required', 'confirmed', Password::min(8)],
        ], [
            'email.unique'       => 'Email ini sudah terdaftar. Silakan login.',
            'school_id.required' => 'Pilih asal sekolah dari daftar saran.',
            'school_id.exists'   => 'Sekolah tidak ditemukan. Pilih dari daftar saran.',
        ]);

        $school = School::with('district.regency')->findOrFail($data['school_id']);

        $user = User::create([
            'name'        => $data['name'],
            'email'       => $data['email'],
            'password'    => $data['password'],
            'role'        => 'student',
            'school_id'   => $school->id,
            'school'      => $school->name,
            'school_city' => $school->district?->regency?->name,
            'city'        => $school->district?->regency?->name,
            'class_level' => $data['class_level'],
            'major'       => $data['major'],
            'whatsapp'    => $data['whatsapp'],
            'interest'    => $data['interest'],
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('student.dashboard')
            ->with('status', 'Registrasi berhasil. Selamat datang, ' . $user->name . '!');
    }
}
