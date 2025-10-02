document.getElementById('fileDetailsForm').addEventListener('submit', async (event) => {
    event.preventDefault();

    const referenceNumber = document.getElementById('referenceNumber').value;
    const accessCode = document.getElementById('accessCode').value;
    
    try {
        const response = await fetch('view_details.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ referenceNumber, accessCode })
        });

        const data = await response.json();

        if (data.error) {
            document.getElementById('fileInfo').textContent = data.error;
        } else {
            document.getElementById('fileInfo').innerHTML = `
                <p><strong>Document name:</strong> ${data.fileName}</p>
                <p><strong>Category:</strong> ${data.category}</p>
                <p><strong>Upload date:</strong> ${data.uploadDate}</p>
                <p><strong>Size:</strong> ${data.size/1000} <strong>KB</strong></p>
                <p><strong>Preview count:</strong> ${data.preview_count}</p>
                <p><strong>Download count:</strong> ${data.download_count}</p>
                <p><strong>Edit count:</strong> ${data.edit_count}</p>
                <p><strong>Last edit date:</strong> ${data.last_edit_date}</p>
                <p><strong>Is file paused:</strong> ${data.isPaused? 'TRUE' : 'FALSE'}</p>
                <p><strong>Is file archived:</strong> ${data.isArchived? 'TRUE' : 'FALSE'}</p>
                <p><strong>Last edit user:</strong> ${data.last_edit_user}</p>
                <p><strong>File description:</strong> ${data.description}</p>
            `;
        }
    } catch (error) {
        console.error('Error:', error);
    }
});
