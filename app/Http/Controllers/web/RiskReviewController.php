<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\RiskReviewController as ApiController;
use App\Models\Risk;
use App\Models\RiskReview;
use App\Models\RiskCategory;
use App\Models\Objective;
use Illuminate\Support\Facades\Auth;

class RiskReviewController extends Controller
{
    //
    public function index(Request $request)
    {
        $limit = min($request->input('limit', 10), 100);

        $riskReviews = RiskReview::paginate($limit);

        return view('pages.dashboard.tinjauan-risiko', compact('riskReviews'));
    }

    public function create()
    {
        $risks = Risk::all();

        return view('components.forms.form-tinjauan-risiko-create', compact('risks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'risk_id' => 'required',
            'status' => 'required|string',
            'description' => 'nullable',
        ]);

        RiskReview::create($validated);

        return redirect('/tinjauan-risiko')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $riskReview = RiskReview::findOrFail($id);
        $risks = Risk::all();

        return view('components.forms.form-tinjauan-risiko-edit', compact('riskReview', 'risks'));
    }

    public function update(Request $request, $id)
    {
        $riskReview = RiskReview::findOrFail($id);

        $validated = $request->validate([
            'risk_id' => 'required',
            'status' => 'required|string',
            'description' => 'nullable',
        ]);

        $riskReview->update($validated);

        return redirect('/tinjauan-risiko')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $riskReview = RiskReview::findOrFail($id);

        $riskReview->delete();

        return redirect('/tinjauan-risiko')
            ->with('success', 'Data tinjauan risiko berhasil dihapus');
    }
}
