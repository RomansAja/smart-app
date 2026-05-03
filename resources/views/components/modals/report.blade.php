<div id="reportModal" class="modal-overlay">
    <div class="modal">

        <h3>Generate Laporan</h3>

        <form method="GET" action="/laporan/generate">

            <input type="hidden" name="type" id="reportType">

            <label>Rentang Tanggal</label>
            <input type="date" name="from">
            <input type="date" name="to">

            <button class="btn-primary">Generate PDF</button>
        </form>

    </div>
</div>

<script>
    const modal = document.getElementById('reportModal');

    modal.addEventListener('click', function(e) {
        // kalau yang diklik adalah overlay (bukan isi modal)
        if (e.target === modal) {
            closeDeleteModal();
        }
    });
</script>