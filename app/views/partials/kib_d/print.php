<?php
/**
 * File: kib_d/print.php (DISESUAIKAN DENGAN STRUKTUR YANG ADA)
 * Template khusus untuk print KIB D yang telah diperbaiki
 */

// Ambil data dari controller
$records = $this->view_data->records ?? [];
$record_count = $this->view_data->record_count ?? 0;
$total_records = $this->view_data->total_records ?? 0;
$current_search = $this->view_data->current_search ?? '';
$print_date = $this->view_data->print_date ?? date('d F Y');
$print_time = $this->view_data->print_time ?? date('H:i:s');

// Hitung total harga
$total_harga = 0;
if (!empty($records)) {
    foreach ($records as $row) {
        $harga = !empty($row['harga']) ? floatval(str_replace([',', '.'], ['', ''], $row['harga'])) : 0;
        $total_harga += $harga;
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print KIB D - SMA NEGERI 16 PEKANBARU</title>
    <style>
        /* Reset CSS */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Print Styles - DIPERBAIKI */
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
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .no-print {
                display: none !important;
            }

            .page-break {
                page-break-before: always !important;
            }

            table {
                page-break-inside: auto !important;
                border-collapse: collapse !important;
            }

            tr {
                page-break-inside: avoid !important;
                page-break-after: auto !important;
            }

            thead {
                display: table-header-group !important;
            }

            th,
            td {
                border: 1px solid #000 !important;
                padding: 2px !important;
                font-size: 7px !important;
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

            .footer {
                margin-top: 15px !important;
                border-top: 1px solid #000 !important;
                padding-top: 10px !important;
            }
        }

        /* Screen & General Styles */
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            margin: 0;
            padding: 15px;
            background: white;
            color: black;
        }

        /* Header */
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
            color: #000;
        }

        .header h2 {
            font-size: 16px;
            font-weight: bold;
            margin: 5px 0;
            color: #000;
        }

        .header h3 {
            font-size: 14px;
            font-weight: normal;
            margin: 3px 0;
            color: #000;
        }

        .header .info {
            font-size: 10px;
            margin: 2px 0;
            color: #666;
        }

        /* Print Controls */
        .print-controls {
            margin: 20px 0;
            text-align: center;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            border: 1px solid #dee2e6;
        }

        .print-controls h4 {
            margin-bottom: 10px;
            color: #333;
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

        .btn-info {
            background-color: #17a2b8;
            color: white;
        }

        .print-controls button:hover {
            opacity: 0.8;
            transform: translateY(-1px);
        }

        /* Summary Box */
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

        /* Table Container */
        .table-container {
            overflow-x: auto;
            border: 2px solid #000;
            border-radius: 5px;
            margin: 20px 0;
        }

        /* Table Styles */
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin: 0;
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
            font-size: 8px;
            color: #000;
            text-transform: uppercase;
        }

        /* Column Widths - DIOPTIMALKAN */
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

        /* Striped rows */
        tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        tbody tr:hover {
            background-color: #e3f2fd;
        }

        /* Total row */
        .total-row {
            background-color: #d4edda !important;
            font-weight: bold !important;
            border-top: 3px solid #000 !important;
        }

        .total-row td {
            font-weight: bold !important;
            font-size: 9px !important;
            border: 1px solid #000 !important;
        }

        /* Text Alignment Classes */
        .text-center {
            text-align: center !important;
        }

        .text-right {
            text-align: right !important;
        }

        .text-left {
            text-align: left !important;
        }

        /* Number formatting */
        .number {
            font-family: 'Courier New', monospace;
        }

        /* Footer */
        .footer {
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
            align-items: start;
            border-top: 2px solid #dee2e6;
            padding-top: 20px;
            page-break-inside: avoid;
        }

        .footer-info {
            flex: 1;
            font-size: 10px;
            color: #666;
        }

        .footer-info ul {
            margin-left: 20px;
            margin-top: 10px;
        }

        .footer-info li {
            margin-bottom: 5px;
        }

        .signature-section {
            text-align: center;
            min-width: 250px;
            font-size: 11px;
        }

        .signature-line {
            border-bottom: 1px solid #000;
            height: 60px;
            margin: 15px 0;
        }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #666;
            font-style: italic;
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 20px;
            color: #ccc;
        }

        /* Search info */
        .search-info {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
            font-size: 11px;
        }

        /* Responsive adjustments */
        @media screen and (max-width: 768px) {
            body {
                padding: 10px;
            }

            .header h1 {
                font-size: 16px;
            }

            .header h2 {
                font-size: 14px;
            }

            table {
                font-size: 7px;
            }

            th,
            td {
                padding: 2px 1px;
            }

            .summary-box {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <!-- PRINT CONTROLS -->
    <div class="print-controls no-print">
        <h4>📄 Preview Dokumen KIB D</h4>
        <p style="margin-bottom: 15px;">
            Total Data: <strong><?php echo number_format($record_count); ?></strong> record |
            Total Nilai: <strong>Rp <?php echo number_format($total_harga, 0, ',', '.'); ?></strong>
            <?php if (!empty($current_search)) { ?>
                <br><small>Hasil pencarian: "<em><?php echo htmlspecialchars($current_search); ?></em>"</small>
            <?php } ?>
        </p>
        <button onclick="window.print()" class="btn-primary">
            🖨️ Print Dokumen
        </button>
        <button onclick="window.close()" class="btn-secondary">
            ❌ Tutup
        </button>
        <button onclick="exportToExcel()" class="btn-success">
            📊 Export Excel
        </button>
        <button onclick="exportToCSV()" class="btn-info">
            📋 Export CSV
        </button>
    </div>

    <!-- SEARCH INFO (jika ada pencarian) -->
    <?php if (!empty($current_search)) { ?>
        <div class="search-info no-print">
            <strong>🔍 Filter Pencarian:</strong> "<?php echo htmlspecialchars($current_search); ?>"
            - Menampilkan <?php echo number_format($record_count); ?> dari <?php echo number_format($total_records); ?>
            total data
        </div>
    <?php } ?>

    <!-- HEADER DOKUMEN -->
    <div class="header">
        <h1>KARTU INVENTARIS BARANG (KIB D)</h1>
        <h2>SMA NEGERI 16 PEKANBARU</h2>
        <h3>Jalan Pramuka Lembah Sari, Kec. Rumbai Pesisir, Kota Pekanbaru - Riau</h3>
        <div class="info">KODE POS: 28261</div>
        <div class="info">Dicetak pada: <?php echo $print_date; ?>, <?php echo $print_time; ?> WIB</div>
    </div>

    <!-- SUMMARY INFO -->
    <div class="summary-box no-print">
        <div class="summary-item">
            <span class="value"><?php echo number_format($record_count); ?></span>
            <span class="label">Data Ditampilkan</span>
        </div>
        <div class="summary-item">
            <span class="value"><?php echo number_format($total_records); ?></span>
            <span class="label">Total Semua Data</span>
        </div>
        <div class="summary-item">
            <span class="value">Rp <?php echo number_format($total_harga, 0, ',', '.'); ?></span>
            <span class="label">Total Nilai Aset</span>
        </div>
        <div class="summary-item">
            <span class="value">KIB D</span>
            <span class="label">Jalan, Irigasi & Jaringan</span>
        </div>
    </div>

    <!-- TABEL DATA -->
    <div class="table-container">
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

                        // Hitung harga dengan penanganan yang lebih baik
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
                                <?php echo $harga_satuan > 0 ? number_format($harga_satuan, 0, ',', '.') : '-'; ?></td>
                            <td class="col-register"><?php echo htmlspecialchars($data['register'] ?? '-'); ?></td>
                            <td class="col-konstruksi"><?php echo htmlspecialchars($data['konstruksi'] ?? '-'); ?></td>
                            <td class="col-spesifikasi"><?php echo htmlspecialchars($data['spesifikasi'] ?? '-'); ?></td>
                            <td class="col-alamat"><?php echo htmlspecialchars($data['letak_alamat'] ?? '-'); ?></td>
                            <td class="col-dokumen"><?php echo htmlspecialchars($data['dokumen'] ?? '-'); ?></td>
                            <td class="col-tahun"><?php echo htmlspecialchars($data['tahun'] ?? '-'); ?></td>
                            <td class="col-asal"><?php echo htmlspecialchars($data['asal_usul'] ?? '-'); ?></td>
                            <td class="col-kondisi"><?php echo htmlspecialchars($data['kondisi'] ?? '-'); ?></td>
                            <td class="col-harga-total number">
                                <?php echo $harga_total_item > 0 ? number_format($harga_total_item, 0, ',', '.') : '-'; ?></td>
                            <td class="col-ket"><?php echo htmlspecialchars($data['keterangan'] ?? '-'); ?></td>
                        </tr>
                    <?php } ?>

                    <!-- BARIS TOTAL -->
                    <tr class="total-row">
                        <td colspan="13" class="text-center"><strong>TOTAL NILAI ASET KIB D</strong></td>
                        <td class="text-right number">
                            <strong><?php echo number_format($running_total, 0, ',', '.'); ?></strong></td>
                        <td></td>
                    </tr>

                <?php } else { ?>
                    <tr>
                        <td colspan="15" class="empty-state">
                            <div>
                                <i>📋</i>
                                <h3>Tidak ada data KIB D untuk dicetak</h3>
                                <p>
                                    <?php if (!empty($current_search)) { ?>
                                        Tidak ditemukan data dengan pencarian
                                        "<strong><?php echo htmlspecialchars($current_search); ?></strong>"
                                    <?php } else { ?>
                                        Silakan tambah data terlebih dahulu
                                    <?php } ?>
                                </p>
                            </div>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <!-- FOOTER & TANDA TANGAN -->
    <div class="footer">
        <div class="footer-info">
            <p><strong>Catatan:</strong></p>
            <ul>
                <li>KIB D adalah Kartu Inventaris Barang untuk Jalan, Irigasi, dan Jaringan</li>
                <li>Dokumen ini dicetak secara otomatis dari Sistem Informasi Aset Sekolah</li>
                <li>Data yang ditampilkan: <?php echo number_format($record_count); ?> dari
                    <?php echo number_format($total_records); ?> item</li>
                <li>Total nilai aset: Rp <?php echo number_format($total_harga, 0, ',', '.'); ?></li>
                <?php if (!empty($current_search)) { ?>
                    <li>Filter pencarian: "<?php echo htmlspecialchars($current_search); ?>"</li>
                <?php } ?>
                <li>Untuk informasi lebih lanjut hubungi bagian sarana prasarana</li>
            </ul>
        </div>

        <div class="signature-section">
            <p>Pekanbaru, <?php echo $print_date; ?></p>
            <p><strong>Mengetahui,</strong></p>
            <div class="signature-line"></div>
            <p><strong>Kepala Sekolah</strong></p>
            <p><u>Dr. Hj. Nurhafni M.Pd</u></p>
            <p>NIP. 196904172000122001</p>
        </div>
    </div>

    <!-- JAVASCRIPT - DIPERBAIKI -->
    <script>
        // Function untuk export ke Excel
        function exportToExcel() {
            var baseUrl = '<?php echo SITE_ADDR ?? ''; ?>kib_d?format=excel';
            <?php if (!empty($current_search)) { ?>
                baseUrl += '&search=<?php echo urlencode($current_search); ?>';
            <?php } ?>
            window.location.href = baseUrl;
        }

        // Function untuk export ke CSV
        function exportToCSV() {
            var baseUrl = '<?php echo SITE_ADDR ?? ''; ?>kib_d?format=csv';
            <?php if (!empty($current_search)) { ?>
                baseUrl += '&search=<?php echo urlencode($current_search); ?>';
            <?php } ?>
            window.location.href = baseUrl;
        }

        // Function untuk print yang diperbaiki
        function printDocument() {
            // Hide no-print elements
            var noPrintElements = document.querySelectorAll('.no-print');
            noPrintElements.forEach(function (element) {
                element.style.display = 'none';
            });

            // Print
            window.print();

            // Show no-print elements again
            setTimeout(function () {
                noPrintElements.forEach(function (element) {
                    element.style.display = 'block';
                });
            }, 1000);
        }

        // Auto-focus untuk print dan setup
        document.addEventListener('DOMContentLoaded', function () {
            console.log('Print KIB D loaded successfully');
            console.log('Records count: <?php echo $record_count; ?>');
            console.log('Total records: <?php echo $total_records; ?>');
            console.log('Total value: Rp <?php echo number_format($total_harga, 0, ',', '.'); ?>');

            // Pastikan print styles aktif
            var printStyle = document.createElement('style');
            printStyle.innerHTML = `
                @media print {
                    body { -webkit-print-color-adjust: exact !important; }
                    .no-print { display: none !important; }
                    table { border-collapse: collapse !important; }
                    th, td { border: 1px solid #000 !important; page-break-inside: avoid !important; }
                }
            `;
            document.head.appendChild(printStyle);
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function (e) {
            // Ctrl+P untuk print
            if (e.ctrlKey && e.key === 'p') {
                e.preventDefault();
                printDocument();
                return false;
            }

            // Escape untuk tutup
            if (e.key === 'Escape') {
                if (window.opener) {
                    window.close();
                } else {
                    history.back();
                }
            }

            // Ctrl+S untuk save/download excel
            if (e.ctrlKey && e.key === 's') {
                e.preventDefault();
                exportToExcel();
                return false;
            }

            // Ctrl+Shift+S untuk CSV
            if (e.ctrlKey && e.shiftKey && e.key === 'S') {
                e.preventDefault();
                exportToCSV();
                return false;
            }
        });

        // Window functions
        window.printDocument = printDocument;
        window.exportToExcel = exportToExcel;
        window.exportToCSV = exportToCSV;

        window.closeWindow = function () {
            if (window.opener) {
                window.close();
            } else {
                history.back();
            }
        };

        // Print button handler
        document.addEventListener('click', function (e) {
            if (e.target && e.target.onclick && e.target.onclick.toString().includes('window.print')) {
                e.preventDefault();
                printDocument();
            }
        });

        // Perbaikan untuk browser compatibility
        window.addEventListener('beforeprint', function () {
            console.log('Preparing to print...');
            document.body.classList.add('printing');
        });

        window.addEventListener('afterprint', function () {
            console.log('Print dialog closed');
            document.body.classList.remove('printing');
        });
    </script>
</body>

</html>