<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(){
        $data = [
            'title'          => 'Data User',
            'menuAdminUser'  => 'active',
            'user'           => User::get(),
        ];
        return view ('admin/user/index',$data);
    }

    public function create(){
        $data = [
            'title'          => 'Tambah Data User',
            'menuAdminUser'  => 'active',
        ];
        return view ('admin/user/create',$data);
    }

    public function store(Request $request){
        $request->validate([
            'id'             => 'required|unique:users,id',
            'nama'           => 'required',
            'email'          => 'required|unique:users,email',
            'jabatan'        => 'required',
            'is_tunggakan'   => 'required|in:0,1',
            'password'       => 'required|confirmed|min:8',
        ],[
            'id.required'        => 'No Absen Harap Diisi',
            'id.unique'          => 'No Absen Ini Sudah Terisi',
            'nama.required'      => 'Nama Harap Diisi',
            'email.required'     => 'Email Harap Diisi',
            'email.unique'       => 'Pengguna Lain Sudah Menggunakan Email Ini',
            'jabatan.required'   => 'Jabatan Harap Dipilih',
            'is_tunggakan.required' => 'Tunggakan Harap Dipilih',
            'password.required'  => 'Password Harap Diisi',
            'password.confirmed' => 'Password Harus Sama',
            'password.min'       => 'Password Minimal 8 Karakter',
        ]);

        $user = new User;
        $user->id              = $request->id;
        $user->nama            = $request->nama;
        $user->email           = $request->email;
        $user->jabatan         = $request->jabatan;
        $user->password        = Hash::make($request->password);
        $user->is_tunggakan    = $request->is_tunggakan;
        $user->jumlah_tunggakan = $request->is_tunggakan == 1 ? ($request->jumlah_tunggakan ?? 0) : null;
        $user->save();

        return redirect()->route('user')->with('success','Data Berhasil Ditambahkan');
    }

    public function edit($id){
        $data = [
            'title'          => 'Edit Data User',
            'menuAdminUser'  => 'active',
            'user'           =>  User::findOrFail($id),
        ];
        return view ('admin/user/edit',$data);
    }  
    
    public function update(Request $request, $id){
        $request->validate([
            'id'             => 'required',
            'nama'           => 'required',
            'email'          => 'required|unique:users,email,' .$id,
            'jabatan'        => 'required',
            'is_tunggakan'   => 'required|in:0,1',
            'password'       => 'nullable|confirmed|min:8',
        ],[
            'id.required'        => 'No Absen Harap Diisi',
            'nama.required'      => 'Nama Harap Diisi',
            'email.required'     => 'Email Harap Diisi',
            'email.unique'       => 'Pengguna Lain Sudah Menggunakan Email Ini',
            'jabatan.required'   => 'Jabatan Harap Dipilih',
            'is_tunggakan.required' => 'Tunggakan Harap Dipilih',
            'password.confirmed' => 'Password Harus Sama',
            'password.min'       => 'Password Minimal 8 Karakter',
        ]);

        $user = User::findOrFail($id);
        $user->id       = $request->id;
        $user->nama     = $request->nama;
        $user->email    = $request->email;
        $user->jabatan  = $request->jabatan;

        if ($request->filled('password')){
            $user->password  = Hash::make($request->password);
        }

        $user->is_tunggakan    = $request->is_tunggakan;
        $user->jumlah_tunggakan = $request->is_tunggakan == 1 ? ($request->jumlah_tunggakan ?? 0) : null;

        $user->save();

        return redirect()->route('user')->with('success','Data Berhasil Di Edit');
    }

    public function destroy($id){
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('user')->with('success','Data Berhasil Di Hapus');
    }
}