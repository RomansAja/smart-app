<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RiskReview;
use Illuminate\Support\Facades\Validator;
use App\Helpers\ResponseFormatter;




class RiskReviewController extends Controller
{
    // GET ALL
    public function getAllReview(Request $request)
{
    try {
        $limit = min($request->input('limit', 10), 100);

        $riskReview = RiskReview::with('risk')->paginate($limit);

        return ResponseFormatter::success(
            data: $riskReview,
            message: 'Data Tinjauan Risiko berhasil diambil'
        );

    } catch (\Exception $e) {
        return ResponseFormatter::error(
            message: 'Gagal mengambil data Tinjauan Risiko',
            code: 500,
            errors: $e->getMessage()
        );
    }
}

    // GET BY ID
    public function getReview($id)
    {
        try {
            $riskReview = RiskReview::find($id);

            if (!$riskReview) {
                return ResponseFormatter::error(
                    message: 'Data Tinjauan Risiko tidak ditemukan',
                    code: 404
                );
            }

            return ResponseFormatter::success(
                data: $riskReview,
                message: 'Data Tinjauan Risiko berhasil diambil'
            );

        } catch (\Exception $e) {
            return ResponseFormatter::error(
                message: 'Gagal mengambil data Akar Penyebab',
                code: 500,
                errors: $e->getMessage()
            );
        }
    }

    // ADD
    public function addReview(Request $request)
    {
        try {
            // VALIDATION
            $validated = $request->validate([
                'risk_id' => 'required|exists:risks,id',
                'status' => 'required|string',
                'description' => 'required|string'
            ]);

            // INSERT DATA
            $riskReview = RiskReview::create($validated);

            // RESPONSE
            return ResponseFormatter::success(
                data: $riskReview,
                message: 'Data Tinjauan Risiko berhasil ditambahkan',
                code: 200
            );

        } catch (\Exception $e) {

            return ResponseFormatter::error(
                message: 'Gagal menambahkan data Tinjauan Risiko',
                code: 500,
                errors: $e->getMessage()
            );
        }
    }

    // EDIT
    public function editReview(Request $request, $id)
    {
        try {
            // CARI DATA
            $riskReview = RiskReview::find($id);

            if (!$riskReview) {
                return ResponseFormatter::error(
                    message: 'Data Tinjauan Risiko tidak ditemukan',
                    code: 404
                );
            }

            // VALIDATION
            $validated = $request->validate([
                'risk_id' => 'required|exists:risks,id',
                'status' => 'required|string',
                'description' => 'required|string'
            ]);

            // UPDATE
            $riskReview->update($validated);

            // RESPONSE
            return ResponseFormatter::success(
                data: $riskReview,
                message: 'Data Tinjauan Risiko berhasil diubah'
            );

        } catch (\Exception $e) {
            return ResponseFormatter::error(
                message: 'Gagal mengupdate data Tinjauan Risiko',
                code: 500,
                errors: $e->getMessage()
            );
        }
    }

    // DELETE
    public function deleteReview($id)
    {
        $riskReview = RiskReview::find($id);

        if (!$riskReview) {
            return ResponseFormatter::error(
                message: 'Data Tinjauan Risiko tidak ditemukan',
                code: 404
            );
        }

        $data = $riskReview;
        $riskReview->delete();

        return ResponseFormatter::success(
            data: $data, 
            message: 'Data Tinjauan berhasil dihapus'
        );
    }
}