<header class="masthead">
  <div class="container position-relative">
    <div class="row justify-content-center">
      <div class="text-center">
        <div class="container">
          <div class="row">
            <div class="col">
              <h1 class="mt-3 text-white mb-4">Perbaiki Data yang Markir</h1>
              <form action="/Parkiran/editdatamarkir/<?= $gedung['id_gedung']; ?>" method="POST">
                <?= csrf_field(); ?>
                <div class="row mb-3">
                  <label for="id_gedung" class="col-sm-2 col-form-label text-white">Id Gedung</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="id_gedung" id="id_gedung" autofocus value="<?= $gedung['id_gedung']; ?>">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="id_pemilik" class="col-sm-2 col-form-label text-white">Id Pemilik</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="id_pemilik" id="id_pemilik" autofocus value="<?= $gedung['id_pemilik']; ?>">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="lokasi" class="col-sm-2 col-form-label text-white">Lokasi</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name=" lokasi" id="lokasi" value="<?= $gedung['lokasi']; ?>">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="tanggal_masuk" class="col-sm-2 col-form-label text-white">Tanggal Masuk</label>
                  <div class="col-sm-10">
                    <input type="date" class="form-control" name="tanggal_masuk" id="tanggal_masuk" value="<?= $gedung['tanggal_masuk']; ?>">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="biaya" class="col-sm-2 col-form-label text-white">Biaya</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="biaya" id="biaya" value="<?= $gedung['biaya']; ?>">
                  </div>
                </div>
                <button type="submit" class="btn btn-outline-warning">Ubah Data</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
</header>