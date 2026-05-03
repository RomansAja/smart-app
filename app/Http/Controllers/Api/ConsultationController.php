<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Helpers\ResponseFormatter;
use App\Models\Consultation;

class ConsultationController extends Controller
{
    // GET ALL
    public function getAllConsultation(Request $request) {
        try {
            $limit = min($request->input('limit', 10), 100); // Batasi inputan user maksimal 100 dengan default 10

            $consultation = Consultation::paginate($limit);

            return ResponseFormatter::success(
                $consultation,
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

    // GET BY ID
    public function getConsultation($id)
    {
        $consultation = Consultation::with('risk')->find($id);

        if (!$consultation) {
            return ResponseFormatter::error('Consultation tidak ditemukan', 404);
        }

        return ResponseFormatter::success($consultation, 'Detail consultation');
    }

    // ADD
    public function addConsultation(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'risk_id' => 'required|exists:risks,id',
            'stakeholders' => 'required|string',
            'media' => 'required|string',
            'content' => 'required|string',
        ]);

        if ($validator->fails()) {
            return ResponseFormatter::error('Validation error', 422, $validator->errors());
        }

        $consultation = Consultation::create([
            'risk_id' => $request->risk_id,
            'stakeholders' => $request->stakeholders,
            'media' => $request->media,
            'content' => $request->content,
        ]);

        return ResponseFormatter::success($consultation, 'Consultation berhasil ditambahkan');
    }



    // EDIT
    public function editConsultation(Request $request, $id)
    {
        $consultation = Consultation::find($id);

        if (!$consultation) {
            return ResponseFormatter::error('Consultation tidak ditemukan', 404);
        }

        $validator = Validator::make($request->all(), [
            'risk_id' => 'required|exists:risks,id',
            'stakeholders' => 'required|string',
            'media' => 'required|string',
            'content' => 'required|string',
        ]);

        if ($validator->fails()) {
            return ResponseFormatter::error('Validation error', 422, $validator->errors());
        }

        $consultation->update([
            'risk_id' => $request->risk_id,
            'stakeholders' => $request->stakeholders,
            'media' => $request->media,
            'content' => $request->content,
        ]);

        return ResponseFormatter::success($consultation, 'Consultation berhasil diupdate');
    }

    // DELETE
    public function deleteConsultation($id)
    {
        $consultation = Consultation::find($id);

        if (!$consultation) {
            return ResponseFormatter::error('Consultation tidak ditemukan', 404);
        }

        $consultation->delete();

        return ResponseFormatter::success(
            data: $consultation, 
            message: 'Data Akar Penyebab berhasil dihapus'
        );
    }
}