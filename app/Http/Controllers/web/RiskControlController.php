<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\RiskControlController as ApiController;
use App\Models\RiskControl;
use App\Models\Risk;
use Illuminate\Support\Facades\Auth;

class RiskControlController extends Controller
{
    //
    public function index(Risk $risk)
    {
        abort_if($risk->owner_id !== auth()->id(), 403);

        $risk->load('risk_control', 'user');
        
        return view('pages.dashboard.pengendalian-risiko', compact('risk'));
    }

    public function create(Risk $risk)
    {        

        return view('components.forms.form-pengendalian-risiko-create', compact('risk'));
    }

    public function store(Request $request, Risk $risk)
    {
        if ($risk->risk_control()->count() >= 1) {
            return back()->with('error', 'Maksimal 1 Pengendalian Risiko');
        }

        $risk->risk_control()->create([
            'title' => $request->title,
            'description' => $request->description,
            'obstacle' => $request->obstacle,
            'control_owner_id' => $risk->owner_id,
            'due_date' => $request->due_date,
            'realization_date' => $request->realization_date,
        ]);

        return redirect("/pengendalian-risiko/{$risk->id}")
            ->with('success', 'Berhasil ditambahkan');
    }

    public function edit($id)
    {
        $riskControl = RiskControl::with('risk')->findOrFail($id);

        // 🔐 pastikan milik user
        abort_if($riskControl->risk->owner_id !== auth()->id(), 403);
        return view('components.forms.form-pengendalian-risiko-edit', compact('riskControl'));
    }

    public function update(Request $request, $id)
    {
        $riskControl = RiskControl::with('risk')->findOrFail($id);

        abort_if($riskControl->risk->owner_id !== auth()->id(), 403);

        $validated = $request->validate([
            'title' => 'required',
            'description' => 'required',
            'obstacle' => 'required',
            'due_date' => 'required',
            'realization_date' => 'required',
        ]);

        $validated['control_owner_id'] = $riskControl->control_owner_id;
        $riskControl->update($validated);

        return redirect('/pengendalian-risiko/' . $riskControl->risk_id)
            ->with('success', 'Berhasil diupdate');
    }

    public function destroy($id)
    {
        $riskControl = RiskControl::with('risk')->findOrFail($id);

        abort_if($riskControl->risk->owner_id !== auth()->id(), 403);

        $riskId = $riskControl->risk_id;

        $riskControl->delete();

        return redirect('/pengendalian-risiko/' . $riskId)
            ->with('success', 'Berhasil dihapus');
    }
}
