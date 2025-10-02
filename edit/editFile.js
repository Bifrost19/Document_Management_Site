document.addEventListener('DOMContentLoaded', async () => {
    const saveChangesButton = document.getElementById('saveChanges');
    const editFields = document.querySelectorAll('.edit-field');
    const descriptionField = document.getElementById('description');
    let extension = "";

    const urlParams = new URLSearchParams(window.location.search);
    const referenceNumber = urlParams.get('referenceNumber');
    async function fetchFileData() {
        try {
            const response = await fetch(`../edit/get_file_data.php?reference_number=${referenceNumber}`);
            
            const fileData = await response.json();         
            if (fileData.length > 0) {
                editFields.forEach(field => {
                    const attribute = field.dataset.attribute;
                    const currentValue = fileData[0][attribute];
                    field.querySelector('.current-value').textContent = currentValue;
                });
                
                fullFileName = fileData[0].document_name;
                extension = fullFileName.substring(fullFileName.lastIndexOf('.') + 1);
                extension = "." + extension;
            } else {
                alert('Failed to load file data.');
            }
        } catch (error) {
            console.error('Error fetching file data:', error);
        }
    }

    saveChangesButton.addEventListener('click', async () => {
        const changes = {};

        editFields.forEach(field => {
            const inputField = field.querySelector('.input');
            const input = inputField.value.trim();

            const attribute = field.dataset.attribute;

            if (input !== '') {
                changes[attribute] = input;
            }
            
        });

        if (changes["document_name"] != null) {
            changes["document_name"] = changes["document_name"] + extension;
        }
        
        try {
            const response = await fetch('../edit/save_file_changes.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ reference_number: referenceNumber, changes: changes}),
            });

            const result = await response.json();

            if (result.success) {
                alert('Changes saved successfully!');
                window.location.href = "../accessible_files/accessible_files.html";
            } else {
                alert('Error saving changes: ' + (result.error || 'Unknown error'));
                window.location.href = "../accessible_files/accessible_files.html";
            }
        } catch (error) {
            console.error('Error saving file changes:', error);
        }
    });

    fetchFileData();
});
