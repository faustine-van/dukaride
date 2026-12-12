var refreshSeconds = document.body.getAttribute('data-refresh');
if (refreshSeconds) {
    setTimeout(function () {
        window.location.reload();
    }, refreshSeconds * 1000);
}

var confirmButtons = document.querySelectorAll('[data-confirm]');
for (var i = 0; i < confirmButtons.length; i++) {
    confirmButtons[i].addEventListener('click', function (event) {
        if (!confirm(this.getAttribute('data-confirm'))) {
            event.preventDefault();
        }
    });
}

// 3. Hide alert messages after 5 seconds
var alerts = document.querySelectorAll('.alert');
for (var j = 0; j < alerts.length; j++) {
    (function (box) {
        setTimeout(function () {
            box.style.display = 'none';
        }, 5000);
    })(alerts[j]);
}
