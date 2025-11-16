<?php

/**
 * File: kib_d/view.php (PERBAIKAN LENGKAP)
 * Pastikan menggunakan id_gedung sebagai kunci utama
 */

$comp_model = new SharedController;
$page_element_id = "view-page-" . random_str();
$current_page = $this->set_current_page_link();
$csrf_token = Csrf::$token;

//Data Informasi Halaman dari Controller
$data = $this->view_data;
$rec_id = (!empty($data['id_gedung'])) ? $data['id_gedung'] : null; // PENTING: Gunakan id_gedung bukan id
$page_id = $this->route->page_id; //Page id dari url
$view_title = $this->view_title;
$show_header = $this->show_header;
$show_edit_btn = $this->show_edit_btn;
$show_delete_btn = $this->show_delete_btn;
$show_export_btn = $this->show_export_btn;

// Debug mode - uncomment untuk melihat data yang diterima
// echo "<pre>DEBUG DATA VIEW: "; print_r($data); echo "</pre>";
?>

<section class="page" id="<?php echo $page_element_id; ?>" data-page-type="view" data-display-type="table"
  data-page-url="<?php print_link($current_page); ?>">
  <?php
  if ($show_header == true) {
  ?>
    <div class="bg-light p-3 mb-3">
      <div class="container">
        <div class="row">
          <div class="col">
            <h4 class="record-title">Detail Gedung</h4>
          </div>
        </div>
      </div>
    </div>
  <?php
  }
  ?>
  <div class="">
    <div class="container">
      <div class="row">
        <div class="col-md-12 comp-grid">
          <?php $this::display_page_errors(); ?>
          <div class="card animated fadeIn page-content">
            <?php
            $counter = 0;
            if (!empty($data)) {
              // PENTING: Pastikan variabel $rec_id didefinisikan dengan benar
              $rec_id = (!empty($data['id_gedung']) ? urlencode($data['id_gedung']) : null);
              $counter++;
            ?>
              <div id="page-report-body" class="">
                <table class="table table-hover table-borderless table-striped">
                  <!-- Table Body Start -->
                  <tbody class="page-data" id="page-data-<?php echo $page_element_id; ?>">
                    <tr class="td-id_gedung">
                      <th class="title"> ID: </th>
                      <td class="value"> <?php echo $data['id_gedung']; ?></td>
                    </tr>
                    <tr class="td-nama_barang">
                      <th class="title"> Nama Barang: </th>
                      <td class="value"> <?php echo $data['nama_barang']; ?></td>
                    </tr>
                    <tr class="td-kode_gedung">
                      <th class="title"> Kode Gedung: </th>
                      <td class="value"> <?php echo $data['kode_gedung']; ?></td>
                    </tr>
                    <tr class="td-register">
                      <th class="title"> Register: </th>
                      <td class="value"> <?php echo $data['register']; ?></td>
                    </tr>
                    <tr class="td-kondisi_bangunan">
                      <th class="title"> kondisi Bangunan: </th>
                      <td class="value"> <?php echo $data['kondisi_bangunan']; ?></td>
                    </tr>
                    <tr class="td-bertingkat">
                      <th class="title"> Bertingkat: </th>
                      <td class="value"> <?php echo $data['bertingkat']; ?></td>
                    </tr>
                    <tr class="td-beton">
                      <th class="title"> Beton: </th>
                      <td class="value"> <?php echo $data['beton']; ?></td>
                    </tr>
                    <tr class="td-luas_lantai">
                      <th class="title"> Luas Lantai: </th>
                      <td class="value"> <?php echo $data['luas_lantai']; ?></td>
                    </tr>
                    <tr class="td-letak_alamat">
                      <th class="title"> Letak Alamat: </th>
                      <td class="value"> <?php echo $data['letak_alamat']; ?></td>
                    </tr>
                    <tr class="td-tanggal">
                      <th class="title"> Tanggal: </th>
                      <td class="value"> <?php echo $data['tanggal']; ?></td>
                    </tr>
                    <tr class="td-luas_m2">
                      <th class="title"> Luas m2: </th>
                      <td class="value"> <?php echo $data['luas_m2']; ?></td>
                    </tr>
                    <tr class="td-status_tanah">
                      <th class="title"> Status Tanah: </th>
                      <td class="value"> <?php echo $data['status_tanah']; ?></td>
                    </tr>
                    <tr class="td-tahun">
                      <th class="title"> Tahun: </th>
                      <td class="value"> <?php echo $data['tahun']; ?></td>
                    </tr>
                    <tr class="td-asal_usul">
                      <th class="title"> Asal Usul: </th>
                      <td class="value"> <?php echo $data['asal_usul']; ?></td>
                    </tr>
                    <tr class="td-harga">
                      <th class="title"> Harga: </th>
                      <td class="value"> <?php echo $data['harga']; ?></td>
                    </tr>
                    <tr class="td-keterangan">
                      <th class="title"> Keterangan: </th>
                      <td class="value"> <?php echo $data['keterangan']; ?></td>
                    </tr>
                    <tr class="td-nama_gedung">
                      <th class="title"> Nama Gedung: </th>
                      <td class="value"> <?php echo $data['nama_gedung']; ?></td>
                    </tr>

                  </tbody>
                  <!-- Table Body End -->
                </table>
              </div>
              <!-- BAGIAN INI ADALAH TOMBOL AKSI YANG DIMODIFIKASI -->
              <div class="p-3 d-flex" style="display: flex !important; gap: 5px;">
                <!-- Tombol Export - Selalu Tampilkan -->
                <div class="dropup export-btn-holder mx-1">
                  <button class="btn btn-sm btn-primary dropdown-toggle" type="button"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-save"></i> Export
                  </button>
                  <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                    <?php $export_print_link = $this->set_current_page_link(array('format' => 'print')); ?>
                    <a class="dropdown-item export-link-btn" data-format="print"
                      href="<?php print_link($export_print_link); ?>" target="_blank">
                      <img src="<?php print_link('assets/images/print.png') ?>" class="mr-2" /> PRINT
                    </a>
                    <?php $export_pdf_link = $this->set_current_page_link(array('format' => 'pdf')); ?>
                    <a class="dropdown-item export-link-btn" data-format="pdf"
                      href="<?php print_link($export_pdf_link); ?>" target="_blank">
                      <img src="<?php print_link('assets/images/pdf.png') ?>" class="mr-2" /> PDF
                    </a>
                    <?php $export_word_link = $this->set_current_page_link(array('format' => 'word')); ?>
                    <a class="dropdown-item export-link-btn" data-format="word"
                      href="<?php print_link($export_word_link); ?>" target="_blank">
                      <img src="<?php print_link('assets/images/doc.png') ?>" class="mr-2" /> WORD
                    </a>
                    <?php $export_csv_link = $this->set_current_page_link(array('format' => 'csv')); ?>
                    <a class="dropdown-item export-link-btn" data-format="csv"
                      href="<?php print_link($export_csv_link); ?>" target="_blank">
                      <img src="<?php print_link('assets/images/csv.png') ?>" class="mr-2" /> CSV
                    </a>
                    <?php $export_excel_link = $this->set_current_page_link(array('format' => 'excel')); ?>
                    <a class="dropdown-item export-link-btn" data-format="excel"
                      href="<?php print_link($export_excel_link); ?>" target="_blank">
                      <img src="<?php print_link('assets/images/xsl.png') ?>" class="mr-2" /> EXCEL
                    </a>
                  </div>
                </div>

                <!-- Tombol Edit - Selalu Tampilkan -->
                <a class="btn btn-sm btn-info" href="<?php print_link("gedung/edit/$rec_id"); ?>">
                  <i class="fa fa-edit"></i> Edit
                </a>

                <!-- Tombol Delete - Selalu Tampilkan -->
                <a class="btn btn-sm btn-danger record-delete-btn mx-1"
                  href="<?php print_link("gedung/delete/$rec_id/?csrf_token=$csrf_token&redirect=$current_page"); ?>"
                  data-prompt-msg="Apakah Anda yakin ingin menghapus data ini?"
                  data-display-style="modal">
                  <i class="fa fa-times"></i> Hapus
                </a>
              </div>
              <!-- AKHIR TOMBOL AKSI -->
            <?php
            } else {
            ?>
              <!-- Pesan Ketika Data Kosong -->
              <div class="text-muted p-3">
                <i class="fa fa-ban"></i> Tidak Ada Data Ditemukan
              </div>
            <?php
            }
            ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- TAMBAHAN SCRIPT JAVASCRIPT UNTUK MEMASTIKAN TOMBOL TERLIHAT -->
<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Memastikan container tombol aksi terlihat
    var actionContainer = document.querySelector('.p-3.d-flex');
    if (actionContainer) {
      actionContainer.style.display = 'flex !important';

      // Pastikan semua tombol di dalam container terlihat
      var buttons = actionContainer.querySelectorAll('.btn');
      buttons.forEach(function(btn) {
        btn.style.display = 'inline-block';
        btn.style.opacity = '1';
        btn.style.visibility = 'visible';
      });
    }

    console.log('View page loaded with rec_id: <?php echo $rec_id; ?>');
  });
</script>


<!-- 
<?php
$page_element_id = "gedung-view-" . random_str();
$current_page = $this->set_current_page_link();
$data = $this->view_data;


// Debugging: Cek apakah data ada
if (empty($data)) {
  echo "<div class='alert alert-warning'>Data tidak ditemukan.</div>";
  return; // Keluar jika tidak ada data
}
?> -->
<!-- 
<section class="page" id="<?php echo $page_element_id; ?>" data-page-type="view"
  data-page-url="<?php print_link($current_page); ?>">
  <div class="bg-light p-3 mb-3">
    <div class="container">
      <h4 class="record-title">View Gedung</h4>
    </div>
  </div>
  <div>
    <div class="container">
      <?php $this::display_page_errors(); ?>
      <div class="card page-content">
        <table class="table table-hover table-borderless table-striped">
          <tbody>
            <tr>
              <th>Id Gedung:</th>
              <td><?php echo htmlspecialchars($data['id_gedung']); ?></td>
            </tr>
            <tr>
              <th>Nama gedung:</th>
              <td><?php echo htmlspecialchars($data['nama_gedung']); ?></td>
            </tr>
            <tr>
              <th>Kode Gedung:</th>
              <td><?php echo htmlspecialchars($data['kode_gedung']); ?></td>
            </tr>
            <tr>
              <th>Register:</th>
              <td><?php echo htmlspecialchars($data['register']); ?></td>
            </tr>
            <tr>
              <th>Kondisi Bangunan:</th>
              <td><?php echo htmlspecialchars($data['kondisi_bangunan']); ?></td>
            </tr>
            <tr>
              <th>Bertingkat:</th>
              <td><?php echo htmlspecialchars($data['bertingkat']); ?></td>
            </tr>
            <tr>
              <th>Beton:</th>
              <td><?php echo htmlspecialchars($data['beton']); ?></td>
            </tr>
            <tr>
              <th>Luas Lantai:</th>
              <td><?php echo htmlspecialchars($data['luas_lantai']); ?></td>
            </tr>
            <tr>
              <th>Letak Alamat:</th>
              <td><?php echo htmlspecialchars($data['letak_alamat']); ?></td>
            </tr>
            <tr>
              <th>Tanggal:</th>
              <td><?php echo htmlspecialchars($data['tanggal']); ?></td>
            </tr>
            <tr>
              <th>Luas M2:</th>
              <td><?php echo htmlspecialchars($data['luas_m2']); ?></td>
            </tr>
            <tr>
              <th>Status Tanah:</th>
              <td><?php echo htmlspecialchars($data['status_tanah']); ?></td>
            </tr>
            <tr>
              <th>Tahun:</th>
              <td><?php echo htmlspecialchars($data['tahun']); ?></td>
            </tr>
            <tr>
              <th>Asal Usul:</th>
              <td><?php echo htmlspecialchars($data['asal_usul']); ?></td>
            </tr>
            <tr>
              <th>Harga:</th>
              <td><?php echo htmlspecialchars($data['harga']); ?></td>
            </tr>
            <tr>
              <th>Keterangan:</th>
              <td><?php echo htmlspecialchars($data['keterangan']); ?></td>
            </tr>
            <tr>
              <th>Nama Gedung:</th>
              <td><?php echo htmlspecialchars($data['nama_gedung']); ?></td>
            </tr>
          </tbody>
        </table>
        <div class="p-3">
          <a class="btn btn-info" href="<?php print_link("gedung/edit/{$data['id_gedung']}"); ?>">
            <i class="fa fa-edit"></i> Edit
          </a>
          <a class="btn btn-danger record-delete-btn"
            href="<?php print_link("gedung/delete/{$data['id_gedung']}?csrf_token={$this->csrf_token}"); ?>">
            <i class="fa fa-times"></i> Delete
          </a> -->
<!-- Tombol Export -->
<!-- <div class="dropup export-btn-holder mx-1">
            <button class="btn btn-sm btn-primary dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
              <i class="fa fa-save"></i> Export
            </button>
            <div class="dropdown-menu">
              <?php $export_print_link = $this->set_current_page_link(array('format' => 'print')); ?>
              <a class="dropdown-item export-link-btn" data-format="print" href="<?php print_link($export_print_link); ?>" target="_blank">
                <img src="<?php print_link('assets/images/print.png') ?>" class="mr-2" /> PRINT
              </a>

              <a class="dropdown-item" href="<?php print_link('gedung/export?format=pdf'); ?>" target="_blank">
                <img src="<?php print_link('assets/images/pdf.png') ?>" class="mr-2" /> PDF
              </a>
              <a class="dropdown-item" href="<?php print_link('gedung/export?format=word'); ?>" target="_blank">
                <img src="<?php print_link('assets/images/doc.png') ?>" class="mr-2" /> WORD
              </a>
              <a class="dropdown-item" href="<?php print_link('gedung/export?format=csv'); ?>" target="_blank">
                <img src="<?php print_link('assets/images/csv.png') ?>" class="mr-2" /> CSV
              </a>
              <a class="dropdown-item" href="<?php print_link('gedung/export?format=excel'); ?>" target="_blank">
                <img src="<?php print_link('assets/images/xsl.png') ?>" class="mr-2" /> EXCEL
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  </div>
  </div>
</section> -->