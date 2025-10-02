document.addEventListener('DOMContentLoaded', async () => {
    const tableBody = document.querySelector('#fileList tbody');

    try {
        const response = await fetch('../distribute_categories/get_uncategorized_users.php');
        const users = await response.json();

        if (users.length > 0) {
            users.forEach(user => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${user.user_name}</td>
                    <td>${user.category}</td>
                    <td>
                        <button class="accept-btn" data-user="${user.user_name}" data-category="${user.category}">Accept</button>         
                    </td>
                `;
                tableBody.appendChild(row);
            });
        } else {
            tableBody.innerHTML = '<tr><td colspan="3">No requests available.</td></tr>';
        }
    } catch (error) {
        console.error('Error fetching files:', error);
        tableBody.innerHTML = '<tr><td colspan="3">Error fetching requests.</td></tr>';
    }

    tableBody.addEventListener('click', async (event) => {
        if (event.target.classList.contains('accept-btn')) {
            const button = event.target;
            const userName = button.dataset.user;
            const category = button.dataset.category;

            try {
                const response = await fetch('../distribute_categories/distribute_categories.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ user_name: userName, category: category }),
                });

                const result = await response.json();
                if (result['status'] == "success") {
                    alert('Request accepted!');
                    window.location.href = "../distribute_categories/distribute_categories.html";
                } else {
                    alert('Error accepting request: ' + (result.error || 'Unknown error'));
                }
            } catch (error) {
                console.error('Error accepting request:', error);
            }
        }
    });
});
