<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\UserController as ApiController;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Position;

class UserController extends Controller
{
    //
    public function index(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        
        $limit = min($request->input('limit', 10), 100);

        $users = User::paginate($limit);

        return view('pages.dashboard.pengguna', compact('users'));
    }

    public function create()
    {
        $positions = Position::all();

        return view('components.forms.form-pengguna-create', compact('positions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string',
            'password' => 'nullable|string',
            'name' => 'required|string',
            'role' => 'required|string',
            'position_id' => 'required|int',
        ]);

        User::create($validated);

        return redirect('/pengguna')
            ->with('success', 'Data pengguna berhasil ditambahkan');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $positions = Position::all();

        return view('components.forms.form-pengguna-edit', compact('user', 'positions'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'username' => 'required|string',
            'password' => 'nullable|string',
            'name' => 'required|string',
            'role' => 'required|string',
            'position_id' => 'required|int',
        ]);

        $user->update($validated);

        return redirect('/pengguna')
            ->with('success', 'Data pengguna berhasil diupdate');
    }

    public function destroy($id)
    {
        if (Auth::id() == $id) {
            return redirect('/pengguna')
                ->with('error', 'Anda tidak bisa menghapus akun sendiri');
        }

        $user = User::findOrFail($id);

        $user->delete();

        return redirect('/pengguna')
            ->with('success', 'Data pengguna berhasil dihapus');
    }
}