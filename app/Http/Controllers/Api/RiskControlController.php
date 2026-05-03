<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Helpers\ResponseFormatter;

use App\Models\RiskControl;

class RiskControlController extends Controller
{
    // === Tambah Pengendalian Risiko ===
    public function addRiskControl(Request $request) {
        try {
            // VALIDATION
            $validated = $request->validate([
                'risk_id' => 'required|exists:risks,id',
                'title' => 'required|string',
                'description' => 'required|string',
                'obstacle' => 'required|string',
                'control_owner_id' => 'required|exists:users,id',
                'due_date' => 'nullable|date',
                'realization_date' => 'nullable|date'
            ]);

            // INSERT DATA
            $riskControl = RiskControl::create($validated);

            // RESPONSE
            return ResponseFormatter::success(
                data: $riskControl,
                message: 'Data Pengendalian Risiko berhasil ditambahkan',
                code: 200
            );

        } catch (\Exception $e) {

            return ResponseFormatter::error(
                message: 'Gagal menambahkan data Pengendalian Risiko',
                code: 500,
                errors: $e->getMessage()
            );
        }
    }

    // === Ubah Pengendalian Risiko ===
    public function editRiskControl(Request $request, $id) {
        try {
            // CARI DATA
            $riskControl = RiskControl::find($id);

            if (!$riskControl) {
                return ResponseFormatter::error(
                    message: 'Data Pengendalian Risiko tidak ditemukan',
                    code: 404
                );
            }

            // VALIDATION
            $validated = $request->validate([
                'risk_id' => 'sometimes|exists:risks,id',
                'title' => 'sometimes|required|string',
                'description' => 'sometimes|required|string',
                'obstacle' => 'sometimes|required|string',
                'control_owner_id' => 'sometimes|exists:users,id',
                'due_date' => 'sometimes|nullable|date',
                'realization_date' => 'sometimes|nullable|date'
            ]);

            // UPDATE
            $riskControl->update($validated);

            // RESPONSE
            return ResponseFormatter::success(
                data: $riskControl,
                message: 'Data Pengendalian Risiko berhasil diubah'
            );

        } catch (\Exception $e) {
            return ResponseFormatter::error(
                message: 'Gagal mengupdate data Pengendalian Risiko',
                code: 500,
                errors: $e->getMessage()
            );
        }
    }

    // === Ambil Data Pengendalian Risiko (Semua) ===
    public function getAllRiskControl(Request $request) {
        try {
            $limit = min($request->input('limit', 10), 100); // Batasi inputan user maksimal 100 dengan default 10

            $riskControl = RiskControl::paginate($limit);

            return ResponseFormatter::success(
                data: $riskControl,
                message: 'Data Pengendalian Risiko berhasil diambil'
            );

        } catch (\Exception $e) {
            return ResponseFormatter::error(
                message: 'Gagal mengambil data Pengendalian Risiko',
                code: 500,
                errors: $e->getMessage()
            );
        }
    }

    // === Ambil Data Pengendalian Risiko (by id) ===
    public function getRiskControl($id) {
        try {
            $riskControl = RiskControl::find($id);

            if (!$riskControl) {
                return ResponseFormatter::error(
                    message: 'Data Pengendalian Risiko tidak ditemukan',
                    code: 404
                );
            }

            return ResponseFormatter::success(
                data: $riskControl,
                message: 'Data Pengendalian Risiko berhasil diambil'
            );

        } catch (\Exception $e) {
            return ResponseFormatter::error(
                message: 'Gagal mengambil data Pengendalian Risiko',
                code: 500,
                errors: $e->getMessage()
            );
        }
    }

    // === Hapus Data Pengendalian Risiko ===
    public function deleteRiskControl($id) {
        $riskControl = RiskControl::find($id);

        if (!$riskControl) {
            return ResponseFormatter::error(
                message: 'Data Pengendalian Risiko tidak ditemukan',
                code: 404
            );
        }

        $data = $riskControl;
        $riskControl->delete();

        return ResponseFormatter::success(
            data: $data, 
            message: 'Data Pengendalian Risiko berhasil dihapus'
        );
    }
}