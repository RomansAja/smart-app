<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Objective;
use App\Helpers\ResponseFormatter;

class ObjectiveController extends Controller
{
    // ================= GET ALL =================
    public function getAllObjective(Request $request)
    {
        try {
            $limit = min($request->input('limit', 10), 100);

            $objective = Objective::with(['user', 'position'])->paginate($limit);

            return ResponseFormatter::success(
                $objective,
                'Data Objective berhasil diambil'
            );

        } catch (\Exception $e) {
            return ResponseFormatter::error(
                'Gagal mengambil data',
                500,
                $e->getMessage()
            );
        }
    }

    // ================= GET BY ID =================
    public function getObjective($id)
    {
        try {
            $objective = Objective::with(['user', 'position'])->find($id);

            if (!$objective) {
                return ResponseFormatter::error(
                    'Data Objective tidak ditemukan',
                    404
                );
            }

            return ResponseFormatter::success(
                $objective,
                'Detail Objective'
            );

        } catch (\Exception $e) {
            return ResponseFormatter::error(
                'Gagal mengambil data',
                500,
                $e->getMessage()
            );
        }
    }

    // ================= ADD =================
    public function addObjective(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'title' => 'required|string',
                'description' => 'required|string',
                'year' => 'required|integer',
                'owner_id' => 'required|exists:users,id',
                'position_id' => 'required|exists:positions,id',
            ]);

            if ($validator->fails()) {
                return ResponseFormatter::error(
                    'Validation error',
                    422,
                    $validator->errors()
                );
            }

            $objective = Objective::create([
                'title' => $request->title,
                'description' => $request->description,
                'year' => $request->year,
                'owner_id' => $request->owner_id,
                'position_id' => $request->position_id,
            ]);

            return ResponseFormatter::success(
                $objective,
                'Objective berhasil ditambahkan'
            );

        } catch (\Exception $e) {
            return ResponseFormatter::error(
                'Gagal menambahkan data',
                500,
                $e->getMessage()
            );
        }
    }

    // ================= EDIT =================
    public function editObjective(Request $request, $id)
    {
        try {
            $objective = Objective::find($id);

            if (!$objective) {
                return ResponseFormatter::error(
                    'Data Objective tidak ditemukan',
                    404
                );
            }

            $validator = Validator::make($request->all(), [
                'title' => 'required|string',
                'description' => 'required|string',
                'year' => 'required|integer',
                'owner_id' => 'required|exists:users,id',
                'position_id' => 'required|exists:positions,id',
            ]);

            if ($validator->fails()) {
                return ResponseFormatter::error(
                    'Validation error',
                    422,
                    $validator->errors()
                );
            }

            $objective->update([
                'title' => $request->title,
                'description' => $request->description,
                'year' => $request->year,
                'owner_id' => $request->owner_id,
                'position_id' => $request->position_id,
            ]);

            return ResponseFormatter::success(
                $objective,
                'Objective berhasil diupdate'
            );

        } catch (\Exception $e) {
            return ResponseFormatter::error(
                'Gagal update data',
                500,
                $e->getMessage()
            );
        }
    }

    // ================= DELETE =================
    public function deleteObjective($id)
    {
        try {
            $objective = Objective::find($id);

            if (!$objective) {
                return ResponseFormatter::error(
                    'Data Objective tidak ditemukan',
                    404
                );
            }

            $objective->delete();

            return ResponseFormatter::success(
                $objective,
                'Objective berhasil dihapus'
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