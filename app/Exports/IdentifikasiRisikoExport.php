<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class IdentifikasiRisikoExport implements FromView
{
    public function view(): View
    {
        $risks = \App\Models\Risk::with([
            'objective.position',
            'category',
            'rootCauses'
        ])->get();

        $data = $risks->map(function ($r, $index) {
            return [
                'no' => $index + 1,
                'position' => $r->objective->position->name ?? '-',
                'position_code' => $r->objective->position->code ?? '-',
                'objective' => $r->objective->title ?? '-',
                'indicator' => $r->objective->description ?? '-',
                'risk' => $r->name,
                'category' => $r->category->name ?? '-',
                'impact' => $r->rootCauses->pluck('cause')
            ];
        });

        return view('reports.identifikasi_risiko', [
            'data' => $data,
            'title' => 'Identifikasi Risiko'
        ]);
    }
}
