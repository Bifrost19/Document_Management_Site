async function checkIsAdmin() {
    try {
        const response = await fetch('../utils/check_admin.php');
        if (response.ok) {
            const result = await response.json();
            return result.isAdmin || false;
        } else {
            console.error('Failed to check admin status.');
            return false;
        }
    } catch (error) {
        console.error('Error:', error);
        return false;
    }
}

document.addEventListener('DOMContentLoaded', async () => {
    const isAdmin = await checkIsAdmin();
    if (isAdmin) {
        const distrNavPanel = document.getElementById('distrNavPanel');
        distrNavPanel.removeAttribute('hidden');
    }
});