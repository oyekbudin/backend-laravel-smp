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
                                        <td>
                                            <select id="mapel" class="form-control">
                                                <option value="bg-primary text-white">G.7 Matematika</option>
                                                <option value="bg-success text-white">C.9 IPA</option>
                                                <option value="bg-warning text-dark">H.4 Bahasa</option>
                                            </select>
                                        </td>
                                        <td><select id="mapel" class="form-control">
                                                <option value="bg-primary text-white">G.7 Matematika</option>
                                                <option value="bg-success text-white">C.9 IPA</option>
                                                <option value="bg-warning text-dark">H.4 Bahasa</option>
                                            </select></td>
                                        <td><select id="mapel" class="form-control">
                                                <option value="bg-primary text-white">G.7 Matematika</option>
                                                <option value="bg-success text-white">C.9 IPA</option>
                                                <option value="bg-warning text-dark">H.4 Bahasa</option>
                                            </select></td>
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

                </div>
            </div>
        </div>
    </div>
</div>
<script>
    const select = document.getElementById('mapel');

    function updateColor() {
        select.className = "form-control " + select.value;
    }

    select.addEventListener('change', updateColor);

    // init pertama
    updateColor();
</script>
@include('footerbar')
