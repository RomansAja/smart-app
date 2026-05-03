<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Position;
use Illuminate\Http\Request;
use App\Helpers\ResponseFormatter;

class PositionController extends Controller
{
    //
    // GET all
    public function getAllPosition(Request $request)
   {
       try {
            $limit = min($request->input('limit', 10), 100); // Batasi inputan user maksimal 100 dengan default 10

            $position = Position::paginate($limit);

            return ResponseFormatter::success(
                $position,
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

    // GET by id
    public function getPosition($id)
    {
        $position = Position::find($id);

        if (!$position) {
            return response()->json(['message' => 'Not found'], 404);
        }

        return response()->json($position);
    }

    // CREATE
    public function addPosition(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'code' => 'required|string|unique:positions,code',
        ]);

        $position = Position::create($validated);

        return response()->json($position, 201);
    }

    // UPDATE
    public function editPosition(Request $request, $id)
    {
        $position = Position::find($id);

        if (!$position) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'code' => 'sometimes|required|string|unique:positions,code,' . $id,
        ]);

        $position->update($validated);

        return response()->json($position);
    }

    // DELETE
    public function deletePosition($id)
    {
        $position = Position::find($id);

        if (!$position) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $position->delete();

        return ResponseFormatter::success(
            data: $data, 
            message: 'Data Posisi berhasil dihapus'
        );
    }
}
