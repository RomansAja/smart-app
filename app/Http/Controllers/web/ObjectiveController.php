<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\ObjectiveController as ApiController;
use App\Models\Objective;
use Illuminate\Support\Facades\Auth;

class ObjectiveController extends Controller
{
    //
    public function index(Request $request)
    {
        $limit = min($request->input('limit', 10), 100);

        $objectives = Objective::paginate($limit);

        return view('pages.dashboard.sasaran', compact('objectives'));
    }

    public function create()
    {
        return view('components.forms.form-sasaran-create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'year' => 'required|integer',
        ]);

        $user = Auth::user();
        
        $validated['owner_id'] = $user->id;
        $validated['position_id'] = $user->position_id;

        Objective::create($validated);

        return redirect('/sasaran')
            ->with('success', 'Data sasaran berhasil ditambahkan');
    }

    public function edit($id)
    {
        $objective = Objective::findOrFail($id);

        return view('components.forms.form-sasaran-edit', compact('objective'));
    }

    public function update(Request $request, $id)
    {
        $objective = Objective::findOrFail($id);

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|nullable|string',
            'year' => 'sometimes|required|integer',
        ]);

        $objective->update($validated);

        return redirect('/sasaran')
            ->with('success', 'Data sasaran berhasil diupdate');
    }

    public function destroy($id)
    {
        $objective = Objective::findOrFail($id);

        $objective->delete();

        return redirect('/sasaran')
            ->with('success', 'Data sasaran berhasil dihapus');
    }
}
