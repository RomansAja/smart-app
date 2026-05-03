<div id="deleteModal" class="modal-overlay">
    <div class="modal">

        <div class="modal-header">
            <h3>Hapus Data</h3>
        </div>

        <div class="modal-body">
            <p id="deleteMessage">
                Apakah Anda yakin ingin menghapus data ini?
            </p>
        </div>

        <div class="modal-footer">
            <button class="btn-secondary" onclick="closeDeleteModal()">Batal</button>

            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-delete">Hapus</button>
            </form>
        </div>

    </div>
</div>

<script>
    const modal = document.getElementById('deleteModal');

    modal.addEventListener('click', function(e) {
        // kalau yang diklik adalah overlay (bukan isi modal)
        if (e.target === modal) {
            closeDeleteModal();
        }
    });
</script>