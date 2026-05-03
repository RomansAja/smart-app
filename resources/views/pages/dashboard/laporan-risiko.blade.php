@extends('layouts.app')

@section('title', 'Laporan Risiko')

@section('content')

<div class="container">

    {{-- =========================
        PAGE HEADER
    ========================= --}}
    <div class="page-header">
        <div class="page-title">
            <h1>Laporan Risiko</h1>
            <p class="page-subtitle">
                Pilih jenis laporan yang ingin Anda generate
            </p>
        </div>
    </div>

    {{-- =========================
        REPORT GRID
    ========================= --}}
    <div class="report-section">

    {{-- IDENTIFIKASI --}}
    <h2 class="report-group-title">Identifikasi & Analisis Risiko</h2>

    <div class="report-grid">

        <div class="report-card">
            <h3>Identifikasi Risiko</h3>
            <p>Daftar risiko yang teridentifikasi</p>
            <button class="btn-primary" onclick="openReportModal('identifikasi-risiko')">Generate</button>
        </div>

        <div class="report-card">
            <h3>Root Cause Analysis</h3>
            <p>Analisis penyebab utama risiko</p>
            <button class="btn-primary" onclick="openReportModal('root-cause')">Generate</button>
        </div>

        <div class="report-card">
            <h3>Analisis Risiko</h3>
            <p>Penilaian tingkat risiko</p>
            <button class="btn-primary" onclick="openReportModal('analisis-risiko')">Generate</button>
        </div>

        <div class="report-card">
            <h3>Reviu Risiko</h3>
            <p>Evaluasi ulang risiko yang ada</p>
            <button class="btn-primary" onclick="openReportModal('reviu')">Generate</button>
        </div>

    </div>

    {{-- PENGENDALIAN --}}
    <h2 class="report-group-title">Pengendalian Risiko</h2>

    <div class="report-grid">

        <div class="report-card">
            <h3>Internal Control Testing</h3>
            <p>Pengujian efektivitas kontrol</p>
            <button class="btn-primary" onclick="openReportModal('ict')">Generate</button>
        </div>

        <div class="report-card">
            <h3>Kegiatan Pengendalian</h3>
            <p>Aktivitas mitigasi risiko</p>
            <button class="btn-primary" onclick="openReportModal('control')">Generate</button>
        </div>

        <div class="report-card">
            <h3>Efektivitas Pengendalian</h3>
            <p>Evaluasi efektivitas kontrol</p>
            <button class="btn-primary" onclick="openReportModal('efektivitas')">Generate</button>
        </div>

        <div class="report-card">
            <h3>Rencana Tindak Pengendalian</h3>
            <p>Rencana perbaikan kontrol risiko</p>
            <button class="btn-primary" onclick="openReportModal('rtp')">Generate</button>
        </div>

    </div>

    {{-- MONITORING --}}
    <h2 class="report-group-title">Monitoring & Evaluasi</h2>

    <div class="report-grid">

        <div class="report-card">
            <h3>Kegiatan Pemantauan</h3>
            <p>Monitoring aktivitas risiko</p>
            <button class="btn-primary" onclick="openReportModal('kegiatan_pemantauan')">Generate</button>
        </div>

        <div class="report-card">
            <h3>Waktu & Kejadian Pemantauan</h3>
            <p>Tracking kejadian risiko</p>
            <button class="btn-primary" onclick="openReportModal('timeline')">Generate</button>
        </div>

        <div class="report-card">
            <h3>Daftar Pemantauan</h3>
            <p>Log aktivitas monitoring</p>
            <button class="btn-primary" onclick="openReportModal('list')">Generate</button>
        </div>

        <div class="report-card">
            <h3>Evaluasi & Perlakuan</h3>
            <p>Hasil evaluasi tindakan risiko</p>
            <button class="btn-primary" onclick="openReportModal('evaluasi')">Generate</button>
        </div>

    </div>

    {{-- GOVERNANCE --}}
    <h2 class="report-group-title">Komunikasi & Governance</h2>

    <div class="report-grid">

        <div class="report-card">
            <h3>Rencana Komunikasi</h3>
            <p>Strategi komunikasi risiko</p>
            <button class="btn-primary" onclick="openReportModal('komunikasi')">Generate</button>
        </div>

        <div class="report-card">
            <h3>Pengaplikasian Prinsip</h3>
            <p>Penerapan prinsip manajemen risiko</p>
            <button class="btn-primary" onclick="openReportModal('prinsip')">Generate</button>
        </div>

    </div>

</div>

</div>

{{-- =========================
    MODAL FILTER REPORT
========================= --}}
<div id="reportModal" class="modal-overlay">

    <div class="modal">

        <div class="modal-header">
            <h3>Generate Laporan</h3>
        </div>

        <div class="modal-body">

            <form method="GET" action="/laporan/generate">

                <input type="hidden" name="type" id="reportType">

                <label>Rentang Tanggal</label>

                <div class="form-row">
                    <input type="date" name="from" required>
                    <input type="date" name="to" required>
                </div>

                <label>Format</label>
                <select name="format">
                    <option value="pdf">PDF</option>
                    <option value="excel">Excel</option>
                </select>

        </div>

        <div class="modal-footer">

            <button type="button" class="btn-secondary"
                onclick="closeReportModal()">
                Batal
            </button>

            <button type="submit" class="btn-primary">
                Generate
            </button>

            </form>

        </div>

    </div>

</div>

<script>
function openReportModal(type) {
    document.getElementById('reportModal').classList.add('active');
    document.getElementById('reportType').value = type;

    document.querySelector('.modal-header h3').innerText =
        'Generate ' + type.replace('-', ' ');
}

function closeReportModal() {
    document.getElementById('reportModal').classList.remove('active');
}
</script>
@endsection