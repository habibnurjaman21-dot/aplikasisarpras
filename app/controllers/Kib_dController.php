<?php

/**
 * File: Kib_dController.php - COMPLETE VERSION WITH FIXED EXCEL EXPORT
 * Controller untuk KIB D dengan semua fitur export yang sudah diperbaiki
 */

class Kib_dController extends SecureController
{
    function __construct()
    {
        parent::__construct();
        $this->tablename = "kib_d";
    }

    // MAIN INDEX FUNCTION
    function index($fieldname = null, $fieldvalue = null)
    {
        $db = $this->GetModel();
        $request = $this->request;

        // CEK FORMAT EXPORT/PRINT
        $format = isset($request->format) ? $request->format : null;

        $pagination = $this->get_pagination(MAX_RECORD_COUNT);

        // Semua kolom
        $fields = [
            "id_kib_d",
            "nama_barang",
            "kode_barang",
            "jumlah_barang",
            "harga_satuan",
            "register",
            "konstruksi",
            "spesifikasi",
            "letak_alamat",
            "dokumen",
            "tahun",
            "asal_usul",
            "kondisi",
            "harga",
            "keterangan"
        ];

        // Pencarian
        if (!empty($request->search)) {
            $text = trim($request->search);
            $search_conditions = [];
            $search_params = [];

            foreach ($fields as $field) {
                if ($field != 'id_kib_d') {
                    $search_conditions[] = "kib_d.$field LIKE ?";
                    $search_params[] = "%$text%";
                }
            }

            if (!empty($search_conditions)) {
                $db->where("(" . implode(" OR ", $search_conditions) . ")", $search_params);
            }
            $this->view->search_template = "kib_d/search.php";
        }

        // Order
        if (!empty($request->orderby)) {
            $order_type = isset($request->ordertype) ? $request->ordertype : ORDER_TYPE;
            $db->orderBy($request->orderby, $order_type);
        } else {
            $db->orderBy("kib_d.id_kib_d", ORDER_TYPE);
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

        $data = (object) [
            'records' => $records,
            'record_count' => count($records),
            'total_records' => intval($tc->totalCount),
            'total_page' => ceil($tc->totalCount / $pagination[1])
        ];

        $this->view->can_add = true;
        $this->view->can_edit = true;
        $this->view->can_view = true;
        $this->view->can_delete = true;
        $this->view->csrf_token = Csrf::$token;
        $this->view->current_page = $_SERVER['REQUEST_URI'];

        $this->view->page_title = "KIB D";
        $this->render_view("kib_d/list.php", $data);
    }

    // FUNGSI PRINT YANG SUDAH DIPERBAIKI TOTAL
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

            // OUTPUT HTML LANGSUNG (untuk memastikan tidak ada masalah dengan render_view)
            $this->output_print_html($records, $total_records, $total_harga, $search_param);
        } catch (Exception $e) {
            $this->output_error_html($e);
        }
    }

    // FUNGSI OUTPUT HTML PRINT
    private function output_print_html($records, $total_records, $total_harga, $search_param = '')
    {
?>
        <!DOCTYPE html>
        <html lang="id">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Print KIB D - SMA NEGERI 16 PEKANBARU</title>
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

                .col-jumlah {
                    width: 5%;
                    text-align: center;
                }

                .col-harga-satuan {
                    width: 8%;
                    text-align: right;
                }

                .col-register {
                    width: 6%;
                    text-align: center;
                }

                .col-konstruksi {
                    width: 8%;
                }

                .col-spesifikasi {
                    width: 10%;
                }

                .col-alamat {
                    width: 10%;
                }

                .col-dokumen {
                    width: 6%;
                }

                .col-tahun {
                    width: 5%;
                    text-align: center;
                }

                .col-asal {
                    width: 7%;
                }

                .col-kondisi {
                    width: 5%;
                    text-align: center;
                }

                .col-harga-total {
                    width: 8%;
                    text-align: right;
                }

                .col-ket {
                    width: 5%;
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
                <h4>📄 Print KIB D - SMA Negeri 16 Pekanbaru</h4>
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
                <h1>KARTU INVENTARIS BARANG (KIB D)</h1>
                <h2>SMA NEGERI 16 PEKANBARU</h2>
                <h3>Jalan Pramuka Lembah Sari, Kec. Rumbai Pesisir, Kota Pekanbaru - Riau</h3>
                <div>KODE POS: 28261 </div>
                <div>Dicetak pada: <?php echo date('d F Y H:i:s'); ?> WIB</div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th class="col-no">No</th>
                        <th class="col-nama">Nama Barang</th>
                        <th class="col-kode">Kode</th>
                        <th class="col-jumlah">Jml</th>
                        <th class="col-harga-satuan">Harga Satuan (Rp)</th>
                        <th class="col-register">Register</th>
                        <th class="col-konstruksi">Konstruksi</th>
                        <th class="col-spesifikasi">Spesifikasi</th>
                        <th class="col-alamat">Letak/Alamat</th>
                        <th class="col-dokumen">Dokumen</th>
                        <th class="col-tahun">Tahun</th>
                        <th class="col-asal">Asal Usul</th>
                        <th class="col-kondisi">Kondisi</th>
                        <th class="col-harga-total">Harga Total (Rp)</th>
                        <th class="col-ket">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($records) && is_array($records)) { ?>
                        <?php
                        $counter = 0;
                        $running_total = 0;

                        foreach ($records as $data) {
                            $counter++;
                            $harga_satuan_raw = $data['harga_satuan'] ?? '';
                            $harga_satuan = !empty($harga_satuan_raw) ? floatval(str_replace([',', '.'], ['', ''], $harga_satuan_raw)) : 0;
                            $jumlah = !empty($data['jumlah_barang']) ? intval($data['jumlah_barang']) : 0;
                            $harga_total_raw = $data['harga'] ?? '';
                            $harga_total_item = !empty($harga_total_raw) ? floatval(str_replace([',', '.'], ['', ''], $harga_total_raw)) : ($harga_satuan * $jumlah);
                            $running_total += $harga_total_item;
                        ?>
                            <tr>
                                <td class="col-no"><?php echo $counter; ?></td>
                                <td class="col-nama"><?php echo htmlspecialchars($data['nama_barang'] ?? '-'); ?></td>
                                <td class="col-kode"><?php echo htmlspecialchars($data['kode_barang'] ?? '-'); ?></td>
                                <td class="col-jumlah"><?php echo htmlspecialchars($data['jumlah_barang'] ?? '-'); ?></td>
                                <td class="col-harga-satuan number">
                                    <?php echo $harga_satuan > 0 ? number_format($harga_satuan, 0, ',', '.') : '-'; ?>
                                </td>
                                <td class="col-register"><?php echo htmlspecialchars($data['register'] ?? '-'); ?></td>
                                <td class="col-konstruksi"><?php echo htmlspecialchars($data['konstruksi'] ?? '-'); ?></td>
                                <td class="col-spesifikasi"><?php echo htmlspecialchars($data['spesifikasi'] ?? '-'); ?></td>
                                <td class="col-alamat"><?php echo htmlspecialchars($data['letak_alamat'] ?? '-'); ?></td>
                                <td class="col-dokumen"><?php echo htmlspecialchars($data['dokumen'] ?? '-'); ?></td>
                                <td class="col-tahun"><?php echo htmlspecialchars($data['tahun'] ?? '-'); ?></td>
                                <td class="col-asal"><?php echo htmlspecialchars($data['asal_usul'] ?? '-'); ?></td>
                                <td class="col-kondisi"><?php echo htmlspecialchars($data['kondisi'] ?? '-'); ?></td>
                                <td class="col-harga-total number">
                                    <?php echo $harga_total_item > 0 ? number_format($harga_total_item, 0, ',', '.') : '-'; ?>
                                </td>
                                <td class="col-ket"><?php echo htmlspecialchars($data['keterangan'] ?? '-'); ?></td>
                            </tr>
                        <?php } ?>

                        <tr class="total-row">
                            <td colspan="13" class="text-center"><strong>TOTAL NILAI ASET KIB D</strong></td>
                            <td class="text-right number">
                                <strong><?php echo number_format($running_total, 0, ',', '.'); ?></strong>
                            </td>
                            <td></td>
                        </tr>

                    <?php } else { ?>
                        <tr>
                            <td colspan="15" class="empty-state">
                                <div>
                                    <h3>📋 Tidak ada data KIB D untuk dicetak</h3>
                                    <p>
                                        <?php if (!empty($search_param)) { ?>
                                            Tidak ditemukan data dengan pencarian
                                            "<strong><?php echo htmlspecialchars($search_param); ?></strong>"
                                        <?php } else { ?>
                                            Silakan tambah data terlebih dahulu atau periksa koneksi database
                                        <?php } ?>
                                    </p>
                                    <p><a href="kib_d">← Kembali ke Daftar KIB D</a></p>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

            <script>
                function exportToExcel() {
                    var baseUrl = window.location.origin + window.location.pathname.replace(/\/[^\/]*$/, '') + '/kib_d?format=excel';
                    <?php if (!empty($search_param)) { ?>
                        baseUrl += '&search=<?php echo urlencode($search_param); ?>';
                    <?php } ?>
                    window.location.href = baseUrl;
                }

                function printDocument() {
                    window.print();
                }

                document.addEventListener('DOMContentLoaded', function() {
                    console.log('Print KIB D loaded successfully');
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
            <title>Error Print KIB D</title>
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
                <h2>❌ Error Print KIB D</h2>
                <p><strong>Message:</strong> <?php echo htmlspecialchars($exception->getMessage()); ?></p>
                <p><strong>File:</strong> <?php echo htmlspecialchars($exception->getFile()); ?></p>
                <p><strong>Line:</strong> <?php echo $exception->getLine(); ?></p>
            </div>

            <div class="solution-box">
                <h3>🔧 Solusi:</h3>
                <ol>
                    <li>Periksa koneksi database</li>
                    <li>Pastikan table 'kib_d' ada dan berisi data</li>
                    <li>Periksa permission file dan folder</li>
                    <li>Jalankan function debug untuk analisis detail</li>
                </ol>
            </div>

            <p>
                <a href="kib_d/debug_print" class="btn btn-success">🔍 Debug Function</a>
                <a href="kib_d" class="btn btn-primary">← Kembali ke KIB D</a>
            </p>
        </body>

        </html>
<?php
        exit();
    }

    // DEBUG FUNCTIONS
    function debug_print()
    {
        echo "<h2>🔍 DEBUG PRINT KIB D</h2><hr>";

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
                echo "<tr><th>ID</th><th>Nama Barang</th><th>Kode</th></tr>";
                foreach ($sample as $row) {
                    echo "<tr>";
                    echo "<td>" . ($row['id_kib_d'] ?? 'NULL') . "</td>";
                    echo "<td>" . htmlspecialchars($row['nama_barang'] ?? '-') . "</td>";
                    echo "<td>" . htmlspecialchars($row['kode_barang'] ?? '-') . "</td>";
                    echo "</tr>";
                }
                echo "</table><br>";

                echo "<div style='background: #d4edda; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
                echo "<h4>✅ DATA TERSEDIA!</h4>";
                echo "<p>Print function seharusnya berfungsi normal.</p>";
                echo "<p><strong>Test print:</strong> <a href='kib_d?format=print' target='_blank'>🖨️ Coba Print</a></p>";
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
        echo "<p><a href='kib_d' style='background: #007bff; color: white; padding: 10px; text-decoration: none; border-radius: 4px;'>← Kembali ke KIB D</a></p>";
        exit();
    }

    // EXPORT EXCEL FUNCTION - FIXED VERSION
    private function export_excel($db = null, $fields = null)
    {
        try {
            if (!$db) {
                $db = $this->GetModel();
            }

            // Clear all output buffers
            while (ob_get_level()) {
                ob_end_clean();
            }

            // Apply same search filter as in index function
            $request = $this->request;
            if (!empty($request->search)) {
                $text = trim($request->search);
                $search_conditions = [];
                $search_params = [];

                $all_fields = [
                    "id_kib_d",
                    "nama_barang",
                    "kode_barang",
                    "jumlah_barang",
                    "harga_satuan",
                    "register",
                    "konstruksi",
                    "spesifikasi",
                    "letak_alamat",
                    "dokumen",
                    "tahun",
                    "asal_usul",
                    "kondisi",
                    "harga",
                    "keterangan"
                ];

                foreach ($all_fields as $field) {
                    if ($field != 'id_kib_d') {
                        $search_conditions[] = "kib_d.$field LIKE ?";
                        $search_params[] = "%$text%";
                    }
                }

                if (!empty($search_conditions)) {
                    $db->where("(" . implode(" OR ", $search_conditions) . ")", $search_params);
                }
            }

            // Get records
            $records = $db->get($this->tablename);
            $total_records = count($records);

            // Calculate total value
            $total_nilai = 0;
            if (!empty($records)) {
                foreach ($records as $row) {
                    $harga_raw = isset($row['harga']) ? $row['harga'] : '';
                    $harga = !empty($harga_raw) ? floatval(str_replace([',', '.'], ['', ''], $harga_raw)) : 0;
                    $total_nilai += $harga;
                }
            }

            // Set filename
            $filename = 'KIB_D_SMA16PKU_' . date('Ymd_His') . '.xls';
            $search_info = !empty($request->search) ? '_Search_' . preg_replace('/[^a-zA-Z0-9]/', '', $request->search) : '';
            $filename = str_replace('.xls', $search_info . '.xls', $filename);

            // Set headers for Excel download
            if (!headers_sent()) {
                header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
                header('Content-Disposition: attachment; filename="' . $filename . '"');
                header('Cache-Control: max-age=0');
                header('Cache-Control: max-age=1');
                header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
                header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
                header('Cache-Control: cache, must-revalidate');
                header('Pragma: public');
            }

            // Start Excel output
            echo "\xEF\xBB\xBF"; // UTF-8 BOM
            echo '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">';
            echo '<head>';
            echo '<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">';
            echo '<meta name="ProgId" content="Excel.Sheet">';
            echo '<meta name="Generator" content="Microsoft Excel 11">';
            echo '<style>';
            echo 'table { border-collapse: collapse; width: 100%; }';
            echo 'th, td { border: 1px solid black; padding: 5px; text-align: left; vertical-align: top; }';
            echo 'th { background-color: #4CAF50; color: white; font-weight: bold; text-align: center; }';
            echo '.number { mso-number-format: "#,##0"; text-align: right; }';
            echo '.text { mso-number-format: "@"; }';
            echo '.header { font-weight: bold; text-align: center; font-size: 14px; }';
            echo '.total-row { background-color: #f0f0f0; font-weight: bold; }';
            echo '</style>';
            echo '</head>';
            echo '<body>';

            // Header section
            echo '<table>';
            echo '<tr><td colspan="15" class="header">KARTU INVENTARIS BARANG (KIB D)</td></tr>';
            echo '<tr><td colspan="15" class="header">SMA NEGERI 16 PEKANBARU</td></tr>';
            echo '<tr><td colspan="15" style="text-align: center;">Jalan Pramuka Lembah Sari, Kec. Rumbai Pesisir, Kota Pekanbaru - Riau</td></tr>';
            echo '<tr><td colspan="15" style="text-align: center;">Diekspor pada: ' . date('d F Y H:i:s') . ' WIB</td></tr>';

            if (!empty($request->search)) {
                echo '<tr><td colspan="15" style="text-align: center; font-style: italic;">Filter Pencarian: "' . htmlspecialchars($request->search) . '"</td></tr>';
            }

            echo '<tr><td colspan="15" style="text-align: center;">Total Data: ' . number_format($total_records) . ' | Total Nilai: Rp ' . number_format($total_nilai, 0, ',', '.') . '</td></tr>';
            echo '<tr><td colspan="15">&nbsp;</td></tr>'; // Empty row

            // Table headers
            echo '<tr>';
            echo '<th style="width: 5%;">No</th>';
            echo '<th style="width: 15%;">Nama Barang</th>';
            echo '<th style="width: 10%;">Kode Barang</th>';
            echo '<th style="width: 8%;">Jumlah</th>';
            echo '<th style="width: 10%;">Harga Satuan (Rp)</th>';
            echo '<th style="width: 8%;">Register</th>';
            echo '<th style="width: 10%;">Konstruksi</th>';
            echo '<th style="width: 12%;">Spesifikasi</th>';
            echo '<th style="width: 10%;">Letak/Alamat</th>';
            echo '<th style="width: 8%;">Dokumen</th>';
            echo '<th style="width: 6%;">Tahun</th>';
            echo '<th style="width: 8%;">Asal Usul</th>';
            echo '<th style="width: 6%;">Kondisi</th>';
            echo '<th style="width: 10%;">Harga Total (Rp)</th>';
            echo '<th style="width: 8%;">Keterangan</th>';
            echo '</tr>';

            // Data rows
            if (!empty($records) && is_array($records)) {
                $no = 1;
                $running_total = 0;

                foreach ($records as $row) {
                    // Process prices
                    $harga_satuan_raw = isset($row['harga_satuan']) ? $row['harga_satuan'] : '';
                    $harga_satuan = !empty($harga_satuan_raw) ? floatval(str_replace([',', '.'], ['', ''], $harga_satuan_raw)) : 0;

                    $harga_total_raw = isset($row['harga']) ? $row['harga'] : '';
                    $harga_total = !empty($harga_total_raw) ? floatval(str_replace([',', '.'], ['', ''], $harga_total_raw)) : 0;

                    $running_total += $harga_total;

                    echo '<tr>';
                    echo '<td style="text-align: center;">' . $no++ . '</td>';
                    echo '<td class="text">' . htmlspecialchars(isset($row['nama_barang']) ? $row['nama_barang'] : '-') . '</td>';
                    echo '<td class="text">' . htmlspecialchars(isset($row['kode_barang']) ? $row['kode_barang'] : '-') . '</td>';
                    echo '<td style="text-align: center;">' . htmlspecialchars(isset($row['jumlah_barang']) ? $row['jumlah_barang'] : '-') . '</td>';
                    echo '<td class="number">' . ($harga_satuan > 0 ? number_format($harga_satuan, 0, ',', '.') : '-') . '</td>';
                    echo '<td class="text">' . htmlspecialchars(isset($row['register']) ? $row['register'] : '-') . '</td>';
                    echo '<td class="text">' . htmlspecialchars(isset($row['konstruksi']) ? $row['konstruksi'] : '-') . '</td>';
                    echo '<td class="text">' . htmlspecialchars(isset($row['spesifikasi']) ? $row['spesifikasi'] : '-') . '</td>';
                    echo '<td class="text">' . htmlspecialchars(isset($row['letak_alamat']) ? $row['letak_alamat'] : '-') . '</td>';
                    echo '<td class="text">' . htmlspecialchars(isset($row['dokumen']) ? $row['dokumen'] : '-') . '</td>';
                    echo '<td style="text-align: center;">' . htmlspecialchars(isset($row['tahun']) ? $row['tahun'] : '-') . '</td>';
                    echo '<td class="text">' . htmlspecialchars(isset($row['asal_usul']) ? $row['asal_usul'] : '-') . '</td>';
                    echo '<td style="text-align: center;">' . htmlspecialchars(isset($row['kondisi']) ? $row['kondisi'] : '-') . '</td>';
                    echo '<td class="number">' . ($harga_total > 0 ? number_format($harga_total, 0, ',', '.') : '-') . '</td>';
                    echo '<td class="text">' . htmlspecialchars(isset($row['keterangan']) ? $row['keterangan'] : '-') . '</td>';
                    echo '</tr>';
                }

                // Total row
                echo '<tr class="total-row">';
                echo '<td colspan="13" style="text-align: center; font-weight: bold;">TOTAL NILAI ASET KIB D</td>';
                echo '<td class="number" style="font-weight: bold;">' . number_format($running_total, 0, ',', '.') . '</td>';
                echo '<td></td>';
                echo '</tr>';
            } else {
                // No data row
                echo '<tr>';
                echo '<td colspan="15" style="text-align: center; font-style: italic; padding: 20px;">';
                if (!empty($request->search)) {
                    echo 'Tidak ditemukan data dengan pencarian "' . htmlspecialchars($request->search) . '"';
                } else {
                    echo 'Tidak ada data KIB D untuk diekspor';
                }
                echo '</td>';
                echo '</tr>';
            }

            // Footer
            echo '<tr><td colspan="15">&nbsp;</td></tr>'; // Empty row
            echo '<tr><td colspan="15" style="font-size: 10px; color: #666;">Diekspor dari Sistem Informasi Aset SMA Negeri 16 Pekanbaru pada ' . date('d F Y H:i:s') . '</td></tr>';
            echo '<tr><td colspan="15" style="font-size: 10px; color: #666;">KIB D: Kartu Inventaris Barang untuk Jalan, Irigasi dan Jaringan</td></tr>';

            echo '</table>';
            echo '</body>';
            echo '</html>';

            exit();
        } catch (Exception $e) {
            // Error handling
            while (ob_get_level()) {
                ob_end_clean();
            }

            header('Content-Type: text/html; charset=UTF-8');
            echo '<!DOCTYPE html>';
            echo '<html><head><title>Error Export Excel</title></head><body>';
            echo '<div style="font-family: Arial; padding: 20px;">';
            echo '<h2 style="color: red;">❌ Error Export Excel KIB D</h2>';
            echo '<div style="background: #f8d7da; padding: 15px; border-radius: 5px; margin: 20px 0;">';
            echo '<h4>Detail Error:</h4>';
            echo '<p><strong>Message:</strong> ' . htmlspecialchars($e->getMessage()) . '</p>';
            echo '<p><strong>File:</strong> ' . htmlspecialchars($e->getFile()) . '</p>';
            echo '<p><strong>Line:</strong> ' . $e->getLine() . '</p>';
            echo '</div>';
            echo '<div style="background: #fff3cd; padding: 15px; border-radius: 5px; margin: 20px 0;">';
            echo '<h4>🔧 Solusi:</h4>';
            echo '<ol>';
            echo '<li>Periksa koneksi database</li>';
            echo '<li>Pastikan ada data di table kib_d</li>';
            echo '<li>Periksa permission file dan folder</li>';
            echo '<li>Coba export format lain (CSV/Word)</li>';
            echo '</ol>';
            echo '</div>';
            echo '<p>';
            echo '<a href="kib_d?format=csv" style="background: #28a745; color: white; padding: 10px; text-decoration: none; border-radius: 4px; margin-right: 10px;">📄 Coba Export CSV</a>';
            echo '<a href="kib_d" style="background: #007bff; color: white; padding: 10px; text-decoration: none; border-radius: 4px;">← Kembali</a>';
            echo '</p>';
            echo '</div></body></html>';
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

                $all_fields = [
                    "id_kib_d",
                    "nama_barang",
                    "kode_barang",
                    "jumlah_barang",
                    "harga_satuan",
                    "register",
                    "konstruksi",
                    "spesifikasi",
                    "letak_alamat",
                    "dokumen",
                    "tahun",
                    "asal_usul",
                    "kondisi",
                    "harga",
                    "keterangan"
                ];

                foreach ($all_fields as $field) {
                    if ($field != 'id_kib_d') {
                        $search_conditions[] = "kib_d.$field LIKE ?";
                        $search_params[] = "%$text%";
                    }
                }

                if (!empty($search_conditions)) {
                    $db->where("(" . implode(" OR ", $search_conditions) . ")", $search_params);
                }
            }

            $records = $db->get($this->tablename);
            $filename = 'KIB_D_SMA16PKU_' . date('Ymd_His') . '.csv';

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
                'Kode Barang',
                'Jumlah Barang',
                'Harga Satuan',
                'Register',
                'Konstruksi',
                'Spesifikasi',
                'Letak Alamat',
                'Dokumen',
                'Tahun',
                'Asal Usul',
                'Kondisi',
                'Harga Total',
                'Keterangan'
            ]);

            // Data CSV
            $no = 1;
            $total_nilai = 0;
            foreach ($records as $row) {
                $harga_raw = isset($row['harga']) ? $row['harga'] : '';
                $harga = !empty($harga_raw) ? floatval(str_replace([',', '.'], ['', ''], $harga_raw)) : 0;
                $total_nilai += $harga;

                fputcsv($output, [
                    $no++,
                    isset($row['nama_barang']) ? $row['nama_barang'] : '-',
                    isset($row['kode_barang']) ? $row['kode_barang'] : '-',
                    isset($row['jumlah_barang']) ? $row['jumlah_barang'] : '-',
                    isset($row['harga_satuan']) ? $row['harga_satuan'] : '-',
                    isset($row['register']) ? $row['register'] : '-',
                    isset($row['konstruksi']) ? $row['konstruksi'] : '-',
                    isset($row['spesifikasi']) ? $row['spesifikasi'] : '-',
                    isset($row['letak_alamat']) ? $row['letak_alamat'] : '-',
                    isset($row['dokumen']) ? $row['dokumen'] : '-',
                    isset($row['tahun']) ? $row['tahun'] : '-',
                    isset($row['asal_usul']) ? $row['asal_usul'] : '-',
                    isset($row['kondisi']) ? $row['kondisi'] : '-',
                    number_format($harga, 0, ',', '.'),
                    isset($row['keterangan']) ? $row['keterangan'] : '-'
                ]);
            }

            // Total row
            fputcsv($output, [
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                'TOTAL:',
                number_format($total_nilai, 0, ',', '.'),
                ''
            ]);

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

                $all_fields = [
                    "id_kib_d",
                    "nama_barang",
                    "kode_barang",
                    "jumlah_barang",
                    "harga_satuan",
                    "register",
                    "konstruksi",
                    "spesifikasi",
                    "letak_alamat",
                    "dokumen",
                    "tahun",
                    "asal_usul",
                    "kondisi",
                    "harga",
                    "keterangan"
                ];

                foreach ($all_fields as $field) {
                    if ($field != 'id_kib_d') {
                        $search_conditions[] = "kib_d.$field LIKE ?";
                        $search_params[] = "%$text%";
                    }
                }

                if (!empty($search_conditions)) {
                    $db->where("(" . implode(" OR ", $search_conditions) . ")", $search_params);
                }
            }

            $records = $db->get($this->tablename);
            $filename = 'KIB_D_SMA16PKU_' . date('Ymd_His') . '.doc';

            if (!headers_sent()) {
                header('Content-Type: application/msword; charset=UTF-8');
                header('Content-Disposition: attachment; filename="' . $filename . '"');
                header('Cache-Control: max-age=0');
            }

            echo '<html xmlns:w="urn:schemas-microsoft-com:office:word">';
            echo '<head><meta charset="UTF-8">';
            echo '<style>';
            echo 'table{border-collapse:collapse;width:100%;}';
            echo 'th,td{border:1px solid black;padding:5px;text-align:left;}';
            echo 'th{background-color:#f0f0f0;font-weight:bold;}';
            echo '</style>';
            echo '</head><body>';
            echo '<h1 style="text-align:center;">KARTU INVENTARIS BARANG (KIB D)</h1>';
            echo '<h2 style="text-align:center;">SMA NEGERI 16 PEKANBARU</h2>';
            echo '<p style="text-align:center;">Jalan Pramuka Lembah Sari, Kec. Rumbai Pesisir, Kota Pekanbaru - Riau</p>';
            echo '<p style="text-align:center;">Diekspor pada: ' . date('d F Y H:i:s') . '</p>';

            if (!empty($request->search)) {
                echo '<p style="text-align:center;font-style:italic;">Filter Pencarian: "' . htmlspecialchars($request->search) . '"</p>';
            }

            echo '<table>';
            echo '<tr><th>No</th><th>Nama Barang</th><th>Kode</th><th>Jumlah</th><th>Harga Satuan</th><th>Register</th>';
            echo '<th>Konstruksi</th><th>Spesifikasi</th><th>Letak/Alamat</th><th>Dokumen</th><th>Tahun</th>';
            echo '<th>Asal Usul</th><th>Kondisi</th><th>Harga Total</th><th>Keterangan</th></tr>';

            $no = 1;
            $total_nilai = 0;
            foreach ($records as $row) {
                $harga_raw = isset($row['harga']) ? $row['harga'] : '';
                $harga = !empty($harga_raw) ? floatval(str_replace([',', '.'], ['', ''], $harga_raw)) : 0;
                $total_nilai += $harga;

                echo '<tr>';
                echo '<td>' . $no++ . '</td>';
                echo '<td>' . htmlspecialchars(isset($row['nama_barang']) ? $row['nama_barang'] : '-') . '</td>';
                echo '<td>' . htmlspecialchars(isset($row['kode_barang']) ? $row['kode_barang'] : '-') . '</td>';
                echo '<td>' . htmlspecialchars(isset($row['jumlah_barang']) ? $row['jumlah_barang'] : '-') . '</td>';
                echo '<td>' . htmlspecialchars(isset($row['harga_satuan']) ? $row['harga_satuan'] : '-') . '</td>';
                echo '<td>' . htmlspecialchars(isset($row['register']) ? $row['register'] : '-') . '</td>';
                echo '<td>' . htmlspecialchars(isset($row['konstruksi']) ? $row['konstruksi'] : '-') . '</td>';
                echo '<td>' . htmlspecialchars(isset($row['spesifikasi']) ? $row['spesifikasi'] : '-') . '</td>';
                echo '<td>' . htmlspecialchars(isset($row['letak_alamat']) ? $row['letak_alamat'] : '-') . '</td>';
                echo '<td>' . htmlspecialchars(isset($row['dokumen']) ? $row['dokumen'] : '-') . '</td>';
                echo '<td>' . htmlspecialchars(isset($row['tahun']) ? $row['tahun'] : '-') . '</td>';
                echo '<td>' . htmlspecialchars(isset($row['asal_usul']) ? $row['asal_usul'] : '-') . '</td>';
                echo '<td>' . htmlspecialchars(isset($row['kondisi']) ? $row['kondisi'] : '-') . '</td>';
                echo '<td>Rp ' . number_format($harga, 0, ',', '.') . '</td>';
                echo '<td>' . htmlspecialchars(isset($row['keterangan']) ? $row['keterangan'] : '-') . '</td>';
                echo '</tr>';
            }

            echo '<tr style="background-color:#f0f0f0;font-weight:bold;">';
            echo '<td colspan="13">TOTAL NILAI ASET</td>';
            echo '<td>Rp ' . number_format($total_nilai, 0, ',', '.') . '</td>';
            echo '<td></td>';
            echo '</tr>';

            echo '</table>';
            echo '<p style="margin-top:20px;font-size:10px;">Diekspor dari Sistem Informasi Aset SMA Negeri 16 Pekanbaru</p>';
            echo '</body></html>';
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
        $this->redirect("kib_d?format=print");
    }

    // CRUD FUNCTIONS (ADD, EDIT, VIEW, DELETE)
    function add($formdata = null)
    {
        if ($formdata) {
            $db = $this->GetModel();
            $post = $this->format_request_data($formdata);

            $this->rules_array = [
                'nama_barang' => 'required',
                'kode_barang' => 'required',
                'jumlah_barang' => 'required|numeric',
                'harga_satuan' => 'required',
                'register' => 'required',
                'konstruksi' => 'required',
                'spesifikasi' => 'required',
                'letak_alamat' => 'required',
                'dokumen' => 'required',
                'tahun' => 'required|numeric',
                'asal_usul' => 'required',
                'kondisi' => 'required',
                'harga' => 'required',
                'keterangan' => 'required'
            ];
            $this->sanitize_array = array_fill_keys(array_keys($this->rules_array), 'sanitize_string');

            $modeldata = $this->modeldata = $this->validate_form($post);
            if ($this->validated()) {
                $rec_id = $db->insert($this->tablename, $modeldata);
                if ($rec_id) {
                    $this->set_flash_msg("Data berhasil ditambahkan", "success");
                    return $this->redirect("kib_d");
                }
                $this->set_page_error();
            }
        }

        $this->view->page_title = "Tambah KIB D";
        $this->render_view("kib_d/add.php");
    }

    function edit($rec_id = null, $formdata = null)
    {
        $db = $this->GetModel();

        if (empty($rec_id) || $rec_id == '/' || !is_numeric($rec_id)) {
            if (!empty($_GET['id'])) {
                $rec_id = $_GET['id'];
            } elseif (!empty($formdata['id_kib_d'])) {
                $rec_id = $formdata['id_kib_d'];
            } else {
                $this->set_page_error("ID record tidak valid.", "warning");
                return $this->redirect("kib_d");
            }
        }

        if ($formdata) {
            $post = $this->format_request_data($formdata);

            $this->rules_array = [
                'nama_barang' => 'required',
                'kode_barang' => 'required',
                'jumlah_barang' => 'required|numeric',
                'harga_satuan' => 'required',
                'register' => 'required',
                'konstruksi' => 'required',
                'spesifikasi' => 'required',
                'letak_alamat' => 'required',
                'dokumen' => 'required',
                'tahun' => 'required|numeric',
                'asal_usul' => 'required',
                'kondisi' => 'required',
                'harga' => 'required',
                'keterangan' => 'required'
            ];
            $this->sanitize_array = array_fill_keys(array_keys($this->rules_array), 'sanitize_string');

            $modeldata = $this->modeldata = $this->validate_form($post);
            if ($this->validated()) {
                $db->where("kib_d.id_kib_d", $rec_id);
                $bool = $db->update($this->tablename, $modeldata);
                if ($bool) {
                    $this->set_flash_msg("Data berhasil diperbarui", "success");
                    return $this->redirect("kib_d");
                }
                $this->set_page_error("Gagal memperbarui data. " . $db->getLastError());
            }
        }

        $db->where("kib_d.id_kib_d", $rec_id);
        $data = $db->getOne($this->tablename);

        if (!$data) {
            $this->set_page_error("Data dengan ID $rec_id tidak ditemukan", "danger");
            return $this->redirect("kib_d");
        }

        $this->view->page_title = "Edit KIB D";
        $this->render_view("kib_d/edit.php", $data);
    }

    function view($rec_id = null)
    {
        $db = $this->GetModel();

        if (empty($rec_id) || $rec_id == '/' || !is_numeric($rec_id)) {
            if (!empty($_GET['id'])) {
                $rec_id = $_GET['id'];
            } else {
                $this->set_page_error("ID record tidak valid.", "warning");
                return $this->redirect("kib_d");
            }
        }

        $db->where("kib_d.id_kib_d", $rec_id);
        $data = $db->getOne($this->tablename);

        if (!$data) {
            $this->set_page_error("Data dengan ID $rec_id tidak ditemukan", "danger");
            return $this->redirect("kib_d");
        }

        $this->view->show_edit_btn = true;
        $this->view->show_delete_btn = true;
        $this->view->show_export_btn = true;

        $this->view->page_title = "Detail KIB D";
        $this->render_view("kib_d/view.php", $data);
    }

    function delete($rec_id = null)
    {
        Csrf::cross_check();
        $db = $this->GetModel();
        $ids = array_map('trim', explode(",", $rec_id));
        $db->where("kib_d.id_kib_d", $ids, "IN");
        $bool = $db->delete($this->tablename);

        $success_msg = $bool ? "Data berhasil dihapus" : "Error saat menghapus";
        $msg_type = $bool ? "success" : "danger";
        $this->set_flash_msg($success_msg, $msg_type);
        return $this->redirect("kib_d");
    }

    function editfield($rec_id = null)
    {
        $db = $this->GetModel();
        $fieldName = $this->request->name;
        $fieldValue = $this->request->value;

        $allowed = [
            'nama_barang',
            'kode_barang',
            'jumlah_barang',
            'harga_satuan',
            'register',
            'konstruksi',
            'spesifikasi',
            'letak_alamat',
            'dokumen',
            'tahun',
            'asal_usul',
            'kondisi',
            'harga',
            'keterangan'
        ];

        if (!in_array($fieldName, $allowed)) {
            render_json(['success' => false, 'msg' => 'Nama field tidak valid']);
            return;
        }

        $db->where("id_kib_d", $rec_id);
        $bool = $db->update($this->tablename, [$fieldName => $fieldValue]);
        if ($bool) {
            render_json(['success' => true, 'rec_id' => $rec_id]);
        } else {
            render_json(['success' => false, 'msg' => $db->getLastError()]);
        }
    }
}
?>