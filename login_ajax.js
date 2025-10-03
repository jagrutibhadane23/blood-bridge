document.getElementById('login-form').addEventListener('submit', function(event) {
    event.preventDefault();
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;

    const formData = new FormData();
    formData.append('email', email);
    formData.append('password', password);

    fetch('login_handler.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Login successful! Redirecting...');
            // Redirect based on the user type sent from the PHP server
            if (data.user_type === 'blood_bank_admin') {
                window.location.href = 'blood_bank_dashboard.php';
            } else if (data.user_type === 'super_admin') {
                window.location.href = 'super_admin_dashboard.php';
            } else {
                // Default to simple user dashboard
                window.location.href = 'simple_user_dashboard.php';
            }
        } else {
            alert('Login failed: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred during login.');
    });
});