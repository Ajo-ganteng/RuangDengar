document.getElementById('scrollToForm')?.addEventListener('click', () => {
    document.getElementById('aspirasiForm')?.scrollIntoView({ behavior: 'smooth' });
});

// Tampilkan pesan sukses/error jika ada dari URL parameter
const urlParams = new URLSearchParams(window.location.search);
const status = urlParams.get('status');
if (status === 'success') {
    const msgDiv = document.getElementById('messageBox');
    if (msgDiv) {
        msgDiv.innerHTML = '<div class="success">✅ Aspirasi berhasil dikirim! Terima kasih, suaramu tersimpan di database.</div>';
        setTimeout(() => msgDiv.innerHTML = '', 5000);
    }
} else if (status === 'error') {
    const msgDiv = document.getElementById('messageBox');
    if (msgDiv) {
        msgDiv.innerHTML = '<div class="error">❌ Gagal mengirim aspirasi. Silakan coba lagi.</div>';
    }
}