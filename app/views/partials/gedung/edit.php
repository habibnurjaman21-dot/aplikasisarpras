<?php
$comp_model = new SharedController;
$page_element_id = "edit-page-" . random_str();
$current_page = $this->set_current_page_link();
$csrf_token = Csrf::$token;
$show_header = $this->show_header;
$data = $this->data;
?>

<section class="page" id="<?php echo $page_element_id; ?>" data-page-type="edit"
  data-page-url="<?php print_link($current_page); ?>">
  <?php if ($show_header) { ?>
    <div class="bg-light p-3 mb-3">
      <div class="container">
        <h4 class="record-title">Edit Gedung</h4>
      </div>
    </div>
  <?php } ?>

  <?php $this::display_page_errors(); ?>

  <form action="<?php print_link("gedung/edit/{$data['id_gedung']}?csrf_token=$csrf_token") ?>" method="post"
    class="needs-validation" novalidate>
    <input type="hidden" name="id_gedung" value="<?php echo $data['id_gedung']; ?>" />

    <div class="container bg-white p-4 rounded shadow">
      <h5 class="mb-4">Informasi Gedung</h5>

      <div class="form-group">
        <label for="nama_barang">Nama Barang <span class="text-danger">*</span></label>
        <input id="nama_barang" name="nama_barang" required type="text" class="form-control"
          value="<?php echo htmlspecialchars($data['nama_barang']); ?>" />
      </div>

      <div class="form-group">
        <label for="kode_gedung">Kode Gedung <span class="text-danger">*</span></label>
        <input id="kode_gedung" name="kode_gedung" required type="text" class="form-control"
          value="<?php echo htmlspecialchars($data['kode_gedung']); ?>" />
      </div>

      <div class="form-group">
        <label for="register">Register <span class="text-danger">*</span></label>
        <input id="register" name="register" required type="text" class="form-control"
          value="<?php echo htmlspecialchars($data['register']); ?>" />
      </div>

      <div class="form-group">
        <label for="kondisi_bangunan">Kondisi Bangunan <span class="text-danger">*</span></label>
        <select id="kondisi_bangunan" name="kondisi_bangunan" required class="form-control">
          <option value="">Pilih Kondisi</option>
          <option value="Baik" <?php echo ($data['kondisi_bangunan'] == 'Baik') ? 'selected' : ''; ?>>Baik</option>
          <option value="Sedang" <?php echo ($data['kondisi_bangunan'] == 'Sedang') ? 'selected' : ''; ?>>Sedang</option>
          <option value="Buruk" <?php echo ($data['kondisi_bangunan'] == 'Buruk') ? 'selected' : ''; ?>>Buruk</option>
        </select>
      </div>

      <div class="form-group">
        <label for="bertingkat">Jumlah Tingkat <span class="text-danger">*</span></label>
        <select id="bertingkat" name="bertingkat" required class="form-control">
          <option value="">Pilih Jumlah Tingkat</option>
          <?php for ($i = 0; $i <= 10; $i++) { ?>
            <option value="<?php echo $i; ?>" <?php echo ($data['bertingkat'] == $i) ? 'selected' : ''; ?>><?php echo $i; ?>
            </option>
          <?php } ?>
        </select>
      </div>

      <div class="form-group">
        <label for="beton">Kualitas Beton (1-10) <span class="text-danger">*</span></label>
        <select id="beton" name="beton" required class="form-control">
          <option value="">Pilih Kualitas Beton</option>
          <?php for ($j = 1; $j <= 10; $j++) { ?>
            <option value="<?php echo $j; ?>" <?php echo ($data['beton'] == $j) ? 'selected' : ''; ?>><?php echo $j; ?>
            </option>
          <?php } ?>
        </select>
      </div>

      <div class="form-group">
        <label for="luas_lantai">Luas Lantai (m²) <span class="text-danger">*</span></label>
        <input id="luas_lantai" name="luas_lantai" required type="number" class="form-control"
          value="<?php echo htmlspecialchars($data['luas_lantai']); ?>" />
      </div>

      <div class="form-group">
        <label for="letak_alamat">Letak Alamat <span class="text-danger">*</span></label>
        <textarea id="letak_alamat" name="letak_alamat" required
          class="form-control"><?php echo htmlspecialchars($data['letak_alamat']); ?></textarea>
      </div>

      <div class="form-group">
        <label for="tanggal">Tanggal <span class="text-danger">*</span></label>
        <input id="tanggal" name="tanggal" required type="date" class="form-control"
          value="<?php echo htmlspecialchars($data['tanggal']); ?>" />
      </div>

      <div class="form-group">
        <label for="luas_m2">Luas M² <span class="text-danger">*</span></label>
        <input id="luas_m2" name="luas_m2" required type="number" class="form-control"
          value="<?php echo htmlspecialchars($data['luas_m2']); ?>" />
      </div>

      <div class="form-group">
        <label for="status_tanah">Status Tanah <span class="text-danger">*</span></label>
        <input id="status_tanah" name="status_tanah" required type="text" class="form-control"
          value="<?php echo htmlspecialchars($data['status_tanah']); ?>" />
      </div>

      <div class="form-group">
        <label for="tahun">Tahun <span class="text-danger">*</span></label>
        <input id="tahun" name="tahun" required type="number" class="form-control"
          value="<?php echo htmlspecialchars($data['tahun']); ?>" />
      </div>

      <div class="form-group">
        <label for="asal_usul">Asal Usul <span class="text-danger">*</span></label>
        <input id="asal_usul" name="asal_usul" required type="text" class="form-control"
          value="<?php echo htmlspecialchars($data['asal_usul']); ?>" />
      </div>

      <div class="form-group">
        <label for="harga">Harga <span class="text-danger">*</span></label>
        <input id="harga" name="harga" required type="number" class="form-control"
          value="<?php echo htmlspecialchars($data['harga']); ?>" />
      </div>

      <div class="form-group">
        <label for="keterangan">Keterangan <span class="text-danger">*</span></label>
        <textarea id="keterangan" name="keterangan" required
          class="form-control"><?php echo htmlspecialchars($data['keterangan']); ?></textarea>
      </div>

      <div class="form-group">
        <label for="nama_gedung">Nama Gedung <span class="text-danger">*</span></label>
        <input id="nama_gedung" name="nama_gedung" required type="text" class="form-control"
          value="<?php echo htmlspecialchars($data['nama_gedung']); ?>" />
      </div>

      <div class="form-group text-center">
        <button type="submit" class="btn btn-primary">
          Update <i class="fa fa-send"></i>
        </button>
      </div>
    </div>
  </form>
</section>