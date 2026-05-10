<header class="masthead">
  <div class="container position-relative">
    <div class="row justify-content-center">
    <div class="text-center">
        <div class="container" >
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
              <h1 class="text-white mb-4">Informasi yang Markir Kendaraan di Gedung</h1>
              <table class="table table-striped table-hover">
                <thead>
                  <tr class="table-dark">
                    <th scope="col">No</th>
                    <th scope="col">Pemilik Motor</th>
                    <th scope="col">Motor</th>
                    <th scope="col">Lokasi</th>
                    <th scope="col">Tanggal Masuk</th>
                    <th scope="col">biaya</th>
                    <th scope="col">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php $no = 1;
                  $ts = 0;
                  foreach ($objek as $r) : ?>
                    <tr class="table-info">
                      <th scope="row"><?= $no++; ?></th>
                      <td hidden><?= $r->id_gedung; ?></td>
                      <td hidden><?= $r->id_pemilik; ?></td>
                      <td><?= $r->pemilik; ?></td>
                      <td><?= $r->motor; ?></td>
                      <td><?= $r->lokasi; ?></td>
                      <td><?= $r->tanggal_masuk; ?></td>
                      <td><?= $r->biaya; ?></td>
                      <th scope="col"><a href="/Parkiran/detaildata/<?= $r->id_gedung; ?>" class="btn btn-outline-success">Detail</></button></th>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
              <a href="/Parkiran/tambahdata" class="btn btn-outline-light">Tambah Data Pemarkir</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>