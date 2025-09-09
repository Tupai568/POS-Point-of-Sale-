<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $Users = User::all();
        confirmDelete('Hapus Data', 'Apakah yakin dihapus?', 'Hapus', 'Batal');
        return view('users.index', compact('Users'));
    }

    public function store(Request $request)
    {
        $id = $request->id;

        $validateData = $request->validate(
            [
                'email' => 'required|email|unique:users,email,' . $id,
                'name' => 'required',
            ],
            [
                'email.required' => 'Email harus diisi',
                'email.email' => 'Email tidak valid',
                'email.unique' => 'Email sudah terdaftar',
                'name.required' => 'Nama harus diisi',
            ],
        );

        if (!$id) {
            $validateData['password'] = Hash::make('12345678');
        }

        User::updateOrCreate(['id' => $id], $validateData);
        toast()->success('Data Berhasil Disimpan');
        return redirect()->route('users.index');
    }

    public function update(Request $request)
    {
        $user = User::find(Auth::id());

        $request->validate(
            [
                'old_password' => 'required',
                'password' => 'required|min:5|confirmed',
            ],
            [
                'old_password.required' => 'password lama harus diisi',
                'password.required' => 'password harus diisi',
                'password.min' => 'password min 5 karakter',
                'password.confirmed' => 'password tidak sama',
            ],
        );

        if (!Hash::check($request->old_password, $user->password)) {
            toast()->error('Password lama tidak sesuai');
            return redirect()->route('dashboard');
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        toast()->success('Password berhasil disimpan');
        return redirect()->back();
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'id' => 'required',
        ]);

        $user = User::findOrFail($request->id);

        $user->update([
            'password' => Hash::make('12345678'),
        ]);

        toast()->success('Password berhasil direset');
        return redirect()->back();
    }

    public function destroy(string $id)
    {
        if (Auth::id() == $id) {
            toast()->error('Tidak bisa menghapus diri sendiri');
            return redirect()->back();
        }

        $user = User::findOrFail($id);
        $user->delete();
        toast()->success('User Berhasil Dihapus');
        return redirect()->back();
    }
}
