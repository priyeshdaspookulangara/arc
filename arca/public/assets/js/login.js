$(document).ready(function() {
    $('#login-form').on('submit', function(e) {
        e.preventDefault();
        const email = $('#email').val();
        const password = $('#password').val();

        $.ajax({
            url: 'http://localhost/auth/login',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({ email: email, password: password }),
            success: function(response) {
                if (response.success) {
                    localStorage.setItem('arca_token', response.data.token);
                    localStorage.setItem('arca_user', JSON.stringify(response.data.user));
                    window.location.href = 'index.html';
                } else {
                    alert(response.message);
                }
            },
            error: function() {
                alert('An error occurred');
            }
        });
    });
});
