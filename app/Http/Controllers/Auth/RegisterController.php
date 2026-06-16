<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    use RegistersUsers;

    protected $redirectTo = RouteServiceProvider::HOME;

    public function __construct()
    {
        $this->middleware('guest');
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name'         => ['required', 'string', 'max:255'],
            'email'        => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password'     => ['required', 'string', 'min:8', 'confirmed'],
            'omset'        => ['nullable', 'string'],
            'level'        => ['nullable', 'string'],
            'wa'           => ['nullable', 'string'],
            'jenisbisnis'    => ['nullable', 'string', 'max:255'], // ✅ Tambahan baru
            'provinsi_id'  => ['nullable', 'string'],
            'provinsi_nama'=> ['nullable', 'string'],
            'kota_id'      => ['nullable', 'string'],
            'kota_nama'    => ['nullable', 'string'],
        ]);
    }

    protected function create(array $data)
    {
        return User::create([
            'name'         => $data['name'],
            'email'        => $data['email'],
            'password'     => Hash::make($data['password']),
            'omset'        => $data['omset'] ?? null,
            'level'        => $data['level'] ?? null,
            'wa'           => $data['wa'] ?? null,
            'jenisbisnis'    => $data['jenisbisnis'] ?? null, // ✅ Tambahan baru
            'provinsi_id'  => $data['provinsi_id'] ?? null,
            'provinsi_nama'=> $data['provinsi_nama'] ?? null,
            'kota_id'      => $data['kota_id'] ?? null,
            'kota_nama'    => $data['kota_nama'] ?? null,
            'role'         => 'coach', // ubah sesuai kebutuhan
        ]);
    }
}
