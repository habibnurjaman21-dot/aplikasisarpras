<?php
$comp_model = new SharedController;
$page_element_id = "add-page-" . random_str();
$current_page = $this->set_current_page_link();
$csrf_token = Csrf::$token;
$show_header = $this->show_header;
$view_title = $this->view_title;
$redirect_to = $this->redirect_to;
?>

<section class="page" id="<?php echo $page_element_id; ?>" data-page-type="add"
  data-page-url="<?php print_link($current_page); ?>">
  <?php if ($show_header == true) { ?>
    <div class="bg-light p-3 mb-3">
      <div class="container">
        <div class="row ">
          <div class="col ">
            <h4 class="record-title">Add New KIB D</h4>
          </div>
        </div>
      </div>
    </div>
  <?php } ?>
  <div class="">
    <div class="container">
      <div class="row ">
        <div class="col-md-7 comp-grid">
          <?php $this::display_page_errors(); ?>
          <div class="bg-light p-3 animated fadeIn page-content">

            <form id="kib_d-add-form" role="form" novalidate enctype="multipart/form-data"
              class="form page-form form-horizontal needs-validation"
              action="<?php print_link("kib_d/add?csrf_token=$csrf_token") ?>" method="post">

              <!-- Nama Barang -->
              <div class="form-group">
                <div class="row">
                  <div class="col-sm-4">
                    <label class="control-label" for="nama_barang">Nama Barang <span
                        class="text-danger">*</span></label>
                  </div>
                  <div class="col-sm-8">
                    <input id="ctrl-nama_barang" class="form-control" required name="nama_barang" type="text"
                      placeholder="Enter Nama Barang" />
                  </div>
                </div>
              </div>

              <!-- Kode Barang -->
              <div class="form-group">
                <div class="row">
                  <div class="col-sm-4">
                    <label class="control-label" for="kode_barang">Kode Barang <span
                        class="text-danger">*</span></label>
                  </div>
                  <div class="col-sm-8">
                    <input id="ctrl-kode_barang" class="form-control" required name="kode_barang" type="text"
                      placeholder="Enter Kode Barang" />
                  </div>
                </div>
              </div>

              <!-- Jumlah Barang -->
              <div class="form-group">
                <div class="row">
                  <div class="col-sm-4">
                    <label class="control-label" for="jumlah_barang">Jumlah Barang <span
                        class="text-danger">*</span></label>
                  </div>
                  <div class="col-sm-8">
                    <input id="ctrl-jumlah_barang" class="form-control" required name="jumlah_barang" type="number"
                      placeholder="Enter Jumlah Barang" />
                  </div>
                </div>
              </div>

              <!-- Harga Satuan -->
              <div class="form-group">
                <div class="row">
                  <div class="col-sm-4">
                    <label class="control-label" for="harga_satuan">Harga Satuan <span
                        class="text-danger">*</span></label>
                  </div>
                  <div class="col-sm-8">
                    <input id="ctrl-harga_satuan" class="form-control" required name="harga_satuan" type="text"
                      placeholder="Enter Harga Satuan" />
                  </div>
                </div>
              </div>

              <!-- Register -->
              <div class="form-group">
                <div class="row">
                  <div class="col-sm-4">
                    <label class="control-label" for="register">Register <span class="text-danger">*</span></label>
                  </div>
                  <div class="col-sm-8">
                    <input id="ctrl-register" class="form-control" required name="register" type="text"
                      placeholder="Enter Register" />
                  </div>
                </div>
              </div>

              <!-- Konstruksi -->
              <div class="form-group">
                <div class="row">
                  <div class="col-sm-4">
                    <label class="control-label" for="konstruksi">Konstruksi <span class="text-danger">*</span></label>
                  </div>
                  <div class="col-sm-8">
                    <input id="ctrl-konstruksi" class="form-control" required name="konstruksi" type="text"
                      placeholder="Enter Konstruksi" />
                  </div>
                </div>
              </div>

              <!-- Spesifikasi -->
              <div class="form-group">
                <div class="row">
                  <div class="col-sm-4">
                    <label class="control-label" for="spesifikasi">Spesifikasi <span
                        class="text-danger">*</span></label>
                  </div>
                  <div class="col-sm-8">
                    <textarea id="ctrl-spesifikasi" class="form-control" required name="spesifikasi"
                      placeholder="Enter Spesifikasi"></textarea>
                  </div>
                </div>
              </div>

              <!-- Letak Alamat -->
              <div class="form-group">
                <div class="row">
                  <div class="col-sm-4">
                    <label class="control-label" for="letak_alamat">Letak Alamat <span
                        class="text-danger">*</span></label>
                  </div>
                  <div class="col-sm-8">
                    <textarea id="ctrl-letak_alamat" class="form-control" required name="letak_alamat"
                      placeholder="Enter Letak Alamat"></textarea>
                  </div>
                </div>
              </div>

              <!-- Dokumen -->
              <div class="form-group">
                <div class="row">
                  <div class="col-sm-4">
                    <label class="control-label" for="dokumen">Dokumen <span class="text-danger">*</span></label>
                  </div>
                  <div class="col-sm-8">
                    <input id="ctrl-dokumen" class="form-control" required name="dokumen" type="text"
                      placeholder="Enter Dokumen" />
                  </div>
                </div>
              </div>

              <!-- Tahun -->
              <div class="form-group">
                <div class="row">
                  <div class="col-sm-4">
                    <label class="control-label" for="tahun">Tahun <span class="text-danger">*</span></label>
                  </div>
                  <div class="col-sm-8">
                    <input id="ctrl-tahun" class="form-control" required name="tahun" type="number"
                      placeholder="Enter Tahun" />
                  </div>
                </div>
              </div>

              <!-- Asal Usul -->
              <div class="form-group">
                <div class="row">
                  <div class="col-sm-4">
                    <label class="control-label" for="asal_usul">Asal Usul <span class="text-danger">*</span></label>
                  </div>
                  <div class="col-sm-8">
                    <input id="ctrl-asal_usul" class="form-control" required name="asal_usul" type="text"
                      placeholder="Enter Asal Usul" />
                  </div>
                </div>
              </div>

              <!-- Kondisi -->
              <div class="form-group">
                <div class="row">
                  <div class="col-sm-4">
                    <label class="control-label" for="kondisi">Kondisi <span class="text-danger">*</span></label>
                  </div>
                  <div class="col-sm-8">
                    <select id="ctrl-kondisi" required name="kondisi" class="form-select">
                      <option value="">Pilih Kondisi</option>
                      <?php
                      // Array opsi kondisi
                      $kondisi_options = [
                        "Baik" => "Baik",
                        "Rusak Ringan" => "Rusak Ringan",
                        "Rusak Berat" => "Rusak Berat"
                      ];

                      // Nilai yang sudah ada (jika halaman edit)
                      $selected_value = isset($data['kondisi']) ? $data['kondisi'] : "";

                      // Buat opsi dengan selected jika cocok
                      foreach ($kondisi_options as $option => $value) {
                        $selected = ($value == $selected_value) ? 'selected' : '';
                        echo "<option $selected value='$value'>$option</option>";
                      }
                      ?>
                    </select>
                  </div>
                </div>
              </div>

              <!-- Harga -->
              <div class="form-group">
                <div class="row">
                  <div class="col-sm-4">
                    <label class="control-label" for="harga">Harga <span class="text-danger">*</span></label>
                  </div>
                  <div class="col-sm-8">
                    <input id="ctrl-harga" class="form-control" required name="harga" type="text"
                      placeholder="Enter Harga" />
                  </div>
                </div>
              </div>

              <!-- Keterangan -->
              <div class="form-group">
                <div class="row">
                  <div class="col-sm-4">
                    <label class="control-label" for="keterangan">Keterangan <span class="text-danger">*</span></label>
                  </div>
                  <div class="col-sm-8">
                    <textarea id="ctrl-keterangan" class="form-control" required name="keterangan"
                      placeholder="Enter Keterangan"></textarea>
                  </div>
                </div>
              </div>

              <!-- Submit Button -->
              <div class="form-group form-submit-btn-holder text-center mt-3">
                <div class="form-ajax-status"></div>
                <button class="btn btn-primary" type="submit">
                  Submit
                  <i class="fa fa-send"></i>
                </button>
              </div>

            </form>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>