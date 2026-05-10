<header class="masthead">
  <div class="container position-relative">
    <div class="row justify-content-center">
      <div class="text-center">
        <div class="container">
          <div class="row">
            <div class="col">
              <h1 class="mt-3 text-white mb-4">Tambah Data yang Markir</h1>
              <form action="/Parkiran/savetambahdata" method="POST">
                <?= csrf_field(); ?>
                <div class="row mb-3">
                  <label for="id_gedung" class="col-sm-2 col-form-label text-white mb-4">Id Gedung</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control <?= ($validation->hasError('id_gedung')) ? 'is-invalid' : ''; ?>" name="id_gedung" id="id_gedung" autofocus>
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="id_pemilik" class="col-sm-2 col-form-label text-white mb-4">Id Pemilik</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control <?= ($validation->hasError('id_pemilik')) ? 'is-invalid' : ''; ?>" name="id_pemilik" id="id_pemilik">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="lokasi" class="col-sm-2 col-form-label text-white mb-4">Lokasi</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control <?= ($validation->hasError('lokasi')) ? 'is-invalid' : ''; ?>" name="lokasi" id="lokasi">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="tanggal_masuk" class="col-sm-2 col-form-label text-white mb-4">Tanggal Masuk</label>
                  <div class="col-sm-10">
                    <input type="date" class="form-control <?= ($validation->hasError('tanggal_masuk')) ? 'is-invalid' : ''; ?>" name="tanggal_masuk" id="tanggal_masuk">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="biaya" class="col-sm-2 col-form-label text-white mb-4">Biaya</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control <?= ($validation->hasError('biaya')) ? 'is-invalid' : ''; ?>" name="biaya" id="biaya">
                  </div>
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>