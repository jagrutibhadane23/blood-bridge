document.getElementById('signup-form').addEventListener('submit', function(event) {
    // DO NOT preventDefault() YET. We only prevent it if validation fails.
    
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirmPassword').value;

    if (password !== confirmPassword) {
        // Prevent the form from submitting if passwords don't match
        event.preventDefault(); 
        alert('Passwords do not match!');
        return;
    }
    
    // If we reach this point, validation passed, and the form is allowed 
    // to proceed with its default action: submitting to signup_handler.php
});