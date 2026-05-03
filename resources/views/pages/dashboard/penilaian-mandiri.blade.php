@extends('layouts.app')

@section('title', 'Penilaian Mandiri')

@section('content')

<div class="container">

    {{-- HEADER --}}
    <div class="page-header">
        <div class="page-title">
            <h1>Penilaian Mandiri</h1>
            <p class="page-subtitle">
                Upload dokumen dan lakukan penilaian sesuai ketentuan
            </p>
        </div>
    </div>

    {{-- PROGRESS --}}
    <div class="progress-container">
        <div class="progress-info">
            Progress: 12 / 32 dokumen
        </div>

        <div class="progress">
            <div class="progress-bar" style="width: 37%"></div>
        </div>
    </div>

    {{-- LIST DOKUMEN --}}
    <div class="doc-list">

        {{-- Data Dummy --}}
        @php
        $scoreRubric = [
            'integrasi' => ['label' => 'Integrasi Kerangka Kerja MR', 'max' => 1],
            'perancangan' => ['label' => 'Perancangan Kerangka Kerja MR', 'max' => 2],
            'implementasi' => ['label' => 'Implementasi & Evaluasi', 'max' => 1],
            'komunikasi' => ['label' => 'Komunikasi & Konsultasi', 'max' => 1],
            'lingkup' => ['label' => 'Lingkup & Kriteria', 'max' => 1],
            'identifikasi' => ['label' => 'Identifikasi Risiko', 'max' => 3],
            'analisis' => ['label' => 'Analisis Risiko', 'max' => 3],
            'evaluasi' => ['label' => 'Evaluasi Risiko', 'max' => 2],
            'perlakuan' => ['label' => 'Perlakuan Risiko', 'max' => 2],
            'monitoring' => ['label' => 'Monitoring & Reviu', 'max' => 1],
            'pelaporan' => ['label' => 'Pelaporan', 'max' => 2],
        ];

        $documents = [
            [
                'name' => 'SIMR',
                'status' => 'Belum Lengkap',
                'scores' => [
                    'integrasi' => 1,
                    'perancangan' => 2,
                    'implementasi' => 1,
                    'komunikasi' => 1,
                    'lingkup' => 1,
                    'identifikasi' => 3,
                    'analisis' => 3,
                    'evaluasi' => 2,
                    'perlakuan' => 2,
                    'monitoring' => 1,
                    'pelaporan' => 2,
                ],
            ],
            [
                'name' => 'Sertifikat SIMR',
                'status' => 'Belum Lengkap',
                'scores' => [
                    'integrasi' => 1,
                    'perancangan' => 1,
                    'implementasi' => 0,
                    'komunikasi' => 1,
                    'lingkup' => 1,
                    'identifikasi' => 2,
                    'analisis' => 2,
                    'evaluasi' => 1,
                    'perlakuan' => 1,
                    'monitoring' => 1,
                    'pelaporan' => 1,
                ],
            ],
            [
                'name' => 'SK Tim Pengelola MR',
                'status' => 'Lengkap',
                'scores' => [
                    'integrasi' => 1,
                    'perancangan' => 2,
                    'implementasi' => 1,
                    'komunikasi' => 1,
                    'lingkup' => 1,
                    'identifikasi' => 3,
                    'analisis' => 3,
                    'evaluasi' => 2,
                    'perlakuan' => 2,
                    'monitoring' => 1,
                    'pelaporan' => 2,
                ],
            ],
        ];
        @endphp

        @foreach($documents as $doc)
        <div class="doc-card">

            {{-- HEADER --}}
            <div class="doc-header" onclick="toggleDoc(this)">
                <div>
                    <h3>{{ $doc['name'] }}</h3>
                    <small>Status: {{ $doc['status'] ?? 'Belum lengkap' }}</small>
                </div>

                <div class="doc-score-badge">
                    Skor: {{ array_sum($doc['scores'] ?? []) }} / 20
                </div>
            </div>

            {{-- BODY --}}
            <div class="doc-body">

                {{-- UPLOAD --}}
                <div class="upload-box">
                    <label>Upload Dokumen</label>
                    <input type="file" name="file_{{ $doc['name'] }}">
                </div>

                {{-- SCORE BREAKDOWN --}}
                <div class="score-section">

                    @foreach($scoreRubric as $key => $rubric)
                    <div class="score-row">

                        <span>{{ $rubric['label'] }}</span>

                        <span class="score-value">
                            {{ $doc['scores'][$key] ?? 0 }} / {{ $rubric['max'] }}
                        </span>

                    </div>
                    @endforeach

                </div>

                {{-- TOTAL --}}
                <div class="score-total">
                    Total Skor:
                    <b>{{ array_sum($doc['scores'] ?? []) }}</b>
                </div>

            </div>

        </div>
        @endforeach

    </div>

</div>

<script>
function toggleDoc(el) {
    el.parentElement.classList.toggle('active');
}
</script>

@endsection