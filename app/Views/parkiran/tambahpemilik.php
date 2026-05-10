<header class="masthead">
  <div class="container position-relative">
    <div class="row justify-content-center">
      <div class="text-center">
        <div class="container">
          <div class="row">
            <div class="col">
              <h1 class="mt-3 text-white mb-4">Tambah Pemilik Motor</h1>
              <form action="/Parkiran/simpanpemilik" method="POST">
                <?= csrf_field(); ?>
                <div class="row mb-3">
                  <label for="id_pemilik" class="col-sm-2 col-form-label text-white mb-4">Id Pemilik</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control <?= ($validation->hasError('id_pemilik')) ? 'is-invalid' : ''; ?>" name="id_pemilik" id="id_pemilik">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="pemilik" class="col-sm-2 col-form-label text-white mb-4">Pemilik</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control <?= ($validation->hasError('pemilik')) ? 'is-invalid' : ''; ?>" name="pemilik" id="pemilik">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="motor" class="col-sm-2 col-form-label text-white mb-4">Motor</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control <?= ($validation->hasError('motor')) ? 'is-invalid' : ''; ?>" name="motor" id="motor">
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="warna" class="col-sm-2 col-form-label text-white mb-4">Warna</label>
                  <div class="col-sm-10">
                    <textarea name="warna" id="warna" class="form-control <?= ($validation->hasError('warna')) ? 'is-invalid' : ''; ?>"></textarea>
                  </div>
                </div>
                <div class="row mb-3">
                  <label for="plat" class="col-sm-2 col-form-label text-white mb-4">Plat Motor</label>
                  <div class="col-sm-10">
                    <input type="text" class="form-control <?= ($validation->hasError('plat')) ? 'is-invalid' : ''; ?>" name="plat" id="plat">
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