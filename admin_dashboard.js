document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('staffModal');
    const form = document.getElementById('staffForm');

    const openModalBtn = document.getElementById('openModalBtn');

    if (openModalBtn) {
        openModalBtn.addEventListener('click', () => {
            openAddModal();
        });
    }

    window.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    });

    window.closeModal = function () {
        modal.style.display = 'none';
    }

    window.openAddModal = function () {
        form.reset();

        document.getElementById('modalTitle').textContent = "Add New Staff";
        form.action = "/staff/save";

        document.getElementById('staffId').value = "";

        modal.style.display = 'flex';
    }

    window.openEditModal = function (id, fullName, username, role) {
        form.reset();

        document.getElementById('modalTitle').textContent = "Edit Staff (" + id + ")";
        form.action = "/staff/save";

        document.getElementById('staffId').value = id;
        document.getElementById('staffFullName').value = fullName;
        document.getElementById('staffUsername').value = username;
        document.getElementById('staffRole').value = role;

        document.getElementById('staffPassword').value = "";

        modal.style.display = 'flex';
    }
    console.log("JS loaded");
});