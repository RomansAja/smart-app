<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\RiskEventController as ApiController;
use App\Models\Risk;
use App\Models\RiskEvent;
use App\Models\RiskCategory;
use App\Models\Objective;
use Illuminate\Support\Facades\Auth;

class RiskEventController extends Controller
{
    //
    public function index(Request $request)
    {
        $limit = min($request->input('limit', 10), 100);

        $riskEvents = RiskEvent::paginate($limit);

        return view('pages.dashboard.kejadian-risiko', compact('riskEvents'));
    }

    public function create()
    {
        $risks = Risk::with('root_cause')->get();

        return view('components.forms.form-kejadian-risiko-create', compact('risks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'risk_id' => 'required',
            'description' => 'required|string',
            'date' => 'nullable',
            'location' => 'required|string',
            'risk_root_cause_id' => 'required'
        ]);

        RiskEvent::create($validated);

        return redirect('/kejadian-risiko')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $riskEvent = RiskEvent::findOrFail($id);
        $risks = Risk::with('root_cause')->get();

        return view('components.forms.form-kejadian-risiko-edit', compact('riskEvent', 'risks'));
    }

    public function update(Request $request, $id)
    {
        $riskEvent = RiskEvent::findOrFail($id);

        $validated = $request->validate([
            'risk_id' => 'required',
            'description' => 'required|string',
            'date' => 'nullable',
            'location' => 'required|string',
            'risk_root_cause_id' => 'required'
        ]);

        $riskEvent->update($validated);

        return redirect('/kejadian-risiko')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $riskEvent = RiskEvent::findOrFail($id);

        $riskEvent->delete();

        return redirect('/kejadian-risiko')
            ->with('success', 'Data kejadian risiko berhasil dihapus');
    }
}
