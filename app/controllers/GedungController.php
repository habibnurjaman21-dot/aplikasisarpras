<?php

/**
 * File: GedungController.php - COMPLETE VERSION WITH PRINT FUNCTION
 * Controller untuk Gedung dengan fitur print dan export yang lengkap
 */

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

class GedungController extends BaseController
{
    function __construct()
    {
        parent::__construct();
        $this->tablename = "gedung";

        // Memulai session jika belum dimulai
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        // Menghasilkan CSRF token jika belum ada
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
    }

    // Override ACL check to always return true for testing
    protected function check_access()
    {
        return true; // Bypass ACL checks for testing
    }

    // MAIN INDEX FUNCTION WITH EXPORT HANDLING
    function index($fieldname = null, $fieldvalue = null)
    {
        $db = $this->GetModel();
        $request = $this->request;

        // CEK FORMAT EXPORT/PRINT
        $format = isset($request->format) ? $request->format : null;

        $pagination = $this->get_pagination(MAX_RECORD_COUNT);

        $fields = [
            "id_gedung",
            "nama_barang",
            "kode_gedung",
            "register",
            "kondisi_bangunan",
            "bertingkat",
            "beton",
            "luas_lantai",
            "letak_alamat",
            "tanggal",
            "luas_m2",
            "status_tanah",
            "tahun",
            "asal_usul",
            "harga",
            "keterangan",
            "nama_gedung"
        ];

        // Pencarian
        if (!empty($request->search)) {
            $text = trim($request->search);
            $search_conditions = [];
            $search_params = [];

            foreach ($fields as $field) {
                if ($field != 'id_gedung') {
                    $search_conditions[] = "gedung.$field LIKE ?";
                    $search_params[] = "%$text%";
                }
            }

            if (!empty($search_conditions)) {
                $db->where("(" . implode(" OR ", $search_conditions) . ")", $search_params);
            }
        }

        // Order
        if (!empty($request->orderby)) {
            $db->orderBy($request->orderby, $request->ordertype ?? ORDER_TYPE);
        } else {
            $db->orderBy("gedung.id_gedung", ORDER_TYPE);
        }

        // Filter by URL segment
        if ($fieldname) {
            $db->where($fieldname, $fieldvalue);
        }

        // HANDLE FORMAT EXPORT/PRINT
        if ($format) {
            switch ($format) {
                case 'print':
                    return $this->print_data($db, $fields);

                case 'pdf':
                    return $this->export_pdf($db, $fields);

                case 'excel':
                    return $this->export_excel($db, $fields);

                case 'csv':
                    return $this->export_csv($db, $fields);

                case 'word':
                    return $this->export_word($db, $fields);
            }
        }

        // Fetch data normal (dengan pagination)
        $tc = $db->withTotalCount();
        $records = $db->get($this->tablename, $pagination, $fields);

        // Set data for view
        $this->view->records = $records;
        $this->view->record_count = count($records);
        $this->view->total_records = intval($tc->totalCount);
        $this->view->total_page = ceil($tc->totalCount / $pagination[1]);
        $this->view->csrf_token = $_SESSION['csrf_token'] ?? '';
        $this->view->page_title = "Data Gedung";
        $this->view->show_header = true;
        $this->view->can_add = true;
        $this->view->can_edit = true;
        $this->view->can_view = true;
        $this->view->can_delete = true;

        $this->render_view("gedung/list.php", $this->view);
    }

    // FUNGSI PRINT DATA GEDUNG
    private function print_data($db, $fields)
    {
        try {
            // Clear semua output buffer
            while (ob_get_level()) {
                ob_end_clean();
            }

            // Ambil data tanpa pagination
            $records = $db->get($this->tablename, null, $fields);
            $total_records = count($records);

            // Hitung total harga
            $total_harga = 0;
            if (!empty($records)) {
                foreach ($records as $row) {
                    $harga = !empty($row['harga']) ? floatval(str_replace([',', '.'], ['', ''], $row['harga'])) : 0;
                    $total_harga += $harga;
                }
            }

            // Set headers
            if (!headers_sent()) {
                header('Content-Type: text/html; charset=UTF-8');
                header('Cache-Control: no-cache, must-revalidate');
                header('Expires: Sat, 26 Jul 1997 05:00:00 GMT');
            }

            // Get search parameter
            $search_param = isset($this->request->search) ? $this->request->search : '';

            // OUTPUT HTML PRINT
            $this->output_print_html($records, $total_records, $total_harga, $search_param);
        } catch (Exception $e) {
            $this->output_error_html($e);
        }
    }

    // FUNGSI OUTPUT HTML PRINT GEDUNG
    private function output_print_html($records, $total_records, $total_harga, $search_param = '')
    {
?>
        <!DOCTYPE html>
        <html lang="id">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Print Data Gedung - SMA NEGERI 16 PEKANBARU</title>
            <style>
                @media print {
                    @page {
                        size: A4 landscape;
                        margin: 0.5cm;
                    }

                    body {
                        font-family: Arial, sans-serif !important;
                        font-size: 8px !important;
                        line-height: 1.1 !important;
                        color: #000 !important;
                        background: white !important;
                    }

                    .no-print {
                        display: none !important;
                    }

                    table {
                        page-break-inside: auto !important;
                        border-collapse: collapse !important;
                    }

                    th,
                    td {
                        border: 1px solid #000 !important;
                        padding: 2px !important;
                        font-size: 7px !important;
                        page-break-inside: avoid !important;
                    }

                    th {
                        background-color: #e9ecef !important;
                        font-weight: bold !important;
                        text-align: center !important;
                    }

                    .header {
                        border-bottom: 2px solid #000 !important;
                        margin-bottom: 10px !important;
                    }
                }

                body {
                    font-family: Arial, sans-serif;
                    font-size: 10px;
                    margin: 0;
                    padding: 15px;
                    background: white;
                    color: black;
                }

                .header {
                    text-align: center;
                    margin-bottom: 20px;
                    border-bottom: 3px solid #000;
                    padding-bottom: 15px;
                }

                .header h1 {
                    font-size: 18px;
                    font-weight: bold;
                    margin: 5px 0;
                    text-transform: uppercase;
                }

                .header h2 {
                    font-size: 16px;
                    font-weight: bold;
                    margin: 5px 0;
                }

                .header h3 {
                    font-size: 14px;
                    font-weight: normal;
                    margin: 3px 0;
                }

                .print-controls {
                    margin: 20px 0;
                    text-align: center;
                    background: #f8f9fa;
                    padding: 15px;
                    border-radius: 5px;
                    border: 1px solid #dee2e6;
                }

                .print-controls button {
                    margin: 0 5px;
                    padding: 8px 15px;
                    border: none;
                    border-radius: 4px;
                    cursor: pointer;
                    font-size: 12px;
                    font-weight: bold;
                }

                .btn-primary {
                    background-color: #007bff;
                    color: white;
                }

                .btn-secondary {
                    background-color: #6c757d;
                    color: white;
                }

                .btn-success {
                    background-color: #28a745;
                    color: white;
                }

                .summary-box {
                    background: #f8f9fa;
                    border: 1px solid #dee2e6;
                    padding: 15px;
                    margin-bottom: 20px;
                    border-radius: 5px;
                    display: grid;
                    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                    gap: 15px;
                }

                .summary-item {
                    text-align: center;
                    padding: 10px;
                    background: white;
                    border-radius: 3px;
                    border: 1px solid #dee2e6;
                }

                .summary-item .value {
                    font-size: 18px;
                    font-weight: bold;
                    color: #007bff;
                    display: block;
                }

                .summary-item .label {
                    font-size: 10px;
                    color: #666;
                    text-transform: uppercase;
                }

                table {
                    width: 100%;
                    border-collapse: collapse;
                    background: white;
                    margin: 20px 0;
                }

                th,
                td {
                    border: 1px solid #000;
                    padding: 4px 2px;
                    text-align: left;
                    vertical-align: top;
                    word-wrap: break-word;
                    font-size: 8px;
                }

                th {
                    background-color: #e9ecef;
                    font-weight: bold;
                    text-align: center;
                    color: #000;
                    text-transform: uppercase;
                }

                .col-no {
                    width: 3%;
                    text-align: center;
                }

                .col-nama {
                    width: 12%;
                }

                .col-kode {
                    width: 8%;
                    text-align: center;
                }

                .col-register {
                    width: 8%;
                    text-align: center;
                }

                .col-kondisi {
                    width: 8%;
                    text-align: center;
                }

                .col-bertingkat {
                    width: 6%;
                    text-align: center;
                }

                .col-beton {
                    width: 6%;
                    text-align: center;
                }

                .col-luas-lantai {
                    width: 8%;
                    text-align: right;
                }

                .col-alamat {
                    width: 12%;
                }

                .col-tanggal {
                    width: 8%;
                    text-align: center;
                }

                .col-luas-m2 {
                    width: 8%;
                    text-align: right;
                }

                .col-status {
                    width: 8%;
                }

                .col-tahun {
                    width: 5%;
                    text-align: center;
                }

                .col-asal {
                    width: 8%;
                }

                .col-harga {
                    width: 10%;
                    text-align: right;
                }

                .col-ket {
                    width: 8%;
                }

                .col-nama-gedung {
                    width: 10%;
                }

                tbody tr:nth-child(even) {
                    background-color: #f8f9fa;
                }

                .total-row {
                    background-color: #d4edda !important;
                    font-weight: bold !important;
                    border-top: 3px solid #000 !important;
                }

                .total-row td {
                    font-weight: bold !important;
                    font-size: 9px !important;
                }

                .text-center {
                    text-align: center !important;
                }

                .text-right {
                    text-align: right !important;
                }

                .number {
                    font-family: 'Courier New', monospace;
                }

                .empty-state {
                    text-align: center;
                    padding: 60px 20px;
                    color: #666;
                    font-style: italic;
                }

                .search-info {
                    background: #fff3cd;
                    border: 1px solid #ffeaa7;
                    padding: 10px;
                    margin-bottom: 15px;
                    border-radius: 4px;
                    font-size: 11px;
                }
            </style>
        </head>

        <body>
            <div class="print-controls no-print">
                <h4>📄 Print Data Gedung - SMA Negeri 16 Pekanbaru</h4>
                <p style="margin-bottom: 15px;">
                    Total Data: <strong><?php echo number_format($total_records); ?></strong> record |
                    Total Nilai: <strong>Rp <?php echo number_format($total_harga, 0, ',', '.'); ?></strong>
                    <?php if (!empty($search_param)) { ?>
                        <br><small>Hasil pencarian: "<em><?php echo htmlspecialchars($search_param); ?></em>"</small>
                    <?php } ?>
                </p>
                <button onclick="window.print()" class="btn-primary">🖨️ Print Dokumen</button>
                <button onclick="window.close()" class="btn-secondary">❌ Tutup</button>
                <button onclick="exportToExcel()" class="btn-success">📊 Export Excel</button>
            </div>

            <?php if (!empty($search_param)) { ?>
                <div class="search-info no-print">
                    <strong>🔍 Filter Pencarian:</strong> "<?php echo htmlspecialchars($search_param); ?>"
                    - Menampilkan <?php echo number_format($total_records); ?> data
                </div>
            <?php } ?>

            <div class="header">
                <h1>DATA INVENTARIS GEDUNG DAN BANGUNAN</h1>
                <h2>SMA NEGERI 16 PEKANBARU</h2>
                <h3>Jalan Pramuka Lembah Sari, Kec. Rumbai Pesisir, Kota Pekanbaru - Riau</h3>
                <div>KODE POS: 28261 </div>
                <div>Dicetak pada: <?php echo date('d F Y H:i:s'); ?> WIB</div>
            </div>

            <div class="summary-box no-print">
                <div class="summary-item">
                    <span class="value"><?php echo number_format($total_records); ?></span>
                    <span class="label">Total Gedung</span>
                </div>
                <div class="summary-item">
                    <span class="value">Rp <?php echo number_format($total_harga, 0, ',', '.'); ?></span>
                    <span class="label">Total Nilai Aset</span>
                </div>
                <div class="summary-item">
                    <span class="value">GEDUNG</span>
                    <span class="label">Bangunan & Infrastruktur</span>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th class="col-no">No</th>
                        <th class="col-nama">Nama Barang</th>
                        <th class="col-kode">Kode Gedung</th>
                        <th class="col-register">Register</th>
                        <th class="col-kondisi">Kondisi</th>
                        <th class="col-bertingkat">Bertingkat</th>
                        <th class="col-beton">Beton</th>
                        <th class="col-luas-lantai">Luas Lantai (m²)</th>
                        <th class="col-alamat">Letak/Alamat</th>
                        <th class="col-tanggal">Tanggal</th>
                        <th class="col-luas-m2">Luas Total (m²)</th>
                        <th class="col-status">Status Tanah</th>
                        <th class="col-tahun">Tahun</th>
                        <th class="col-asal">Asal Usul</th>
                        <th class="col-harga">Harga (Rp)</th>
                        <th class="col-nama-gedung">Nama Gedung</th>
                        <th class="col-ket">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($records) && is_array($records)) { ?>
                        <?php
                        $counter = 0;
                        $running_total = 0;
                        $total_luas_lantai = 0;
                        $total_luas_m2 = 0;

                        foreach ($records as $data) {
                            $counter++;

                            $harga_raw = $data['harga'] ?? '';
                            $harga = !empty($harga_raw) ? floatval(str_replace([',', '.'], ['', ''], $harga_raw)) : 0;
                            $running_total += $harga;

                            $luas_lantai = !empty($data['luas_lantai']) ? floatval($data['luas_lantai']) : 0;
                            $luas_m2 = !empty($data['luas_m2']) ? floatval($data['luas_m2']) : 0;
                            $total_luas_lantai += $luas_lantai;
                            $total_luas_m2 += $luas_m2;
                        ?>
                            <tr>
                                <td class="col-no"><?php echo $counter; ?></td>
                                <td class="col-nama"><?php echo htmlspecialchars($data['nama_barang'] ?? '-'); ?></td>
                                <td class="col-kode"><?php echo htmlspecialchars($data['kode_gedung'] ?? '-'); ?></td>
                                <td class="col-register"><?php echo htmlspecialchars($data['register'] ?? '-'); ?></td>
                                <td class="col-kondisi"><?php echo htmlspecialchars($data['kondisi_bangunan'] ?? '-'); ?></td>
                                <td class="col-bertingkat"><?php echo htmlspecialchars($data['bertingkat'] ?? '-'); ?></td>
                                <td class="col-beton"><?php echo htmlspecialchars($data['beton'] ?? '-'); ?></td>
                                <td class="col-luas-lantai number">
                                    <?php echo $luas_lantai > 0 ? number_format($luas_lantai, 0, ',', '.') : '-'; ?>
                                </td>
                                <td class="col-alamat"><?php echo htmlspecialchars($data['letak_alamat'] ?? '-'); ?></td>
                                <td class="col-tanggal"><?php echo htmlspecialchars($data['tanggal'] ?? '-'); ?></td>
                                <td class="col-luas-m2 number">
                                    <?php echo $luas_m2 > 0 ? number_format($luas_m2, 0, ',', '.') : '-'; ?>
                                </td>
                                <td class="col-status"><?php echo htmlspecialchars($data['status_tanah'] ?? '-'); ?></td>
                                <td class="col-tahun"><?php echo htmlspecialchars($data['tahun'] ?? '-'); ?></td>
                                <td class="col-asal"><?php echo htmlspecialchars($data['asal_usul'] ?? '-'); ?></td>
                                <td class="col-harga number">
                                    <?php echo $harga > 0 ? number_format($harga, 0, ',', '.') : '-'; ?>
                                </td>
                                <td class="col-nama-gedung"><?php echo htmlspecialchars($data['nama_gedung'] ?? '-'); ?></td>
                                <td class="col-ket"><?php echo htmlspecialchars($data['keterangan'] ?? '-'); ?></td>
                            </tr>
                        <?php } ?>

                        <!-- BARIS TOTAL -->
                        <tr class="total-row">
                            <td colspan="7" class="text-center"><strong>TOTAL</strong></td>
                            <td class="text-right number">
                                <strong><?php echo number_format($total_luas_lantai, 0, ',', '.'); ?></strong>
                            </td>
                            <td colspan="2" class="text-center"><strong>m²</strong></td>
                            <td class="text-right number">
                                <strong><?php echo number_format($total_luas_m2, 0, ',', '.'); ?></strong>
                            </td>
                            <td colspan="3" class="text-center"><strong>TOTAL NILAI ASET:</strong></td>
                            <td class="text-right number">
                                <strong><?php echo number_format($running_total, 0, ',', '.'); ?></strong>
                            </td>
                            <td colspan="2"></td>
                        </tr>

                    <?php } else { ?>
                        <tr>
                            <td colspan="17" class="empty-state">
                                <div>
                                    <h3>📋 Tidak ada data gedung untuk dicetak</h3>
                                    <p>
                                        <?php if (!empty($search_param)) { ?>
                                            Tidak ditemukan data dengan pencarian "<strong><?php echo htmlspecialchars($search_param); ?></strong>"
                                        <?php } else { ?>
                                            Silakan tambah data terlebih dahulu atau periksa koneksi database
                                        <?php } ?>
                                    </p>
                                    <p><a href="gedung">← Kembali ke Daftar Gedung</a></p>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

            <div style="margin-top: 30px; display: flex; justify-content: space-between; align-items: start; border-top: 2px solid #dee2e6; padding-top: 20px; page-break-inside: avoid;">
                <div style="flex: 1; font-size: 10px; color: #666;">
                    <p><strong>Catatan:</strong></p>
                    <ul style="margin-left: 20px; margin-top: 10px;">
                        <li>Data inventaris gedung dan bangunan SMA Negeri 16 Pekanbaru</li>
                        <li>Dokumen ini dicetak secara otomatis dari Sistem Informasi Aset Sekolah</li>
                        <li>Data yang ditampilkan: <?php echo number_format($total_records); ?> gedung</li>
                        <li>Total nilai aset: Rp <?php echo number_format($total_harga, 0, ',', '.'); ?></li>
                        <?php if (!empty($search_param)) { ?>
                            <li>Filter pencarian: "<?php echo htmlspecialchars($search_param); ?>"</li>
                        <?php } ?>
                        <li>Untuk informasi lebih lanjut hubungi bagian sarana prasarana</li>
                    </ul>
                </div>

                <div style="text-align: center; min-width: 250px; font-size: 11px;">
                    <p>Pekanbaru, <?php echo date('d F Y'); ?></p>
                    <p><strong>Mengetahui,</strong></p>
                    <div style="border-bottom: 1px solid #000; height: 60px; margin: 15px 0;"></div>
                    <p><strong>Kepala Sekolah</strong></p>
                    <p><u>Dr. Hj. Nurhafni M.Pd</u></p>
                    <p>NIP. 196904172000122001</p>
                </div>
            </div>

            <script>
                function exportToExcel() {
                    var baseUrl = window.location.origin + window.location.pathname.replace(/\/[^\/]*$/, '') + '/gedung?format=excel';
                    <?php if (!empty($search_param)) { ?>
                        baseUrl += '&search=<?php echo urlencode($search_param); ?>';
                    <?php } ?>
                    window.location.href = baseUrl;
                }

                function printDocument() {
                    window.print();
                }

                document.addEventListener('DOMContentLoaded', function() {
                    console.log('Print Gedung loaded successfully');
                    console.log('Records count: <?php echo $total_records; ?>');
                    console.log('Total value: Rp <?php echo number_format($total_harga, 0, ',', '.'); ?>');
                });

                document.addEventListener('keydown', function(e) {
                    if (e.ctrlKey && e.key === 'p') {
                        e.preventDefault();
                        printDocument();
                        return false;
                    }
                    if (e.key === 'Escape') {
                        if (window.opener) {
                            window.close();
                        } else {
                            history.back();
                        }
                    }
                });

                window.addEventListener('beforeprint', function() {
                    document.body.classList.add('printing');
                });

                window.addEventListener('afterprint', function() {
                    document.body.classList.remove('printing');
                });
            </script>
        </body>

        </html>
    <?php
        exit();
    }

    // FUNGSI OUTPUT ERROR HTML
    private function output_error_html($exception)
    {
        while (ob_get_level()) {
            ob_end_clean();
        }

    ?>
        <!DOCTYPE html>
        <html>

        <head>
            <title>Error Print Gedung</title>
            <style>
                body {
                    font-family: Arial, sans-serif;
                    padding: 20px;
                }

                .error-box {
                    background: #f8d7da;
                    border: 1px solid #f5c6cb;
                    padding: 20px;
                    border-radius: 5px;
                }

                .solution-box {
                    background: #d4edda;
                    border: 1px solid #c3e6cb;
                    padding: 20px;
                    border-radius: 5px;
                    margin-top: 20px;
                }

                .btn {
                    padding: 10px 15px;
                    margin: 5px;
                    text-decoration: none;
                    border-radius: 4px;
                    display: inline-block;
                }

                .btn-primary {
                    background: #007bff;
                    color: white;
                }

                .btn-success {
                    background: #28a745;
                    color: white;
                }
            </style>
        </head>

        <body>
            <div class="error-box">
                <h2>❌ Error Print Gedung</h2>
                <p><strong>Message:</strong> <?php echo htmlspecialchars($exception->getMessage()); ?></p>
                <p><strong>File:</strong> <?php echo htmlspecialchars($exception->getFile()); ?></p>
                <p><strong>Line:</strong> <?php echo $exception->getLine(); ?></p>
            </div>

            <div class="solution-box">
                <h3>🔧 Solusi:</h3>
                <ol>
                    <li>Periksa koneksi database</li>
                    <li>Pastikan table 'gedung' ada dan berisi data</li>
                    <li>Periksa permission file dan folder</li>
                    <li>Jalankan function debug untuk analisis detail</li>
                </ol>
            </div>

            <p>
                <a href="gedung/debug_print" class="btn btn-success">🔍 Debug Function</a>
                <a href="gedung" class="btn btn-primary">← Kembali ke Gedung</a>
            </p>
        </body>

        </html>
<?php
        exit();
    }

    // EXPORT EXCEL FUNCTION
    private function export_excel($db = null, $fields = null)
    {
        try {
            if (!$db) {
                $db = $this->GetModel();
            }

            while (ob_get_level()) {
                ob_end_clean();
            }

            // Apply search filter
            $request = $this->request;
            if (!empty($request->search)) {
                $text = trim($request->search);
                $search_conditions = [];
                $search_params = [];

                foreach ($fields as $field) {
                    if ($field != 'id_gedung') {
                        $search_conditions[] = "gedung.$field LIKE ?";
                        $search_params[] = "%$text%";
                    }
                }

                if (!empty($search_conditions)) {
                    $db->where("(" . implode(" OR ", $search_conditions) . ")", $search_params);
                }
            }

            $records = $db->get($this->tablename);
            $total_records = count($records);

            $total_nilai = 0;
            if (!empty($records)) {
                foreach ($records as $row) {
                    $harga_raw = isset($row['harga']) ? $row['harga'] : '';
                    $harga = !empty($harga_raw) ? floatval(str_replace([',', '.'], ['', ''], $harga_raw)) : 0;
                    $total_nilai += $harga;
                }
            }

            $filename = 'Data_Gedung_SMA16PKU_' . date('Ymd_His') . '.xls';

            if (!headers_sent()) {
                header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
                header('Content-Disposition: attachment; filename="' . $filename . '"');
                header('Cache-Control: max-age=0');
            }

            echo "\xEF\xBB\xBF"; // UTF-8 BOM
            echo '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel">';
            echo '<head><meta charset="UTF-8"><style>';
            echo 'table { border-collapse: collapse; width: 100%; }';
            echo 'th, td { border: 1px solid black; padding: 5px; text-align: left; vertical-align: top; }';
            echo 'th { background-color: #4CAF50; color: white; font-weight: bold; text-align: center; }';
            echo '.number { mso-number-format: "#,##0"; text-align: right; }';
            echo '.text { mso-number-format: "@"; }';
            echo '</style></head><body>';

            echo '<table>';
            echo '<tr><td colspan="17" style="text-align: center; font-weight: bold; font-size: 14px;">DATA INVENTARIS GEDUNG DAN BANGUNAN</td></tr>';
            echo '<tr><td colspan="17" style="text-align: center; font-weight: bold;">SMA NEGERI 16 PEKANBARU</td></tr>';
            echo '<tr><td colspan="17" style="text-align: center;">Diekspor pada: ' . date('d F Y H:i:s') . ' WIB</td></tr>';

            if (!empty($request->search)) {
                echo '<tr><td colspan="17" style="text-align: center; font-style: italic;">Filter: "' . htmlspecialchars($request->search) . '"</td></tr>';
            }

            echo '<tr><td colspan="17">&nbsp;</td></tr>';

            // Header
            echo '<tr>';
            echo '<th>No</th><th>Nama Barang</th><th>Kode Gedung</th><th>Register</th><th>Kondisi</th>';
            echo '<th>Bertingkat</th><th>Beton</th><th>Luas Lantai</th><th>Letak/Alamat</th><th>Tanggal</th>';
            echo '<th>Luas M2</th><th>Status Tanah</th><th>Tahun</th><th>Asal Usul</th>';
            echo '<th>Harga</th><th>Nama Gedung</th><th>Keterangan</th>';
            echo '</tr>';

            // Data
            if (!empty($records)) {
                $no = 1;
                $running_total = 0;

                foreach ($records as $row) {
                    $harga_raw = isset($row['harga']) ? $row['harga'] : '';
                    $harga = !empty($harga_raw) ? floatval(str_replace([',', '.'], ['', ''], $harga_raw)) : 0;
                    $running_total += $harga;

                    echo '<tr>';
                    echo '<td>' . $no++ . '</td>';
                    echo '<td class="text">' . htmlspecialchars($row['nama_barang'] ?? '-') . '</td>';
                    echo '<td class="text">' . htmlspecialchars($row['kode_gedung'] ?? '-') . '</td>';
                    echo '<td class="text">' . htmlspecialchars($row['register'] ?? '-') . '</td>';
                    echo '<td class="text">' . htmlspecialchars($row['kondisi_bangunan'] ?? '-') . '</td>';
                    echo '<td class="text">' . htmlspecialchars($row['bertingkat'] ?? '-') . '</td>';
                    echo '<td class="text">' . htmlspecialchars($row['beton'] ?? '-') . '</td>';
                    echo '<td class="number">' . htmlspecialchars($row['luas_lantai'] ?? '-') . '</td>';
                    echo '<td class="text">' . htmlspecialchars($row['letak_alamat'] ?? '-') . '</td>';
                    echo '<td class="text">' . htmlspecialchars($row['tanggal'] ?? '-') . '</td>';
                    echo '<td class="number">' . htmlspecialchars($row['luas_m2'] ?? '-') . '</td>';
                    echo '<td class="text">' . htmlspecialchars($row['status_tanah'] ?? '-') . '</td>';
                    echo '<td>' . htmlspecialchars($row['tahun'] ?? '-') . '</td>';
                    echo '<td class="text">' . htmlspecialchars($row['asal_usul'] ?? '-') . '</td>';
                    echo '<td class="number">' . ($harga > 0 ? number_format($harga, 0, ',', '.') : '-') . '</td>';
                    echo '<td class="text">' . htmlspecialchars($row['nama_gedung'] ?? '-') . '</td>';
                    echo '<td class="text">' . htmlspecialchars($row['keterangan'] ?? '-') . '</td>';
                    echo '</tr>';
                }

                echo '<tr style="background-color: #f0f0f0; font-weight: bold;">';
                echo '<td colspan="14">TOTAL NILAI ASET GEDUNG</td>';
                echo '<td class="number">' . number_format($running_total, 0, ',', '.') . '</td>';
                echo '<td colspan="2"></td>';
                echo '</tr>';
            }

            echo '</table></body></html>';
            exit();
        } catch (Exception $e) {
            echo "Error Excel Export: " . $e->getMessage();
            exit();
        }
    }

    // EXPORT CSV FUNCTION
    private function export_csv($db = null, $fields = null)
    {
        try {
            if (!$db) {
                $db = $this->GetModel();
            }

            while (ob_get_level()) {
                ob_end_clean();
            }

            // Apply search filter
            $request = $this->request;
            if (!empty($request->search)) {
                $text = trim($request->search);
                $search_conditions = [];
                $search_params = [];

                foreach ($fields as $field) {
                    if ($field != 'id_gedung') {
                        $search_conditions[] = "gedung.$field LIKE ?";
                        $search_params[] = "%$text%";
                    }
                }

                if (!empty($search_conditions)) {
                    $db->where("(" . implode(" OR ", $search_conditions) . ")", $search_params);
                }
            }

            $records = $db->get($this->tablename);
            $filename = 'Data_Gedung_SMA16PKU_' . date('Ymd_His') . '.csv';

            if (!headers_sent()) {
                header('Content-Type: text/csv; charset=UTF-8');
                header('Content-Disposition: attachment; filename="' . $filename . '"');
                header('Cache-Control: max-age=0');
            }

            $output = fopen('php://output', 'w');
            fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM

            // Header CSV
            fputcsv($output, [
                'No',
                'Nama Barang',
                'Kode Gedung',
                'Register',
                'Kondisi',
                'Bertingkat',
                'Beton',
                'Luas Lantai',
                'Letak Alamat',
                'Tanggal',
                'Luas M2',
                'Status Tanah',
                'Tahun',
                'Asal Usul',
                'Harga',
                'Nama Gedung',
                'Keterangan'
            ]);

            // Data CSV
            $no = 1;
            foreach ($records as $row) {
                fputcsv($output, [
                    $no++,
                    $row['nama_barang'] ?? '-',
                    $row['kode_gedung'] ?? '-',
                    $row['register'] ?? '-',
                    $row['kondisi_bangunan'] ?? '-',
                    $row['bertingkat'] ?? '-',
                    $row['beton'] ?? '-',
                    $row['luas_lantai'] ?? '-',
                    $row['letak_alamat'] ?? '-',
                    $row['tanggal'] ?? '-',
                    $row['luas_m2'] ?? '-',
                    $row['status_tanah'] ?? '-',
                    $row['tahun'] ?? '-',
                    $row['asal_usul'] ?? '-',
                    $row['harga'] ?? '-',
                    $row['nama_gedung'] ?? '-',
                    $row['keterangan'] ?? '-'
                ]);
            }

            fclose($output);
            exit();
        } catch (Exception $e) {
            echo "Error CSV Export: " . $e->getMessage();
            exit();
        }
    }

    // EXPORT WORD FUNCTION
    private function export_word($db = null, $fields = null)
    {
        try {
            if (!$db) {
                $db = $this->GetModel();
            }

            while (ob_get_level()) {
                ob_end_clean();
            }

            // Apply search filter
            $request = $this->request;
            if (!empty($request->search)) {
                $text = trim($request->search);
                $search_conditions = [];
                $search_params = [];

                foreach ($fields as $field) {
                    if ($field != 'id_gedung') {
                        $search_conditions[] = "gedung.$field LIKE ?";
                        $search_params[] = "%$text%";
                    }
                }

                if (!empty($search_conditions)) {
                    $db->where("(" . implode(" OR ", $search_conditions) . ")", $search_params);
                }
            }

            $records = $db->get($this->tablename);
            $filename = 'Data_Gedung_SMA16PKU_' . date('Ymd_His') . '.doc';

            if (!headers_sent()) {
                header('Content-Type: application/msword; charset=UTF-8');
                header('Content-Disposition: attachment; filename="' . $filename . '"');
                header('Cache-Control: max-age=0');
            }

            echo '<html><head><meta charset="UTF-8">';
            echo '<style>table{border-collapse:collapse;width:100%;}th,td{border:1px solid black;padding:5px;}th{background-color:#f0f0f0;font-weight:bold;}</style>';
            echo '</head><body>';
            echo '<h1 style="text-align:center;">DATA INVENTARIS GEDUNG DAN BANGUNAN</h1>';
            echo '<h2 style="text-align:center;">SMA NEGERI 16 PEKANBARU</h2>';
            echo '<p style="text-align:center;">Diekspor pada: ' . date('d F Y H:i:s') . '</p>';

            if (!empty($request->search)) {
                echo '<p style="text-align:center;font-style:italic;">Filter: "' . htmlspecialchars($request->search) . '"</p>';
            }

            echo '<table>';
            echo '<tr><th>No</th><th>Nama Barang</th><th>Kode</th><th>Register</th><th>Kondisi</th><th>Bertingkat</th>';
            echo '<th>Beton</th><th>Luas Lantai</th><th>Alamat</th><th>Tanggal</th><th>Luas M2</th>';
            echo '<th>Status Tanah</th><th>Tahun</th><th>Asal Usul</th><th>Harga</th><th>Nama Gedung</th><th>Keterangan</th></tr>';

            $no = 1;
            $total_nilai = 0;
            foreach ($records as $row) {
                $harga_raw = isset($row['harga']) ? $row['harga'] : '';
                $harga = !empty($harga_raw) ? floatval(str_replace([',', '.'], ['', ''], $harga_raw)) : 0;
                $total_nilai += $harga;

                echo '<tr>';
                echo '<td>' . $no++ . '</td>';
                echo '<td>' . htmlspecialchars($row['nama_barang'] ?? '-') . '</td>';
                echo '<td>' . htmlspecialchars($row['kode_gedung'] ?? '-') . '</td>';
                echo '<td>' . htmlspecialchars($row['register'] ?? '-') . '</td>';
                echo '<td>' . htmlspecialchars($row['kondisi_bangunan'] ?? '-') . '</td>';
                echo '<td>' . htmlspecialchars($row['bertingkat'] ?? '-') . '</td>';
                echo '<td>' . htmlspecialchars($row['beton'] ?? '-') . '</td>';
                echo '<td>' . htmlspecialchars($row['luas_lantai'] ?? '-') . '</td>';
                echo '<td>' . htmlspecialchars($row['letak_alamat'] ?? '-') . '</td>';
                echo '<td>' . htmlspecialchars($row['tanggal'] ?? '-') . '</td>';
                echo '<td>' . htmlspecialchars($row['luas_m2'] ?? '-') . '</td>';
                echo '<td>' . htmlspecialchars($row['status_tanah'] ?? '-') . '</td>';
                echo '<td>' . htmlspecialchars($row['tahun'] ?? '-') . '</td>';
                echo '<td>' . htmlspecialchars($row['asal_usul'] ?? '-') . '</td>';
                echo '<td>Rp ' . number_format($harga, 0, ',', '.') . '</td>';
                echo '<td>' . htmlspecialchars($row['nama_gedung'] ?? '-') . '</td>';
                echo '<td>' . htmlspecialchars($row['keterangan'] ?? '-') . '</td>';
                echo '</tr>';
            }

            echo '<tr style="background-color:#f0f0f0;font-weight:bold;">';
            echo '<td colspan="14">TOTAL NILAI ASET</td>';
            echo '<td>Rp ' . number_format($total_nilai, 0, ',', '.') . '</td>';
            echo '<td colspan="2"></td>';
            echo '</tr>';

            echo '</table></body></html>';
            exit();
        } catch (Exception $e) {
            echo "Error Word Export: " . $e->getMessage();
            exit();
        }
    }

    // EXPORT PDF FUNCTION
    private function export_pdf($db = null, $fields = null)
    {
        $this->set_flash_msg("Export PDF akan segera tersedia. Gunakan Print untuk sementara.", "info");
        $this->redirect("gedung?format=print");
    }

    // DEBUG FUNCTION
    function debug_print()
    {
        echo "<h2>🔍 DEBUG PRINT GEDUNG</h2><hr>";

        try {
            $db = $this->GetModel();

            echo "<h3>1. Test Database Connection</h3>";
            $test_count = $db->getValue($this->tablename, "COUNT(*)");
            echo "✅ Database connected successfully<br>";
            echo "📊 Total records in '{$this->tablename}': <strong>{$test_count}</strong><br><br>";

            if ($test_count > 0) {
                echo "<h3>2. Sample Data</h3>";
                $sample = $db->get($this->tablename, [0, 3]);
                echo "Sample records:<br>";
                echo "<table border='1' style='border-collapse: collapse;'>";
                echo "<tr><th>ID</th><th>Nama Barang</th><th>Kode Gedung</th></tr>";
                foreach ($sample as $row) {
                    echo "<tr>";
                    echo "<td>" . ($row['id_gedung'] ?? 'NULL') . "</td>";
                    echo "<td>" . htmlspecialchars($row['nama_barang'] ?? '-') . "</td>";
                    echo "<td>" . htmlspecialchars($row['kode_gedung'] ?? '-') . "</td>";
                    echo "</tr>";
                }
                echo "</table><br>";

                echo "<div style='background: #d4edda; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
                echo "<h4>✅ DATA TERSEDIA!</h4>";
                echo "<p>Print function seharusnya berfungsi normal.</p>";
                echo "<p><strong>Test print:</strong> <a href='gedung?format=print' target='_blank'>🖨️ Coba Print</a></p>";
                echo "</div>";
            } else {
                echo "<div style='background: #f8d7da; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
                echo "<h4>❌ TIDAK ADA DATA</h4>";
                echo "<p>Table '{$this->tablename}' kosong. Silakan tambah data terlebih dahulu.</p>";
                echo "</div>";
            }
        } catch (Exception $e) {
            echo "<div style='background: #f8d7da; padding: 15px; border-radius: 5px;'>";
            echo "<h4>❌ ERROR:</h4>";
            echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
            echo "</div>";
        }

        echo "<hr>";
        echo "<p><a href='gedung' style='background: #007bff; color: white; padding: 10px; text-decoration: none; border-radius: 4px;'>← Kembali ke Gedung</a></p>";
        exit();
    }

    // ORIGINAL CRUD FUNCTIONS
    // VIEW
    function view($rec_id = null, $value = null)
    {
        $request = $this->request;
        $db = $this->GetModel();
        $rec_id = $this->rec_id = urldecode($rec_id);
        $tablename = $this->tablename;
        $fields = array(
            'id_gedung',
            "nama_barang",
            "kode_gedung",
            "register",
            "kondisi_bangunan",
            "bertingkat",
            "beton",
            "luas_lantai",
            "letak_alamat",
            "tanggal",
            "luas_m2",
            "status_tanah",
            "tahun",
            "asal_usul",
            "harga",
            "keterangan",
            "nama_gedung"
        );
        if ($value) {
            $db->where($rec_id, urldecode($value)); //select record based on field name
        } else {
            $db->where("gedung.id_gedung", $rec_id);; //select record based on primary key
        }
        $record = $db->getOne($tablename, $fields);
        if ($record) {
            $page_title = $this->view->page_title = "View  gedung";
            $this->view->report_filename = date('Y-m-d') . '-' . $page_title;
            $this->view->report_title = $page_title;
            $this->view->report_layout = "report_layout.php";
            $this->view->report_paper_size = "A4";
            $this->view->report_orientation = "portrait";
        } else {
            if ($db->getLastError()) {
                $this->set_page_error();
            } else {
                $this->set_page_error("No record found");
            }
        }
        return $this->render_view("gedung/view.php", $record);
    }
    // function view($rec_id = null)
    // {
    //     $db = $this->GetModel();
    //     $db->where("gedung.id_gedung", $rec_id);
    //     $data = $db->getOne($this->tablename);

    //     if (!$data) {
    //         $this->set_page_error("Data tidak ditemukan");
    //         return;
    //     }

    //     $this->view->data = $data;
    //     $this->view->csrf_token = $_SESSION['csrf_token'] ?? '';
    //     $this->view->page_title = "View Gedung";

    //     $this->render_view("gedung/view.php", $this->view);
    // }

    function add($formdata = null)
    {
        if ($formdata) {
            $db = $this->GetModel();
            $post = $this->format_request_data($formdata);

            $this->rules_array = [
                "nama_barang" => "required",
                "kode_gedung" => "required",
                "register" => "required",
                "kondisi_bangunan" => "required",
                "bertingkat" => "required",
                "beton" => "required",
                "luas_lantai" => "required|numeric",
                "letak_alamat" => "required",
                "tanggal" => "required",
                "luas_m2" => "required|numeric",
                "status_tanah" => "required",
                "tahun" => "required|numeric",
                "asal_usul" => "required",
                "harga" => "required|numeric",
                "keterangan" => "required",
                "nama_gedung" => "required"
            ];

            $this->sanitize_array = array_fill_keys(array_keys($this->rules_array), 'sanitize_string');
            $modeldata = $this->modeldata = $this->validate_form($post);

            if ($this->validated()) {
                try {
                    $rec_id = $db->insert($this->tablename, $modeldata);
                    if ($rec_id) {
                        $this->set_flash_msg("Gedung berhasil ditambahkan", "success");
                        return $this->redirect("gedung");
                    } else {
                        echo "Gagal menambahkan gedung";
                    }
                } catch (Exception $e) {
                    echo "Error: " . $e->getMessage();
                }
            } else {
                echo "Validasi gagal";
                print_r($this->modeldata);
            }
        }

        $this->view->can_add = true;
        $this->view->page_title = "Add New Gedung";
        $this->view->show_header = true;
        $this->render_view("gedung/add.php");
    }

    function edit($rec_id = null, $formdata = null)
    {
        $db = $this->GetModel();

        if ($formdata) {
            $post = $this->format_request_data($formdata);

            $this->rules_array = [
                "nama_barang" => "required",
                "kode_gedung" => "required",
                "register" => "required",
                "kondisi_bangunan" => "required",
                "bertingkat" => "required",
                "beton" => "required",
                "luas_lantai" => "required|numeric",
                "letak_alamat" => "required",
                "tanggal" => "required",
                "luas_m2" => "required|numeric",
                "status_tanah" => "required",
                "tahun" => "required|numeric",
                "asal_usul" => "required",
                "harga" => "required|numeric",
                "keterangan" => "required",
                "nama_gedung" => "required"
            ];

            $this->sanitize_array = array_fill_keys(array_keys($this->rules_array), 'sanitize_string');
            $modeldata = $this->modeldata = $this->validate_form($post);

            if ($this->validated()) {
                $db->where("gedung.id_gedung", $rec_id);
                try {
                    $bool = $db->update($this->tablename, $modeldata);
                    if ($bool) {
                        $this->set_flash_msg("Gedung berhasil diupdate", "success");
                        return $this->redirect("gedung");
                    } else {
                        $this->set_page_error();
                    }
                } catch (Exception $e) {
                    $this->set_page_error();
                }
            }
        }

        $db->where("gedung.id_gedung", $rec_id);
        $data = $db->getOne($this->tablename);
        if (!$data) {
            $this->set_page_error("Data tidak ditemukan");
            return $this->redirect("gedung");
        }

        $this->view->data = $data;
        $this->view->csrf_token = $_SESSION['csrf_token'] ?? '';
        $this->view->page_title = "Edit Gedung";
        $this->view->show_header = true;
        $this->view->show_export_btn = true;
        $this->render_view("gedung/edit.php", $this->view);
    }

    function delete($rec_id = null)
    {
        $db = $this->GetModel();
        $ids = array_map('trim', explode(",", $rec_id));
        $db->where("gedung.id_gedung", $ids, "IN");

        try {
            $bool = $db->delete($this->tablename);
            $this->set_flash_msg($bool ? "Gedung berhasil dihapus" : "Gagal menghapus", $bool ? "success" : "danger");
        } catch (Exception $e) {
            $this->set_flash_msg("Gagal menghapus: " . $e->getMessage(), "danger");
        }

        return $this->redirect("gedung");
    }

    // LEGACY EXPORT FUNCTION (keep for compatibility)
    function export()
    {
        $db = $this->GetModel();
        $request = $this->request;
        $fields = [
            "nama_barang",
            "kode_gedung",
            "register",
            "kondisi_bangunan",
            "bertingkat",
            "beton",
            "luas_lantai",
            "letak_alamat",
            "tanggal",
            "luas_m2",
            "status_tanah",
            "tahun",
            "asal_usul",
            "harga",
            "keterangan",
            "nama_gedung"
        ];

        if (!empty($request->search)) {
            $text = trim($request->search);
            $conds = array_map(fn($c) => "gedung.$c LIKE ?", $fields);
            $db->where("(" . implode(" OR ", $conds) . ")", array_fill(0, count($fields), "%$text%"));
        }

        $records = $db->get($this->tablename, null, $fields);

        if (!$records) {
            die("Tidak ada data untuk diexport.");
        }

        $format = strtolower($request->format ?? 'csv');

        switch ($format) {
            case 'csv':
                header('Content-Type: text/csv; charset=utf-8');
                header('Content-Disposition: attachment; filename=data_gedung.csv');
                $output = fopen('php://output', 'w');
                fputcsv($output, $fields);
                foreach ($records as $row) {
                    fputcsv($output, $row);
                }
                fclose($output);
                break;

            case 'print':
            case 'pdf':
            case 'word':
            case 'excel':
                $this->view->records = $records;
                $this->view->page_title = "Export Gedung - " . strtoupper($format);
                $this->render_view("gedung/export_$format.php", $this->view);
                break;

            default:
                die("Format export tidak dikenali.");
        }

        exit;
    }
}
?>