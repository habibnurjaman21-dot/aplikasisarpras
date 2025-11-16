<?php
$comp_model = new SharedController;
$page_element_id = "edit-page-" . random_str();
$current_page = $this->set_current_page_link();
$csrf_token = Csrf::$token;
$data = $this->view_data;
//$rec_id = $data['__tableprimarykey'];
$page_id = $this->route->page_id;
$show_header = $this->show_header;
$view_title = $this->view_title;
$redirect_to = $this->redirect_to;
?>
<section class="page" id="<?php echo $page_element_id; ?>" data-page-type="edit" data-display-type="" data-page-url="<?php print_link($current_page); ?>">
    <?php
    if ($show_header == true) {
    ?>
        <div class="bg-light p-3 mb-3">
            <div class="container">
                <div class="row ">
                    <div class="col ">
                        <h4 class="record-title">Edit Buku</h4>
                    </div>
                </div>
            </div>
        </div>
    <?php
    }
    ?>
    <div class="">
        <div class="container">
            <div class="row ">
                <div class="col-md-7 comp-grid">
                    <?php $this::display_page_errors(); ?>
                    <div class="bg-light p-3 animated fadeIn page-content">
                        <form novalidate id="" role="form" enctype="multipart/form-data" class="form page-form form-horizontal needs-validation" action="<?php print_link("buku/edit/$page_id/?csrf_token=$csrf_token"); ?>" method="post">
                            <div>
                                <div class="form-group ">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <label class="control-label" for="tanggal_beli">Tanggal Beli <span class="text-danger">*</span></label>
                                        </div>
                                        <div class="col-sm-8">
                                            <div class="input-group">
                                                <input id="ctrl-tanggal_beli" class="form-control datepicker  datepicker" required="" value="<?php echo $data['tanggal_beli']; ?>" type="datetime" name="tanggal_beli" placeholder="Enter Tanggal Beli" data-enable-time="false" data-min-date="" data-max-date="" data-date-format="Y-m-d" data-alt-format="F j, Y" data-inline="false" data-no-calendar="false" data-mode="single" />
                                                <div class="input-group-append">
                                                    <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group ">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <label class="control-label" for="judul_buku">Judul Buku <span class="text-danger">*</span></label>
                                        </div>
                                        <div class="col-sm-8">
                                            <div class="">
                                                <input id="ctrl-judul_buku" value="<?php echo $data['judul_buku']; ?>" type="text" placeholder="Enter Judul Buku" required="" name="judul_buku" class="form-control " />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group ">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <label class="control-label" for="pengarang">Pengarang <span class="text-danger">*</span></label>
                                        </div>
                                        <div class="col-sm-8">
                                            <div class="">
                                                <input id="ctrl-pengarang" value="<?php echo $data['pengarang']; ?>" type="text" placeholder="Enter Pengarang" required="" name="pengarang" class="form-control " />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group ">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <label class="control-label" for="harga_satuan">Harga Satuan <span class="text-danger">*</span></label>
                                        </div>
                                        <div class="col-sm-8">
                                            <div class="">
                                                <input id="ctrl-harga_satuan" value="<?php echo $data['harga_satuan']; ?>" type="text" placeholder="Enter Harga Satuan" required="" name="harga_satuan" class="form-control " />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group ">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <label class="control-label" for="Jumlah">Jumlah <span class="text-danger">*</span></label>
                                        </div>
                                        <div class="col-sm-8">
                                            <div class="">
                                                <input id="ctrl-Jumlah" value="<?php echo $data['Jumlah']; ?>" type="number" placeholder="Enter Jumlah" step="1" required="" name="Jumlah" class="form-control " />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Foto Upload -->
                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label" for="foto">Foto <span class="text-danger">*</span></label>
                                    <div class="col-sm-8">
                                        <label class="custom-dropzone" for="ctrl-foto" style="display: block; padding: 20px; border: 2px dashed #ccc; text-align: center; cursor: pointer; border-radius: 10px; position: relative;">

                                            <!-- Gambar preview (tetap di dalam dropzone) -->
                                            <div id="preview-container" style="margin-bottom: 10px;">
                                                <img id="preview-image"
                                                    src="<?php echo !empty($data['Foto']) ? '/uploads/foto_barang/' . $data['Foto'] : ''; ?>"
                                                    alt="Foto Buku"
                                                    style="max-width: 120px; height: auto; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.15); <?php echo empty($data['Foto']) ? 'display: none;' : ''; ?>">
                                            </div>

                                            <!-- Label dan info -->
                                            <div class="custom-dropzone-label" style="font-weight: bold;">
                                                Klik di sini atau seret file ke area ini untuk upload
                                            </div>
                                            <div class="text-muted">Format: .jpg, .png, .gif, .jpeg (maks. 3MB)</div>

                                            <!-- Input file -->
                                            <input type="file"
                                                name="foto"
                                                id="ctrl-foto"
                                                accept=".jpg,.png,.gif,.jpeg"
                                                required
                                                style="opacity: 0; position: absolute; top: 0; left: 0; height: 100%; width: 100%; cursor: pointer;">
                                        </label>

                                        <!-- Hidden input untuk menyimpan nama foto lama -->
                                        <input type="hidden" name="old_foto" value="<?php echo $data['Foto']; ?>">
                                    </div>
                                </div>


                                <div class="form-ajax-status"></div>
                                <div class="form-group text-center">
                                    <button class="btn btn-primary" type="submit">
                                        Update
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
<!-- JavaScript untuk preview gambar baru -->

<!-- Script preview -->
<script>
    document.getElementById('ctrl-foto').addEventListener('change', function(event) {
        const input = event.target;
        const previewImage = document.getElementById('preview-image');

        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function(e) {
                previewImage.src = e.target.result;
                previewImage.style.display = 'block'; // Pastikan tetap tampil
            };

            reader.readAsDataURL(input.files[0]);
        }
    });
</script>