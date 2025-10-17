function downloadPDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();
    
    const table = document.getElementById("laporanTable");
    const rows = table.querySelectorAll("tr");
    
    let tableContent = [];
    rows.forEach((row, rowIndex) => {
        let rowContent = [];
        row.querySelectorAll("td, th").forEach(cell => {
            rowContent.push(cell.innerText);
        });
        tableContent.push(rowContent);
    });

    doc.autoTable({
        head: [tableContent[0]],
        body: tableContent.slice(1),
    });

    doc.save("laporan-analisis.pdf");
}

function downloadExcel() {
    const table = document.getElementById("laporanTable");
    const wb = XLSX.utils.table_to_book(table, { sheet: "Laporan" });
    XLSX.writeFile(wb, "laporan-analisis.xlsx");
}

document.getElementById("downloadPDF").addEventListener("click", downloadPDF);
document.getElementById("downloadExcel").addEventListener("click", downloadExcel);
