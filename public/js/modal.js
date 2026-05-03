// Delete Modal

function openDeleteModal(actionUrl, message = null) {
    const modal = document.getElementById('deleteModal');
    const form = document.getElementById('deleteForm');
    const text = document.getElementById('deleteMessage');

    form.action = actionUrl;

    if (message) {
        text.innerText = message;
    }

    modal.classList.add('active');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.remove('active');
}

// Report Modal

function openReportModal(type) {
    document.getElementById('reportModal').classList.add('active');
    document.getElementById('reportType').value = type;
}