<?php
$comp_model = new SharedController;
$page_element_id = "add-page-" . random_str();
$current_page = $this->set_current_page_link();
$csrf_token = Csrf::$token;
$show_header = $this->show_header;
?>

<section class="page" id="<?php echo $page_element_id; ?>" data-page-type="add"
    data-page-url="<?php print_link($current_page); ?>">
    <?php if ($show_header) { ?>
        <div class="bg-light p-3 mb-3">
            <div class="container">
                <h4 class="record-title">Add New Gedung</h4>
            </div>
        </div>
    <?php } ?>

    <?php $this::display_page_errors(); ?>

    <form action="<?php print_link("gedung/add?csrf_token=$csrf_token") ?>" method="post" class="needs-validation"
        novalidate>
        <div class="container bg-white p-4 rounded shadow">
            <h5 class="mb-4">Informasi Gedung</h5>

            <div class="form-group">
                <label for="nama_barang">Nama Barang <span class="text-danger">*</span></label>
                <input id="nama_barang" name="nama_barang" required type="text" class="form-control"
                    placeholder="Enter Nama Barang" />
            </div>

            <div class="form-group">
                <label for="kode_gedung">Kode Gedung <span class="text-danger">*</span></label>
                <input id="kode_gedung" name="kode_gedung" required type="text" class="form-control"
                    placeholder="Enter Kode Gedung" />
            </div>

            <div class="form-group">
                <label for="register">Register <span class="text-danger">*</span></label>
                <input id="register" name="register" required type="text" class="form-control"
                    placeholder="Enter Register" />
            </div>

            <div class="form-group">
                <label for="kondisi_bangunan">Kondisi Bangunan <span class="text-danger">*</span></label>
                <select id="kondisi_bangunan" name="kondisi_bangunan" required class="form-control">
                    <option value="">Pilih Kondisi</option>
                    <option value="Baik">Baik</option>
                    <option value="Sedang">Sedang</option>
                    <option value="Buruk">Buruk</option>
                </select>
            </div>

            <div class="form-group">
                <label for="bertingkat">Jumlah Tingkat <span class="text-danger">*</span></label>
                <select id="bertingkat" name="bertingkat" required class="form-control">
                    <option value="">Pilih Jumlah Tingkat</option>
                    <?php for ($i = 0; $i <= 10; $i++) { ?>
                        <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label for="beton">Kualitas Beton (1-10) <span class="text-danger">*</span></label>
                <select id="beton" name="beton" required class="form-control">
                    <option value="">Pilih Kualitas Beton</option>
                    <?php for ($j = 1; $j <= 10; $j++) { ?>
                        <option value="<?php echo $j; ?>"><?php echo $j; ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label for="luas_lantai">Luas Lantai (m²) <span class="text-danger">*</span></label>
                <input id="luas_lantai" name="luas_lantai" required type="number" class="form-control"
                    placeholder="Enter Luas Lantai" />
            </div>

            <div class="form-group">
                <label for="letak_alamat">Letak Alamat <span class="text-danger">*</span></label>
                <textarea id="letak_alamat" name="letak_alamat" required class="form-control"
                    placeholder="Enter Letak Alamat"></textarea>
            </div>

            <div class="form-group">
                <label for="tanggal">Tanggal <span class="text-danger">*</span></label>
                <input id="tanggal" name="tanggal" required type="date" class="form-control" />
            </div>

            <div class="form-group">
                <label for="luas_m2">Luas M² <span class="text-danger">*</span></label>
                <input id="luas_m2" name="luas_m2" required type="number" class="form-control"
                    placeholder="Enter Luas M²" />
            </div>

            <div class="form-group">
                <label for="status_tanah">Status Tanah <span class="text-danger">*</span></label>
                <input id="status_tanah" name="status_tanah" required type="text" class="form-control"
                    placeholder="Enter Status Tanah" />
            </div>

            <div class="form-group">
                <label for="tahun">Tahun <span class="text-danger">*</span></label>
                <input id="tahun" name="tahun" required type="number" class="form-control" placeholder="Enter Tahun" />
            </div>

            <div class="form-group">
                <label for="asal_usul">Asal Usul <span class="text-danger">*</span></label>
                <input id="asal_usul" name="asal_usul" required type="text" class="form-control"
                    placeholder="Enter Asal Usul" />
            </div>

            <div class="form-group">
                <label for="harga">Harga <span class="text-danger">*</span></label>
                <input id="harga" name="harga" required type="number" class="form-control" placeholder="Enter Harga" />
            </div>

            <div class="form-group">
                <label for="keterangan">Keterangan <span class="text-danger">*</span></label>
                <textarea id="keterangan" name="keterangan" required class="form-control"
                    placeholder="Enter Keterangan"></textarea>
            </div>

            <div class="form-group">
                <label for="nama_gedung">Nama Gedung <span class="text-danger">*</span></label>
                <input id="nama_gedung" name="nama_gedung" required type="text" class="form-control"
                    placeholder="Enter Nama Gedung" />
            </div>

            <div class="form-group text-center">
                <button type="submit" class="btn btn-primary">
                    Submit <i class="fa fa-send"></i>
                </button>
            </div>
        </div>
    </form>
</section>