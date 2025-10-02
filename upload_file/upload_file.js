document.getElementById('uploadForm').addEventListener('submit', async function(event) {
    event.preventDefault();

    const formData = new FormData(this);
    try {
        const response = await fetch('../upload_file/upload.php', {
            method: 'POST',
            body: formData
        });

        if (response.ok) {
            const data = await response.json();
            document.getElementById('referenceNumber').textContent = data.referenceNumber;
            document.getElementById('accessCode').textContent = data.accessCode;

            generateQRCode(data.referenceNumber, 'qrCodeContainer');

            document.getElementById('qrSection').style.display = 'block';
        } else {
            console.error('Failed to upload document.');
        }
    } catch (error) {
        console.error('Error:', error);
    }
});