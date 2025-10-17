document.addEventListener("DOMContentLoaded", function () {
    const namaBarangSelect = document.getElementById("namaBarang");
    const kategoriInput = document.getElementById("kategori");
    const jumlahInput = document.getElementById("jumlah");
    let selectedStock = 0;

    namaBarangSelect.addEventListener("change", function () {
        const selectedOption = namaBarangSelect.options[namaBarangSelect.selectedIndex];
        const category = selectedOption.getAttribute("data-category");
        selectedStock = parseInt(selectedOption.getAttribute("data-stock"));

        kategoriInput.value = category;
    });

    jumlahInput.addEventListener("input", function () {
        const jumlah = parseInt(jumlahInput.value);
        if (jumlah > selectedStock) {
            alert("Jumlah melebihi stok yang tersedia!");
            jumlahInput.value = "";
        }
    });
});
