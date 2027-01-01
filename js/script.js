const menu = document.getElementById("menu");
const nav = document.getElementById("nav");
menu.addEventListener("click", function () { nav.classList.toggle("terbuka"); });
const filter = document.getElementById("filter");
if (filter !== null) {
    filter.addEventListener("change", function () {
        const kartu = document.querySelectorAll(".kartu[data-status]");
        let jumlah = 0;
        for (const item of kartu) {
            const tampil = filter.value == "semua" || item.dataset.status == filter.value;
            item.hidden = !tampil;
            if (tampil) { jumlah++; }
        }
        document.getElementById("kosong").hidden = jumlah > 0;
    });
}
const form = document.getElementById("form-servis");
if (form !== null) {
    form.addEventListener("submit", function (event) {
        const biaya = document.getElementById("biaya").value;
        const status = document.getElementById("status").value;
        const pesan = document.getElementById("error-form");
        pesan.textContent = "";

        // kolom wajib tidak boleh kosong atau hanya spasi
        const kolom = ["nama_pelanggan", "nomor_polisi", "jenis_motor", "keluhan", "biaya"];
        for (const id of kolom) {
            if (document.getElementById(id).value.trim() === "") {
                event.preventDefault();
                pesan.textContent = "Semua kolom wajib diisi.";
                return;
            }
        }

        if (status == "selesai" && Number(biaya) <= 0) {
            event.preventDefault();
            pesan.textContent = "Servis selesai memerlukan biaya lebih dari nol.";
        }
    });
}

const formHapus = document.querySelectorAll(".form-hapus");
for (const item of formHapus) {
    item.addEventListener("submit", function (event) {
        if (!confirm("Yakin menghapus servis ini?")) {
            event.preventDefault();
        }
    });
}
