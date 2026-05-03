<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\PositionController as ApiController;
use App\Models\Position;

class PositionController extends Controller
{
    //
    public function index(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        $limit = min($request->input('limit', 10), 100);

        $positions = Position::paginate($limit);

        return view('pages.dashboard.jabatan', compact('positions'));
    }

    public function create()
    {
        return view('components.forms.form-jabatan-create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'code' => 'required|string|unique:positions,code',
        ]);

        Position::create($validated);

        return redirect('/jabatan')
            ->with('success', 'Data posisi berhasil ditambahkan');
    }

    public function edit($id)
    {
        $position = Position::findOrFail($id);

        return view('components.forms.form-jabatan-edit', compact('position'));
    }

    public function update(Request $request, $id)
    {
        $position = Position::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'code' => 'sometimes|required|string|unique:positions,code,' . $id,
        ]);

        $position->update($validated);

        return redirect('/jabatan')
            ->with('success', 'Data posisi berhasil diupdate');
    }

    public function destroy($id)
    {
        $position = Position::findOrFail($id);

        $position->delete();

        return redirect('/jabatan')
            ->with('success', 'Data posisi berhasil dihapus');
    }
}
