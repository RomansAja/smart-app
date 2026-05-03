<?php

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Str;

use App\Models\Objective;
use App\Models\Risk;
use App\Models\RiskCategory;
use App\Models\Position;

class ReportController extends Controller
{
    //
    public function identifikasiRisikoPdf()
    {
        $data = Risk::with([
            'objective.position',
            'category',
            'root_cause'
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

        $pdf = Pdf::loadView('reports.identifikasi_risiko', [
            'data' => $data,
            'title' => 'Identifikasi Risiko'
        ]);

        return $pdf->download('identifikasi-risiko.pdf');
    }

    public function identifikasiRisikoExcel()
    {
        return Excel::download(
            new IdentifikasiRisikoExport,
            'identifikasi-risiko.xlsx'
        );
    }

    public function generate(Request $request)
    {
        $type = $request->type;
        $format = $request->format;
        $from = $request->from;
        $to = $request->to;

        switch ($type) {

            case 'identifikasi-risiko':
                $query = \App\Models\Risk::with([
                    'objective.position',
                    'category',
                    'root_cause'
                ]);

                // filter tanggal (optional)
                if ($from && $to) {
                    $query->whereBetween('created_at', [
                        $from . ' 00:00:00',
                        $to . ' 23:59:59'
                    ]);
                }

                $risks = $query->get();

                $data = $risks->map(function ($r, $i) {
                    return [
                        'no' => $i + 1,
                        'position' => $r->objective->position->name ?? '-',
                        'position_code' => $r->objective->position->code ?? '-',
                        'objective' => $r->objective->title ?? '-',
                        'indicator' => $r->objective->description ?? '-',
                        'risk' => $r->name,
                        'category' => $r->category->name ?? '-',
                        // 'impact' => $r->root_cause->pluck('cause')
                        'impact' => $r->description
                    ];
                });

                $view = 'reports.identifikasi_risiko';
                $title = 'Identifikasi Risiko';

                break;

            case 'root-cause':
                $query = \App\Models\Risk::with([
                    'root_cause',
                    'risk_control'
                ]);

                if ($from && $to) {
                    $query->whereBetween('created_at', [
                        $from . ' 00:00:00',
                        $to . ' 23:59:59'
                    ]);
                }

                $risks = $query->get();

                $data = $risks->map(function ($r, $i) {

                    // ambil root cause urut
                    $causes = $r->root_cause
                        ->sortBy('created_at')
                        ->values();

                    return [
                        'no' => $i + 1,
                        'risk' => $r->name,

                        'why1' => $causes[0]->cause ?? '-',
                        'why2' => $causes[1]->cause ?? '-',
                        'why3' => $causes[2]->cause ?? '-',
                        'why4' => $causes[3]->cause ?? '-',
                        'why5' => $causes[4]->cause ?? '-',

                        'root_cause' => $causes[0]->cause ?? '-',
                        'source' => $causes[0]->source ?? '-',

                        // gabung semua control
                        'controls' => $r->risk_control->pluck('title')->implode("\n")
                    ];
                });

                $view = 'reports.root_cause';
                $title = 'Root Cause Analysis';

                break;

            case 'analisis-risiko':

                $query = \App\Models\Risk::with([
                    'risk_assessment.inherentrisklikelihood',
                    'risk_assessment.inherentriskimpact',
                    'risk_assessment.residualrisklikelihood',
                    'risk_assessment.residualriskimpact',
                    'risk_assessment.risk_control'
                ]);

                if ($from && $to) {
                    $query->whereBetween('created_at', [
                        $from . ' 00:00:00',
                        $to . ' 23:59:59'
                    ]);
                }

                $risks = $query->get();

                $data = $risks->map(function ($r, $i) {

                    $a = $r->risk_assessment->first();

                    return [
                        'no' => $i + 1,
                        'risk' => $r->name,

                        // INHERENT
                        'inherent_likelihood' => $a?->inherentrisklikelihood?->score ?? '-',
                        'inherent_impact' => $a?->inherentriskimpact?->score ?? '-',
                        'inherent_score' => $a?->inherent_score ?? '-',

                        // CONTROL
                        'control_exist' => $a && $a->risk_control ? 'Ada' : 'Belum Ada',
                        'control_desc' => $a?->risk_control?->title ?? '-',
                        'control_adequate' => $a?->risk_control_is_adequate,

                        // RESIDUAL
                        'residual_likelihood' => $a?->residualrisklikelihood?->score ?? '-',
                        'residual_impact' => $a?->residualriskimpact?->score ?? '-',
                        'residual_score' => $a?->residual_score ?? '-',
                    ];
                });

                $view = 'reports.analisis_risiko';
                $title = 'Analisis Risiko';

                break;

            case 'evaluasi':
                $query = \App\Models\Risk::with([
                    'risk_assessment.residualrisklikelihood',
                    'risk_assessment.residualriskimpact'
                ]);

                if ($from && $to) {
                    $query->whereBetween('created_at', [
                        $from . ' 00:00:00',
                        $to . ' 23:59:59'
                    ]);
                }

                $risks = $query->get();

                $data = $risks->map(function ($r, $i) {

                    $a = $r->risk_assessment->first();

                    $score = $a?->residual_score;

                    $treatment = $this->mapTreatment($score);

                    return [
                        'no' => $i + 1,
                        'risk' => $r->name,

                        'likelihood' => $a?->residualrisklikelihood?->score ?? '-',
                        'impact' => $a?->residualriskimpact?->score ?? '-',
                        'score' => $score ?? '-',

                        'action' => $treatment['action'],
                        'level' => $treatment['level'],
                    ];
                });

                $view = 'reports.evaluasi_dan_perlakuan';
                $title = 'Evaluasi & Perlakuan Risiko';

                break;

            case 'rtp':

                $query = \App\Models\Risk::with([
                    'risk_assessment.residualrisklikelihood',
                    'risk_assessment.residualriskimpact',
                    'root_cause',
                    'risk_control',
                    'objective.position'
                ]);

                if ($from && $to) {
                    $query->whereBetween('created_at', [
                        $from . ' 00:00:00',
                        $to . ' 23:59:59'
                    ]);
                }

                $risks = $query->get();

                $data = $risks->map(function ($r, $i) {

                    $a = $r->risk_assessment->first();

                    $score = $a?->residual_score;
                    $treatment = $this->mapTreatment($score);

                    // ambil root cause pertama
                    $rootCause = $r->root_cause->sortBy('created_at')->first();

                    // ambil control pertama (atau bisa diubah nanti)
                    $control = $r->risk_control->first();

                    $objective = $r->objective;

                    return [
                        'no' => $i + 1,
                        'risk' => $r->name,

                        'treatment' => $treatment['action'] . ' (' . $treatment['level'] . ')',

                        'root_cause' => $rootCause?->cause ?? '-',

                        'control' => $control?->title ?? '-',

                        'owner' => $objective?->position?->name ?? '-',

                        'due_date' => $control?->due_date ?? '-',

                        // risiko yang direspon
                        'likelihood' => $a?->residualrisklikelihood?->score ?? '-',
                        'impact' => $a?->residualriskimpact?->score ?? '-',
                        'score' => $score ?? '-',
                    ];
                });

                $view = 'reports.rencana_tindak_pengendalian';
                $title = 'Rencana Tindak Pengendalian';

                break;

            case 'kegiatan_pemantauan':
                $query = \App\Models\RiskControl::with([
                    'risk',
                    'user.position'
                ]);

                // filter berdasarkan due_date / realization_date (lebih relevan)
                if ($from && $to) {
                    $query->whereDate('created_at', '>=', $from)
                            ->whereDate('created_at', '<=', $to);
                }

                $controls = $query->get();

                $data = $controls->map(function ($c, $i) {

                    return [
                        'no' => $i + 1,
                        'risk' => $c->risk?->name ?? '-',

                        'control' => $c->title,
                        'owner' => $c->user?->position?->name ?? '-',

                        'due_date' => $c->due_date ?? '-',

                        'realization_date' => $c->realization_date ?? '-',

                        'obstacle' => $c->obstacle ?? '-',
                    ];
                });

                $view = 'reports.kegiatan_pemantauan';
                $title = 'Kegiatan Pemantauan';

                break;
                
            // Waktu dan Kejadian Pemantauan
            case 'timeline':
                $query = \App\Models\RiskEvent::with([
                    'risk.objective',
                    'risk.risk_assessment.inherentriskimpact',
                    'risk.root_cause'
                ]);

                // filter berdasarkan tanggal kejadian
                if ($from && $to) {
                    $query->whereDate('date', '>=', $from)
                        ->whereDate('date', '<=', $to);
                }

                $events = $query->get();

                $data = $events->map(function ($e, $i) {

                    $risk = $e->risk;

                    // ambil assessment pertama
                    $a = $risk?->risk_assessment->first();

                    // ambil root cause pertama
                    $rootCause = $risk?->root_cause->sortBy('created_at')->first();

                    return [
                        'no' => $i + 1,

                        'objective' => $risk?->objective?->title ?? '-',
                        'risk' => $risk?->name ?? '-',

                        'date' => $e->date ?? '-',

                        'location' => $e->location ?? '-',

                        'impact_score' => $a?->inherentriskimpact?->score ?? '-',

                        'trigger' => $rootCause?->cause ?? '-',
                    ];
                });

                $view = 'reports.waktu_dan_kejadian_pemantauan';
                $title = 'Waktu & Kejadian Pemantauan';

                break;

            // Tinjauan Risiko / Review Risiko
            case 'reviu':
                $query = \App\Models\RiskReview::with([
                    'risk.user.position'
                ]);

                // optional filter (kalau nanti ada created_at di review)
                if ($from && $to) {
                    $query->whereBetween('created_at', [
                        $from . ' 00:00:00',
                        $to . ' 23:59:59'
                    ]);
                }

                $reviews = $query->get();

                $data = $reviews->map(function ($r, $i) {

                    return [
                        'no' => $i + 1,

                        'risk' => $r->risk?->name ?? '-',

                        'position' => $r->risk?->user?->position?->name ?? '-',

                        'status' => $r->status ?? '-',

                        'description' => $r->description ?? '-',
                    ];
                });

                $view = 'reports.reviu_risiko';
                $title = 'Reviu Risiko';

                break;

            case 'control':
                $query = \App\Models\RiskControl::with([
                    'risk',
                    'user.position'
                ]);

                // filter berdasarkan due_date (opsional)
                if ($from && $to) {
                    $query->where(function ($q) use ($from, $to) {
                        $q->whereBetween('created_at', [$from, $to])
                        ->orWhereNull('created_at');
                    });
                }

                $controls = $query->get();

                $data = $controls->map(function ($c, $i) {

                    return [
                        'no' => $i + 1,

                        'control' => $c->title,
                        'due_date' => $c->due_date ?? '-',

                        'risk' => $c->risk?->name ?? '-',

                        'owner' => $c->user?->position?->name ?? '-',

                        'description' => $c->description ?? '-',
                    ];
                });

                $view = 'reports.kegiatan_pengendalian';
                $title = 'Kegiatan Pengendalian';

                break;

            case 'efektivitas':
                $query = \App\Models\Risk::with([
                    'risk_assessment',
                    'user.position'
                ]);

                $risks = $query->get();

                $data = $risks->map(function ($r, $i) {

                    $a = $r->risk_assessment->first();

                    $inherent = $a?->inherent_score;
                    $residual = $a?->residual_score;

                    return [
                        'no' => $i + 1,

                        'risk' => $r->name,

                        'inherent' => $inherent ?? '-',
                        'residual' => $residual ?? '-',

                        'owner' => $r->user?->position?->name ?? '-',

                        'note' => $this->effectivenessNote($inherent, $residual),
                    ];
                });

                $view = 'reports.efektivitas_pengendalian';
                $title = 'Efektivitas Pengendalian';

                break;

            case 'list':
                $query = \App\Models\Risk::with([
                    'risk_assessment',
                    'riskMonitoringList'
                ]);

                $risks = $query->get();

                $data = $risks->map(function ($r, $i) {

                    $a = $r->risk_assessment->first();

                    // $monitor = $r->riskMonitoringList->sortByDesc('id')->first();
                    $monitor = $r->riskMonitoringList;

                    $inherent = $a?->inherent_score;
                    $residual = $a?->residual_score;

                    $deviation = null;

                    if ($inherent !== null && $residual !== null) {
                        $deviation = abs($residual - $inherent);
                    }

                    return [
                        'no' => $i + 1,

                        'risk' => $r->name,

                        'event_one_year' => $monitor?->risk_event_one_year ?? '-',

                        // INHERENT
                        'inherent_likelihood' => $a?->inherentrisklikelihood?->score ?? '-',
                        'inherent_impact' => $a?->inherentriskimpact?->score ?? '-',
                        'inherent_score' => $inherent ?? '-',

                        // RESIDUAL
                        'residual_likelihood' => $a?->residualrisklikelihood?->score ?? '-',
                        'residual_impact' => $a?->residualriskimpact?->score ?? '-',
                        'residual_score' => $residual ?? '-',

                        // DEVIATION
                        'deviation' => $deviation ?? '-',

                        // RECOMMENDATION
                        'recommendation' => $monitor?->recommendations ?? '-',
                    ];
                });

                $view = 'reports.daftar_pemantauan';
                $title = 'Daftar Pemantauan';

                break;

            case 'prinsip':

                // =========================
                // DUMMY: Prinsip Berkelanjutan
                // =========================
                $prinsip = [
                    [
                        'no' => 1,
                        'iso' => 'Bahwa perbaikan sinambung terhadap kerangka kerja manajemen risiko maupun prosesnya ditujukan agar pengelolaan risiko yang dipraktikkan organisasi senantiasa relevan dan dapat mendukung operasi / bisnis serta pencapaian sasaran.',
                        'praktik' => 'Menerapkan Tata Kelola Perusahaan sesuai visi dan misi',
                        'catatan' => '(apa yang harus dilakukan agar pengelolaan risiko yang dipraktikkan organisasi senantiasa relevan dan dapat mendukung operasi / bisnis serta pencapaian sasaran?)'
                    ],
                    [
                        'no' => 2,
                        'iso' => 'Selain itu, perbaikan sinambung terhadap manajemen risiko juga dapat diterapkan melalui peningkatan kapabilitas para pihak internal yang terlibat,',
                        'praktik' => 'Komunikasi & Konsultasi',
                        'catatan' => '(apa yang harus dilakukan agar terjadi peningkatan kapabilitas para pihak internal yang terlibat?)'
                    ],
                    [
                        'no' => 3,
                        'iso' => 'atau peningkatan ketersediaan sumber daya yang lebih memadai,',
                        'praktik' => 'Pelatihan tatap muka & online',
                        'catatan' => '(apa yang harus dilakukan agar terjadi peningkatan ketersediaan sumber daya yang lebih memadai?)'
                    ],
                    [
                        'no' => 4,
                        'iso' => 'atau maupun melalui peningkatan keandalan infrastruktur pendukung yang digunakan.',
                        'praktik' => 'Peningkatan sarana & prasarana',
                        'catatan' => '(apa yang harus dilakukan agar terjadi peningkatan keandalan infrastruktur pendukung yang digunakan?)'
                    ],
                ];

                // =========================
                // DUMMY: Rencana Kerja
                // =========================
                $rencana = [
                    [
                        'no' => 1,
                        'aktivitas' => 'Penerapan Tata Kelola yang berkelanjutan melalui berbagai macam keikutsertaan program',
                        'tujuan' => 'Memastikan Tata Kelola Perusahaan berjalan baik dan berkelanjutan serta sesuai dengan tujuan sasaran',
                        'pic' => 'Internal',
                        'waktu' => 'Q1'
                    ],
                    [
                        'no' => 2,
                        'aktivitas' => 'Rapat Bulanan Direksi, Bagian, Seksi & Unit',
                        'tujuan' => 'Memastikan kapasitas internal dapat berkomunikasi secara langsung antar bagian & seksi',
                        'pic' => 'Internal',
                        'waktu' => 'Q2'
                    ],
                    [
                        'no' => 3,
                        'aktivitas' => 'Pelatihan Pengelola Manajemen Risiko, Sosialisasi Fraud, Pelatihan Pemetaan Berbasis ArchGis & Pelatihan Pengelolaan Air Produksi Distribusi serta Pelatihan Tata Kelola Perusahaan',
                        'tujuan' => 'Meningkatkan Kapabilitas SDM',
                        'pic' => 'Internal & Eksternal',
                        'waktu' => 'Q3'
                    ],
                    [
                        'no' => 4,
                        'aktivitas' => 'Pengadaan Infrastruktur IT, Pengamanan Database & Pengadaan Alat Teknik',
                        'tujuan' => 'Peningkatan keandalan infrastruktur pendukung',
                        'pic' => 'Internal',
                        'waktu' => 'Q4'
                    ],
                ];

                $view = 'reports.pengaplikasian_prinsip';
                $title = 'Pengaplikasian Prinsip';

                $data = [
                    'prinsip' => $prinsip,
                    'rencana' => $rencana
                ];

                break;
            // nanti tinggal tambah case lain di sini
            default:
                abort(404, 'Report tidak ditemukan');
        }

        // ======================
        // OUTPUT
        // ======================
        
        $filename = $type . '-' . now()->format('Ymd');

        if ($format === 'pdf') {
            return Pdf::loadView($view, compact('data', 'title'))
                ->setPaper('a4', 'landscape')
                ->download($filename . '.pdf');
        }

        if ($format === 'excel') {
            return Excel::download(
                new \App\Exports\GenericExport($view, $data, $title),
                $filename . '.xlsx'
            );
        }

        abort(400, 'Format tidak valid');
    }

    private function mapTreatment($score)
    {
        if ($score >= 1 && $score <= 2) {
            return ['action' => 'Diterima', 'level' => 'Low'];
        }

        if ($score >= 3 && $score <= 6) {
            return ['action' => 'Diterima', 'level' => 'Low to Moderate'];
        }

        if ($score >= 8 && $score <= 10) {
            return ['action' => 'Dimitigasi', 'level' => 'Moderate'];
        }

        if ($score >= 12 && $score <= 16) {
            return ['action' => 'Dimitigasi', 'level' => 'Moderate to High'];
        }

        if ($score >= 20 && $score <= 25) {
            return ['action' => 'Dimitigasi', 'level' => 'High'];
        }

        return ['action' => '-', 'level' => '-'];
    }

    private function effectivenessNote($inherent, $residual)
    {
        if ($inherent === null || $residual === null) {
            return '-';
        }

        if ($inherent < $residual) {
            return 'Risiko Mengalami Peningkatan';
        }

        if ($inherent > $residual) {
            return 'Risiko Mengalami Penurunan';
        }

        return 'Risiko Tidak Mengalami Perubahan';
    }
}
