// Titik ribuan otomatis dan contoh isi tiap pos

const format = (nilai) => {
    const angka = nilai.replace(/\D/g, "");
    return angka ? Number(angka).toLocaleString("id-ID") : "";
};

const kolom = document.querySelectorAll(
    'input[name="gaji"], input[name="nominal"], input[name^="alokasi_"]',
);

kolom.forEach((input) => {
    input.type = "text";
    input.inputMode = "numeric";
    input.value = format(input.value);
    input.addEventListener("input", () => (input.value = format(input.value)));
});

// titik dibuang sebelum dikirim, sehingga server tetap menerima angka biasa
document.addEventListener("submit", (e) => {
    if (e.defaultPrevented) return; // pengguna menekan Batal pada konfirmasi

    kolom.forEach((input) => {
        if (e.target.contains(input))
            input.value = input.value.replace(/\./g, "");
    });
});

// kembali lewat tombol Back: beri titik lagi
window.addEventListener("pageshow", () => {
    kolom.forEach((input) => (input.value = format(input.value)));
});

// contoh isi pos, hanya di form tambah/ubah catatan
const contoh = {
    pokok: "Sarapan, makan siang, air galon, bahan masak, kost, transportasi.",
    tabungan: "Beli emas, investasi, setor tabungan.",
    darurat: "Berobat mendadak, servis kendaraan yang rusak.",
    lainnya: "Jajan, boba, kopi di kafe, nonton, pakaian, hiburan.",
};

const nominal = document.querySelector('input[name="nominal"]');
const pos = nominal?.form.querySelector('select[name="pos"]');

if (pos) {
    const teks = document.createElement("p");
    teks.className = "text-sm text-slate-500";
    pos.closest("label").after(teks);

    const tampilkan = () => (teks.textContent = "Contoh: " + contoh[pos.value]);
    pos.addEventListener("change", tampilkan);
    tampilkan();
}
