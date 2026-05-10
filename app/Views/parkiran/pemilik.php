<header class="masthead">
  <div class="container position-relative">
    <div class="row justify-content-center">
      <div class="text-center">
        <div class="container">
          <div class="row">
            <div class="col">
              <br><br>
              <?php if (session()->getFlashdata('pesan')) : ?>
                <div class="alert alert-success" role="alert">
                  <?= session()->getFlashdata('pesan'); ?>
                </div>
              <?php endif; ?>
              <?php if (session()->getFlashdata('hapus')) : ?>
                <div class="alert alert-success" role="alert">
                  <?= session()->getFlashdata('hapus'); ?>
                </div>
              <?php endif; ?>
              <h1 class="text-white mb-4">Data Pemilik Kendaraan</h1><br>
              <table class="table table-striped table-hover">
                <thead>
                  <tr class="table-dark">
                    <th scope="col">No</th>
                    <th scope="col">Pemilik</th>
                    <th scope="col">Motor</th>
                    <th scope="col">Warna Motor</th>
                    <th scope="col">Plat Motor</th>
                    <th scope="col">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php $no = 1; ?>
                  <?php foreach ($objek as $r) : ?>
                    <tr class="table-info">
                      <th scope="row"><?= $no++; ?></th>
                      <td><?= $r['pemilik']; ?></td>
                      <td><?= $r['motor']; ?></td>
                      <td><?= $r['warna']; ?></td>
                      <td><?= $r['plat']; ?></td>
                      <th scope="col"><a href="detail/<?= $r['id_pemilik']; ?>" class="btn btn-outline-success">Detail</></button></th>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
              <a href="/Parkiran/tambahpemilik" class="btn btn-outline-light">Tambah Pemilik Motor</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>