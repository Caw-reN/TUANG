
document.addEventListener("DOMContentLoaded", function() {
    
    // Cari elemen alert-nya
    let alertBox = document.getElementById('floating-alert');
    
    // Kalau alert-nya ADA di halaman ini, baru jalankan timer-nya
    if (alertBox) {
        setTimeout(function() {
            alertBox.classList.remove('show');
            alertBox.classList.add('fade');
            
            setTimeout(() => alertBox.remove(), 1000); 
        }, 5000);
    }
});