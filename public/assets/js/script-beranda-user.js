document.addEventListener("DOMContentLoaded", function () {
    // Tampilkan/Sembunyikan Form Pesan
    const buttonPesan = document.getElementById("btnPesanTiket");
    const formPesan = document.getElementById("formPemesanan");

    if (buttonPesan && formPesan) {
        buttonPesan.addEventListener("click", function () {
            formPesan.style.display = (formPesan.style.display === "none" || formPesan.style.display === "")
                ? "block" : "none";
        });
    }
});