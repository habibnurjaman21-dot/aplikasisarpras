<?php
$comp_model = new SharedController;
$page_element_id = "add-page-" . random_str();
$current_page = $this->set_current_page_link();
$csrf_token = Csrf::$token;
$show_header = $this->show_header;
$view_title = $this->view_title;
$redirect_to = $this->redirect_to;
?>
<section class="page" id="<?php echo $page_element_id; ?>" data-page-type="add" data-display-type="" data-page-url="<?php print_link($current_page); ?>">

    <?php if ($show_header): ?>
        <div class="bg-light p-3 mb-3">
            <div class="container">
                <div class="row ">
                    <div class="col ">
                        <h4 class="record-title">Add New Buku</h4>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="container">
        <div class="row">
            <div class="col-md-7 comp-grid">
                <?php $this::display_page_errors(); ?>

                <div class="bg-light p-3 animated fadeIn page-content">
                    <form id="buku-add-form" class="form page-form form-horizontal needs-validation"
                        action="<?php print_link("buku/add?csrf_token=$csrf_token") ?>"
                        method="post" enctype="multipart/form-data" novalidate>

                        <!-- Tanggal Beli -->
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label" for="tanggal_beli">Tanggal Beli <span class="text-danger">*</span></label>
                            <div class="col-sm-8">
                                <div class="input-group">
                                    <input id="ctrl-tanggal_beli" type="datetime" name="tanggal_beli"
                                        placeholder="Enter Tanggal Beli" required
                                        class="form-control datepicker"
                                        data-date-format="Y-m-d" data-alt-format="F j, Y"
                                        value="<?php echo $this->set_field_value('tanggal_beli', ""); ?>" />
                                    <div class="input-group-append">
                                        <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Judul Buku -->
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label" for="judul_buku">Judul Buku <span class="text-danger">*</span></label>
                            <div class="col-sm-8">
                                <input id="ctrl-judul_buku" type="text" name="judul_buku" required
                                    placeholder="Enter Judul Buku" class="form-control"
                                    value="<?php echo $this->set_field_value('judul_buku', ""); ?>" />
                            </div>
                        </div>

                        <!-- Pengarang -->
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label" for="pengarang">Pengarang <span class="text-danger">*</span></label>
                            <div class="col-sm-8">
                                <input id="ctrl-pengarang" type="text" name="pengarang" required
                                    placeholder="Enter Pengarang" class="form-control"
                                    value="<?php echo $this->set_field_value('pengarang', ""); ?>" />
                            </div>
                        </div>

                        <!-- Harga Satuan -->
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label" for="harga_satuan">Harga Satuan <span class="text-danger">*</span></label>
                            <div class="col-sm-8">
                                <input id="ctrl-harga_satuan" type="text" name="harga_satuan" required
                                    placeholder="Enter Harga Satuan" class="form-control"
                                    value="<?php echo $this->set_field_value('harga_satuan', ""); ?>" />
                            </div>
                        </div>

                        <!-- Jumlah -->
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label" for="Jumlah">Jumlah <span class="text-danger">*</span></label>
                            <div class="col-sm-8">
                                <input id="ctrl-Jumlah" type="number" name="Jumlah" step="1" required
                                    placeholder="Enter Jumlah" class="form-control"
                                    value="<?php echo $this->set_field_value('Jumlah', ""); ?>" />
                            </div>
                        </div>

                        <!-- Foto Upload -->
                        <div class="form-group row">
                            <label class="col-sm-4 col-form-label" for="foto">Foto <span class="text-danger">*</span></label>
                            <div class="col-sm-8">
                                <label class="custom-dropzone" for="ctrl-foto">
                                    <div class="custom-dropzone-label">
                                        Klik di sini atau seret file ke area ini untuk upload
                                    </div>
                                    <div class="text-muted">Format: .jpg, .png, .gif, .jpeg (maks. 3MB)</div>
                                    <input type="file" name="foto" id="ctrl-foto" accept=".jpg,.png,.gif,.jpeg" required />
                                </label>
                            </div>
                        </div>

                        <!-- Tombol Submit -->
                        <div class="form-group text-center mt-3">
                            <div class="form-ajax-status"></div>
                            <button class="btn btn-primary" type="submit">
                                Submit <i class="fa fa-send"></i>
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fileInput = document.getElementById('ctrl-foto');
        const dropzoneLabel = fileInput.closest('.custom-dropzone');

        fileInput.addEventListener('change', function() {
            if (fileInput.files && fileInput.files[0]) {
                const file = fileInput.files[0];

                // Hapus preview sebelumnya jika ada
                const existingPreview = dropzoneLabel.querySelector('.selected-file');
                if (existingPreview) {
                    existingPreview.remove();
                }

                const infoWrapper = document.createElement('div');
                infoWrapper.className = 'selected-file text-center mt-2';

                // Tampilkan nama file
                const fileName = document.createElement('div');
                fileName.textContent = 'File dipilih: ' + file.name;
                fileName.className = 'text-success font-weight-bold mb-2';

                infoWrapper.appendChild(fileName);

                // Jika file adalah gambar, tampilkan preview
                if (file.type.startsWith('image/')) {
                    const imgPreview = document.createElement('img');
                    imgPreview.src = URL.createObjectURL(file);
                    imgPreview.style.maxWidth = '100%';
                    imgPreview.style.height = 'auto';
                    imgPreview.style.borderRadius = '10px';
                    imgPreview.style.boxShadow = '0 2px 6px rgba(0,0,0,0.2)';
                    imgPreview.alt = 'Preview Gambar';

                    infoWrapper.appendChild(imgPreview);
                }

                dropzoneLabel.appendChild(infoWrapper);
            }
        });
    });
</script>

<!-- Style Custom Dropzone -->
<style>
    .custom-dropzone img {
        margin-top: 10px;
    }

    .custom-dropzone {
        border: 2px dashed #ccc;
        border-radius: 10px;
        padding: 30px;
        text-align: center;
        color: #aaa;
        cursor: pointer;
        transition: border 0.3s ease;
    }

    .custom-dropzone:hover {
        border-color: #888;
    }

    .custom-dropzone input[type="file"] {
        display: none;
    }

    .custom-dropzone-label {
        font-weight: bold;
        color: #555;
    }
</style>