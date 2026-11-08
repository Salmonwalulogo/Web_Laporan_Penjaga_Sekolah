document.querySelector('[data-toggle-password]')?.addEventListener('click', function () {
    const password = document.getElementById('password');
    if (password) {
        password.type = password.type === 'password' ? 'text' : 'password';
    }
});
