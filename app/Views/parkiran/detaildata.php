<header class="masthead">
  <div class="container position-relative">
    <div class="row justify-content-center">
      <div class="text-center">
        <div class="container">
          <div class="row mt-4">
            <div class="col">
              <center>
                <div class="card text-bg-info mb-6" style="max-width: 30rem;" align="center">
                  <div class="card-header">
                    <h1 class="sh1">Informasi Data yang Markir</h1>
                  </div>
                  <div class="card-body">
                    <h5 class="card-title">Id Gendung : <?= $gedung['id_gedung']; ?></h5>
                    <p class="card-text">Id Pemilik : <?= $gedung['id_pemilik']; ?></p>
                    <p class="card-text">Lokasi : <?= $gedung['lokasi']; ?></p>
                    <p class="card-text">Tanggal Masuk : <?= $gedung['tanggal_masuk']; ?></p>
                    <p class="card-text">Biaya : <?= $gedung['biaya']; ?></p>
                    <br>
                    <a href="/Parkiran/editdata/<?= $gedung['id_gedung']; ?>" class="btn btn-outline-dark">Edit Data</a><br>
                    <br>
                    <a href="/Parkiran/hapusdata/<?= $gedung['id_gedung']; ?>" class="btn btn-outline-danger" onclick="return confirm('Apakah Yakin Data di Hapus?');">Hapus Data</a><br>
                    <br>
                    <a href="/Parkiran/gedung" class="btn btn-outline-success">Kembali ke Daftar</a>
                  </div>
                </div>
              </center>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>