<?php
//check if current user role is allowed access to the pages
$can_add = ACL::is_allowed("tanah/add");
$can_edit = ACL::is_allowed("tanah/edit");
$can_view = ACL::is_allowed("tanah/view");
$can_delete = ACL::is_allowed("tanah/delete");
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
                        <h4 class="record-title">Tanah</h4>
                    </div>
                    <div class="col-sm-3 ">
                        <?php if ($can_add) { ?>
                            <a class="btn btn btn-primary my-1" href="<?php print_link("tanah/add") ?>">
                                <i class="fa fa-plus"></i>
                                Add New Tanah
                            </a>
                        <?php } ?>
                    </div>
                    <div class="col-sm-4 ">
                        <form class="search" action="<?php print_link('tanah'); ?>" method="get">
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
                                                <a class="text-decoration-none" href="<?php print_link('tanah'); ?>">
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
                                                <a class="text-decoration-none" href="<?php print_link('tanah'); ?>">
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
                        <div id="tanah-list-records">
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
                                            <th class="td-nama_lokasi"> Nama Lokasi</th>
                                            <th class="td-kode_lokasi"> Kode Lokasi</th>
                                            <th class="td-luas_tanah"> Luas Tanah</th>
                                            <th class="td-tahun_pengadaan"> Tahun Pengadaan</th>
                                            <th class="td-letak_alamat"> Letak Alamat</th>
                                            <th class="td-tgl_sertifikat"> Tgl Sertifikat</th>
                                            <th class="td-no_sertifikat"> No Sertifikat</th>
                                            <th class="td-asal"> Asal</th>
                                            <th class="td-harga"> Harga</th>
                                            <th class="td-keterangan"> Keterangan</th>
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
                                                $rec_id = (!empty($data['id_tanah']) ? urlencode($data['id_tanah']) : null);
                                                $counter++;
                                            ?>
                                                <tr>
                                                    <?php if ($can_delete) { ?>
                                                        <th class=" td-checkbox">
                                                            <label class="custom-control custom-checkbox custom-control-inline">
                                                                <input class="optioncheck custom-control-input" name="optioncheck[]" value="<?php echo $data['id_tanah'] ?>" type="checkbox" />
                                                                <span class="custom-control-label"></span>
                                                            </label>
                                                        </th>
                                                    <?php } ?>
                                                    <th class="td-sno"><?php echo $counter; ?></th>
                                                    <td class="td-nama_lokasi">
                                                        <span <?php if ($can_edit) { ?> data-value="<?php echo $data['nama_lokasi']; ?>"
                                                            data-pk="<?php echo $data['id_tanah'] ?>"
                                                            data-url="<?php print_link("tanah/editfield/" . urlencode($data['id_tanah'])); ?>"
                                                            data-name="nama_lokasi"
                                                            data-title="Enter Nama Lokasi"
                                                            data-placement="left"
                                                            data-toggle="click"
                                                            data-type="text"
                                                            data-mode="popover"
                                                            data-showbuttons="left"
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['nama_lokasi']; ?>
                                                        </span>
                                                    </td>
                                                    <td class="td-kode_lokasi">
                                                        <span <?php if ($can_edit) { ?> data-value="<?php echo $data['kode_lokasi']; ?>"
                                                            data-pk="<?php echo $data['id_tanah'] ?>"
                                                            data-url="<?php print_link("tanah/editfield/" . urlencode($data['id_tanah'])); ?>"
                                                            data-name="kode_lokasi"
                                                            data-title="Enter Kode Lokasi"
                                                            data-placement="left"
                                                            data-toggle="click"
                                                            data-type="text"
                                                            data-mode="popover"
                                                            data-showbuttons="left"
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['kode_lokasi']; ?>
                                                        </span>
                                                    </td>
                                                    <td class="td-luas_tanah">
                                                        <span <?php if ($can_edit) { ?> data-value="<?php echo $data['luas_tanah']; ?>"
                                                            data-pk="<?php echo $data['id_tanah'] ?>"
                                                            data-url="<?php print_link("tanah/editfield/" . urlencode($data['id_tanah'])); ?>"
                                                            data-name="luas_tanah"
                                                            data-title="Enter Luas Tanah"
                                                            data-placement="left"
                                                            data-toggle="click"
                                                            data-type="text"
                                                            data-mode="popover"
                                                            data-showbuttons="left"
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['luas_tanah']; ?>
                                                        </span>
                                                    </td>
                                                    <td class="td-tahun_pengadaan">
                                                        <span <?php if ($can_edit) { ?> data-value="<?php echo $data['tahun_pengadaan']; ?>"
                                                            data-pk="<?php echo $data['id_tanah'] ?>"
                                                            data-url="<?php print_link("tanah/editfield/" . urlencode($data['id_tanah'])); ?>"
                                                            data-name="tahun_pengadaan"
                                                            data-title="Enter Tahun Pengadaan"
                                                            data-placement="left"
                                                            data-toggle="click"
                                                            data-type="text"
                                                            data-mode="popover"
                                                            data-showbuttons="left"
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['tahun_pengadaan']; ?>
                                                        </span>
                                                    </td>
                                                    <td class="td-letak_alamat">
                                                        <span <?php if ($can_edit) { ?> data-value="<?php echo $data['letak_alamat']; ?>"
                                                            data-pk="<?php echo $data['id_tanah'] ?>"
                                                            data-url="<?php print_link("tanah/editfield/" . urlencode($data['id_tanah'])); ?>"
                                                            data-name="letak_alamat"
                                                            data-title="Enter Letak Alamat"
                                                            data-placement="left"
                                                            data-toggle="click"
                                                            data-type="text"
                                                            data-mode="popover"
                                                            data-showbuttons="left"
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['letak_alamat']; ?>
                                                        </span>
                                                    </td>
                                                    <td class="td-tgl_sertifikat">
                                                        <span <?php if ($can_edit) { ?> data-flatpickr="{ enableTime: false, minDate: '', maxDate: ''}"
                                                            data-value="<?php echo $data['tgl_sertifikat']; ?>"
                                                            data-pk="<?php echo $data['id_tanah'] ?>"
                                                            data-url="<?php print_link("tanah/editfield/" . urlencode($data['id_tanah'])); ?>"
                                                            data-name="tgl_sertifikat"
                                                            data-title="Enter Tgl Sertifikat"
                                                            data-placement="left"
                                                            data-toggle="click"
                                                            data-type="flatdatetimepicker"
                                                            data-mode="popover"
                                                            data-showbuttons="left"
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['tgl_sertifikat']; ?>
                                                        </span>
                                                    </td>
                                                    <td class="td-no_sertifikat">
                                                        <span <?php if ($can_edit) { ?> data-value="<?php echo $data['no_sertifikat']; ?>"
                                                            data-pk="<?php echo $data['id_tanah'] ?>"
                                                            data-url="<?php print_link("tanah/editfield/" . urlencode($data['id_tanah'])); ?>"
                                                            data-name="no_sertifikat"
                                                            data-title="Enter No Sertifikat"
                                                            data-placement="left"
                                                            data-toggle="click"
                                                            data-type="text"
                                                            data-mode="popover"
                                                            data-showbuttons="left"
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['no_sertifikat']; ?>
                                                        </span>
                                                    </td>
                                                    <td class="td-asal">
                                                        <span <?php if ($can_edit) { ?> data-value="<?php echo $data['asal']; ?>"
                                                            data-pk="<?php echo $data['id_tanah'] ?>"
                                                            data-url="<?php print_link("tanah/editfield/" . urlencode($data['id_tanah'])); ?>"
                                                            data-name="asal"
                                                            data-title="Enter Asal"
                                                            data-placement="left"
                                                            data-toggle="click"
                                                            data-type="text"
                                                            data-mode="popover"
                                                            data-showbuttons="left"
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['asal']; ?>
                                                        </span>
                                                    </td>
                                                    <td class="td-harga">
                                                        <span <?php if ($can_edit) { ?> data-value="<?php echo $data['harga']; ?>"
                                                            data-pk="<?php echo $data['id_tanah'] ?>"
                                                            data-url="<?php print_link("tanah/editfield/" . urlencode($data['id_tanah'])); ?>"
                                                            data-name="harga"
                                                            data-title="Enter Harga"
                                                            data-placement="left"
                                                            data-toggle="click"
                                                            data-type="number"
                                                            data-mode="popover"
                                                            data-showbuttons="left"
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['harga']; ?>
                                                        </span>
                                                    </td>
                                                    <td class="td-keterangan">
                                                        <span <?php if ($can_edit) { ?> data-value="<?php echo $data['keterangan']; ?>"
                                                            data-pk="<?php echo $data['id_tanah'] ?>"
                                                            data-url="<?php print_link("tanah/editfield/" . urlencode($data['id_tanah'])); ?>"
                                                            data-name="keterangan"
                                                            data-title="Enter Keterangan"
                                                            data-placement="left"
                                                            data-toggle="click"
                                                            data-type="text"
                                                            data-mode="popover"
                                                            data-showbuttons="left"
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['keterangan']; ?>
                                                        </span>
                                                    </td>
                                                    <th class="td-btn">
                                                        <?php if ($can_view) { ?>
                                                            <a class="btn btn-sm btn-success has-tooltip" title="View Record" href="<?php print_link("tanah/view/$rec_id"); ?>">
                                                                <i class="fa fa-eye"></i> View
                                                            </a>
                                                        <?php } ?>
                                                        <?php if ($can_edit) { ?>
                                                            <a class="btn btn-sm btn-info has-tooltip" title="Edit This Record" href="<?php print_link("tanah/edit/$rec_id"); ?>">
                                                                <i class="fa fa-edit"></i> Edit
                                                            </a>
                                                        <?php } ?>
                                                        <?php if ($can_delete) { ?>
                                                            <a class="btn btn-sm btn-danger has-tooltip record-delete-btn" title="Delete this record" href="<?php print_link("tanah/delete/$rec_id/?csrf_token=$csrf_token&redirect=$current_page"); ?>" data-prompt-msg="Are you sure you want to delete this record?" data-display-style="modal">
                                                                <i class="fa fa-times"></i>
                                                                Delete
                                                            </a>
                                                        <?php } ?>
                                                    </th>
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
                                                    <button data-prompt-msg="Are you sure you want to delete these records?" data-display-style="modal" data-url="<?php print_link("tanah/delete/{sel_ids}/?csrf_token=$csrf_token&redirect=$current_page"); ?>" class="btn btn-sm btn-danger btn-delete-selected d-none">
                                                        <i class="fa fa-times"></i> Delete Selected
                                                    </button>
                                                <?php } ?>
                                                <div class="dropdown">
                                                    <button class="btn btn-success dropdown-toggle" type="button"
                                                        id="exportDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <i class="fa fa-download"></i> Export
                                                    </button>
                                                    <div class="dropdown-menu" aria-labelledby="exportDropdown">
                                                        <!-- LINK YANG DIPERBAIKI - LANGSUNG KE INDEX DENGAN FORMAT -->
                                                        <a class="dropdown-item" href="<?php print_link('tanah?format=print' . $search_param); ?>" target="_blank">
                                                            <i class="fa fa-print text-primary"></i> PRINT
                                                        </a>
                                                        <a class="dropdown-item" href="<?php print_link('tanah?format=excel' . $search_param); ?>">
                                                            <i class="fa fa-file-excel-o text-success"></i> EXCEL
                                                        </a>
                                                        <a class="dropdown-item" href="<?php print_link('tanah?format=csv' . $search_param); ?>">
                                                            <i class="fa fa-file-text-o text-info"></i> CSV
                                                        </a>
                                                        <a class="dropdown-item" href="<?php print_link('tanah?format=word' . $search_param); ?>">
                                                            <i class="fa fa-file-word-o text-primary"></i> WORD
                                                        </a>
                                                        <a class="dropdown-item" href="<?php print_link('tanah?format=pdf' . $search_param); ?>" target="_blank">
                                                            <i class="fa fa-file-pdf-o text-danger"></i> PDF
                                                        </a>
                                                        <div class="dropdown-divider"></div>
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