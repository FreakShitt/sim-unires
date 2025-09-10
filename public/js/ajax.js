/**
 * Fungsi untuk proses logout
 * @param {string} url - URL logout endpoint
 */
function handleLogout(url) {
    $.ajax({
        url: url,
        type: 'POST',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function (response) {
            if (response.status == true) {
                window.location.href = '/login';
            }
        },
        error: function (xhr) {
            console.error('Logout failed:', xhr);
            window.location.href = '/login';
        },
    });
}

/**
 * Fungsi untuk menampilkan modal konfirmasi logout
 * @param {string} url - URL logout endpoint
 */
function confirmLogout(url) {
    Swal.fire({
        title: 'Ready to Leave?',
        text: "Choose 'Logout' below if you are ready to end your current session.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#858796',
        confirmButtonText: 'Logout',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            handleLogout(url);
        }
    });
}

const showToast = (icon, title) => {
    const position = icon === 'success' ? 'top-end' : 'bottom-end';
    const Toast = Swal.mixin({
        toast: true,
        position: position,
        iconColor: 'white',
        customClass: {
            popup: 'colored-toast',
        },
        showConfirmButton: false,
        timer: 2000,
        timerProgressBar: true,
    });
    Toast.fire({
        icon: icon,
        title: title,
    });
};

function confirmIt(message, callback) {
    Swal.fire({
        title: "Konfirmasi",
        text: message,
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes"
    }).then((result) => {
        if (result.isConfirmed) callback()
    });
}


function showSwal(type, title, message, details = null) {
    const config = {
        title: title,
        text: message,
        icon: type,
        confirmButtonText: 'OK',
        customClass: {
            popup: 'swal-custom-popup',
            title: 'swal-custom-title',
            content: 'swal-custom-content'
        }
    };


    if (details) {
        config.html = `
            <div class="swal-content-wrapper">
                <p class="swal-main-message">${message}</p>
                <div class="swal-details">
                    ${details}
                </div>
            </div>
        `;
        delete config.text;
    }


    if (type === 'success') {
        config.confirmButtonColor = '#28a745';
        config.timer = 3000;
        config.timerProgressBar = true;
    }


    if (type === 'error') {
        config.confirmButtonColor = '#dc3545';
        config.allowOutsideClick = false;
    }

    return Swal.fire(config);
}

function showLoading(message = 'Memproses data...') {
    Swal.fire({
        title: message,
        html: `
            <div class="loading-container">
                <div class="spinner-border text-primary" role="status">
                    <span class="sr-only">Loading...</span>
                </div>
                <p class="mt-3 text-muted">Mohon tunggu sebentar</p>
            </div>
        `,
        showConfirmButton: false,
        allowOutsideClick: false,
        allowEscapeKey: false,
        customClass: {
            popup: 'swal-loading-popup'
        }
    });
}

function hideLoading() {
    Swal.close();
}