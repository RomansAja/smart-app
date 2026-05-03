<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\RiskController as ApiController;
use App\Models\Risk;
use App\Models\RiskMonitoringList;
use App\Models\RiskCategory;
use App\Models\Objective;
use Illuminate\Support\Facades\Auth;

class RiskController extends Controller
{
    //
    public function index(Request $request)
    {
        $limit = min($request->input('limit', 10), 100);

        $risks = Risk::with('risk_assessment')->paginate($limit);

        return view('pages.dashboard.risiko', compact('risks'));
    }

    public function create()
    {
        $objectives = Objective::where('owner_id', Auth::id())->get();
        $categories = RiskCategory::all();
        return view('components.forms.form-risiko-create', compact('objectives', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'objective_id' => 'required|integer',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|integer',
        ]);

        $exists = Risk::where('objective_id', $validated['objective_id'])->exists();

        if ($exists) {
            return redirect('/risiko/tambah')
                ->withInput()
                ->with('error', 'Sasaran ini sudah memiliki risiko');
        }

        $user = Auth::user();
        
        $validated['owner_id'] = $user->id;

        $risk = Risk::create($validated);

        RiskMonitoringList::create([
            'risk_id' => $risk->id, // relasi ke risk
            'risk_event_one_year' => '-',
            'recommendations' => '-',
        ]);

        return redirect('/risiko')
            ->with('success', 'Data risiko berhasil ditambahkan');
    }

    public function edit($id)
    {
        $risk = Risk::findOrFail($id);
        $objectives = Objective::where('owner_id', Auth::id())->get();
        $categories = RiskCategory::all();

        return view('components.forms.form-risiko-edit', compact('risk', 'objectives', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $risk = Risk::findOrFail($id);

        $validated = $request->validate([
            'objective_id' => 'required|integer',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|integer',
        ]);

        $exists = Risk::where('objective_id', $validated['objective_id'])
            ->where('id', '!=', $id)
            ->exists();

        if ($exists) {
            return redirect('/risiko/' . $id . '/ubah')
                ->withInput()
                ->with('error', 'Sasaran ini sudah memiliki risiko');
        }

        $risk->update($validated);

        return redirect('/risiko')
            ->with('success', 'Data risiko berhasil diupdate');
    }

    public function destroy($id)
    {
        $risk = Risk::findOrFail($id);

        $risk->delete();

        return redirect('/risiko')
            ->with('success', 'Data risiko berhasil dihapus');
    }
}
