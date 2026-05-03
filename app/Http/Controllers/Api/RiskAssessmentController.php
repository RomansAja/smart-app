<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\ResponseFormatter;
use App\Models\Risklikelihood;
use App\Models\Riskimpact;
use App\Models\RiskTreatment;
use App\Models\RiskAssessment;

class RiskAssessmentController extends Controller
{
    // === Tambah Penilaian Risiko ===
    public function addAssessment(Request $request) {
        try {
            // VALIDATION
            $validated = $request->validate([
                'risk_id' => 'required|integer',
                'inherent_likelihood_id' => 'required|integer',
                'inherent_impact_id' => 'required|integer',
                'residual_likelihood_id' => 'required|integer',
                'residual_impact_id' => 'required|integer',
                'risk_control_id' => 'required|integer',
                'risk_control_is_adequate' => 'required|boolean'
            ]);

            // AMBIL DATA RELASI
            $inherentLikelihood = RiskLikelihood::find($validated['inherent_likelihood_id']);
            $inherentImpact     = RiskImpact::find($validated['inherent_impact_id']);

            $residualLikelihood = RiskLikelihood::find($validated['residual_likelihood_id']);
            $residualImpact     = RiskImpact::find($validated['residual_impact_id']);

            if (!$inherentLikelihood || !$inherentImpact || !$residualLikelihood || !$residualImpact) {
                return ResponseFormatter::error(
                    message: 'Data kemungkinan / dampak risiko tidak ditemukan',
                    code: 404
                );
            }

            \Log::info([
                'likelihood' => $residualLikelihood->score,
                'impact' => $residualImpact->score
            ]);

            // HITUNG SCORE
            $inherentScore = $inherentLikelihood->score * $inherentImpact->score;
            $residualScore = $residualLikelihood->score * $residualImpact->score;

            // INSERT DATA
            $riskAssessment = RiskAssessment::create([
                ...$validated,
                'inherent_score' => $inherentScore,
                'residual_score' => $residualScore,
            ]);

            // RESPONSE
            return ResponseFormatter::success(
                data: $riskAssessment,
                message: 'Data Penilaian Risiko berhasil ditambahkan',
                code: 200
            );

        } catch (\Exception $e) {

            return ResponseFormatter::error(
                message: 'Gagal menambahkan data Penilaian Risiko',
                code: 500,
                errors: $e->getMessage()
            );
        }
    }

    // === Ubah Penilaian Risiko ===
    public function editAssessment(Request $request, $id) {
        try {
            // CARI DATA
            $riskAssessment = RiskAssessment::findOrFail($id);

            // VALIDATION
            $validated = $request->validate([
                'risk_id' => 'sometimes|exists:risks,id',
                'inherent_likelihood_id' => 'sometimes|exists:risk_likelihoods,id',
                'inherent_impact_id' => 'sometimes|exists:risk_impacts,id',
                'residual_likelihood_id' => 'sometimes|exists:risk_likelihoods,id',
                'residual_impact_id' => 'sometimes|exists:risk_impacts,id',
                'risk_control_id' => 'sometimes|integer',
                'risk_control_is_adequate' => 'sometimes|boolean'
            ]);

            // === HITUNG ULANG SCORE ===

            // INHERENT
            $inherentLikelihoodId = $validated['inherent_likelihood_id'] ?? $riskAssessment->inherent_likelihood_id;
            $inherentImpactId     = $validated['inherent_impact_id'] ?? $riskAssessment->inherent_impact_id;

            $inherentScore =
                RiskLikelihood::where('id', $inherentLikelihoodId)->value('score') *
                RiskImpact::where('id', $inherentImpactId)->value('score');

            // RESIDUAL
            $residualLikelihoodId = $validated['residual_likelihood_id'] ?? $riskAssessment->residual_likelihood_id;
            $residualImpactId     = $validated['residual_impact_id'] ?? $riskAssessment->residual_impact_id;

            $residualScore =
                RiskLikelihood::where('id', $residualLikelihoodId)->value('score') *
                RiskImpact::where('id', $residualImpactId)->value('score');

            // UPDATE
            $riskAssessment->update([
                ...$validated,
                'inherent_score' => $inherentScore,
                'residual_score' => $residualScore,
            ]);

            return ResponseFormatter::success(
                data: $riskAssessment,
                message: 'Data Penilaian Risiko berhasil diupdate'
            );
        } catch (\Exception $e) {

            return ResponseFormatter::error(
                message: 'Gagal mengupdate data',
                code: 500,
                errors: $e->getMessage()
            );
        }
    }

    // === Ambil Data Penilaian Risiko (Semua) ===
    public function getAllAssessment(Request $request) {
        try {
            $limit = min($request->input('limit', 10), 100); // Batasi inputan user maksimal 100 dengan default 10

            $riskAssessment = RiskAssessment::paginate($limit);

            return ResponseFormatter::success(
                data: $riskAssessment,
                message: 'Data Penilaian Risiko berhasil diambil'
            );

        } catch (\Exception $e) {
            return ResponseFormatter::error(
                message: 'Gagal mengambil data Penilaian Risiko',
                code: 500,
                errors: $e->getMessage()
            );
        }
    }

    // === Ambil Data Peian Risiko (by id) ===
    public function getAssessment($id) {
        try {
            $riskAssessment = RiskAssessment::find($id);

            if (!$riskAssessment) {
                return ResponseFormatter::error(
                    message: 'Data Penilaian Risiko tidak ditemukan',
                    code: 404
                );
            }

            return ResponseFormatter::success(
                data: $riskAssessment,
                message: 'Data Penilaian Risiko berhasil diambil'
            );

        } catch (\Exception $e) {
            return ResponseFormatter::error(
                message: 'Gagal mengambil data Penilaian Risiko',
                code: 500,
                errors: $e->getMessage()
            );
        }
    }

    // === Hapus Data Penilaian Risiko ===
    public function deleteAssessment($id) {
        $riskAssessment = RiskAssessment::find($id);

        if (!$riskAssessment) {
            return ResponseFormatter::error(
                message: 'Data Penilaian Risiko berhasil dihapus',
                code: 404
            );
        }

        $data = $riskAssessment;
        $riskAssessment->delete();

        return ResponseFormatter::success(
            data: $data, 
            message: 'Data Penilaian Risiko berhasil dihapus'
        );
    }
}