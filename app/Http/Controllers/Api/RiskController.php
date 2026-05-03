<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Helpers\ResponseFormatter;
use App\Models\Risk;

class RiskController extends Controller
{
    /**
     * GET ALL
     */
    public function getAllRisk(Request $request)
    {
        try {
            $limit = min($request->input('limit', 10), 100); // Batasi inputan user maksimal 100 dengan default 10

            $risk = Risk::paginate($limit);

            return ResponseFormatter::success(
                $risk,
                message: 'Data Konsultasi berhasil diambil'
            );

        } catch (\Exception $e) {
            return ResponseFormatter::error(
                message: 'Gagal mengambil data Konsultasi',
                code: 500,
                errors: $e->getMessage()
            );
        }
    }

    /**
     * GET BY ID
     */
    public function getRisk($id)
    {
        $risk = Risk::with(['category', 'objective', 'user'])->find($id);

        if (!$risk) {
            return ResponseFormatter::error('Risk tidak ditemukan', 404);
        }

        return ResponseFormatter::success($risk, 'Detail risk');
    }

    /**
     * ADD
     */
    public function addRisk(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category_id' => 'required|exists:risk_categories,id',
            'name' => 'required|string',
            'description' => 'required|string',
            'objective_id' => 'required|exists:objectives,id',
            'owner_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return ResponseFormatter::error('Validation error', 422, $validator->errors());
        }

        $risk = Risk::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'objective_id' => $request->objective_id,
            'owner_id' => $request->owner_id,
        ]);

        return ResponseFormatter::success($risk, 'Risk berhasil ditambahkan');
    }

    /**
     * EDIT
     */
    public function editRisk(Request $request, $id)
    {
        $risk = Risk::find($id);

        if (!$risk) {
            return ResponseFormatter::error('Risk tidak ditemukan', 404);
        }

        $validator = Validator::make($request->all(), [
            'category_id' => 'required|exists:risk_categories,id',
            'name' => 'required|string',
            'description' => 'required|string',
            'objective_id' => 'required|exists:objectives,id',
            'owner_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return ResponseFormatter::error('Validation error', 422, $validator->errors());
        }

        $risk->update([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'objective_id' => $request->objective_id,
            'owner_id' => $request->owner_id,
        ]);

        return ResponseFormatter::success($risk, 'Risk berhasil diupdate');
    }

    /**
     * DELETE
     */
    public function deleteRisk($id)
    {
        $risk = Risk::find($id);

        if (!$risk) {
            return ResponseFormatter::error('Risk tidak ditemukan', 404);
        }

        $risk->delete();

        return ResponseFormatter::success(
            data: $risk, 
            message: 'Data Controller berhasil dihapus'
        );
    }
}