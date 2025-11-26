$(document).ready(function() {
    const apiUrl = 'http://localhost';
    const token = localStorage.getItem('arca_token');

    if (!token) {
        window.location.href = 'login.html';
    }

    function loadModules() {
        $.ajax({
            url: apiUrl + '/auth/me',
            method: 'GET',
            headers: {
                'Authorization': 'Bearer ' + token
            },
            success: function(response) {
                if (response.success) {
                    const permissions = response.data.permissions;
                    let menuHtml = '';
                    if (permissions.includes('GL.VIEW')) {
                        menuHtml += `<li class="nav-item">
                            <a class="nav-link" href="#" data-screen="Chart of Accounts">Chart of Accounts</a>
                        </li>`;
                    }
                    if (permissions.includes('GL.JOURNAL.CREATE')) {
                        menuHtml += `<li class="nav-item">
                            <a class="nav-link" href="#" data-screen="Journal Entry">Journal Entry</a>
                        </li>`;
                    }
                    $('#sidebar-menu').html(menuHtml);
                } else {
                    alert(response.message);
                }
            },
            error: function() {
                alert('An error occurred');
            }
        });
    }

    function loadContent(screen) {
        $('#content').html(`<h1>${screen}</h1>`);
    }

    loadModules();

    $(document).on('click', '[data-screen]', function(e) {
        e.preventDefault();
        const screen = $(this).data('screen');
        loadContent(screen);
    });
});
