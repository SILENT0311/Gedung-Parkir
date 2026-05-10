<header class="masthead">
  <div class="container position-relative">
    <div class="row justify-content-center">
      <div class="text-center">
        <div class="container">
          <div class="row">
            <div class="col">
              <h1 class="mt-3 text-white mb-4">Formulir Edit Data Pemilik Motor</h1>
              <form action="/Parkiran/editpemilik/<?= $objek['id_pemilik']; ?>" method="POST">
                <?= csrf_field(); ?>
                <div class="row mb-3">
                  <label for="id_pemilik" class="col-sm-2 col-form-label text-white">Id Pemilik</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="id_pemilik" id="id_pemilik" autofocus value="<?= $objek['id_pemilik']; ?>">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="pemilik" class="col-sm-2 col-form-label text-white">Nama Pemilik Motor</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="pemilik" id="pemilik" value="<?= $objek['pemilik']; ?>">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="motor" class="col-sm-2 col-form-label text-white">Nama Motor</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="motor" id="motor" value="<?= $objek['motor']; ?>">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="warna" class="col-sm-2 col-form-label text-white">Warna Motor</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="warna" id="warna" value="<?= $objek['warna']; ?>">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="plat" class="col-sm-2 col-form-label text-white">Plat Motor</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="plat" id="plat" value="<?= $objek['plat']; ?>">
                  </div>
                </div>
                <button type="submit" class="btn btn-outline-warning">Ubah Data</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>