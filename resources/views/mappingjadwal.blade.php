@include('sidebar')
@include('navbar')
<link rel="stylesheet" href="https://unpkg.com/trix@2.1.1/dist/trix.css">
<script src="https://unpkg.com/trix@2.1.1/dist/trix.umd.min.js"></script>

<!-- Pell CSS -->
<link rel="stylesheet" href="https://unpkg.com/pell/dist/pell.min.css">

<!-- Pell JS -->
<script src="https://unpkg.com/pell"></script>
<style>
    table {
        border-collapse: collapse !important;
    }

    table td,
    table th {
        border: 1px solid #dee2e6 !important;
    }
</style>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">

                    <h6 class="mb-0 fw-bold">Jadwal Pelajaran</h6>



                </div>
                <div class="card-body p-0">
                    <!-- jadwal -->

                    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
                        rel="stylesheet">

                    <div class="container-fluid p-3">

                        <h3 class="mb-3">Jadwal Pelajaran</h3>

                        <!-- TABEL 1 -->
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered table-sm text-center align-middle">

                                <thead class="table-primary">
                                    <tr>
                                        <th rowspan="2">JP</th>
                                        <th rowspan="2">Waktu</th>
                                        <th colspan="3">Senin</th>
                                        <th colspan="3">Selasa</th>
                                        <th colspan="3">Rabu</th>
                                    </tr>
                                    <tr>
                                        <th>7</th>
                                        <th>8</th>
                                        <th>9</th>
                                        <th>7</th>
                                        <th>8</th>
                                        <th>9</th>
                                        <th>7</th>
                                        <th>8</th>
                                        <th>9</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td></td>
                                        <td>07.00 - 07.20</td>
                                        <td colspan="3" rowspan="2" class="bg-warning">Upacara</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>

                                    <tr>
                                        <td>1</td>
                                        <td>07.20 - 08.00</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>

                                    <tr>
                                        <td>2</td>
                                        <td>08.00 - 08.40</td>
                                        <td>

                                        </td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>

                                    <tr>
                                        <td>3</td>
                                        <td>08.40 - 09.20</td>
                                        <td>G.7</td>
                                        <td>H.4</td>
                                        <td>J.7</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>

                                    <tr>
                                        <td>4</td>
                                        <td>09.20 - 10.00</td>
                                        <td>C.9</td>
                                        <td>G.8</td>
                                        <td>E.5</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>

                                    <tr>
                                        <td></td>
                                        <td>10.00 - 10.15</td>
                                        <td colspan="3" class="bg-secondary text-white">Istirahat</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>

                                    <tr>
                                        <td>5</td>
                                        <td>10.15 - 10.55</td>
                                        <td>C.9</td>
                                        <td>G.8</td>
                                        <td>E.5</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>

                                    <tr>
                                        <td>6</td>
                                        <td>10.55 - 11.35</td>
                                        <td>C.9</td>
                                        <td>J.3</td>
                                        <td>E.5</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>

                                    <tr>
                                        <td>7</td>
                                        <td>11.35 - 12.05</td>
                                        <td>H.4</td>
                                        <td>J.3</td>
                                        <td>A.12</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>

                                    <tr>
                                        <td></td>
                                        <td>12.05 - 12.20</td>
                                        <td colspan="3" class="bg-secondary text-white">Istirahat</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>

                                    <tr>
                                        <td>8</td>
                                        <td>12.20 - 13.00</td>
                                        <td>H.4</td>
                                        <td>J.3</td>
                                        <td>A.12</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                </tbody>

                            </table>
                        </div>


                        <!-- TABEL 2 -->
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm text-center align-middle">

                                <thead class="table-primary">
                                    <tr>
                                        <th rowspan="2">Waktu</th>
                                        <th colspan="3">Kamis</th>
                                        <th colspan="3">Jumat</th>
                                        <th colspan="3">Sabtu</th>
                                    </tr>
                                    <tr>
                                        <th>7</th>
                                        <th>8</th>
                                        <th>9</th>
                                        <th>7</th>
                                        <th>8</th>
                                        <th>9</th>
                                        <th>7</th>
                                        <th>8</th>
                                        <th>9</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td>07.00 - 07.20</td>
                                        <td colspan="3" rowspan="2" class="bg-warning">Upacara</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>

                                    <tr>
                                        <td>07.20 - 08.00</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>

                                    <tr>
                                        <td>08.00 - 08.40</td>
                                        <td>G.7</td>
                                        <td>H.4</td>
                                        <td>J.7</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>

                                    <tr>
                                        <td>08.40 - 09.20</td>
                                        <td>G.7</td>
                                        <td>H.4</td>
                                        <td>J.7</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>

                                    <tr>
                                        <td>09.20 - 10.00</td>
                                        <td>C.9</td>
                                        <td>G.8</td>
                                        <td>E.5</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>

                                    <tr>
                                        <td>10.00 - 10.15</td>
                                        <td colspan="3" class="bg-secondary text-white">Istirahat</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>

                                    <tr>
                                        <td>10.15 - 10.55</td>
                                        <td>C.9</td>
                                        <td>G.8</td>
                                        <td>E.5</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>

                                    <tr>
                                        <td>10.55 - 11.35</td>
                                        <td>C.9</td>
                                        <td>J.3</td>
                                        <td>E.5</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>

                                    <tr>
                                        <td>11.35 - 12.05</td>
                                        <td>H.4</td>
                                        <td>J.3</td>
                                        <td>A.12</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>

                                    <tr>
                                        <td>12.05 - 12.20</td>
                                        <td colspan="3" class="bg-secondary text-white">Istirahat</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>

                                    <tr>
                                        <td>12.20 - 13.00</td>
                                        <td>H.4</td>
                                        <td>J.3</td>
                                        <td>A.12</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                </tbody>

                            </table>
                        </div>

                    </div>

                    <!-- end jadwal -->

                    <!-- start -->
                    <div class="container">

                        <div class="card shadow-sm border-0">

                            <div class="card-body">

                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">

                                    <!-- KIRI: KODE + INFO -->
                                    <div class="d-flex align-items-center gap-3">

                                        <span class="badge bg-primary fs-6">G.7</span>

                                        <div>
                                            <div class="fw-bold">Matematika</div>
                                            <div class="text-muted small">Ining</div>
                                        </div>

                                    </div>

                                    <!-- KANAN: KELAS -->
                                    <div class="text-muted small">
                                        Kelas 7
                                    </div>

                                    <!-- FORM -->
                                    <div class="d-flex gap-2">

                                        <div>
                                            <label class="form-label small mb-1">Hari</label>
                                            <select class="form-select form-select-sm">
                                                <option>Senin</option>
                                                <option>Selasa</option>
                                            </select>
                                        </div>

                                        <div>
                                            <label class="form-label small mb-1">Jam</label>
                                            <select class="form-select form-select-sm">
                                                <option>1</option>
                                                <option>2</option>
                                                <option>3</option>
                                            </select>
                                        </div>

                                    </div>

                                    <!-- BUTTON -->
                                    <div class="d-flex gap-2">

                                        <button class="btn btn-outline-secondary btn-sm">
                                            Batal
                                        </button>

                                        <button class="btn btn-primary btn-sm">
                                            Simpan
                                        </button>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- end -->

                </div>
            </div>
        </div>
    </div>
</div>
<script>
    const select = document.getElementById('mapel');

    function updateSelectStyle() {
        const opt = select.options[select.selectedIndex];

        // ambil data
        const color = opt.dataset.color;
        const code = opt.dataset.code;

        // ubah tampilan select
        select.className = "form-control bg-" + color + " text-white";

        // kalau mau hanya tampil kode di luar select (opsional)
        console.log("Kode:", code);
    }

    select.addEventListener('change', updateSelectStyle);

    // init pertama
    updateSelectStyle();
</script>
@include('footerbar')
