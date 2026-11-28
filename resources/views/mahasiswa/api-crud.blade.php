<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CRUD Data Mahasiswa</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-light">

<div class="container mt-5 mb-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Aplikasi CRUD Data Mahasiswa</h4>
            <small>Integrasi RESTful API Laravel menggunakan AJAX</small>
        </div>

        <div class="card-body">

            <!-- FORM MAHASISWA -->
            <h5 class="mb-3">Form Data Mahasiswa</h5>

            <form id="formMahasiswa">

                <div class="mb-3">
                    <label class="form-label">NIM</label>
                    <input type="text" id="nim" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" id="nama" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Kelamin</label>
                    <select id="jk" class="form-select" required>
                        <option value="">Pilih Jenis Kelamin</option>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Program Studi</label>
                    <input type="text" id="prodi" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">No. Telepon</label>
                    <input type="text" id="no_telp" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea id="alamat" class="form-control" required></textarea>
                </div>

                <button type="submit" id="btnSimpan" class="btn btn-primary">
                    Tambah Data
                </button>

                <button type="button" class="btn btn-secondary" onclick="resetForm()">
                    Reset
                </button>

            </form>

            <hr>

            <!-- TABEL MAHASISWA -->
            <h5 class="mt-4 mb-3">Daftar Mahasiswa</h5>

            <div class="table-responsive">

                <table class="table table-bordered table-striped table-hover">

                    <thead class="table-primary">
                        <tr>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Jenis Kelamin</th>
                            <th>Prodi</th>
                            <th>No. Telepon</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="dataMahasiswa">
                        <tr>
                            <td colspan="7" class="text-center">
                                Data sedang dimuat...
                            </td>
                        </tr>
                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>


<script>

// Alamat RESTful API
const API = '/api/mahasiswa';

// Menyimpan status edit
let modeEdit = false;
let nimLama = null;


// ===================================
// READ: MENAMPILKAN DATA MAHASISWA
// ===================================

function tampilData() {

    fetch(API, {
        method: 'GET',
        headers: {
            'Accept': 'application/json'
        }
    })

    .then(response => {

        if (!response.ok) {
            throw new Error('Gagal mengambil data mahasiswa');
        }

        return response.json();

    })

    .then(hasil => {

        const data = hasil.data ?? hasil;
        let tabel = '';

        if (data.length === 0) {

            tabel = `
                <tr>
                    <td colspan="7" class="text-center">
                        Belum ada data mahasiswa
                    </td>
                </tr>
            `;

        } else {

            data.forEach(mahasiswa => {

                tabel += `
                    <tr>
                        <td>${mahasiswa.nim}</td>
                        <td>${mahasiswa.nama}</td>
                        <td>${mahasiswa.jk}</td>
                        <td>${mahasiswa.prodi}</td>
                        <td>${mahasiswa.no_telp}</td>
                        <td>${mahasiswa.alamat}</td>

                        <td>
                            <button class="btn btn-warning btn-sm mb-1"
                                onclick="editData('${mahasiswa.nim}')">
                                Edit
                            </button>

                            <button class="btn btn-danger btn-sm mb-1"
                                onclick="hapusData('${mahasiswa.nim}')">
                                Hapus
                            </button>
                        </td>
                    </tr>
                `;

            });

        }

        document.getElementById('dataMahasiswa').innerHTML = tabel;

    })

    .catch(error => {

        document.getElementById('dataMahasiswa').innerHTML = `
            <tr>
                <td colspan="7" class="text-center text-danger">
                    ${error.message}
                </td>
            </tr>
        `;

    });

}


// ===================================
// CREATE DAN UPDATE
// ===================================

document.getElementById('formMahasiswa').addEventListener('submit', function(e) {

    e.preventDefault();

    const data = {

        nim: document.getElementById('nim').value,
        nama: document.getElementById('nama').value,
        jk: document.getElementById('jk').value,
        prodi: document.getElementById('prodi').value,
        no_telp: document.getElementById('no_telp').value,
        alamat: document.getElementById('alamat').value

    };

    let url = API;
    let method = 'POST';

    // Jika sedang edit, gunakan PUT
    if (modeEdit) {

        url = API + '/' + encodeURIComponent(nimLama);
        method = 'PUT';

    }

    fetch(url, {

        method: method,

        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },

        body: JSON.stringify(data)

    })

    .then(async response => {

        const hasil = await response.json();

        if (!response.ok) {
            throw new Error(hasil.message || 'Data gagal disimpan');
        }

        return hasil;

    })

    .then(hasil => {

        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: hasil.message || 'Data berhasil disimpan'
        });

        resetForm();
        tampilData();

    })

    .catch(error => {

        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: error.message
        });

    });

});


// ===================================
// EDIT: MENGAMBIL DATA UNTUK DIUBAH
// ===================================

function editData(nim) {

    fetch(API + '/' + encodeURIComponent(nim), {

        method: 'GET',

        headers: {
            'Accept': 'application/json'
        }

    })

    .then(response => {

        if (!response.ok) {
            throw new Error('Data mahasiswa tidak ditemukan');
        }

        return response.json();

    })

    .then(hasil => {

        const mahasiswa = hasil.data ?? hasil;

        document.getElementById('nim').value = mahasiswa.nim;
        document.getElementById('nama').value = mahasiswa.nama;
        document.getElementById('jk').value = mahasiswa.jk;
        document.getElementById('prodi').value = mahasiswa.prodi;
        document.getElementById('no_telp').value = mahasiswa.no_telp;
        document.getElementById('alamat').value = mahasiswa.alamat;

        // Mengaktifkan mode edit
        modeEdit = true;
        nimLama = mahasiswa.nim;

        // NIM dijadikan identitas data dan tidak diubah
        document.getElementById('nim').readOnly = true;

        document.getElementById('btnSimpan').innerText = 'Simpan Perubahan';

        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });

    })

    .catch(error => {

        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: error.message
        });

    });

}


// ===================================
// DELETE: MENGHAPUS DATA MAHASISWA
// ===================================

function hapusData(nim) {

    Swal.fire({

        title: 'Apakah kamu yakin?',
        text: 'Data mahasiswa akan dihapus!',
        icon: 'warning',

        showCancelButton: true,

        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',

        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'

    })

    .then(result => {

        if (result.isConfirmed) {

            fetch(API + '/' + encodeURIComponent(nim), {

                method: 'DELETE',

                headers: {
                    'Accept': 'application/json'
                }

            })

            .then(async response => {

                const hasil = await response.json();

                if (!response.ok) {
                    throw new Error(hasil.message || 'Data gagal dihapus');
                }

                return hasil;

            })

            .then(hasil => {

                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: hasil.message || 'Data berhasil dihapus'
                });

                tampilData();

            })

            .catch(error => {

                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: error.message
                });

            });

        }

    });

}


// ===================================
// RESET FORM
// ===================================

function resetForm() {

    document.getElementById('formMahasiswa').reset();

    modeEdit = false;
    nimLama = null;

    document.getElementById('nim').readOnly = false;

    document.getElementById('btnSimpan').innerText = 'Tambah Data';

}


// ===================================
// MENAMPILKAN DATA SAAT HALAMAN DIBUKA
// ===================================

tampilData();

</script>

</body>
</html>
