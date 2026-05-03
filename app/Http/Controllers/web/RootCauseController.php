<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\RootCauseController as ApiController;
use App\Models\RiskRootCause;
use App\Models\Risk;
use Illuminate\Support\Facades\Auth;

class RootCauseController extends Controller
{
    //
    public function index(Risk $risk)
    {
        abort_if($risk->owner_id !== auth()->id(), 403);

        $risk->load('root_cause');

        return view('pages.dashboard.akar-penyebab', compact('risk'));
    }

    public function create(Risk $risk)
    {        

        return view('components.forms.form-akar-penyebab-create', compact('risk'));
    }

    public function store(Request $request, Risk $risk)
    {
        if ($risk->root_cause()->count() >= 5) {
            return back()->with('error', 'Maksimal 5 akar penyebab');
        }

        $risk->root_cause()->create([
            'cause' => $request->cause,
            'source' => $request->source,
        ]);

        return redirect("/akar-penyebab/{$risk->id}")
            ->with('success', 'Berhasil ditambahkan');
    }

    public function edit($id)
    {
        $rootCause = RiskRootCause::with('risk')->findOrFail($id);

        // 🔐 pastikan milik user
        abort_if($rootCause->risk->owner_id !== auth()->id(), 403);
        return view('components.forms.form-akar-penyebab-edit', compact('rootCause'));
    }

    public function update(Request $request, $id)
    {
        $rootCause = RiskRootCause::with('risk')->findOrFail($id);

        abort_if($rootCause->risk->owner_id !== auth()->id(), 403);

        $validated = $request->validate([
            'cause' => 'required|string|max:255',
            'source' => 'required|string|max:255',
        ]);

        $rootCause->update($validated);

        return redirect('/akar-penyebab/' . $rootCause->risk_id)
            ->with('success', 'Berhasil diupdate');
    }

    public function destroy($id)
    {
        $rootCause = RiskRootCause::with('risk')->findOrFail($id);

        abort_if($rootCause->risk->owner_id !== auth()->id(), 403);

        $riskId = $rootCause->risk_id;

        $rootCause->delete();

        return redirect('/akar-penyebab/' . $riskId)
            ->with('success', 'Berhasil dihapus');
    }
}