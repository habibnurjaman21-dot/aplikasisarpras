<?php
//check if current user role is allowed access to the pages
$can_add = ACL::is_allowed("barang/add");
$can_edit = ACL::is_allowed("barang/edit");
$can_view = ACL::is_allowed("barang/view");
$can_delete = ACL::is_allowed("barang/delete");
?>
<?php
$comp_model = new SharedController;
$page_element_id = "list-page-" . random_str();
$current_page = $this->set_current_page_link();
$csrf_token = Csrf::$token;
//Page Data From Controller
$view_data = $this->view_data;
$records = $view_data->records;
$record_count = $view_data->record_count;
$total_records = $view_data->total_records;
$field_name = $this->route->field_name;
$field_value = $this->route->field_value;
$view_title = $this->view_title;
$show_header = $this->show_header;
$show_footer = $this->show_footer;
$show_pagination = $this->show_pagination;
// Get current search parameter
$current_search = isset($_GET['search']) ? $_GET['search'] : '';
$search_param = !empty($current_search) ? '&search=' . urlencode($current_search) : '';
?>
?>
<section class="page" id="<?php echo $page_element_id; ?>" data-page-type="list" data-display-type="table" data-page-url="<?php print_link($current_page); ?>">
    <?php
    if ($show_header == true) {
    ?>
        <div class="bg-light p-3 mb-3">
            <div class="container-fluid">
                <div class="row ">
                    <div class="col ">
                        <h4 class="record-title">KARTU INVENTARIS PERALATAN & MESIN (KIB B)</h4>
                        <h5 class="record-title">SMA NEGERI 16 PEKANBARU</h5>
                        <h6 class="record-title">KODE POS: 28261</h6>
                    </div>
                    <div class="col-sm-2 ">
                        <?php if ($can_add) { ?>
                            <a class="btn btn btn-primary my-1" href="<?php print_link("barang/add") ?>">
                                <i class="fa fa-plus"></i>
                                Tambah Barang
                            </a>
                        <?php } ?>
                    </div>
                    <div class="col-sm-3 ">
                        <form class="search" action="<?php print_link('barang'); ?>" method="get">
                            <div class="input-group">
                                <input value="<?php echo get_value('search'); ?>" class="form-control" type="text" name="search" placeholder="Search" />
                                <div class="input-group-append">
                                    <button class="btn btn-primary"><i class="fa fa-search"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-12 comp-grid">
                        <div class="">
                            <!-- Page bread crumbs components-->
                            <?php
                            if (!empty($field_name) || !empty($_GET['search'])) {
                            ?>
                                <hr class="sm d-block d-sm-none" />
                                <nav class="page-header-breadcrumbs mt-2" aria-label="breadcrumb">
                                    <ul class="breadcrumb m-0 p-1">
                                        <?php
                                        if (!empty($field_name)) {
                                        ?>
                                            <li class="breadcrumb-item">
                                                <a class="text-decoration-none" href="<?php print_link('barang'); ?>">
                                                    <i class="fa fa-angle-left"></i>
                                                </a>
                                            </li>
                                            <li class="breadcrumb-item">
                                                <?php echo (get_value("tag") ? get_value("tag")  :  make_readable($field_name)); ?>
                                            </li>
                                            <li class="breadcrumb-item active text-capitalize font-weight-bold">
                                                <?php echo (get_value("label") ? get_value("label")  :  make_readable(urldecode($field_value))); ?>
                                            </li>
                                        <?php
                                        }
                                        ?>
                                        <?php
                                        if (get_value("search")) {
                                        ?>
                                            <li class="breadcrumb-item">
                                                <a class="text-decoration-none" href="<?php print_link('barang'); ?>">
                                                    <i class="fa fa-angle-left"></i>
                                                </a>
                                            </li>
                                            <li class="breadcrumb-item text-capitalize">
                                                Search
                                            </li>
                                            <li class="breadcrumb-item active text-capitalize font-weight-bold"><?php echo get_value("search"); ?></li>
                                        <?php
                                        }
                                        ?>
                                    </ul>
                                </nav>
                                <!--End of Page bread crumbs components-->
                            <?php
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php
    }
    ?>
    <div class="">
        <div class="container-fluid">
            <div class="row ">
                <div class="col-md-12 comp-grid">
                    <?php $this::display_page_errors(); ?>
                    <div class=" animated fadeIn page-content">
                        <div id="barang-list-records">
                            <div id="page-report-body" class="table-responsive">
                                <table class="table  table-striped table-sm text-left">
                                    <thead class="table-header bg-light">
                                        <tr>
                                            <?php if ($can_delete) { ?>
                                                <th class="td-checkbox">
                                                    <label class="custom-control custom-checkbox custom-control-inline">
                                                        <input class="toggle-check-all custom-control-input" type="checkbox" />
                                                        <span class="custom-control-label"></span>
                                                    </label>
                                                </th>
                                            <?php } ?>
                                            <th class="td-sno">#</th>
                                            <th class="td-kode_barang"> Kode Barang</th>
                                            <th class="td-nama_barang"> Nama Barang</th>
                                            <th class="td-merk"> Merk</th>
                                            <th class="td-spesifikasi"> Spesifikasi</th>
                                            <th class="td-Jumlah_barang"> Jumlah Barang</th>
                                            <th class="td-Harga_total"> Harga Total</th>
                                            <th class="td-Sumber"> Sumber</th>
                                            <th class="td-Ruang"> Ruang</th>
                                            <th class="td-foto"> Foto</th>
                                            <th class="td-Kondisi"> Kondisi</th>
                                            <th class="td-btn"></th>
                                        </tr>
                                    </thead>
                                    <?php
                                    if (!empty($records)) {
                                    ?>
                                        <tbody class="page-data" id="page-data-<?php echo $page_element_id; ?>">
                                            <!--record-->
                                            <?php
                                            $counter = 0;
                                            foreach ($records as $data) {
                                                $rec_id = (!empty($data['id']) ? urlencode($data['id']) : null);
                                                $counter++;
                                            ?>
                                                <tr>
                                                    <?php if ($can_delete) { ?>
                                                        <th class=" td-checkbox">
                                                            <label class="custom-control custom-checkbox custom-control-inline">
                                                                <input class="optioncheck custom-control-input" name="optioncheck[]" value="<?php echo $data['id'] ?>" type="checkbox" />
                                                                <span class="custom-control-label"></span>
                                                            </label>
                                                        </th>
                                                    <?php } ?>
                                                    <th class="td-sno"><?php echo $counter; ?></th>
                                                    <td class="td-kode_barang">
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
                                                    <td class="td-nama_barang">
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
                                                    <td class="td-merk">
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
                                                    <td class="td-spesifikasi">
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
                                                    <td class="td-Jumlah_barang">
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
                                                    <td class="td-Harga_total"> <span><?php echo number_format($data['Harga_total'], 0, ",", "."); ?></span></td>
                                                    <td class="td-Sumber">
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
                                                    <td class="td-Ruang">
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
                                                    <td class="td-foto"><?php Html::page_img($data['foto'], 50, 50, 1); ?></td>
                                                    <td class="td-Kondisi">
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
                                                    <td class="page-list-action td-btn">
                                                        <div class="dropdown">
                                                            <button data-toggle="dropdown" class="dropdown-toggle btn btn-primary btn-sm">
                                                                <i class="fa fa-bars"></i>
                                                            </button>
                                                            <ul class="dropdown-menu">
                                                                <?php if ($can_view) { ?>
                                                                    <a class="dropdown-item" href="<?php print_link("barang/view/$rec_id"); ?>">
                                                                        <i class="fa fa-eye"></i> View
                                                                    </a>
                                                                <?php } ?>
                                                                <?php if ($can_edit) { ?>
                                                                    <a class="dropdown-item" href="<?php print_link("barang/edit/$rec_id"); ?>">
                                                                        <i class="fa fa-edit"></i> Edit
                                                                    </a>
                                                                <?php } ?>
                                                                <?php if ($can_delete) { ?>
                                                                    <a class="dropdown-item record-delete-btn" href="<?php print_link("barang/delete/$rec_id/?csrf_token=$csrf_token&redirect=$current_page"); ?>" data-prompt-msg="Are you sure you want to delete this record?" data-display-style="modal">
                                                                        <i class="fa fa-times"></i> Delete
                                                                    </a>
                                                                <?php } ?>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php
                                            }
                                            ?>
                                            <!--endrecord-->
                                        </tbody>
                                        <tbody class="search-data" id="search-data-<?php echo $page_element_id; ?>"></tbody>
                                    <?php
                                    }
                                    ?>
                                </table>
                                <?php
                                if (empty($records)) {
                                ?>
                                    <h4 class="bg-light text-center border-top text-muted animated bounce  p-3">
                                        <i class="fa fa-ban"></i> No record found
                                    </h4>
                                <?php
                                }
                                ?>
                            </div>
                            <?php
                            if ($show_footer && !empty($records)) {
                            ?>
                                <div class=" border-top mt-2">
                                    <div class="row justify-content-center">
                                        <div class="col-md-auto justify-content-center">
                                            <div class="p-3 d-flex justify-content-between">
                                                <?php if ($can_delete) { ?>
                                                    <button data-prompt-msg="Are you sure you want to delete these records?" data-display-style="modal" data-url="<?php print_link("barang/delete/{sel_ids}/?csrf_token=$csrf_token&redirect=$current_page"); ?>" class="btn btn-sm btn-danger btn-delete-selected d-none">
                                                        <i class="fa fa-times"></i> Delete Selected
                                                    </button>
                                                <?php } ?>
                                                <div class="dropup export-btn-holder mx-1">
                                                    <button class="btn btn-sm btn-primary dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <i class="fa fa-save"></i> Export
                                                    </button>
                                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                        <!-- <?php $export_print_link = $this->set_current_page_link(array('format' => 'print')); ?>
                                                        <a class="dropdown-item export-link-btn" data-format="print" href="<?php print_link($export_print_link); ?>" target="_blank">
                                                            <img src="<?php print_link('assets/images/print.png') ?>" class="mr-2" /> PRINT
                                                        </a> -->
                                                        <!-- LINK YANG DIPERBAIKI - LANGSUNG KE INDEX DENGAN FORMAT -->
                                                        <a class="dropdown-item" href="<?php print_link('barang?format=print' . $search_param); ?>" target="_blank">
                                                            <i class="fa fa-print text-primary"></i> PRINT
                                                        </a>
                                                        <a class="dropdown-item" href="<?php print_link('barang?format=pdf' . $search_param); ?>" target="_blank">
                                                            <i class="fa fa-file-pdf-o text-danger"></i> PDF
                                                        </a>
                                                        <a class="dropdown-item" href="<?php print_link('barang?format=word' . $search_param); ?>">
                                                            <i class="fa fa-file-word-o text-primary"></i> WORD
                                                        </a>
                                                        <a class="dropdown-item" href="<?php print_link('barang?format=csv' . $search_param); ?>">
                                                            <i class="fa fa-file-text-o text-info"></i> CSV
                                                        </a>
                                                        <a class="dropdown-item" href="<?php print_link('barang?format=excel' . $search_param); ?>">
                                                            <i class="fa fa-file-excel-o text-success"></i> EXCEL
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <?php
                                            if ($show_pagination == true) {
                                                $pager = new Pagination($total_records, $record_count);
                                                $pager->route = $this->route;
                                                $pager->show_page_count = true;
                                                $pager->show_record_count = true;
                                                $pager->show_page_limit = true;
                                                $pager->limit_count = $this->limit_count;
                                                $pager->show_page_number_list = true;
                                                $pager->pager_link_range = 5;
                                                $pager->render();
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            <?php
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>