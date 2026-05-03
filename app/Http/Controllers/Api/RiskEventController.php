<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\RiskEvent;
use App\Helpers\ResponseFormatter;

class RiskEventController extends Controller
{
    // GET ALL
    public function getAllRiskEvent(Request $request)
    {
        try {
            $limit = min($request->input('limit', 10), 100);

            $riskevent = RiskEvent::with(['risk', 'riskRootCause'])->paginate($limit);

            return ResponseFormatter::success(
                $riskevent,
                'Data Risk Event berhasil diambil'
            );

        } catch (\Exception $e) {
            return ResponseFormatter::error(
                'Gagal mengambil data',
                500,
                $e->getMessage()
            );
        }
    }

    // GET BY ID
    public function getRiskEvent($id)
    {
        try {
            $riskevent = RiskEvent::with(['risk', 'riskRootCause'])->find($id);

            if (!$riskevent) {
                return ResponseFormatter::error(
                    'Data Risk Event tidak ditemukan',
                    404
                );
            }

            return ResponseFormatter::success(
                $riskevent,
                'Detail Risk Event'
            );

        } catch (\Exception $e) {
            return ResponseFormatter::error(
                'Gagal mengambil data',
                500,
                $e->getMessage()
            );
        }
    }

    // ADD
    public function addRiskEvent(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'risk_id' => 'required|exists:risks,id',
                'risk_root_cause_id' => 'required|exists:risk_root_causes,id',
                'description' => 'required|string',
                'date' => 'required|date',
                'location' => 'required|string',
            ]);

            if ($validator->fails()) {
                return ResponseFormatter::error(
                    'Validation error',
                    422,
                    $validator->errors()
                );
            }

            $riskevent = RiskEvent::create([
                'risk_id' => $request->risk_id,
                'risk_root_cause_id' => $request->risk_root_cause_id,
                'description' => $request->description,
                'date' => $request->date,
                'location' => $request->location,
            ]);

            return ResponseFormatter::success(
                $riskevent,
                'Risk Event berhasil ditambahkan'
            );

        } catch (\Exception $e) {
            return ResponseFormatter::error(
                'Gagal menambahkan data',
                500,
                $e->getMessage()
            );
        }
    }

    // EDIT
    public function editRiskEvent(Request $request, $id)
    {
        try {
            $riskevent = RiskEvent::find($id);

            if (!$riskevent) {
                return ResponseFormatter::error(
                    'Data Risk Event tidak ditemukan',
                    404
                );
            }

            $validator = Validator::make($request->all(), [
                'risk_id' => 'required|exists:risks,id',
                'risk_root_cause_id' => 'required|exists:risk_root_causes,id',
                'description' => 'required|string',
                'date' => 'required|date',
                'location' => 'required|string',
            ]);

            if ($validator->fails()) {
                return ResponseFormatter::error(
                    'Validation error',
                    422,
                    $validator->errors()
                );
            }

            $riskevent->update([
                'risk_id' => $request->risk_id,
                'risk_root_cause_id' => $request->risk_root_cause_id,
                'description' => $request->description,
                'date' => $request->date,
                'location' => $request->location,
            ]);

            return ResponseFormatter::success(
                $riskevent,
                'Risk Event berhasil diupdate'
            );

        } catch (\Exception $e) {
            return ResponseFormatter::error(
                'Gagal update data',
                500,
                $e->getMessage()
            );
        }
    }

    // DELETE
    public function deleteRiskEvent($id)
    {
        try {
            $riskevent = RiskEvent::find($id);

            if (!$riskevent) {
                return ResponseFormatter::error(
                    'Data Risk Event tidak ditemukan',
                    404
                );
            }

            $riskevent->delete();

            return ResponseFormatter::success(
            data: $riskevent, 
            message: 'Data Kejadian Resiko berhasil dihapus'
        );

        } catch (\Exception $e) {
            return ResponseFormatter::error(
                'Gagal delete data',
                500,
                $e->getMessage()
            );
        }
    }
}
