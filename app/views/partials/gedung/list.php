<?php
/**
 * File: views/gedung/list.php - FIXED VERSION
 * Template view untuk list gedung yang sudah diperbaiki untuk sesuai dengan controller baru
 */

// Get variables from controller
$page_title = $this->page_title ?? "Data Gedung";
$records = $this->records ?? [];
$record_count = $this->record_count ?? 0;
$total_records = $this->total_records ?? 0;
$can_add = $this->can_add ?? true;
$can_edit = $this->can_edit ?? true;
$can_view = $this->can_view ?? true;
$can_delete = $this->can_delete ?? true;
$show_header = $this->show_header ?? true;

// Hitung total harga dan statistik
$total_harga = 0;
$total_luas_lantai = 0;
$total_luas_m2 = 0;
if (!empty($records)) {
    foreach ($records as $row) {
        $harga = !empty($row['harga']) ? floatval(str_replace([',', '.'], ['', ''], $row['harga'])) : 0;
        $luas_lantai = !empty($row['luas_lantai']) ? floatval($row['luas_lantai']) : 0;
        $luas_m2 = !empty($row['luas_m2']) ? floatval($row['luas_m2']) : 0;

        $total_harga += $harga;
        $total_luas_lantai += $luas_lantai;
        $total_luas_m2 += $luas_m2;
    }
}

// Get current search parameter
$current_search = isset($_GET['search']) ? $_GET['search'] : '';
$search_param = !empty($current_search) ? '&search=' . urlencode($current_search) : '';
?>

<section class="page">
    <div class="container">
        <div class="row">
            <div class="col-md-12 comp-grid">
                <!-- PAGE HEADER -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h3 class="record-title mb-1">
                            <i class="fa fa-building text-primary me-2"></i>
                            <?php echo htmlspecialchars($page_title); ?>
                        </h3>
                        <small class="text-muted">Inventaris Gedung dan Bangunan SMA Negeri 16 Pekanbaru</small>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <?php if ($can_add) { ?>
                                <a class="btn btn-primary" href="<?php print_link("gedung/add"); ?>">
                                    <i class="fa fa-plus"></i> Tambah Gedung
                                </a>
                        <?php } ?>

                        <!-- TOMBOL EXPORT - DIPERBAIKI -->
                        <div class="dropdown">
                            <button class="btn btn-success dropdown-toggle" type="button" 
                                    id="exportDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fa fa-download"></i> Export
                            </button>
                            <div class="dropdown-menu" aria-labelledby="exportDropdown">
                                <!-- LINK YANG DIPERBAIKI - LANGSUNG KE INDEX DENGAN FORMAT -->
                                <a class="dropdown-item" href="<?php print_link('gedung?format=print' . $search_param); ?>" target="_blank">
                                    <i class="fa fa-print text-primary"></i> PRINT
                                </a>
                                <a class="dropdown-item" href="<?php print_link('gedung?format=excel' . $search_param); ?>">
                                    <i class="fa fa-file-excel-o text-success"></i> EXCEL
                                </a>
                                <a class="dropdown-item" href="<?php print_link('gedung?format=csv' . $search_param); ?>">
                                    <i class="fa fa-file-text-o text-info"></i> CSV
                                </a>
                                <a class="dropdown-item" href="<?php print_link('gedung?format=word' . $search_param); ?>">
                                    <i class="fa fa-file-word-o text-primary"></i> WORD
                                </a>
                                <a class="dropdown-item" href="<?php print_link('gedung?format=pdf' . $search_param); ?>" target="_blank">
                                    <i class="fa fa-file-pdf-o text-danger"></i> PDF
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="<?php print_link('gedung/debug_print'); ?>" target="_blank">
                                    <i class="fa fa-bug text-warning"></i> Debug Print
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- STATISTICS CARDS -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body text-center">
                                <i class="fa fa-building fa-2x mb-2"></i>
                                <h4 class="mb-1"><?php echo number_format($record_count); ?></h4>
                                <small>Total Gedung</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body text-center">
                                <i class="fa fa-expand fa-2x mb-2"></i>
                                <h4 class="mb-1"><?php echo number_format($total_luas_m2, 0, ',', '.'); ?></h4>
                                <small>Total Luas (m²)</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body text-center">
                                <i class="fa fa-home fa-2x mb-2"></i>
                                <h4 class="mb-1"><?php echo number_format($total_luas_lantai, 0, ',', '.'); ?></h4>
                                <small>Luas Lantai (m²)</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-dark">
                            <div class="card-body text-center">
                                <i class="fa fa-money fa-2x mb-2"></i>
                                <h4 class="mb-1">Rp <?php echo number_format($total_harga, 0, ',', '.'); ?></h4>
                                <small>Total Nilai Aset</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SEARCH & FILTER INFO -->
                <div class="row mb-3">
                    <div class="col-md-8">
                        <form class="search" method="get" action="<?php print_link('gedung'); ?>">
                            <div class="input-group">
                                <input name="search" value="<?php echo htmlspecialchars($current_search); ?>" 
                                       class="form-control" placeholder="Cari nama gedung, kode, alamat, kondisi..." />
                                <div class="input-group-append">
                                    <button class="btn btn-primary" type="submit">
                                        <i class="fa fa-search"></i>
                                    </button>
                                    <?php if (!empty($current_search)) { ?>
                                            <a href="<?php print_link('gedung'); ?>" class="btn btn-secondary">
                                                <i class="fa fa-times"></i>
                                            </a>
                                    <?php } ?>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-4 text-right">
                        <small class="text-muted">
                            Menampilkan <?php echo number_format($record_count); ?> 
                            <?php if (isset($total_records) && $total_records != $record_count) { ?>
                                    dari <?php echo number_format($total_records); ?>
                            <?php } ?>
                            data gedung
                        </small>
                    </div>
                </div>

                <!-- SEARCH RESULT INFO -->
                <?php if (!empty($current_search)) { ?>
                        <div class="alert alert-info">
                            <i class="fa fa-search"></i>
                            Hasil pencarian "<strong><?php echo htmlspecialchars($current_search); ?></strong>": 
                            <?php echo number_format($record_count); ?> gedung ditemukan
                            <?php if ($record_count == 0) { ?>
                                    <br><small>Coba kata kunci yang berbeda atau <a href="<?php print_link('gedung'); ?>">lihat semua data</a></small>
                            <?php } ?>
                        </div>
                <?php } ?>
            </div>
        </div>
    </div>

    <!-- DATA TABLE -->
    <div class="container-fluid">
        <?php if (!empty($records)) { ?>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover">
                        <thead class="bg-dark text-white">
                            <tr>
                                <?php if ($can_delete) { ?>
                                        <th width="3%">
                                            <input type="checkbox" class="toggle-check-all" 
                                                   title="Pilih Semua" />
                                        </th>
                                <?php } ?>
                                <th width="3%">#</th>
                                <th width="12%">Nama Barang</th>
                                <th width="8%">Kode Gedung</th>
                                <th width="8%">Register</th>
                                <th width="8%">Kondisi</th>
                                <th width="6%">Tingkat</th>
                                <th width="6%">Beton</th>
                                <th width="8%">Luas Lantai</th>
                                <th width="12%">Alamat</th>
                                <th width="8%">Tanggal</th>
                                <th width="8%">Luas Total</th>
                                <th width="8%">Status Tanah</th>
                                <th width="5%">Tahun</th>
                                <th width="8%">Asal Usul</th>
                                <th width="10%">Harga</th>
                                <th width="10%">Nama Gedung</th>
                                <th width="8%">Keterangan</th>
                                <th width="12%">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $counter = 0;
                            foreach ($records as $row) {
                                $counter++;
                                $rec_id = urlencode($row['id_gedung']);

                                // Format numbers
                                $harga = !empty($row['harga']) ? floatval(str_replace([',', '.'], ['', ''], $row['harga'])) : 0;
                                $luas_lantai = !empty($row['luas_lantai']) ? floatval($row['luas_lantai']) : 0;
                                $luas_m2 = !empty($row['luas_m2']) ? floatval($row['luas_m2']) : 0;

                                // Status badge color
                                $kondisi = strtolower($row['kondisi_bangunan'] ?? '');
                                $kondisi_badge = 'secondary';
                                if (strpos($kondisi, 'baik') !== false)
                                    $kondisi_badge = 'success';
                                elseif (strpos($kondisi, 'rusak') !== false)
                                    $kondisi_badge = 'danger';
                                elseif (strpos($kondisi, 'sedang') !== false)
                                    $kondisi_badge = 'warning';
                                ?>
                                    <tr>
                                        <?php if ($can_delete) { ?>
                                                <td>
                                                    <input type="checkbox" name="optioncheck[]"
                                                           value="<?php echo htmlspecialchars($row['id_gedung']); ?>" />
                                                </td>
                                        <?php } ?>
                                        <td class="text-center"><?php echo $counter; ?></td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($row['nama_barang'] ?? '-'); ?></strong>
                                            <?php if (!empty($row['nama_gedung']) && $row['nama_gedung'] != $row['nama_barang']) { ?>
                                                    <br><small class="text-muted"><?php echo htmlspecialchars($row['nama_gedung']); ?></small>
                                            <?php } ?>
                                        </td>
                                        <td>
                                            <code><?php echo htmlspecialchars($row['kode_gedung'] ?? '-'); ?></code>
                                        </td>
                                        <td><?php echo htmlspecialchars($row['register'] ?? '-'); ?></td>
                                        <td>
                                            <span class="badge badge-<?php echo $kondisi_badge; ?>">
                                                <?php echo htmlspecialchars($row['kondisi_bangunan'] ?? '-'); ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <?php
                                            $bertingkat = $row['bertingkat'] ?? '-';
                                            echo htmlspecialchars($bertingkat);
                                            if (is_numeric($bertingkat) && $bertingkat > 1) {
                                                echo ' <i class="fa fa-building text-info" title="Bertingkat"></i>';
                                            }
                                            ?>
                                        </td>
                                        <td class="text-center">
                                            <?php
                                            $beton = strtolower($row['beton'] ?? '');
                                            if (strpos($beton, 'ya') !== false || strpos($beton, 'ada') !== false) {
                                                echo '<i class="fa fa-check text-success" title="Ada Beton"></i>';
                                            } else {
                                                echo '<i class="fa fa-times text-danger" title="Tidak Ada Beton"></i>';
                                            }
                                            ?>
                                        </td>
                                        <td class="text-right">
                                            <?php if ($luas_lantai > 0) { ?>
                                                    <strong><?php echo number_format($luas_lantai, 0, ',', '.'); ?></strong> m²
                                            <?php } else { ?>
                                                    <span class="text-muted">-</span>
                                            <?php } ?>
                                        </td>
                                        <td>
                                            <small><?php echo htmlspecialchars($row['letak_alamat'] ?? '-'); ?></small>
                                        </td>
                                        <td class="text-center">
                                            <small><?php echo htmlspecialchars($row['tanggal'] ?? '-'); ?></small>
                                        </td>
                                        <td class="text-right">
                                            <?php if ($luas_m2 > 0) { ?>
                                                    <strong><?php echo number_format($luas_m2, 0, ',', '.'); ?></strong> m²
                                            <?php } else { ?>
                                                    <span class="text-muted">-</span>
                                            <?php } ?>
                                        </td>
                                        <td>
                                            <small><?php echo htmlspecialchars($row['status_tanah'] ?? '-'); ?></small>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge badge-info"><?php echo htmlspecialchars($row['tahun'] ?? '-'); ?></span>
                                        </td>
                                        <td>
                                            <small><?php echo htmlspecialchars($row['asal_usul'] ?? '-'); ?></small>
                                        </td>
                                        <td class="text-right">
                                            <?php if ($harga > 0) { ?>
                                                    <strong>Rp <?php echo number_format($harga, 0, ',', '.'); ?></strong>
                                            <?php } else { ?>
                                                    <span class="text-muted">-</span>
                                            <?php } ?>
                                        </td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($row['nama_gedung'] ?? '-'); ?></strong>
                                        </td>
                                        <td>
                                            <small><?php echo htmlspecialchars($row['keterangan'] ?? '-'); ?></small>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                <?php if ($can_view) { ?>
                                                        <a class="btn btn-outline-info" 
                                                           href="<?php print_link("gedung/view/$rec_id"); ?>"
                                                           title="Lihat Detail">
                                                            <i class="fa fa-eye"></i>
                                                        </a>
                                                <?php } ?>
                                                <?php if ($can_edit) { ?>
                                                        <a class="btn btn-outline-warning" 
                                                           href="<?php print_link("gedung/edit/$rec_id"); ?>"
                                                           title="Edit Data">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                <?php } ?>
                                                <?php if ($can_delete) { ?>
                                                        <button type="button" class="btn btn-outline-danger"
                                                                onclick="confirmDelete('<?php echo $row['id_gedung']; ?>', '<?php echo addslashes($row['nama_gedung'] ?? $row['nama_barang']); ?>')"
                                                                title="Hapus Data">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                <?php } ?>
                                            </div>
                                        </td>
                                    </tr>
                            <?php } ?>
                        </tbody>
                    
                        <!-- SUMMARY ROW -->
                        <tfoot class="bg-light">
                            <tr>
                                <td colspan="<?php echo $can_delete ? '8' : '7'; ?>" class="text-right">
                                    <strong>TOTAL:</strong>
                                </td>
                                <td class="text-right">
                                    <strong><?php echo number_format($total_luas_lantai, 0, ',', '.'); ?> m²</strong>
                                </td>
                                <td colspan="2" class="text-center">
                                    <strong><?php echo number_format($total_luas_m2, 0, ',', '.'); ?> m²</strong>
                                </td>
                                <td colspan="4" class="text-right">
                                    <strong>Rp <?php echo number_format($total_harga, 0, ',', '.'); ?></strong>
                                </td>
                                <td colspan="3"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- BULK DELETE -->
                <?php if ($can_delete) { ?>
                        <div class="mt-3">
                            <button type="button" class="btn btn-danger btn-sm" 
                                    onclick="bulkDelete()" style="display: none;" id="bulkDeleteBtn">
                                <i class="fa fa-trash"></i> Hapus Terpilih
                            </button>
                        </div>
                <?php } ?>

        <?php } else { ?>
                <!-- EMPTY STATE -->
                <div class="text-center py-5">
                    <i class="fa fa-building fa-5x text-muted mb-4"></i>
                    <h4 class="text-muted">
                        <?php if (!empty($current_search)) { ?>
                                Tidak ditemukan gedung dengan pencarian "<?php echo htmlspecialchars($current_search); ?>"
                        <?php } else { ?>
                                Belum ada data gedung
                        <?php } ?>
                    </h4>
                    <p class="text-muted mb-4">
                        <?php if (!empty($current_search)) { ?>
                                Coba gunakan kata kunci yang berbeda atau lihat semua data
                        <?php } else { ?>
                                Tambah data gedung untuk mulai mengelola inventaris bangunan sekolah
                        <?php } ?>
                    </p>
                
                    <?php if (!empty($current_search)) { ?>
                            <a href="<?php print_link('gedung'); ?>" class="btn btn-primary me-2">
                                <i class="fa fa-list"></i> Lihat Semua Data
                            </a>
                    <?php } ?>
                
                    <?php if ($can_add) { ?>
                            <a href="<?php print_link('gedung/add'); ?>" class="btn btn-success">
                                <i class="fa fa-plus"></i> Tambah Gedung Pertama
                            </a>
                    <?php } ?>
                </div>
        <?php } ?>
    </div>
</section>

<!-- DELETE CONFIRMATION MODAL -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fa fa-trash"></i> Konfirmasi Hapus
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus gedung:</p>
                <div class="alert alert-warning">
                    <strong id="deleteItemName"></strong>
                </div>
                <p class="text-muted">
                    <i class="fa fa-warning"></i> Data yang dihapus tidak dapat dikembalikan!
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fa fa-times"></i> Batal
                </button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
                    <i class="fa fa-trash"></i> Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>

<!-- JAVASCRIPT -->
<script>
// CSRF Token
const csrfToken = '<?php echo $this->csrf_token ?? ''; ?>';

// Delete confirmation
function confirmDelete(id, name) {
    document.getElementById('deleteItemName').textContent = name;
    
    $('#deleteModal').modal('show');
    
    document.getElementById('confirmDeleteBtn').onclick = function() {
        window.location.href = '<?php print_link("gedung/delete/"); ?>' + id;
    };
}

// Bulk delete functionality
function bulkDelete() {
    const checkboxes = document.querySelectorAll('input[name="optioncheck[]"]:checked');
    if (checkboxes.length === 0) {
        alert('Pilih minimal satu item untuk dihapus');
        return;
    }
    
    const ids = Array.from(checkboxes).map(cb => cb.value);
    
    if (confirm(`Yakin ingin menghapus ${ids.length} gedung yang dipilih?`)) {
        window.location.href = '<?php print_link("gedung/delete/"); ?>' + ids.join(',');
    }
}

// Toggle bulk delete button
document.addEventListener('DOMContentLoaded', function() {
    const toggleCheckAll = document.querySelector('.toggle-check-all');
    const checkboxes = document.querySelectorAll('input[name="optioncheck[]"]');
    const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');
    
    // Toggle all checkboxes
    if (toggleCheckAll) {
        toggleCheckAll.addEventListener('change', function() {
            checkboxes.forEach(cb => {
                cb.checked = this.checked;
            });
            updateBulkDeleteBtn();
        });
    }
    
    // Individual checkbox change
    checkboxes.forEach(cb => {
        cb.addEventListener('change', updateBulkDeleteBtn);
    });
    
    function updateBulkDeleteBtn() {
        const checkedCount = document.querySelectorAll('input[name="optioncheck[]"]:checked').length;
        if (bulkDeleteBtn) {
            bulkDeleteBtn.style.display = checkedCount > 0 ? 'inline-block' : 'none';
            bulkDeleteBtn.textContent = `Hapus ${checkedCount} Terpilih`;
        }
    }
});

// Search form enhancement
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.querySelector('input[name="search"]');
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                this.closest('form').submit();
            }
        });
    }
    
    <?php if (empty($records) && empty($current_search)) { ?>
            // Auto focus search if no data
            if (searchInput) {
                searchInput.focus();
            }
    <?php } ?>
});

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Ctrl+P for print
    if (e.ctrlKey && e.key === 'p') {
        e.preventDefault();
        window.open('<?php print_link("gedung?format=print" . $search_param); ?>', '_blank');
        return false;
    }
    
    // Ctrl+N for new
    if (e.ctrlKey && e.key === 'n') {
        e.preventDefault();
        window.location.href = '<?php print_link("gedung/add"); ?>';
        return false;
    }
});

// Initialize tooltips (if using Bootstrap)
$(document).ready(function() {
    $('[title]').tooltip();
});

console.log('Gedung List loaded successfully');
console.log('Records: <?php echo $record_count; ?> gedung');
console.log('Total Value: Rp <?php echo number_format($total_harga, 0, ',', '.'); ?>');
</script>

<style>
/* Custom styles for gedung list */
.table th {
    font-size: 0.875rem;
    font-weight: 600;
    border-color: #454d55;
}

.table td {
    vertical-align: middle;
    font-size: 0.875rem;
}

.table-hover tbody tr:hover {
    background-color: rgba(0, 123, 255, 0.075);
}

.btn-group-sm .btn {
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
}

.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
    transition: all 0.15s ease-in-out;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}

.badge {
    font-size: 0.75rem;
}

.table-responsive {
    border-radius: 0.375rem;
    overflow: hidden;
}

.empty-state i {
    opacity: 0.5;
}

/* Print styles */
@media print {
    .btn, .modal, .dropdown, .alert, .card {
        display: none !important;
    }
    
    .table {
        font-size: 0.7rem;
    }
    
    .container-fluid {
        padding: 0;
    }
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .table-responsive {
        font-size: 0.75rem;
    }
    
    .btn-group-sm .btn {
        padding: 0.125rem 0.25rem;
        font-size: 0.7rem;
    }
    
    .card-body h4 {
        font-size: 1rem;
    }
}
</style>