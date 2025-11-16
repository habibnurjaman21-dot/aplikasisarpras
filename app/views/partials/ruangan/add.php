<?php
$comp_model = new SharedController;
$page_element_id = "add-page-" . random_str();
$current_page = $this->set_current_page_link();
$csrf_token = Csrf::$token;
$show_header = $this->show_header;
$view_title = $this->view_title;
$redirect_to = $this->redirect_to;
?>
<section class="page" id="<?php echo $page_element_id; ?>" data-page-type="add"  data-display-type="" data-page-url="<?php print_link($current_page); ?>">
    <?php
    if( $show_header == true ){
    ?>
    <div  class="bg-light p-3 mb-3">
        <div class="container">
            <div class="row ">
                <div class="col ">
                    <h4 class="record-title">Add New Ruangan</h4>
                </div>
            </div>
        </div>
    </div>
    <?php
    }
    ?>
    <div  class="">
        <div class="container">
            <div class="row ">
                <div class="col-md-7 comp-grid">
                    <?php $this :: display_page_errors(); ?>
                    <div  class="bg-light p-3 animated fadeIn page-content">
                        <form id="ruangan-add-form" role="form" novalidate enctype="multipart/form-data" class="form page-form form-horizontal needs-validation" action="<?php print_link("ruangan/add?csrf_token=$csrf_token") ?>" method="post">
                            <div>
                                <div class="form-group ">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <label class="control-label" for="nama_ruangan">Nama Ruangan <span class="text-danger">*</span></label>
                                        </div>
                                        <div class="col-sm-8">
                                            <div class="">
                                                <input id="ctrl-nama_ruangan"  value="<?php  echo $this->set_field_value('nama_ruangan',""); ?>" type="text" placeholder="Enter Nama Ruangan"  required="" name="nama_ruangan"  class="form-control " />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group ">
                                        <div class="row">
                                            <div class="col-sm-4">
                                                <label class="control-label" for="Kode_Gedung"> Isi Dalam Ruangan <span class="text-danger">*</span></label>
                                            </div>
                                            <div class="col-sm-8">
                                                <div class="">
                                                    <input id="ctrl-Kode_Gedung"  value="<?php  echo $this->set_field_value('Kode_Gedung',""); ?>" type="text" placeholder="Enter Isi Ruangan"  required="" name="Kode_Gedung"  class="form-control " />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group ">
                                            <div class="row">
                                                <div class="col-sm-4">
                                                    <label class="control-label" for="foto">Foto Ruangan </label>
                                                </div>
                                                <div class="col-sm-8">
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
                                                        <!-- Tempat preview gambar -->
                                                    <div class="mt-2" id="preview-container" style="display:none;">
                                                        <img id="preview-foto" src="#" alt="Preview Foto" style="max-height: 120px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.2);" />
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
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
                        <!-- Tempat preview -->
                        <div class="mt-2" id="preview-container" style="display:none;">
                            <img id="preview-foto" src="#" alt="Preview Foto" style="max-height: 120px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.2);" />
                        </div>

                        <!-- JS Preview -->
                        <script>
                        document.getElementById('ctrl-foto').addEventListener('change', function(e) {
                            const file = e.target.files[0];
                            if (file && file.type.startsWith('image/')) {
                                const reader = new FileReader();
                                reader.onload = function(e) {
                                    const img = document.getElementById('preview-foto');
                                    img.src = e.target.result;
                                    document.getElementById('preview-container').style.display = 'block';
                                };
                                reader.readAsDataURL(file);
                            }
                        });
                        </script>
                        </body>
                        </html>
                    </div>
                </div>
            </div>
        </section>
