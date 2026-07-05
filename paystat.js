document.addEventListener('DOMContentLoaded', function() {
    
    // 1. Logik Search & Filter (Digabungkan)
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');

    function applyFilters() {
        const searchTerm = searchInput.value.toLowerCase();
        const filterStatus = statusFilter.value.toLowerCase();
        const tables = ['personalTable', 'companyTable'];

        tables.forEach(tableId => {
            const table = document.getElementById(tableId);
            if (!table) return;
            
            const rows = table.querySelectorAll('tbody tr');
            // Cari indeks kolum STATUS dalam table header (thead)
            const headers = Array.from(table.querySelectorAll('th'));
            const statusIndex = headers.findIndex(th => th.innerText.trim().toUpperCase() === 'STATUS');

            rows.forEach(row => {
                const rowText = row.innerText.toLowerCase();
                const cells = row.getElementsByTagName('td');
                
                // Dapatkan nilai status berdasarkan indeks yang dijumpai
                const statusCell = statusIndex !== -1 ? cells[statusIndex].innerText.toLowerCase().trim() : '';

                const matchesSearch = rowText.includes(searchTerm);
                const matchesStatus = (filterStatus === 'all' || statusCell === filterStatus);

                row.style.display = (matchesSearch && matchesStatus) ? '' : 'none';
            });
        });
    }

    searchInput.addEventListener('keyup', applyFilters);
    statusFilter.addEventListener('change', applyFilters);

    // 2. Fungsi Mark as Paid (AJAX)
    document.querySelectorAll('.btn-mark-paid').forEach(button => {
        button.addEventListener('click', function() {
            let id = this.getAttribute('data-id');
            // Pastikan URL ni sama dengan Route anda
            fetch(`/finance/update-payment/${id}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(() => location.reload())
            .catch(err => console.error('Error:', err));
        });
    });
});