<?php
/**
 * File: kib_d/view.php (PERBAIKAN LENGKAP)
 * Pastikan menggunakan id_kib_d sebagai kunci utama
 */

$comp_model = new SharedController;
$page_element_id = "view-page-" . random_str();
$current_page = $this->set_current_page_link();
$csrf_token = Csrf::$token;

//Data Informasi Halaman dari Controller
$data = $this->view_data;
$rec_id = (!empty($data['id_kib_d'])) ? $data['id_kib_d'] : null; // PENTING: Gunakan id_kib_d bukan id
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
                        <h4 class="record-title">Detail KIB D</h4>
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
                            $rec_id = (!empty($data['id_kib_d']) ? urlencode($data['id_kib_d']) : null);
                            $counter++;
                            ?>
                            <div id="page-report-body" class="">
                                <table class="table table-hover table-borderless table-striped">
                                    <!-- Table Body Start -->
                                    <tbody class="page-data" id="page-data-<?php echo $page_element_id; ?>">
                                        <tr class="td-id_kib_d">
                                            <th class="title"> ID: </th>
                                            <td class="value"> <?php echo $data['id_kib_d']; ?></td>
                                        </tr>
                                        <tr class="td-nama_barang">
                                            <th class="title"> Nama Barang: </th>
                                            <td class="value"> <?php echo $data['nama_barang']; ?></td>
                                        </tr>
                                        <tr class="td-kode_barang">
                                            <th class="title"> Kode Barang: </th>
                                            <td class="value"> <?php echo $data['kode_barang']; ?></td>
                                        </tr>
                                        <tr class="td-jumlah_barang">
                                            <th class="title"> Jumlah Barang: </th>
                                            <td class="value"> <?php echo $data['jumlah_barang']; ?></td>
                                        </tr>
                                        <tr class="td-harga_satuan">
                                            <th class="title"> Harga Satuan: </th>
                                            <td class="value"> <?php echo $data['harga_satuan']; ?></td>
                                        </tr>
                                        <tr class="td-register">
                                            <th class="title"> Register: </th>
                                            <td class="value"> <?php echo $data['register']; ?></td>
                                        </tr>
                                        <tr class="td-konstruksi">
                                            <th class="title"> Konstruksi: </th>
                                            <td class="value"> <?php echo $data['konstruksi']; ?></td>
                                        </tr>
                                        <tr class="td-spesifikasi">
                                            <th class="title"> Spesifikasi: </th>
                                            <td class="value"> <?php echo nl2br($data['spesifikasi']); ?></td>
                                        </tr>
                                        <tr class="td-letak_alamat">
                                            <th class="title"> Letak / Alamat: </th>
                                            <td class="value"> <?php echo nl2br($data['letak_alamat']); ?></td>
                                        </tr>
                                        <tr class="td-dokumen">
                                            <th class="title"> Dokumen: </th>
                                            <td class="value"> <?php echo $data['dokumen']; ?></td>
                                        </tr>
                                        <tr class="td-tahun">
                                            <th class="title"> Tahun: </th>
                                            <td class="value"> <?php echo $data['tahun']; ?></td>
                                        </tr>
                                        <tr class="td-asal_usul">
                                            <th class="title"> Asal Usul: </th>
                                            <td class="value"> <?php echo $data['asal_usul']; ?></td>
                                        </tr>
                                        <tr class="td-kondisi">
                                            <th class="title"> Kondisi: </th>
                                            <td class="value"> <?php echo $data['kondisi']; ?></td>
                                        </tr>
                                        <tr class="td-harga">
                                            <th class="title"> Harga: </th>
                                            <td class="value"> <?php echo $data['harga']; ?></td>
                                        </tr>
                                        <tr class="td-keterangan">
                                            <th class="title"> Keterangan: </th>
                                            <td class="value"> <?php echo nl2br($data['keterangan']); ?></td>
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
                                <a class="btn btn-sm btn-info" href="<?php print_link("kib_d/edit/$rec_id"); ?>">
                                    <i class="fa fa-edit"></i> Edit
                                </a>

                                <!-- Tombol Delete - Selalu Tampilkan -->
                                <a class="btn btn-sm btn-danger record-delete-btn mx-1"
                                    href="<?php print_link("kib_d/delete/$rec_id/?csrf_token=$csrf_token&redirect=$current_page"); ?>"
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
    document.addEventListener('DOMContentLoaded', function () {
        // Memastikan container tombol aksi terlihat
        var actionContainer = document.querySelector('.p-3.d-flex');
        if (actionContainer) {
            actionContainer.style.display = 'flex !important';

            // Pastikan semua tombol di dalam container terlihat
            var buttons = actionContainer.querySelectorAll('.btn');
            buttons.forEach(function (btn) {
                btn.style.display = 'inline-block';
                btn.style.opacity = '1';
                btn.style.visibility = 'visible';
            });
        }

        console.log('View page loaded with rec_id: <?php echo $rec_id; ?>');
    });
</script>