<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Communication;
use App\Helpers\ResponseFormatter;

class CommunicationController extends Controller
{
    // GET ALL
    public function getAllCommunication(Request $request)
    {
        try {
            $limit = min($request->input('limit', 10), 100);

            $data = Communication::with('risk')->paginate($limit);

            return ResponseFormatter::success(
                $data, 
                'Data komunikasi berhasil diambil');

        } catch (\Exception $e) {
            return ResponseFormatter::error(
                'Gagal mengambil data',
                500,
                $e->getMessage()
            );
        }
    }

    // GET BY ID
    public function getCommunication($id)
    {
        try {
            $data = Communication::with('risk')->find($id);

            if (!$data) {
                return ResponseFormatter::error(
                    'Data komunikasi tidak ditemukan',
                    404
                );
            }

            return ResponseFormatter::success($data, 'Detail komunikasi');

        } catch (\Exception $e) {
            return ResponseFormatter::error(
                'Gagal mengambil data',
                500,
                $e->getMessage()
            );
        }
    }

    // ADD
    public function addCommunication(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'risk_id' => 'required|exists:risks,id',
                'stakeholders' => 'required|string',
                'media' => 'required|string',
                'content' => 'required|string',
            ]);

            if ($validator->fails()) {
                return ResponseFormatter::error(
                    'Validation error',
                    422,
                    $validator->errors()
                );
            }

            $data = Communication::create([
                'risk_id' => $request->risk_id,
                'stakeholders' => $request->stakeholders,
                'media' => $request->media,
                'content' => $request->content,
            ]);

            return ResponseFormatter::success($data, 'Komunikasi berhasil ditambahkan');

        } catch (\Exception $e) {
            return ResponseFormatter::error(
                'Gagal menambahkan data',
                500,
                $e->getMessage()
            );
        }
    }

    // EDIT
    public function editCommunication(Request $request, $id)
    {
        try {
            $data = Communication::find($id);

            if (!$data) {
                return ResponseFormatter::error(
                    'Data komunikasi tidak ditemukan',
                    404
                );
            }

            $validator = Validator::make($request->all(), [
                'risk_id' => 'required|exists:risks,id',
                'stakeholders' => 'required|string',
                'media' => 'required|string',
                'content' => 'required|string',
            ]);

            if ($validator->fails()) {
                return ResponseFormatter::error(
                    'Validation error',
                    422,
                    $validator->errors()
                );
            }

            $data->update([
                'risk_id' => $request->risk_id,
                'stakeholders' => $request->stakeholders,
                'media' => $request->media,
                'content' => $request->content,
            ]);

            return ResponseFormatter::success($data, 'Komunikasi berhasil diupdate');

        } catch (\Exception $e) {
            return ResponseFormatter::error(
                'Gagal update data',
                500,
                $e->getMessage()
            );
        }
    }

    // DELETE
    public function deleteCommunication($id)
    {
        try {
            $data = Communication::find($id);

            if (!$data) {
                return ResponseFormatter::error(
                    'Data komunikasi tidak ditemukan',
                    404
                );
            }

            $data->delete();

            return ResponseFormatter::success(
            data: $data, 
            message: 'Data Akar Penyebab berhasil dihapus'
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