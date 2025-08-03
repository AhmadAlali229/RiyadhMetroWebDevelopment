// script.js
function togglePasswordVisibility() {
    const passwordInput = document.getElementById('password');
    const toggleButton = document.getElementById('toggle-password');

    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleButton.innerText = 'Hide';
    } else {
        passwordInput.type = 'password';
        toggleButton.innerText = 'Show';
    }
}