console.log("JavaScript aktif!");

let nomor = 3;

// TAMBAH DATA
function tambahData() {

    let perusahaan = document.getElementById("perusahaan").value;
    let posisi = document.getElementById("posisi").value;

    // Validasi input
    if (perusahaan === "" || posisi === "") {

        alert("Data harus diisi!");

        return;
    }

    // Ambil body tabel
    let tabel = document.getElementById("bodyTabel");

    // Tambah baris baru
    let row = tabel.insertRow();

    row.innerHTML = `
        <td>${nomor}</td>
        <td>${perusahaan}</td>
        <td>${posisi}</td>
        <td>Tersedia</td>

        <td>
            <button onclick="editData(this)">
                Edit
            </button>

            <button onclick="hapusData(this)">
                Hapus
            </button>
        </td>
    `;

    nomor++;

    // Reset input
    document.getElementById("perusahaan").value = "";
    document.getElementById("posisi").value = "";
}

// HAPUS DATA
function hapusData(button) {

    let row = button.parentNode.parentNode;

    row.remove();
}

// EDIT DATA
function editData(button) {

    let row = button.parentNode.parentNode;

    let perusahaan = row.cells[1];
    let posisi = row.cells[2];

    let perusahaanBaru = prompt(
        "Edit nama perusahaan:",
        perusahaan.innerHTML
    );

    let posisiBaru = prompt(
        "Edit posisi:",
        posisi.innerHTML
    );

    if (perusahaanBaru === null || posisiBaru === null) {
        return;
    }

    perusahaan.innerHTML = perusahaanBaru;
    posisi.innerHTML = posisiBaru;
}
