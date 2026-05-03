<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\RiskAssessmentController as ApiController;
use App\Models\RiskAssessment;
use App\Models\RiskControl;
use App\Models\Risk;
use App\Models\RiskLikelihood;
use App\Models\RiskImpact;
use Illuminate\Support\Facades\Auth;

class RiskAssessmentController extends Controller
{
    //
    public function index(Risk $risk)
    {
        abort_if($risk->owner_id !== auth()->id(), 403);

        $risk->load('risk_assessment', 'risk_control', 'user');
        
        return view('pages.dashboard.penilaian-risiko', compact('risk'));
    }

    public function create(Risk $risk)
    {        
        $risk_likelihood = RiskLikelihood::all();
        $risk_impact = RiskImpact::all();
        return view('components.forms.form-penilaian-risiko-create', compact('risk', 'risk_likelihood', 'risk_impact'));
    }

    public function store(Request $request, Risk $risk)
    {
        // 🔥 1. cek hanya boleh 1 assessment
        if ($risk->risk_assessment()->exists()) {
            return back()->with('error', 'Maksimal 1 Penilaian Risiko');
        }

        // 🔥 2. validasi
        $validated = $request->validate([
            'inherent_likelihood_id' => 'required|integer',
            'inherent_impact_id' => 'required|integer',
            'residual_likelihood_id' => 'required|integer',
            'residual_impact_id' => 'required|integer',
            'risk_control_is_adequate' => 'required|boolean',
        ]);

        // 🔥 3. ambil data (aman)
        $inherentLikelihood = RiskLikelihood::findOrFail($validated['inherent_likelihood_id']);
        $inherentImpact     = RiskImpact::findOrFail($validated['inherent_impact_id']);

        $residualLikelihood = RiskLikelihood::findOrFail($validated['residual_likelihood_id']);
        $residualImpact     = RiskImpact::findOrFail($validated['residual_impact_id']);

        // 🔥 4. hitung score
        $inherentScore = $inherentLikelihood->score * $inherentImpact->score;
        $residualScore = $residualLikelihood->score * $residualImpact->score;

        $riskControl = RiskControl::where('control_owner_id', auth()->id())
                                ->where('risk_id', $risk->id)
                                ->firstOrFail();

        // 🔥 5. simpan
        $risk->risk_assessment()->create([
            'inherent_likelihood_id' => $validated['inherent_likelihood_id'],
            'inherent_impact_id'     => $validated['inherent_impact_id'],
            'inherent_score'         => $inherentScore,

            'residual_likelihood_id' => $validated['residual_likelihood_id'],
            'residual_impact_id'     => $validated['residual_impact_id'],
            'residual_score'         => $residualScore,

            'risk_control_id'         => $riskControl->id,
            'risk_control_is_adequate'=> $validated['risk_control_is_adequate'],
        ]);

        return redirect("/penilaian-risiko/{$risk->id}")
            ->with('success', 'Berhasil ditambahkan');
    }

    public function edit($id)
    {
        $riskAssessment = RiskAssessment::with('risk')->findOrFail($id);
        $risk_likelihood = RiskLikelihood::all();
        $risk_impact = RiskImpact::all();

        // 🔐 pastikan milik user
        abort_if($riskAssessment->risk->owner_id !== auth()->id(), 403);
        return view('components.forms.form-penilaian-risiko-edit', compact('riskAssessment', 'risk_likelihood', 'risk_impact'));
    }

    public function update(Request $request, $id)
    {
        $riskAssessment = RiskAssessment::with('risk')->findOrFail($id);

        abort_if($riskAssessment->risk->owner_id !== auth()->id(), 403);

        $validated = $request->validate([
            'inherent_likelihood_id' => 'required',
            'inherent_impact_id' => 'required',
            'inherent_score' => 'required',
            'residual_likelihood_id' => 'required',
            'residual_impact_id' => 'required',
            'residual_score' => 'required',
            'risk_control_id' => 'required',
            'risk_control_is_adequate' => 'required',
        ]);

        $validated['control_owner_id'] = $riskAssessment->control_owner_id;
        $riskAssessment->update($validated);

        return redirect('/penilaian-risiko/' . $riskAssessment->risk_id)
            ->with('success', 'Berhasil diupdate');
    }

    public function destroy($id)
    {
        $riskAssessment = RiskAssessment::with('risk')->findOrFail($id);

        abort_if($riskAssessment->risk->owner_id !== auth()->id(), 403);

        $riskId = $riskAssessment->risk_id;

        $riskAssessment->delete();

        return redirect('/penilaian-risiko/' . $riskId)
            ->with('success', 'Berhasil dihapus');
    }
}
