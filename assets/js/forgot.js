function showReset() {
    document.getElementById('login-form').classList.remove('active');
    document.getElementById('login-form').classList.add('hide');
    document.getElementById('reset-form').classList.remove('hide');
    document.getElementById('reset-form').classList.add('active');
}

function showLogin() {
    document.getElementById('reset-form').classList.remove('active');
    document.getElementById('reset-form').classList.add('hide');
    document.getElementById('login-form').classList.remove('hide');
    document.getElementById('login-form').classList.add('active');
}
