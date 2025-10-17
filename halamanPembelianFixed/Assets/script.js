document.addEventListener('DOMContentLoaded', function () {
    loadPurchaseHistory();

    document.getElementById('namaBarang').addEventListener('change', function () {
        const selectedOption = this.options[this.selectedIndex];
        const category = selectedOption.getAttribute('data-category');
        document.getElementById('kategori').value = category || '';
    });

    document.querySelector('form').addEventListener('submit', function (event) {
        event.preventDefault();

        const namaBarang = document.getElementById('namaBarang').value;
        const kategori = document.getElementById('kategori').value;
        const jumlah = document.getElementById('jumlah').value;
        const supplier = document.getElementById('supplier').value;

        const today = new Date();
        const tanggal = today.getFullYear() + '-' + (today.getMonth() + 1).toString().padStart(2, '0') + '-' + today.getDate().toString().padStart(2, '0');

        const newPurchase = {
            tanggal: tanggal,
            namaBarang: namaBarang,
            kategori: kategori,
            jumlah: jumlah,
            supplier: supplier,
            status: 'Selesai'
        };

        savePurchaseToLocalStorage(newPurchase);

        addPurchaseToTable(newPurchase);

        this.reset();
    });

    document.getElementById('resetHistoryButton').addEventListener('click', function () {
        const password = prompt('Masukkan password untuk reset:');

        if (password) {
            fetch('reset_history.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ password: password })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    localStorage.removeItem('purchaseHistory');
                    document.getElementById('purchaseHistoryBody').innerHTML = '';
                    alert('Histori pembelian telah direset.');
                } else {
                    alert('Password salah. Tidak dapat mereset histori pembelian.');
                }
            });
        }
    });
});

function savePurchaseToLocalStorage(purchase) {
    const purchaseHistory = JSON.parse(localStorage.getItem('purchaseHistory')) || [];
    purchaseHistory.push(purchase);
    localStorage.setItem('purchaseHistory', JSON.stringify(purchaseHistory));
}

function loadPurchaseHistory() {
    const purchaseHistory = JSON.parse(localStorage.getItem('purchaseHistory')) || [];
    purchaseHistory.forEach(addPurchaseToTable);
}

function addPurchaseToTable(purchase) {
    const table = document.getElementById('purchaseHistoryBody');
    const newRow = document.createElement('tr');
    newRow.innerHTML = `<td>${purchase.tanggal}</td>
                        <td>${purchase.namaBarang}</td>
                        <td>${purchase.kategori}</td>
                        <td>${purchase.jumlah}</td>
                        <td>${purchase.supplier}</td>
                        <td>${purchase.status}</td>`;
    table.appendChild(newRow);
}
