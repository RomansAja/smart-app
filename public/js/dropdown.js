
function toggleDropdown() {
    const menu = document.getElementById('dropdownMenu');
    menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
}

document.addEventListener('click', function(e) {
    // btn-more
    if (e.target.classList.contains("btn-more")) {
        const menu = e.target.nextElementSibling;
        menu.style.display = menu.style.display === "block" ? "none" : "block";
        return;
    }

    // navbar-user
    if (!e.target.closest('.navbar-user')) {
        const menu = document.getElementById('dropdownMenu');
        if (menu) menu.style.display = 'none';
    }

    // tutup semua btn-more dropdown jika klik di luar
    document.querySelectorAll(".dropdown-menu").forEach(m => {
        if (!m.previousElementSibling.classList.contains('btn-more')) return;
        m.style.display = "none";
    });
});