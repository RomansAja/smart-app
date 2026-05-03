<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Validator;

use App\Helpers\ResponseFormatter;

class UserController extends Controller
{
    /**
     * GET ALL
     */
    public function getAllUser(Request $request)
    {
        try {
            $limit = min($request->input('limit', 10), 100); // Batasi inputan user maksimal 100 dengan default 10

            $user = User::with(['position'])->paginate($limit);

            return ResponseFormatter::success(
                $user,
                message: 'Data Konsultasi berhasil diambil'
            );

        } catch (\Exception $e) {
            return ResponseFormatter::error(
                message: 'Gagal mengambil data Konsultasi',
                code: 500,
                errors: $e->getMessage()
            );
        }
    }

    /**
     * GET BY ID
     */
    public function getUser($id)
    {
        $user = User::find($id);

        if (!$user) {
            return ResponseFormatter::error('User tidak ditemukan', 404);
        }

        return ResponseFormatter::success($user, 'Detail user');
    }

    /**
     * ADD
     */
    public function addUser(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|string|alpha_num|unique:users,username',
            'password' => 'required|min:6',
            'name' => 'required|string',
            'role' => 'required|string',
            'position_id' => 'nullable|exists:positions,id',
        ]);

        if ($validator->fails()) {
            return ResponseFormatter::error('Validation error', 422, $validator->errors());
        }

        $user = User::create([
            'username' => $request->username,
            'password' => $request->password,
            'name' => $request->name,
            'role' => $request->role,
            'position_id' => $request->position_id,
        ]);

        return ResponseFormatter::success($user, 'User berhasil ditambahkan');
    }

    /**
     * EDIT
     */
    public function editUser(Request $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return ResponseFormatter::error('User tidak ditemukan', 404);
        }

        $validator = Validator::make($request->all(), [
            'username' => 'required|string|alpha_num|unique:users,username,' . $id,
            'password' => 'nullable|min:6',
            'name' => 'required|string',
            'role' => 'required|string',
            'position_id' => 'nullable|exists:positions,id',
        ]);

        if ($validator->fails()) {
            return ResponseFormatter::error('Validation error', 422, $validator->errors());
        }

        $user->update([
            'username' => $request->username,
            'password' => $request->password ? $request->password : $user->password,
            'name' => $request->name,
            'role' => $request->role,
            'position_id' => $request->position_id,
        ]);

        return ResponseFormatter::success($user, 'User berhasil diupdate');
    }

    /**
     * DELETE
     */
    public function deleteUser($id)
    {
        $user = User::find($id);

        if (!$user) {
            return ResponseFormatter::error('User tidak ditemukan', 404);
        }

        $user->delete();

        return ResponseFormatter::success(
            data: $user, 
            message: 'Data Pengguna berhasil dihapus'
        );
    }
}