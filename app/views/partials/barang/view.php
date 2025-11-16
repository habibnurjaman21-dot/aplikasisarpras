<?php
//check if current user role is allowed access to the pages
$can_add = ACL::is_allowed("barang/add");
$can_edit = ACL::is_allowed("barang/edit");
$can_view = ACL::is_allowed("barang/view");
$can_delete = ACL::is_allowed("barang/delete");
?>
<?php
$comp_model = new SharedController;
$page_element_id = "view-page-" . random_str();
$current_page = $this->set_current_page_link();
$csrf_token = Csrf::$token;
//Page Data Information from Controller
$data = $this->view_data;
//$rec_id = $data['__tableprimarykey'];
$page_id = $this->route->page_id; //Page id from url
$view_title = $this->view_title;
$show_header = $this->show_header;
$show_edit_btn = $this->show_edit_btn;
$show_delete_btn = $this->show_delete_btn;
$show_export_btn = $this->show_export_btn;
?>
<section class="page" id="<?php echo $page_element_id; ?>" data-page-type="view" data-display-type="table" data-page-url="<?php print_link($current_page); ?>">
    <?php
    if ($show_header == true) {
    ?>
        <div class="bg-light p-3 mb-3">
            <div class="container">
                <div class="row ">
                    <div class="col ">
                        <h4 class="record-title">View Barang</h4>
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
                <div class="col-md-12 comp-grid">
                    <?php $this::display_page_errors(); ?>
                    <div class="card animated fadeIn page-content">
                        <?php
                        $sum_of_Jumlah_barang = 0;
                        $sum_of_Harga_total = 0;
                        $counter = 0;
                        if (!empty($data)) {
                            $rec_id = (!empty($data['id']) ? urlencode($data['id']) : null);
                            $sum_of_Jumlah_barang = $sum_of_Jumlah_barang + $data['Jumlah_barang'];
                            $sum_of_Harga_total = $sum_of_Harga_total + $data['Harga_total'];
                            $counter++;
                        ?>
                            <div id="page-report-body" class="">
                                <table class="table table-hover table-borderless table-striped">
                                    <!-- Table Body Start -->
                                    <tbody class="page-data" id="page-data-<?php echo $page_element_id; ?>">
                                        <tr class="td-id">
                                            <th class="title"> Id: </th>
                                            <td class="value"> <?php echo $data['id']; ?></td>
                                        </tr>
                                        <tr class="td-kode_barang">
                                            <th class="title"> Kode Barang: </th>
                                            <td class="value">
                                                <span <?php if ($can_edit) { ?> data-value="<?php echo $data['kode_barang']; ?>"
                                                    data-pk="<?php echo $data['id'] ?>"
                                                    data-url="<?php print_link("barang/editfield/" . urlencode($data['id'])); ?>"
                                                    data-name="kode_barang"
                                                    data-title="Enter Kode Barang"
                                                    data-placement="left"
                                                    data-toggle="click"
                                                    data-type="text"
                                                    data-mode="popover"
                                                    data-showbuttons="left"
                                                    class="is-editable" <?php } ?>>
                                                    <?php echo $data['kode_barang']; ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <tr class="td-nama_barang">
                                            <th class="title"> Nama Barang: </th>
                                            <td class="value">
                                                <span <?php if ($can_edit) { ?> data-value="<?php echo $data['nama_barang']; ?>"
                                                    data-pk="<?php echo $data['id'] ?>"
                                                    data-url="<?php print_link("barang/editfield/" . urlencode($data['id'])); ?>"
                                                    data-name="nama_barang"
                                                    data-title="Enter Nama Barang"
                                                    data-placement="left"
                                                    data-toggle="click"
                                                    data-type="text"
                                                    data-mode="popover"
                                                    data-showbuttons="left"
                                                    class="is-editable" <?php } ?>>
                                                    <?php echo $data['nama_barang']; ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <tr class="td-merk">
                                            <th class="title"> Merk: </th>
                                            <td class="value">
                                                <span <?php if ($can_edit) { ?> data-value="<?php echo $data['merk']; ?>"
                                                    data-pk="<?php echo $data['id'] ?>"
                                                    data-url="<?php print_link("barang/editfield/" . urlencode($data['id'])); ?>"
                                                    data-name="merk"
                                                    data-title="Enter Merk"
                                                    data-placement="left"
                                                    data-toggle="click"
                                                    data-type="text"
                                                    data-mode="popover"
                                                    data-showbuttons="left"
                                                    class="is-editable" <?php } ?>>
                                                    <?php echo $data['merk']; ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <tr class="td-spesifikasi">
                                            <th class="title"> Spesifikasi: </th>
                                            <td class="value">
                                                <span <?php if ($can_edit) { ?> data-pk="<?php echo $data['id'] ?>"
                                                    data-url="<?php print_link("barang/editfield/" . urlencode($data['id'])); ?>"
                                                    data-name="spesifikasi"
                                                    data-title="Enter Spesifikasi"
                                                    data-placement="left"
                                                    data-toggle="click"
                                                    data-type="textarea"
                                                    data-mode="popover"
                                                    data-showbuttons="left"
                                                    class="is-editable" <?php } ?>>
                                                    <?php echo $data['spesifikasi']; ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <tr class="td-Jumlah_barang">
                                            <th class="title"> Jumlah Barang: </th>
                                            <td class="value">
                                                <span <?php if ($can_edit) { ?> data-value="<?php echo $data['Jumlah_barang']; ?>"
                                                    data-pk="<?php echo $data['id'] ?>"
                                                    data-url="<?php print_link("barang/editfield/" . urlencode($data['id'])); ?>"
                                                    data-name="Jumlah_barang"
                                                    data-title="Enter Jumlah Barang"
                                                    data-placement="left"
                                                    data-toggle="click"
                                                    data-type="number"
                                                    data-mode="popover"
                                                    data-showbuttons="left"
                                                    class="is-editable" <?php } ?>>
                                                    <?php echo $data['Jumlah_barang']; ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <tr class="td-Harga_total">
                                            <th class="title"> Harga Total: </th>
                                            <td class="value"><?php echo $data['Harga_total']; ?></td>
                                        </tr>
                                        <tr class="td-Sumber">
                                            <th class="title"> Sumber: </th>
                                            <td class="value">
                                                <span <?php if ($can_edit) { ?> data-value="<?php echo $data['Sumber']; ?>"
                                                    data-pk="<?php echo $data['id'] ?>"
                                                    data-url="<?php print_link("barang/editfield/" . urlencode($data['id'])); ?>"
                                                    data-name="Sumber"
                                                    data-title="Enter Sumber"
                                                    data-placement="left"
                                                    data-toggle="click"
                                                    data-type="text"
                                                    data-mode="popover"
                                                    data-showbuttons="left"
                                                    class="is-editable" <?php } ?>>
                                                    <?php echo $data['Sumber']; ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <tr class="td-Ruang">
                                            <th class="title"> Ruang: </th>
                                            <td class="value">
                                                <span <?php if ($can_edit) { ?> data-source='<?php print_link('api/json/barang_Ruang_option_list'); ?>'
                                                    data-value="<?php echo $data['Ruang']; ?>"
                                                    data-pk="<?php echo $data['id'] ?>"
                                                    data-url="<?php print_link("barang/editfield/" . urlencode($data['id'])); ?>"
                                                    data-name="Ruang"
                                                    data-title="Select a value ..."
                                                    data-placement="left"
                                                    data-toggle="click"
                                                    data-type="select"
                                                    data-mode="popover"
                                                    data-showbuttons="left"
                                                    class="is-editable" <?php } ?>>
                                                    <?php echo $data['Ruang']; ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <tr class="td-foto">
                                            <th class="title"> Foto: </th>
                                            <td class="value">
                                                <?php
                                                if (!empty($data['foto'])) {
                                                    echo '<img src="' . print_link($data['foto']) . '" style="max-width:400px; max-height:400px;">';
                                                } else {
                                                    echo "<span class='text-muted'>Tidak ada foto</span>";
                                                }
                                                ?>
                                            </td>
                                        </tr>



                                        <tr class="td-Kondisi">
                                            <th class="title"> Kondisi: </th>
                                            <td class="value">
                                                <span <?php if ($can_edit) { ?> data-source='<?php print_link('api/json/barang_Kondisi_option_list'); ?>'
                                                    data-value="<?php echo $data['Kondisi']; ?>"
                                                    data-pk="<?php echo $data['id'] ?>"
                                                    data-url="<?php print_link("barang/editfield/" . urlencode($data['id'])); ?>"
                                                    data-name="Kondisi"
                                                    data-title="Select a value ..."
                                                    data-placement="left"
                                                    data-toggle="click"
                                                    data-type="select"
                                                    data-mode="popover"
                                                    data-showbuttons="left"
                                                    class="is-editable" <?php } ?>>
                                                    <?php echo $data['Kondisi']; ?>
                                                </span>
                                            </td>
                                        </tr>
                                    </tbody>
                                    <!-- Table Body End -->
                                </table>
                            </div>
                            <div class="p-3 d-flex">
                                <div class="dropup export-btn-holder mx-1">
                                    <button class="btn btn-sm btn-primary dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fa fa-save"></i> Export
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <?php $export_print_link = $this->set_current_page_link(array('format' => 'print')); ?>
                                        <a class="dropdown-item export-link-btn" data-format="print" href="<?php print_link($export_print_link); ?>" target="_blank">
                                            <img src="<?php print_link('assets/images/print.png') ?>" class="mr-2" /> PRINT
                                        </a>
                                        <?php $export_pdf_link = $this->set_current_page_link(array('format' => 'pdf')); ?>
                                        <a class="dropdown-item export-link-btn" data-format="pdf" href="<?php print_link($export_pdf_link); ?>" target="_blank">
                                            <img src="<?php print_link('assets/images/pdf.png') ?>" class="mr-2" /> PDF
                                        </a>
                                        <?php $export_word_link = $this->set_current_page_link(array('format' => 'word')); ?>
                                        <a class="dropdown-item export-link-btn" data-format="word" href="<?php print_link($export_word_link); ?>" target="_blank">
                                            <img src="<?php print_link('assets/images/doc.png') ?>" class="mr-2" /> WORD
                                        </a>
                                        <?php $export_csv_link = $this->set_current_page_link(array('format' => 'csv')); ?>
                                        <a class="dropdown-item export-link-btn" data-format="csv" href="<?php print_link($export_csv_link); ?>" target="_blank">
                                            <img src="<?php print_link('assets/images/csv.png') ?>" class="mr-2" /> CSV
                                        </a>
                                        <?php $export_excel_link = $this->set_current_page_link(array('format' => 'excel')); ?>
                                        <a class="dropdown-item export-link-btn" data-format="excel" href="<?php print_link($export_excel_link); ?>" target="_blank">
                                            <img src="<?php print_link('assets/images/xsl.png') ?>" class="mr-2" /> EXCEL
                                        </a>
                                    </div>
                                </div>
                                <?php if ($can_edit) { ?>
                                    <a class="btn btn-sm btn-info" href="<?php print_link("barang/edit/$rec_id"); ?>">
                                        <i class="fa fa-edit"></i> Edit
                                    </a>
                                <?php } ?>
                                <?php if ($can_delete) { ?>
                                    <a class="btn btn-sm btn-danger record-delete-btn mx-1" href="<?php print_link("barang/delete/$rec_id/?csrf_token=$csrf_token&redirect=$current_page"); ?>" data-prompt-msg="Are you sure you want to delete this record?" data-display-style="modal">
                                        <i class="fa fa-times"></i> Delete
                                    </a>
                                <?php } ?>
                            </div>
                        <?php
                        } else {
                        ?>
                            <!-- Empty Record Message -->
                            <div class="text-muted p-3">
                                <i class="fa fa-ban"></i> No Record Found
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