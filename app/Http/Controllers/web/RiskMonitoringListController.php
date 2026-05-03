<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Risk;
use App\Models\RiskMonitoringList;
use App\Models\RiskAssessment;
use App\Models\RiskControl;
use App\Models\User;

class RiskMonitoringListController extends Controller
{
    //
    public function index(Request $request)
    {
        // if (auth()->user()->role !== 'admin') {
        //     abort(403);
        // }
        
        $limit = min($request->input('limit', 10), 100);

        $risk = Risk::with('risk_assessment', 'risk_control', 'user', 'riskMonitoringList')->paginate($limit);
        return view('pages.dashboard.daftar-pemantauan', compact('risk'));
    }

    public function edit($id)
    {
        $riskMonitoringList = RiskMonitoringList::findOrFail($id);

        return view('components.forms.form-daftar-pemantauan-edit', compact('riskMonitoringList'));
    }

    public function update(Request $request, $id)
    {
        $riskMonitoringList = RiskMonitoringList::findOrFail($id);

        $validated = $request->validate([
            'risk_event_one_year' => 'sometimes|required|string|max:255',
            'recommendations' => 'sometimes|required|string'
        ]);

        $riskMonitoringList->update($validated);

        return redirect('/daftar-pemantauan')
            ->with('success', 'Data berhasil diupdate');
    }
}
