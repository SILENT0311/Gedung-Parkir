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
                    <h1 class="sh1">Informasi Pemilik Motor</h1>
                  </div>
                  <div class="card-body">
                    <h5 class="card-title">Id Pemilik Motor : <?= $objek['id_pemilik']; ?></h5>
                    <p class="card-text">Nama Pemilik : <?= $objek['pemilik']; ?></p>
                    <p class="card-text">Nama Motor : <?= $objek['motor']; ?></p>
                    <p class="card-text">Warna Motor : <?= $objek['warna']; ?></p>
                    <p class="card-text">Plat Motor : <?= $objek['plat']; ?></p>
                    <br>
                    <a href="/Parkiran/edit/<?= $objek['id_pemilik']; ?>" class="btn btn-outline-dark">Edit Data</a><br>
                    <br>
                    <a href="/Parkiran/hapus/<?= $objek['id_pemilik']; ?>" class="btn btn-outline-danger" onclick="return confirm('Apakah Yakin Data di Hapus?');">Hapus Data</a><br>
                    <br>
                    <a href="/Parkiran/pemilik" class="btn btn-outline-success">Kembali </a>
                  </div>
              </center>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>