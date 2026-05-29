document.addEventListener('DOMContentLoaded', function () {
    const confirmButton = document.getElementById('confirmButton');
    const modal = document.getElementById('confirmModal');
    const cancelModal = document.getElementById('cancelModal');
    const submitModal = document.getElementById('submitModal');
    const submitReport = document.getElementById('submitReport');

    confirmButton.addEventListener('click', function () {
        modal.classList.add('open');
    });
    cancelModal.addEventListener('click', function () {
        modal.classList.remove('open');
    });
    submitModal.addEventListener('click', function () {
        submitReport.click();
    });

    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function (position) {
            document.getElementById('latitude').value = position.coords.latitude.toFixed(6);
            document.getElementById('longitude').value = position.coords.longitude.toFixed(6);
        }, function () {
            document.getElementById('latitude').value = 'GPS tidak tersedia';
            document.getElementById('longitude').value = 'GPS tidak tersedia';
        });
    } else {
        document.getElementById('latitude').value = 'GPS tidak tersedia';
        document.getElementById('longitude').value = 'GPS tidak tersedia';
    }
});
