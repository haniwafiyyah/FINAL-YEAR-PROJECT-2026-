document.addEventListener("DOMContentLoaded", function () {
    const input = document.getElementById("searchInput");

    if (input) {
        // Highlight search focus
        input.addEventListener("focus", () => {
            input.style.border = "1px solid #c5a059";
            input.style.outline = "none";
        });

        input.addEventListener("blur", () => {
            input.style.border = "";
        });
    }
});

// Keluarkan fungsi ini supaya boleh diakses oleh onkeyup dalam HTML
function filterTable() {
    let input = document.getElementById("searchInput").value.toLowerCase();
    let tables = [
        document.getElementById("personalTable"),
        document.getElementById("companyTable")
    ].filter(Boolean);

    tables.forEach(table => {
        let rows = table.getElementsByTagName("tr");
        for (let i = 1; i < rows.length; i++) {
            let rowText = rows[i].textContent.toLowerCase();
            rows[i].style.display = rowText.includes(input) ? "" : "none";
        }
    });
}