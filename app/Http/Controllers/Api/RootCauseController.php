<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RiskRootCause;
use App\Helpers\ResponseFormatter;

class RootCauseController extends Controller
{
    // === Tambah Akar Penyebab ===
    public function addCause(Request $request) {
        try {
            // VALIDATION
            $validated = $request->validate([
                'risk_id' => 'required|integer',
                'cause' => 'required|string',
                'source' => 'required|string'
            ]);

            // INSERT DATA
            $rootCause = RiskRootCause::create($validated);

            // RESPONSE
            return ResponseFormatter::success(
                data: $rootCause,
                message: 'Data Akar Penyebab berhasil ditambahkan',
                code: 200
            );

        } catch (\Exception $e) {

            return ResponseFormatter::error(
                message: 'Gagal menambahkan data Akar Penyebab',
                code: 500,
                errors: $e->getMessage()
            );
        }
    }

    // === Ubah Akar Penyebab ===
    public function editCause(Request $request, $id) {
        try {
            // CARI DATA
            $rootCause = RiskRootCause::find($id);

            if (!$rootCause) {
                return ResponseFormatter::error(
                    message: 'Data Akar Penyebab tidak ditemukan',
                    code: 404
                );
            }

            // VALIDATION
            $validated = $request->validate([
                'risk_id' => 'required|integer',
                'cause' => 'required|string',
                'source' => 'required|string'
            ]);

            // UPDATE
            $rootCause->update($validated);

            // RESPONSE
            return ResponseFormatter::success(
                data: $rootCause,
                message: 'Data Akar Penyebab berhasil diubah'
            );

        } catch (\Exception $e) {
            return ResponseFormatter::error(
                message: 'Gagal mengupdate data Akar Penyebab',
                code: 500,
                errors: $e->getMessage()
            );
        }
    }

    // === Ambil Data Akar Penyebab (Semua) ===
    public function getAllCause(Request $request) {
        try {
            $limit = min($request->input('limit', 10), 100); // Batasi inputan user maksimal 100 dengan default 10

            $rootCause = RiskRootCause::paginate($limit);

            return ResponseFormatter::success(
                data: $rootCause,
                message: 'Data Akar Penyebab berhasil diambil'
            );

        } catch (\Exception $e) {
            return ResponseFormatter::error(
                message: 'Gagal mengambil data Akar Penyebab',
                code: 500,
                errors: $e->getMessage()
            );
        }
    }

    // === Ambil Data Akar Penyebab (by id) ===
    public function getCause($id) {
        try {
            $rootCause = RiskRootCause::find($id);

            if (!$rootCause) {
                return ResponseFormatter::error(
                    message: 'Data Akar Penyebab tidak ditemukan',
                    code: 404
                );
            }

            return ResponseFormatter::success(
                data: $rootCause,
                message: 'Data Akar Penyebab berhasil diambil'
            );

        } catch (\Exception $e) {
            return ResponseFormatter::error(
                message: 'Gagal mengambil data Akar Penyebab',
                code: 500,
                errors: $e->getMessage()
            );
        }
    }

    // === Hapus Data Akar Penyebab ===
    public function deleteCause($id) {
        $rootCause = RiskRootCause::find($id);

        if (!$rootCause) {
            return ResponseFormatter::error(
                message: 'Data Akar Penyebab tidak ditemukan',
                code: 404
            );
        }

        $data = $rootCause;
        $rootCause->delete();

        return ResponseFormatter::success(
            data: $data, 
            message: 'Data Akar Penyebab berhasil dihapus'
        );
    }
}
