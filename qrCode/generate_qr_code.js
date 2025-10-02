/**
 * Генерира QR код за даден текст.
 * @param {string} text - Текстът, който ще бъде кодиран.
 * @param {string} containerId - ID на контейнера, където ще се генерира QR кодът.
 */
function generateQRCode(text, containerId) {
    const qrCodeContainer = document.getElementById(containerId);
    if (!qrCodeContainer) {
        console.error(`Container with ID "${containerId}" not found.`);
        return;
    }

    // Изчиства стария QR код, ако съществува.
    qrCodeContainer.innerHTML = "";

    // Създава нов QR код.
    new QRCode(qrCodeContainer, {
        text: text,
        width: 200,
        height: 200
    });
}
