<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{


    //ambil data smua staff
    public function index()
    {

        try {
            $staff = User::where('role', 'staff')->get();

            return response()->json([

                'success' => true,
                'message' => 'Data staff berhasil diambil',
                'data' => $staff

            ], 200);

        } catch (\Exception $e) {

            return response()->json([

                'success' => false,
                'message' => 'Server Error',
                'data' => $e->getMessage()

            ], 500);

        }

    }

    //tambah staff
    public function store(Request $request)
    {

        try {

            // validasi
            $request->validate([
                'name' => 'required',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:6',
            ], [
                'name.required' => 'Nama wajib diisi',
                'email.required' => 'Email wajib diisi',
                'email.email' => 'Format email tidak valid',
                'email.unique' => 'Email sudah digunakan',
                'password.required' => 'Password wajib diisi',
                'password.min' => 'Password minimal 6 karakter',
            ]);

            // create staff
            $staff = User::create([

                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'staff'

            ]);

            return response()->json([

                'success' => true,
                'message' => 'Staff berhasil ditambahkan',
                'data' => $staff

            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {

            return response()->json([

                'success' => false,
                'message' => 'Validasi Error',
                'data' => $e->errors()

            ], 422);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Server Error',
                'data' => $e->getMessage()

            ], 500);

        }

    }

    //update staff
    public function update(Request $request, $id)
    {
        try {

            $staff = User::find($id);

            if (!$staff) {
                return response()->json([
                    'success' => false,
                    'message' => 'Staff tidak ditemukan',
                    'data' => null

                ], 404);

            }

            $staff->update([

                'name' => $request->name ?? $staff->name,
                'email' => $request->email ?? $staff->email,

            ]);

            return response()->json([

                'success' => true,
                'message' => 'Staff berhasil diupdate',
                'data' => $staff

            ], 200);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Server Error',
                'data' => $e->getMessage()

            ], 500);

        }

    }

    //hapus staff
    public function destroy($id)
    {
        try {
            $staff = User::find($id);

            if (!$staff) {

                return response()->json([

                    'success' => false,
                    'message' => 'Staff tidak ditemukan',
                    'data' => null

                ], 404);

            }

            $staff->delete();

            return response()->json([
                'success' => true,
                'message' => 'Staff berhasil dihapus',
                'data' => null

            ], 200);

        } catch (\Exception $e) {

            return response()->json([

                'success' => false,
                'message' => 'Server Error',
                'data' => $e->getMessage()

            ], 500);

        }

    }

    // detail staff
public function show($id)
{
    try {

        $staff = User::find($id);

        if (!$staff) {

            return response()->json([
                'success' => false,
                'message' => 'Staff tidak ditemukan',
                'data' => null
            ], 404);

        }

        return response()->json([
            'success' => true,
            'message' => 'Detail staff',
            'data' => $staff
        ], 200);

    } catch (\Exception $e) {

        return response()->json([
            'success' => false,
            'message' => 'Server Error',
            'data' => $e->getMessage()
        ], 500);

    }
}

}
