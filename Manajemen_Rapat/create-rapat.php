<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Rapat | SIMA HABATA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="d-flex">
    <nav class="sidebar flex-shrink-0">
        <div class="sidebar-header text-center p-4">
            <img src="" alt="SIMA HABATA" class="sidebar-logo">
        </div>

        <div class="user-profile px-3 mb-4">
            <div class="btn-profile d-flex align-items-center justify-content-between">
                <span class="profile-text"><i class="bi bi-person-circle me-2"></i>hadaina@gmail</span>
                <i class="bi bi-caret-down-fill small"></i>
            </div>
        </div>

        <ul class="nav flex-column px-2">
            <li class="nav-item">
                <a href="kode_sandy.php" class="nav-link"><i class="bi bi-calendar3 me-2"></i> Lihat Jadwal</a>
            </li>
            <li class="nav-item">
                <a href="buat-rapat.html" class="nav-link active"><i class="bi bi-plus-circle me-2"></i> Buat Rapat</a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link"><i class="bi bi-archive me-2"></i> Arsip Rapat</a>
            </li>
        </ul>
    </nav>

    <main class="content-area w-100 p-4">
        <h2 class="text-center fw-bold mb-5 mt-3">BUAT RAPAT</h2>

        <div class="container">
            <div class="row g-5">
                <div class="col-md-7">
                    <div class="mb-4">
                        <label class="fw-bold mb-1">Judul Rapat</label>
                        <input type="text" class="form-control custom-input-dark">
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-5">
                            <label class="fw-bold mb-1">Tanggal / waktu mulai</label>
                            <input type="datetime-local" class="form-control custom-input-dark">
                        </div>
                        <div class="col-md-2 d-flex align-items-end justify-content-center">
                            <span class="fs-2 mb-1">-</span>
                        </div>
                        <div class="col-md-5">
                            <label class="fw-bold mb-1">Tanggal / waktu selesai</label>
                            <input type="datetime-local" class="form-control custom-input-dark">
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="fw-bold">Add Peserta</label>
                            <a href="#" class="text-primary small text-decoration-none fw-bold" data-bs-toggle="modal" data-bs-target="#modalAddPeserta">+ Add Peserta</a>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered border-dark text-center align-middle" id="tablePeserta">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nama Peserta</th>
                                        <th>Username</th>
                                        <th>Lainnya</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                        <div class="text-end">
                            <button class="btn btn-navy px-4">save</button>
                        </div>
                    </div>
                </div>

                <div class="col-md-5">
                    <div class="mb-4">
                        <label class="fw-bold mb-1">Ruang Rapat</label>
                        <div class="d-flex gap-2">
                            <select class="form-select custom-input-dark">
                                <option selected disabled>Pilih Ruang Rapat</option>
                                <option>Comment Center</option>
                                <option>Garda</option>
                                <option>Aula</option>
                            </select>
                            <button class="btn btn-primary d-flex align-items-center gap-1" data-bs-toggle="modal" data-bs-target="#modalCreateRoom">
                                <i class="bi bi-plus-circle"></i> Create Room
                            </button>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="fw-bold mb-1">Nama Notulen</label>
                        <div class="position-relative">
                            <input type="text" id="inputNotulen" class="form-control custom-input-dark" placeholder="cari nama notulen..." autocomplete="off">
                            <i class="bi bi-x-circle-fill position-absolute end-0 top-50 translate-middle-y me-3 text-danger" id="clearNotulen" style="cursor:pointer; display:none;"></i>
                            
                            <div id="dropdownNotulen" class="list-group position-absolute w-100 shadow dropdown-notulen d-none">
                                <button type="button" class="list-group-item list-group-item-action">Altahaf Sandy</button>
                                <button type="button" class="list-group-item list-group-item-action">Raffa Al fatie</button>
                                <button type="button" class="list-group-item list-group-item-action">Hadaina Silmi</button>
                                <button type="button" class="list-group-item list-group-item-action">Rasyad Ahsan</button>
                            </div>
                        </div>
                    </div>

                    <div class="card bg-light p-3 border-0 shadow-sm rounded-4">
                        <label class="fw-bold mb-3">Fasilitas yg dibutuhkan</label>
                        <div class="row g-3">
                            <div class="col-6 d-flex align-items-center gap-2"><input type="checkbox" checked class="form-check-input"> Monitor</div>
                            <div class="col-6 d-flex align-items-center gap-2"><input type="checkbox" class="form-check-input"> Infokus</div>
                            <div class="col-6 d-flex align-items-center gap-2"><input type="checkbox" class="form-check-input"> Sound</div>
                            <div class="col-6 d-flex align-items-center gap-2"><input type="checkbox" class="form-check-input"> Colokan sambung</div>
                            <div class="col-6 d-flex align-items-center gap-2"><input type="checkbox" class="form-check-input"> Kursi</div>
                            <div class="col-6 d-flex align-items-center gap-2"><input type="checkbox" checked class="form-check-input"> Wifi</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <button class="btn btn-success rounded-pill px-5 py-2 fw-bold shadow">Create meeting</button>
            </div>
        </div>
    </main>
</div>

<div class="modal fade" id="modalCreateRoom" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-grey-modal p-4 shadow-lg text-white">
            <h3 class="text-center fw-bold mb-4">Buat Ruangan</h3>
            <div class="mb-3">
                <label class="fw-semibold mb-1">Nama Ruangan</label>
                <input type="text" class="form-control bg-dark-input text-white border-0" placeholder="input nama ruangan">
            </div>
            <div class="mb-4">
                <label class="fw-semibold mb-1">Lantai Ruangan</label>
                <select class="form-select bg-dark-input text-white border-0">
                    <option selected disabled>Lantai</option>
                    <option>1</option><option>2</option><option>3</option><option>4</option><option>5</option>
                </select>
            </div>
            <div class="text-center">
                <button class="btn btn-success px-4 rounded-pill fw-bold" style="background-color: #00e676; border: none;">create room</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalAddPeserta" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-grey-modal p-4 shadow-lg text-white">
            <div class="position-relative mb-4">
                <input type="text" id="inputCariPeserta" class="form-control rounded-pill pe-5" placeholder="enter nama peserta..">
                <i class="bi bi-search position-absolute end-0 top-50 translate-middle-y me-3 text-dark"></i>
            </div>
            <div class="table-responsive">
                <table class="table table-borderless text-white align-middle" id="tablePilihanPeserta">
                    <thead class="border-bottom border-secondary">
                        <tr><th>Nama Peserta</th><th>Username</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>Altahaf Sandy</td><td>009733301</td><td><span class="btn-tambahkan" onclick="tambahKeTabel('Altahaf Sandy', '009733301')">+tambahkan</span></td></tr>
                        <tr><td>Raffa Al fatie</td><td>0081595971</td><td><span class="btn-tambahkan" onclick="tambahKeTabel('Raffa Al fatie', '0081595971')">+tambahkan</span></td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // 1. Logika Tambah Peserta
    document.getElementById('inputCariPeserta').addEventListener('keyup', function() {
        let keyword = this.value.toLowerCase();
        let rows = document.querySelectorAll('#tablePilihanPeserta tbody tr');
        rows.forEach(row => {
            let nama = row.cells[0].innerText.toLowerCase();
            row.style.display = nama.includes(keyword) ? "" : "none";
        });
    });

    function tambahKeTabel(nama, username) {
        const tableBody = document.querySelector("#tablePeserta tbody");
        const row = `<tr><td>${nama}</td><td>${username}</td><td><span class="badge bg-danger px-3 py-2" style="cursor:pointer" onclick="this.closest('tr').remove()">delete</span></td></tr>`;
        tableBody.insertAdjacentHTML('beforeend', row);
        bootstrap.Modal.getInstance(document.getElementById('modalAddPeserta')).hide();
    }

    // 2. Logika Notulen Search & Clear (X)
    const inputNotulen = document.getElementById('inputNotulen');
    const dropdownNotulen = document.getElementById('dropdownNotulen');
    const clearNotulen = document.getElementById('clearNotulen');
    const listBtn = dropdownNotulen.getElementsByTagName('button');

    inputNotulen.addEventListener('keyup', function() {
        let val = this.value.toLowerCase();
        if (val.length > 0) {
            dropdownNotulen.classList.remove('d-none');
            clearNotulen.style.display = "block";
        } else {
            dropdownNotulen.classList.add('d-none');
            clearNotulen.style.display = "none";
        }
        for (let btn of listBtn) {
            btn.style.display = btn.innerText.toLowerCase().includes(val) ? "" : "none";
        }
    });

    for (let btn of listBtn) {
        btn.addEventListener('click', function() {
            inputNotulen.value = this.innerText;
            inputNotulen.readOnly = true;
            dropdownNotulen.classList.add('d-none');
        });
    }

    clearNotulen.addEventListener('click', function() {
        inputNotulen.value = "";
        inputNotulen.readOnly = false;
        this.style.display = "none";
        dropdownNotulen.classList.add('d-none');
    });

    document.addEventListener('click', (e) => { if(e.target !== inputNotulen) dropdownNotulen.classList.add('d-none'); });
</script>

</body>
</html>