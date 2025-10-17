document.getElementById("barcodeQRForm").addEventListener("submit", function (event) {
    event.preventDefault();

    const itemID = document.getElementById("itemID").value;

    if (!itemID) {
        alert("Pilih barang terlebih dahulu.");
        return;
    }

    JsBarcode("#barcode", itemID, {
        format: "CODE128",
        lineColor: "#4d4d4d",
        width: 2,
        height: 50,
        displayValue: true,
    });

    const qrcodeContainer = document.getElementById("qrcode");
    qrcodeContainer.innerHTML = "";
    new QRCode(qrcodeContainer, {
        text: itemID,
        width: 128,
        height: 128,
        colorDark: "#4d4d4d",
        colorLight: "#f8f5ee",
    });
});
