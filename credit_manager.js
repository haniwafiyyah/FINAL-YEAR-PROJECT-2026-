function showSection(id) {
    document.querySelectorAll('.section').forEach(s => s.classList.add('hidden'));
    document.getElementById(id).classList.remove('hidden');
}

function toggleView() {
    const tableArea = document.getElementById('tableArea');
    const chartArea = document.getElementById('chartArea');
    tableArea.classList.toggle('hidden');
    chartArea.classList.toggle('hidden');
    if (!chartArea.classList.contains('hidden')) renderChart();
}

function renderChart() {
    const ctx = document.getElementById('myChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Deluxe', 'Suite', 'Dining'],
            datasets: [{ label: 'Profit (RM)', data: [45000, 65000, 12000], backgroundColor: '#c5a059' }]
        }
    });
}

document.getElementById('menuLogout').onclick = () => { if(confirm("Logout?")) window.location.href = 'index.html'; };

document.getElementById('searchBar').onkeyup = function() {
    const filter = this.value.toUpperCase();
    ['tblPersonal', 'tblCompany'].forEach(id => {
        const rows = document.getElementById(id).getElementsByTagName('tr');
        for (let i = 1; i < rows.length; i++) {
            rows[i].style.display = rows[i].innerText.toUpperCase().indexOf(filter) > -1 ? "" : "none";
        }
    });
};