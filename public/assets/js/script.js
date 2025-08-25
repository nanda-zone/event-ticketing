document.addEventListener("DOMContentLoaded", function () {
    // Tampilkan/Sembunyikan Form Tambah Kategori
    const buttonKategori = document.getElementById("btn-showFormKategori");
    const formKategori = document.getElementById("formKategori");

    if (buttonKategori && formKategori) {
        buttonKategori.addEventListener("click", function () {
            formKategori.style.display = (formKategori.style.display === "none" || formKategori.style.display === "")
                ? "block" : "none";
        });
    }

    // Tampilkan/Sembunyikan Form Tambah Event
    const buttonEvent = document.getElementById("btn-showFormEvent");
    const formEvent = document.getElementById("formEvent");

    if (buttonEvent && formEvent) {
        buttonEvent.addEventListener("click", function () {
            formEvent.style.display = (formEvent.style.display === "none" || formEvent.style.display === "")
                ? "block" : "none";
        });
    }

    // Tampilkan/Sembunyikan Form edit kategori
    const buttonEdit = document.querySelectorAll(".btn-edit");
    const buttonCancel = document.querySelectorAll(".btn-cancel");

    buttonEdit.forEach(button => {
        button.addEventListener("click", function (e) {
            e.preventDefault();

            const id = this.getAttribute("data-id");
            const formRow = document.getElementById("form-edit-" + id);

            // Sembunyikan semua form edit lain dulu (biar gak numpuk)
            document.querySelectorAll(".form-edit-row").forEach(row => {
                row.style.display = "none";
            });

            // Tampilkan form edit milik baris yang diklik
            if (formRow) {
                formRow.style.display = "table-row";
            }
        });
    });

    buttonCancel.forEach(button => {
        button.addEventListener("click", function () {
            const id = this.getAttribute("data-id");
            const formRow = document.getElementById("form-edit-" + id);

            if (formRow) {
                formRow.style.display = "none";
            }
        });
    });

    // Tampilkan/Sembunyikan Form edit event
    const buttonEditEvent = document.querySelectorAll(".btn-edit-event");
    const buttonCancelEvent = document.querySelectorAll(".btn-cancel-event");

    buttonEditEvent.forEach(button => {
        button.addEventListener("click", function (e) {
            e.preventDefault();

            const id = this.getAttribute("data-id");
            const formRow = document.getElementById("form-edit-event-" + id);

            // Sembunyikan semua form edit lain dulu (biar gak numpuk)
            document.querySelectorAll(".form-edit-row").forEach(row => {
                row.style.display = "none";
            });

            // Tampilkan form edit milik baris yang diklik
            if (formRow) {
                formRow.style.display = "table-row";
            }
        });
    });

    buttonCancelEvent.forEach(button => {
        button.addEventListener("click", function () {
            const id = this.getAttribute("data-id");
            const formRow = document.getElementById("form-edit-event-" + id);

            if (formRow) {
                formRow.style.display = "none";
            }
        });
    });

});


