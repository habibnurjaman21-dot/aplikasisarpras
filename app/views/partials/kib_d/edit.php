<?php
/**
 * File: kib_d/edit.php (PERBAIKAN LENGKAP)
 * Pastikan menggunakan id_kib_d sebagai kunci utama
 */

$comp_model = new SharedController;
$page_element_id = "edit-page-" . random_str();
$current_page = $this->set_current_page_link();
$csrf_token = Csrf::$token;

// Data informasi halaman dari Controller
$data = $this->view_data;
$rec_id = (!empty($data['id_kib_d'])) ? $data['id_kib_d'] : null; // PENTING: gunakan id_kib_d, bukan id
$page_id = $this->route->page_id;
$show_header = $this->show_header;
$view_title = $this->view_title;
$redirect_to = $this->redirect_to;

// Debug mode - uncomment untuk melihat data yang diterima
// echo "<pre>DEBUG DATA: "; print_r($data); echo "</pre>";
?>

<section class="page" id="<?php echo $page_element_id; ?>" data-page-type="edit" data-display-type=""
    data-page-url="<?php print_link($current_page); ?>">
    <?php
    if ($show_header == true) {
        ?>
        <div class="bg-light p-3 mb-3">
            <div class="container">
                <div class="row">
                    <div class="col">
                        <h4 class="record-title">Edit KIB D</h4>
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
                <div class="col-md-7 comp-grid">
                    <?php $this::display_page_errors(); ?>
                    <div class="bg-light p-3 animated fadeIn page-content">
                        <form id="kib_d-edit-form" role="form" novalidate enctype="multipart/form-data"
                            class="form page-form form-horizontal needs-validation"
                            action="<?php print_link("kib_d/edit/$rec_id?csrf_token=$csrf_token"); ?>" method="post">
                            <!-- PENTING: Hidden input untuk ID -->
                            <input type="hidden" name="id_kib_d" value="<?php echo $rec_id; ?>" />

                            <div>
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <label class="control-label" for="nama_barang">Nama Barang <span
                                                    class="text-danger">*</span></label>
                                        </div>
                                        <div class="col-sm-8">
                                            <div class="">
                                                <input id="nama_barang" value="<?php echo $data['nama_barang']; ?>"
                                                    type="text" placeholder="Masukkan Nama Barang" required=""
                                                    name="nama_barang" class="form-control" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <label class="control-label" for="kode_barang">Kode Barang <span
                                                    class="text-danger">*</span></label>
                                        </div>
                                        <div class="col-sm-8">
                                            <div class="">
                                                <input id="kode_barang" value="<?php echo $data['kode_barang']; ?>"
                                                    type="text" placeholder="Masukkan Kode Barang" required=""
                                                    name="kode_barang" class="form-control" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <label class="control-label" for="jumlah_barang">Jumlah Barang <span
                                                    class="text-danger">*</span></label>
                                        </div>
                                        <div class="col-sm-8">
                                            <div class="">
                                                <input id="jumlah_barang" value="<?php echo $data['jumlah_barang']; ?>"
                                                    type="number" placeholder="Masukkan Jumlah Barang" step="1"
                                                    required="" name="jumlah_barang" class="form-control" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <label class="control-label" for="harga_satuan">Harga Satuan <span
                                                    class="text-danger">*</span></label>
                                        </div>
                                        <div class="col-sm-8">
                                            <div class="">
                                                <input id="harga_satuan" value="<?php echo $data['harga_satuan']; ?>"
                                                    type="text" placeholder="Masukkan Harga Satuan" required=""
                                                    name="harga_satuan" class="form-control" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <label class="control-label" for="register">Register <span
                                                    class="text-danger">*</span></label>
                                        </div>
                                        <div class="col-sm-8">
                                            <div class="">
                                                <input id="register" value="<?php echo $data['register']; ?>"
                                                    type="text" placeholder="Masukkan Register" required=""
                                                    name="register" class="form-control" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <label class="control-label" for="konstruksi">Konstruksi <span
                                                    class="text-danger">*</span></label>
                                        </div>
                                        <div class="col-sm-8">
                                            <div class="">
                                                <input id="konstruksi" value="<?php echo $data['konstruksi']; ?>"
                                                    type="text" placeholder="Masukkan Konstruksi" required=""
                                                    name="konstruksi" class="form-control" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <label class="control-label" for="spesifikasi">Spesifikasi <span
                                                    class="text-danger">*</span></label>
                                        </div>
                                        <div class="col-sm-8">
                                            <div class="">
                                                <textarea placeholder="Masukkan Spesifikasi" id="spesifikasi"
                                                    name="spesifikasi" required="" rows="5"
                                                    class="form-control"><?php echo $data['spesifikasi']; ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <label class="control-label" for="letak_alamat">Letak / Alamat <span
                                                    class="text-danger">*</span></label>
                                        </div>
                                        <div class="col-sm-8">
                                            <div class="">
                                                <textarea placeholder="Masukkan Letak/Alamat" id="letak_alamat"
                                                    name="letak_alamat" required="" rows="5"
                                                    class="form-control"><?php echo $data['letak_alamat']; ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <label class="control-label" for="dokumen">Dokumen <span
                                                    class="text-danger">*</span></label>
                                        </div>
                                        <div class="col-sm-8">
                                            <div class="">
                                                <input id="dokumen" value="<?php echo $data['dokumen']; ?>" type="text"
                                                    placeholder="Masukkan Dokumen" required="" name="dokumen"
                                                    class="form-control" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <label class="control-label" for="tahun">Tahun <span
                                                    class="text-danger">*</span></label>
                                        </div>
                                        <div class="col-sm-8">
                                            <div class="">
                                                <input id="tahun" value="<?php echo $data['tahun']; ?>" type="number"
                                                    placeholder="Masukkan Tahun" step="1" required="" name="tahun"
                                                    class="form-control" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <label class="control-label" for="asal_usul">Asal Usul <span
                                                    class="text-danger">*</span></label>
                                        </div>
                                        <div class="col-sm-8">
                                            <div class="">
                                                <input id="asal_usul" value="<?php echo $data['asal_usul']; ?>"
                                                    type="text" placeholder="Masukkan Asal Usul" required=""
                                                    name="asal_usul" class="form-control" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <label class="control-label" for="kondisi">Kondisi <span
                                                    class="text-danger">*</span></label>
                                        </div>
                                        <div class="col-sm-8">
                                            <div class="">
                                                <select required="" id="kondisi" name="kondisi" class="form-select">
                                                    <?php
                                                    $kondisi_options = ["Baik" => "Baik", "Rusak Ringan" => "Rusak Ringan", "Rusak Berat" => "Rusak Berat"];
                                                    foreach ($kondisi_options as $option => $value) {
                                                        $selected = ($value == $data['kondisi']) ? 'selected' : '';
                                                        echo "<option $selected value='$value'>$option</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <label class="control-label" for="harga">Harga <span
                                                    class="text-danger">*</span></label>
                                        </div>
                                        <div class="col-sm-8">
                                            <div class="">
                                                <input id="harga" value="<?php echo $data['harga']; ?>" type="text"
                                                    placeholder="Masukkan Harga" required="" name="harga"
                                                    class="form-control" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <label class="control-label" for="keterangan">Keterangan <span
                                                    class="text-danger">*</span></label>
                                        </div>
                                        <div class="col-sm-8">
                                            <div class="">
                                                <textarea placeholder="Masukkan Keterangan" id="keterangan"
                                                    name="keterangan" required="" rows="5"
                                                    class="form-control"><?php echo $data['keterangan']; ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-ajax-status"></div>
                            <div class="form-group text-center">
                                <button class="btn btn-primary" type="submit">
                                    Perbarui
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

<!-- TAMBAHAN SCRIPT UNTUK DEBUGGING -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        console.log('Form edit loaded with rec_id: <?php echo $rec_id; ?>');

        // Tambahkan listener untuk form submission
        var form = document.getElementById('kib_d-edit-form');
        if (form) {
            form.addEventListener('submit', function (e) {
                console.log('Form submitted to: ' + form.action);
            });
        }
    });
</script>