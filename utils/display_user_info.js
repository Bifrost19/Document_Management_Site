document.addEventListener('DOMContentLoaded', async () => {
    const userPanel = document.getElementById('userPanel');
    const userInfo = document.getElementById('userInfo');
    const logoutBtn = document.getElementById('logoutBtn');

    const response = await fetch('../utils/session.php');
    const data = await response.json();
    
    if (data.name) {
        userInfo.textContent = `${data.name} (${data.category})`;
        logoutBtn.style.display = 'inline-block';
    } else {
        window.location.href = '../authentication/register.html';
    }

    logoutBtn.addEventListener('click', async () => {
        const res = await fetch('../authentication/logout.php', { method: 'POST' });
        if (res.ok) {
            window.location.href = '../authentication/register.html';
        }
    });
});