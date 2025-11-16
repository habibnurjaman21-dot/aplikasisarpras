<?php
$page_id = null;
$comp_model = new SharedController;
$current_page = $this->set_current_page_link();
$user_role = USER_ROLE; // 1 = admin, 2 = user
?>
<div>
    <div class="bg-light p-3 mb-3">
        <div class="container">
            <div class="row">
                <div class="col-md-12 comp-grid">
                    <h4>SELAMAT DATANG DI APLIKASI SARPRAS</h4>
                    <h6>Aplikasi Sarana & Prasarana Sekolah dibuat untuk mempermudah penggolongan dan inventarisasi Barang-Barang Milik Sekolah</h6>
                </div>
            </div>
        </div>
    </div>
    <div>
        <div class="container">
            <div class="row">
                <?php if ($user_role == 1 || $user_role == 2): ?>
                    <div class="col-md-3 col-sm-4 comp-grid">
                        <?php $rec_count = $comp_model->getcount_barang(); ?>
                        <a class="animated zoomIn record-count card bg-light text-dark" href="<?php print_link("barang/") ?>">
                            <div class="row">
                                <div class="col-2"><i class="fa fa-globe"></i></div>
                                <div class="col-10">
                                    <div class="flex-column justify-content align-center">
                                        <div class="title">Barang</div>
                                    </div>
                                </div>
                                <h4 class="value"><strong><?php echo $rec_count; ?></strong></h4>
                            </div>
                        </a>
                    </div>

                    <div class="col-md-3 col-sm-4 comp-grid">
                        <?php $rec_count = $comp_model->getcount_ruangan(); ?>
                        <a class="animated zoomIn record-count card bg-light text-dark" href="<?php print_link("ruangan/") ?>">
                            <div class="row">
                                <div class="col-2"><i class="fa fa-globe"></i></div>
                                <div class="col-10">
                                    <div class="flex-column justify-content align-center">
                                        <div class="title">Ruangan</div>
                                    </div>
                                </div>
                                <h4 class="value"><strong><?php echo $rec_count; ?></strong></h4>
                            </div>
                        </a>
                    </div>
                <?php endif; ?>

                <?php if ($user_role == 1): ?>
                    <div class="col-md-3 col-sm-4 comp-grid">
                        <?php $rec_count = $comp_model->getcount_buku(); ?>
                        <a class="animated zoomIn record-count card bg-light text-dark" href="<?php print_link("buku/") ?>">
                            <div class="row">
                                <div class="col-2"><i class="fa fa-globe"></i></div>
                                <div class="col-10">
                                    <div class="flex-column justify-content align-center">
                                        <div class="title">Buku</div>
                                    </div>
                                </div>
                                <h4 class="value"><strong><?php echo $rec_count; ?></strong></h4>
                            </div>
                        </a>
                    </div>

                    <div class="col-md-3 col-sm-4 comp-grid">
                        <?php $rec_count = $comp_model->getcount_peminjaman(); ?>
                        <a class="animated zoomIn record-count card bg-light text-dark" href="<?php print_link("peminjaman/") ?>">
                            <div class="row">
                                <div class="col-2"><i class="fa fa-globe"></i></div>
                                <div class="col-10">
                                    <div class="flex-column justify-content align-center">
                                        <div class="title">Peminjaman</div>
                                    </div>
                                </div>
                                <h4 class="value"><strong><?php echo $rec_count; ?></strong></h4>
                            </div>
                        </a>
                    </div>

                    <div class="col-md-3 col-sm-4 comp-grid">
                        <?php $rec_count = $comp_model->getcount_gedung(); ?>
                        <a class="animated zoomIn record-count card bg-light text-dark" href="<?php print_link("gedung/") ?>">
                            <div class="row">
                                <div class="col-2"><i class="fa fa-building"></i></div>
                                <div class="col-10">
                                    <div class="flex-column justify-content align-center">
                                        <div class="title">Gedung</div>
                                    </div>
                                </div>
                                <h4 class="value"><strong><?php echo $rec_count; ?></strong></h4>
                            </div>
                        </a>
                    </div>

                    <div class="col-md-3 col-sm-4 comp-grid">
                        <?php $rec_count = $comp_model->getcount_kib_d(); ?>
                        <a class="animated zoomIn record-count card bg-light text-dark" href="<?php print_link("kib_d/") ?>">
                            <div class="row">
                                <div class="col-2"><i class="fa fa-cogs"></i></div>
                                <div class="col-10">
                                    <div class="flex-column justify-content align-center">
                                        <div class="title">KIB D</div>
                                    </div>
                                </div>
                                <h4 class="value"><strong><?php echo $rec_count; ?></strong></h4>
                            </div>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>