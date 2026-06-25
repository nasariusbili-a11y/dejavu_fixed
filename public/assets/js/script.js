// ======================================
// DEJAVU MILKSHAKE - MAIN SCRIPT
// ======================================

console.log("Dejavu Milkshake Loaded");

/**
 * Smooth scroll untuk link anchor
 */
document.addEventListener("DOMContentLoaded", function () {

    // Smooth scroll (jika ada anchor link)
    const links = document.querySelectorAll('a[href^="#"]');

    links.forEach(link => {
        link.addEventListener("click", function (e) {
            e.preventDefault();

            const targetId = this.getAttribute("href");
            const target = document.querySelector(targetId);

            if (target) {
                target.scrollIntoView({
                    behavior: "smooth"
                });
            }
        });
    });

});

/**
 * Konfirmasi hapus (global reusable)
 */
function confirmDelete(message = "Yakin ingin menghapus data ini?") {
    return confirm(message);
}

/**
 * Format angka ke Rupiah (frontend helper)
 */
function formatRupiah(number) {
    if (!number) return "Rp 0";

    return "Rp " + parseInt(number).toLocaleString("id-ID");
}

/**
 * Preview gambar sebelum upload
 */
function previewImage(input, imgSelector) {
    const file = input.files[0];

    if (file) {
        const reader = new FileReader();

        reader.onload = function (e) {
            document.querySelector(imgSelector).src = e.target.result;
        };

        reader.readAsDataURL(file);
    }
}

/**
 * Toast sederhana (optional UI alert)
 */
function showToast(message) {
    const toast = document.createElement("div");

    toast.innerText = message;
    toast.style.position = "fixed";
    toast.style.bottom = "20px";
    toast.style.right = "20px";
    toast.style.background = "#333";
    toast.style.color = "#fff";
    toast.style.padding = "10px 15px";
    toast.style.borderRadius = "8px";
    toast.style.zIndex = "9999";
    toast.style.fontSize = "14px";
    toast.style.opacity = "0.9";

    document.body.appendChild(toast);

    setTimeout(() => {
        toast.remove();
    }, 3000);
}