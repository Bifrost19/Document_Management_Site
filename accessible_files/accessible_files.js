document.addEventListener('DOMContentLoaded', async () => {
    const tableBody = document.querySelector('#fileList tbody');
    const distributePanel = document.getElementById('distributePanel');
    const userList = document.getElementById('userList');
    const saveAccessChanges = document.getElementById('saveAccessChanges');
    const closeDistributePanel = document.getElementById('closeDistributePanel');

    try {
        const response = await fetch('../accessible_files/accessible_files.php');
        const files = await response.json();

        if (files.length > 0) {
            files.forEach(file => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${file.document_name}</td>
                    <td>${file.reference_number}</td>
                    <td>
                        <button onclick="previewFile('${file.document_name}', '${file.reference_number}', '${file.isPaused}')">Preview</button>
                        <button onclick="editFile('${file.reference_number}', '${file.document_name}', '${file.isPaused}')">Edit</button>
                        <button onclick="downloadFile('${file.reference_number}')">Download</button>
                        <button hidden class="distribute-btn" data-ref="${file.reference_number}">Distribute</button>
                        <section class="checkbox-container">
                            <th hidden class="pauseElements">Pause</th>
                            <input hidden type="checkbox" class="pauseElements" data-ref="${file.reference_number}" ${file.isPaused ? 'checked' : ''}>
                            <th hidden class="archiveElements">Archive</th>
                            <input hidden type="checkbox" class="archiveElements" data-ref="${file.reference_number}" ${file.isArchived ? 'checked' : ''}>
                        </section>
                    </td>
                `;
                tableBody.appendChild(row);
            });

            document.querySelectorAll('.archiveElements').forEach(checkbox => {
                checkbox.addEventListener('change', async (event) => {
                    const referenceNumber = event.target.dataset.ref;
                    await toggleArchive(referenceNumber, event.target.checked);
                });
            });

            document.querySelectorAll('.pauseElements').forEach(checkbox => {
                checkbox.addEventListener('change', async (event) => {
                    const referenceNumber = event.target.dataset.ref;
                    await togglePause(referenceNumber, event.target.checked);
                });
            });

            const isAdmin = await checkIsAdmin();
            if (isAdmin) {
                document.querySelectorAll('.distribute-btn').forEach(button => {
                    button.removeAttribute('hidden');
                    button.addEventListener('click', openDistributePanel);
                });
                document.querySelectorAll('.archiveElements').forEach(elem => {
                    elem.removeAttribute('hidden');
                });
                document.querySelectorAll('.pauseElements').forEach(elem => {
                    elem.removeAttribute('hidden');
                });
            }
        } else {
            tableBody.innerHTML = '<tr><td colspan="6">No files available.</td></tr>';
        }
    } catch (error) {
        console.error('Error fetching files:', error);
        tableBody.innerHTML = '<tr><td colspan="6">Error fetching files.</td></tr>';
    }

    closeDistributePanel.addEventListener('click', () => {
        distributePanel.setAttribute('hidden', '');
    });

    saveAccessChanges.addEventListener('click', async () => {
        const fileRefNumber = distributePanel.dataset.fileRef;
        const checkboxes = userList.querySelectorAll('#checkBox1');
    
        const changes = [];
    
        for (const checkbox of checkboxes) {
            const userName = checkbox.dataset.user;
            const hasAccess = checkbox.checked; 

            const mayEditCheckbox = userList.querySelector(`#mayEditCheckbox[data-user="${userName}"]`);
            const mayEdit = mayEditCheckbox ? mayEditCheckbox.checked : false;

            if (!hasAccess && mayEditCheckbox) {
                mayEditCheckbox.checked = false;
                mayEditCheckbox.parentElement.style.display = 'none';
            }
    
            changes.push({ userName, hasAccess, mayEdit });
        }
    
        try {
            const response = await updateAccess(fileRefNumber, changes);
            if (response["success"]) {
                alert('Changes saved successfully!');
            } else {
                alert('Error updating access: ' + (response.error || 'Unknown error'));
            }
        } catch (error) {
            console.error('Error saving access changes:', error);
        }
    });
});

// Helper functions
async function checkIsAdmin() {
    const response = await fetch('../utils/check_admin.php');
    const result = await response.json();
    return result.isAdmin || false;
}

async function editFile(referenceNumber, documentName, isPaused) {
    var result = 0;
    try {
        const response = await fetch('../edit/load_edit_permission.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ reference_number: referenceNumber }),
        });

        result = await response.json();
    }
    
    catch (error) {
        console.error('Error checking file edit permission:', error);
    }

    if (isPaused == true && await checkIsAdmin() == false) {
        alert("Document has been paused!");
        return;
    }
    else if (result == 0) {
        alert('You do not have permission to edit this file.');
        return;
    }

    window.location.href = `../edit/edit_file.html?referenceNumber=${referenceNumber}`;
}

async function openDistributePanel(event) {
    const fileRefNumber = event.target.dataset.ref;
    const response = await fetch(`../file_actions/get_users.php?file_ref_number=${fileRefNumber}`);
    const users = await response.json();
    const userList = document.getElementById('userList');

    userList.innerHTML = users
        .map(user => `
            <p>
                ${user.name},
                ${user.category}
                <input id="checkBox1" type="checkbox" data-user="${user.name}" ${user.hasAccess ? 'checked' : ''}>
                <label for="checkBox1">Has access</label>
                ${user.hasAccess ? `
                    <input id="mayEditCheckbox" type="checkbox" data-user="${user.name}" ${user.may_edit ? 'checked' : ''}>
                    <label for="mayEditCheckbox">May edit</label>
                ` : ''}
            </p>
        `)
        .join('');

    const distributePanel = document.getElementById('distributePanel');
    distributePanel.dataset.fileRef = fileRefNumber;
    distributePanel.removeAttribute('hidden');

    
}

async function updateAccess(fileRefNumber, changes_param) {
    try {
        const response = await fetch('../file_actions/update_access.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ file_ref_number: fileRefNumber, changes: changes_param}),
        });
        
        const result = await response.json();
        if (result.success) {
            distributePanel.setAttribute('hidden', '');
            return {success: true};
        } else {
            alert('Error updating access: ' + (result.error || 'Unknown error'));
        }
    } catch (error) {
        console.error('Error updating access:', error);
    }
}

async function previewFile(fileName, referenceNumber, isPaused) {
    if (isPaused === true && !(await checkIsAdmin())) {
        alert("Document has been paused!");
        return;
    }

    try {
        await fetch('../increment_counts/increment_preview_count.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ reference_number: referenceNumber }),
        });

        if (fileName.endsWith('.pdf')) {
            window.open(`../file_actions/preview.php?referenceNumber=${referenceNumber}&file_type=pdf`);
        } else if (fileName.endsWith('.zip')) {
            window.open(`../file_actions/preview.php?referenceNumber=${referenceNumber}&file_type=zip`);
        } else {
            alert('Preview is not available for this file type.');
        }
    } catch (error) {
        console.error('Error with preview operation:', error);
    }
}


async function downloadFile(referenceNumber) {

    try {
        const response = await fetch('../file_actions/download.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ reference_number: referenceNumber }),
        });

        if (response.ok) {
            const blob = await response.blob();
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.style.display = 'none';
            a.href = url;

            const fileName = response.headers.get('Content-Disposition')?.match(/filename="(.+)"/)?.[1] || 'downloaded_file';

            a.download = fileName;
            document.body.appendChild(a);
            a.click();
            window.URL.revokeObjectURL(url);

            try {
                const response = await fetch('../increment_counts/increment_download_count.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ reference_number: referenceNumber }),
                });
        
            } catch (error) {
                console.error('Error with incrementing of download count:', error);
            }
        } else {
            alert("Document could not be found or has been paused!");
        }
    } catch (error) {
        console.error('Error with downloading:', error);
    }
}

async function toggleArchive(referenceNumber, isChecked) {
    try {
        const response = await fetch('../file_actions/archive_file.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ reference_number: referenceNumber, isArchived: isChecked }),
        });

        const result = await response.json();
        if (!result.success) {
            alert(result.error || 'Failed to update archive status.');
        }
    } catch (error) {
        console.error('Error updating archive status:', error);
    }
}

async function togglePause(referenceNumber, isChecked) {
    try {
        const response = await fetch('../file_actions/pause_file.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ reference_number: referenceNumber, isPaused: isChecked }),
        });

        const result = await response.json();
        if (!result.success) {
            alert(result.error || 'Failed to update pause status.');
        }
    } catch (error) {
        console.error('Error updating pause status:', error);
    }
}
