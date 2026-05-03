<?php

namespace App\Http\Controllers\Api;
use Illuminate\Support\Facades\Validator;
use App\Helpers\ResponseFormatter;
use App\Http\Controllers\Controller;
use App\Models\RiskCategory;
use Illuminate\Http\Request;

class RiskCategoryController extends Controller
{
    // GET ALL
    public function getAllCategory(Request $request)
    {
        try {
            $limit = min($request->input('limit', 10), 100); // Batasi inputan user maksimal 100 dengan default 10

            $riskcategory = RiskCategory::paginate($limit);

            return ResponseFormatter::success(
                $riskcategory,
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
    public function getCategory($id)
    {
        $riskcategory = RiskCategory::find($id);

        if (!$riskcategory) {
            return ResponseFormatter::error('Data tidak ditemukan', 404);
        }

        return ResponseFormatter::success($riskcategory, 'Detail kategori');
    }

    // ADD
    public function addCategory(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|unique:risk_categories,name',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return ResponseFormatter::error('Validation error', 422, $validator->errors());
        }

        $riskcategory = RiskCategory::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return ResponseFormatter::success($riskcategory, 'Kategori berhasil ditambahkan');
    }

    // EDIT
    public function editCategory(Request $request, $id)
    {
        $riskcategory = RiskCategory::find($id);

        if (!$riskcategory) {
            return ResponseFormatter::error('Data tidak ditemukan', 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|unique:risk_categories,name,' . $id,
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return ResponseFormatter::error('Validation error', 422, $validator->errors());
        }

        $riskcategory->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return ResponseFormatter::success($riskcategory, 'Kategori berhasil diupdate');
    }

    // DELETE
    public function deleteCategory($id)
    {
        $riskcategory = RiskCategory::find($id);

        if (!$riskcategory) {
            return ResponseFormatter::error('Data tidak ditemukan', 404);
        }

        $riskcategory->delete();

        return ResponseFormatter::success(
            data: $riskcategory, 
            message: 'Data Kategori berhasil dihapus'
        );
    }
}