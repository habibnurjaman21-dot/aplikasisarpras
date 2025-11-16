<?php

/**
 * Peminjaman Page Controller
 * @category  Controller
 */
class PeminjamanController extends SecureController
{
	function __construct()
	{
		parent::__construct();
		$this->tablename = "peminjaman";
	}
	/**
	 * List page records
	 * @param $fieldname (filter record by a field) 
	 * @param $fieldvalue (filter field value)
	 * @return BaseView
	 */
	function index($fieldname = null, $fieldvalue = null)
	{
		$request = $this->request;
		$db = $this->GetModel();
		$tablename = $this->tablename;
		$format = isset($request->format) ? $request->format : null;
		$fields = array(
			"id",
			"tgl_peminjaman",
			"tgl_pengembalian",
			"kode_barang",
			"nama_barang",
			"nama_peminjam",
			"foto",
			"Keterangan"
		);
		$pagination = $this->get_pagination(MAX_RECORD_COUNT); // get current pagination e.g array(page_number, page_limit)
		//search table record
		if (!empty($request->search)) {
			$text = trim($request->search);
			$search_condition = "(
				peminjaman.id LIKE ? OR 
				peminjaman.tgl_peminjaman LIKE ? OR 
				peminjaman.tgl_pengembalian LIKE ? OR 
				peminjaman.kode_barang LIKE ? OR 
				peminjaman.nama_barang LIKE ? OR 
				peminjaman.nama_peminjam LIKE ? OR 
				peminjaman.foto LIKE ? OR 
				peminjaman.Keterangan LIKE ?
			)";
			$search_params = array(
				"%$text%",
				"%$text%",
				"%$text%",
				"%$text%",
				"%$text%",
				"%$text%",
				"%$text%",
				"%$text%"
			);
			//setting search conditions
			$db->where($search_condition, $search_params);
			//template to use when ajax search
			$this->view->search_template = "peminjaman/search.php";
		}
		if (!empty($request->orderby)) {
			$orderby = $request->orderby;
			$ordertype = (!empty($request->ordertype) ? $request->ordertype : ORDER_TYPE);
			$db->orderBy($orderby, $ordertype);
		} else {
			$db->orderBy("peminjaman.id", ORDER_TYPE);
		}
		if ($fieldname) {
			$db->where($fieldname, $fieldvalue); //filter by a single field name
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
		$tc = $db->withTotalCount();
		$records = $db->get($tablename, $pagination, $fields);
		$records_count = count($records);
		$total_records = intval($tc->totalCount);
		$page_limit = $pagination[1];
		$total_pages = ceil($total_records / $page_limit);
		$data = new stdClass;
		$data->records = $records;
		$data->record_count = $records_count;
		$data->total_records = $total_records;
		$data->total_page = $total_pages;
		if ($db->getLastError()) {
			$this->set_page_error();
		}
		$page_title = $this->view->page_title = "Peminjaman";
		$this->view->report_filename = date('Y-m-d') . '-' . $page_title;
		$this->view->report_title = $page_title;
		$this->view->report_layout = "report_layout.php";
		$this->view->report_paper_size = "A4";
		$this->view->report_orientation = "portrait";
		$this->render_view("peminjaman/list.php", $data); //render the full page
	}
	/**
	 * View record detail 
	 * @param $rec_id (select record by table primary key) 
	 * @param $value value (select record by value of field name(rec_id))
	 * @return BaseView
	 */
	function view($rec_id = null, $value = null)
	{
		$request = $this->request;
		$db = $this->GetModel();
		$rec_id = $this->rec_id = urldecode($rec_id);
		$tablename = $this->tablename;
		$fields = array(
			"id",
			"tgl_peminjaman",
			"tgl_pengembalian",
			"kode_barang",
			"nama_barang",
			"nama_peminjam",
			"foto",
			"Keterangan"
		);
		if ($value) {
			$db->where($rec_id, urldecode($value)); //select record based on field name
		} else {
			$db->where("peminjaman.id", $rec_id);; //select record based on primary key
		}
		$record = $db->getOne($tablename, $fields);
		if ($record) {
			$page_title = $this->view->page_title = "View  Peminjaman";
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
		return $this->render_view("peminjaman/view.php", $record);
	}
	/**
	 * Insert new record to the database table
	 * @param $formdata array() from $_POST
	 * @return BaseView
	 */
	function add($formdata = null)
	{
		if ($formdata) {
			$db = $this->GetModel();
			$tablename = $this->tablename;
			$request = $this->request;
			//fillable fields
			$fields = $this->fields = array("tgl_peminjaman", "tgl_pengembalian", "kode_barang", "nama_barang", "nama_peminjam", "foto", "Keterangan");
			$postdata = $this->format_request_data($formdata);
			$this->rules_array = array(
				'tgl_peminjaman' => 'required',
				'tgl_pengembalian' => 'required',
				'kode_barang' => 'required',
				'nama_barang' => 'required',
				'nama_peminjam' => 'required',
				'foto' => 'required',
				'Keterangan' => 'required',
			);
			$this->sanitize_array = array(
				'tgl_peminjaman' => 'sanitize_string',
				'tgl_pengembalian' => 'sanitize_string',
				'kode_barang' => 'sanitize_string',
				'nama_barang' => 'sanitize_string',
				'nama_peminjam' => 'sanitize_string',
				'foto' => 'sanitize_string',
				'Keterangan' => 'sanitize_string',
			);
			$this->filter_vals = true; //set whether to remove empty fields
			$modeldata = $this->modeldata = $this->validate_form($postdata);
			if ($this->validated()) {
				$rec_id = $this->rec_id = $db->insert($tablename, $modeldata);
				if ($rec_id) {
					$this->set_flash_msg("Record added successfully", "success");
					return	$this->redirect("peminjaman");
				} else {
					$this->set_page_error();
				}
			}
		}
		$page_title = $this->view->page_title = "Add New Peminjaman";
		$this->render_view("peminjaman/add.php");
	}
	/**
	 * Update table record with formdata
	 * @param $rec_id (select record by table primary key)
	 * @param $formdata array() from $_POST
	 * @return array
	 */
	function edit($rec_id = null, $formdata = null)
	{
		$request = $this->request;
		$db = $this->GetModel();
		$this->rec_id = $rec_id;
		$tablename = $this->tablename;
		//editable fields
		$fields = $this->fields = array("id", "tgl_peminjaman", "tgl_pengembalian", "kode_barang", "nama_barang", "nama_peminjam", "foto", "Keterangan");
		if ($formdata) {
			$postdata = $this->format_request_data($formdata);
			$this->rules_array = array(
				'tgl_peminjaman' => 'required',
				'tgl_pengembalian' => 'required',
				'kode_barang' => 'required',
				'nama_barang' => 'required',
				'nama_peminjam' => 'required',
				'foto' => 'required',
				'Keterangan' => 'required',
			);
			$this->sanitize_array = array(
				'tgl_peminjaman' => 'sanitize_string',
				'tgl_pengembalian' => 'sanitize_string',
				'kode_barang' => 'sanitize_string',
				'nama_barang' => 'sanitize_string',
				'nama_peminjam' => 'sanitize_string',
				'foto' => 'sanitize_string',
				'Keterangan' => 'sanitize_string',
			);
			$modeldata = $this->modeldata = $this->validate_form($postdata);
			if ($this->validated()) {
				$db->where("peminjaman.id", $rec_id);;
				$bool = $db->update($tablename, $modeldata);
				$numRows = $db->getRowCount(); //number of affected rows. 0 = no record field updated
				if ($bool && $numRows) {
					$this->set_flash_msg("Record updated successfully", "success");
					return $this->redirect("peminjaman");
				} else {
					if ($db->getLastError()) {
						$this->set_page_error();
					} elseif (!$numRows) {
						//not an error, but no record was updated
						$page_error = "No record updated";
						$this->set_page_error($page_error);
						$this->set_flash_msg($page_error, "warning");
						return	$this->redirect("peminjaman");
					}
				}
			}
		}
		$db->where("peminjaman.id", $rec_id);;
		$data = $db->getOne($tablename, $fields);
		$page_title = $this->view->page_title = "Edit  Peminjaman";
		if (!$data) {
			$this->set_page_error();
		}
		return $this->render_view("peminjaman/edit.php", $data);
	}
	/**
	 * Update single field
	 * @param $rec_id (select record by table primary key)
	 * @param $formdata array() from $_POST
	 * @return array
	 */
	function editfield($rec_id = null, $formdata = null)
	{
		$db = $this->GetModel();
		$this->rec_id = $rec_id;
		$tablename = $this->tablename;
		//editable fields
		$fields = $this->fields = array("id", "tgl_peminjaman", "tgl_pengembalian", "kode_barang", "nama_barang", "nama_peminjam", "foto", "Keterangan");
		$page_error = null;
		if ($formdata) {
			$postdata = array();
			$fieldname = $formdata['name'];
			$fieldvalue = $formdata['value'];
			$postdata[$fieldname] = $fieldvalue;
			$postdata = $this->format_request_data($postdata);
			$this->rules_array = array(
				'tgl_peminjaman' => 'required',
				'tgl_pengembalian' => 'required',
				'kode_barang' => 'required',
				'nama_barang' => 'required',
				'nama_peminjam' => 'required',
				'foto' => 'required',
				'Keterangan' => 'required',
			);
			$this->sanitize_array = array(
				'tgl_peminjaman' => 'sanitize_string',
				'tgl_pengembalian' => 'sanitize_string',
				'kode_barang' => 'sanitize_string',
				'nama_barang' => 'sanitize_string',
				'nama_peminjam' => 'sanitize_string',
				'foto' => 'sanitize_string',
				'Keterangan' => 'sanitize_string',
			);
			$this->filter_rules = true; //filter validation rules by excluding fields not in the formdata
			$modeldata = $this->modeldata = $this->validate_form($postdata);
			if ($this->validated()) {
				$db->where("peminjaman.id", $rec_id);;
				$bool = $db->update($tablename, $modeldata);
				$numRows = $db->getRowCount();
				if ($bool && $numRows) {
					return render_json(
						array(
							'num_rows' => $numRows,
							'rec_id' => $rec_id,
						)
					);
				} else {
					if ($db->getLastError()) {
						$page_error = $db->getLastError();
					} elseif (!$numRows) {
						$page_error = "No record updated";
					}
					render_error($page_error);
				}
			} else {
				render_error($this->view->page_error);
			}
		}
		return null;
	}
	/**
	 * Delete record from the database
	 * Support multi delete by separating record id by comma.
	 * @return BaseView
	 */
	function delete($rec_id = null)
	{
		Csrf::cross_check();
		$request = $this->request;
		$db = $this->GetModel();
		$tablename = $this->tablename;
		$this->rec_id = $rec_id;
		//form multiple delete, split record id separated by comma into array
		$arr_rec_id = array_map('trim', explode(",", $rec_id));
		$db->where("peminjaman.id", $arr_rec_id, "in");
		$bool = $db->delete($tablename);
		if ($bool) {
			$this->set_flash_msg("Record deleted successfully", "success");
		} elseif ($db->getLastError()) {
			$page_error = $db->getLastError();
			$this->set_flash_msg($page_error, "danger");
		}
		return	$this->redirect("peminjaman");
	}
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
	private function output_print_html($records, $total_records, $total_harga, $search_param = '')
	{
?>
		<!DOCTYPE html>
		<html lang="id">

		<head>
			<meta charset="UTF-8">
			<meta name="viewport" content="width=device-width, initial-scale=1.0">
			<title>Print Data Pinjaman - SMA NEGERI 16 PEKANBARU</title>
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
				<h4>📄 Print Data Peminjaman - SMA Negeri 16 Pekanbaru</h4>
				<button onclick="window.print()" class="btn-primary">🖨️ Print Dokumen</button>
				<button onclick="window.close()" class="btn-secondary">❌ Tutup</button>
				<button onclick="exportToExcel()" class="btn-success">📊 Export Excel</button>
			</div>

			<div class="header">
				<h1>DATA PEMINJAMAN BARANG</h1>
				<h2>SMA NEGERI 16 PEKANBARU</h2>
				<h3>Jalan Pramuka Lembah Sari, Kec. Rumbai Pesisir, Kota Pekanbaru - Riau</h3>
				<div>KODE POS: 28261 </div>
				<div>Dicetak pada: <?php echo date('d F Y H:i:s'); ?> WIB</div>
			</div>

			<table>
				<thead>
					<tr>
						<th class="td-sno">#</th>
						<th class="td-tgl_peminjaman">Tgl Peminjaman</th>
						<th class="td-tgl_pengembalian">Tgl Pengembalian</th>
						<th class="td-kode_barang">Kode Barang</th>
						<th class="td-nama_barang">Nama Barang</th>
						<th class="td-nama_peminjam">Nama Peminjam</th>
						<th class="td-foto">Foto</th>
						<th class="td-Keterangan">Keterangan</th>
					</tr>
				</thead>

				<tbody>
					<?php
					$counter = 0;
					foreach ($records as $data) {
						$counter++;
					?>
						<tr>
							<td class="td-sno"><?php echo $counter; ?></td>
							<td class="td-tgl_peminjaman"><?php echo htmlspecialchars($data['tgl_peminjaman'] ?? '-'); ?></td>
							<td class="td-tgl_pengembalian"><?php echo htmlspecialchars($data['tgl_pengembalian'] ?? '-'); ?></td>
							<td class="td-kode_barang"><?php echo htmlspecialchars($data['kode_barang'] ?? '-'); ?></td>
							<td class="td-nama_barang"><?php echo htmlspecialchars($data['nama_barang'] ?? '-'); ?></td>
							<td class="td-nama_peminjam"><?php echo htmlspecialchars($data['nama_peminjam'] ?? '-'); ?></td>
							<td class="td-foto">
								<?php if (!empty($data['foto'])) : ?>
									<img src="/uploads/foto_barang/<?php echo $data['foto']; ?>" alt="Foto" style="max-height: 60px;">
								<?php else : ?>
									<em>-</em>
								<?php endif; ?>
							</td>
							<td class="td-Keterangan"><?php echo htmlspecialchars($data['Keterangan'] ?? '-'); ?></td>
						</tr>
					<?php } ?>
				</tbody>
			</table>
			<div style="margin-top: 30px; display: flex; justify-content: space-between; align-items: start; border-top: 2px solid #dee2e6; padding-top: 20px; page-break-inside: avoid;">
				<div style="flex: 1; font-size: 10px; color: #666;">
					<p><strong>Catatan:</strong></p>
					<ul style="margin-left: 20px; margin-top: 10px;">
						<li>Data peminjam SMA Negeri 16 Pekanbaru</li>
						<li>Dokumen ini dicetak secara otomatis dari Sistem Informasi Aset Sekolah</li>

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
					var baseUrl = window.location.origin + window.location.pathname.replace(/\/[^\/]*$/, '') + '/peminjam?format=excel';
					<?php if (!empty($search_param)) { ?>
						baseUrl += '&search=<?php echo urlencode($search_param); ?>';
					<?php } ?>
					window.location.href = baseUrl;
				}

				function printDocument() {
					window.print();
				}

				document.addEventListener('DOMContentLoaded', function() {
					console.log('Print Peminjam loaded successfully');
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
			<title>Error Print peminjaman</title>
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
				<h2>❌ Error Print peminjaman</h2>
				<p><strong>Message:</strong> <?php echo htmlspecialchars($exception->getMessage()); ?></p>
				<p><strong>File:</strong> <?php echo htmlspecialchars($exception->getFile()); ?></p>
				<p><strong>Line:</strong> <?php echo $exception->getLine(); ?></p>
			</div>

			<div class="solution-box">
				<h3>🔧 Solusi:</h3>
				<ol>
					<li>Periksa koneksi database</li>
					<li>Pastikan table 'peminjaman' ada dan berisi data</li>
					<li>Periksa permission file dan folder</li>
					<li>Jalankan function debug untuk analisis detail</li>
				</ol>
			</div>

			<p>
				<a href="peminjaman/debug_print" class="btn btn-success">🔍 Debug Function</a>
				<a href="peminjaman" class="btn btn-primary">← Kembali ke peminjaman</a>
			</p>
		</body>

		</html>
<?php
		exit();
	}
	private function export_excel($db = null)
	{
		try {
			if (!$db) {
				$db = $this->GetModel();
			}

			// Bersihkan buffer output
			while (ob_get_level()) {
				ob_end_clean();
			}

			// Ambil data dari tabel peminjaman
			$records = $db->get('peminjaman'); // ganti sesuai nama tabel kamu
			$filename = 'Data_Peminjaman_' . date('Ymd_His') . '.xls';

			// Set Header
			header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
			header('Content-Disposition: attachment; filename="' . $filename . '"');
			header('Cache-Control: max-age=0');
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
			echo '<tr><td colspan="10" style="text-align: center; font-weight: bold; font-size: 14px;">DATA PEMINJAMAN BARANG</td></tr>';
			echo '<tr><td colspan="10" style="text-align: center; font-weight: bold;">SMA NEGERI 16 PEKANBARU</td></tr>';
			echo '<tr><td colspan="10" style="text-align: center;">Diekspor pada: ' . date('d F Y H:i:s') . ' WIB</td></tr>';
			echo '<tr><td colspan="10">&nbsp;</td></tr>';

			// Header
			echo '<tr>';
			echo '<th>#</th>';
			echo '<th>Tgl Peminjaman</th>';
			echo '<th>Tgl Pengembalian</th>';
			echo '<th>Kode Barang</th>';
			echo '<th>Nama Barang</th>';
			echo '<th>Nama Peminjam</th>';
			echo '<th>Foto</th>';
			echo '<th>Keterangan</th>';
			echo '</tr>';

			// Data
			if (!empty($records)) {
				$counter = 1;
				foreach ($records as $data) {
					echo '<tr>';
					echo '<td>' . $counter++ . '</td>';
					echo '<td>' . htmlspecialchars($data['tgl_peminjaman'] ?? '-') . '</td>';
					echo '<td>' . htmlspecialchars($data['tgl_pengembalian'] ?? '-') . '</td>';
					echo '<td>' . htmlspecialchars($data['kode_barang'] ?? '-') . '</td>';
					echo '<td>' . htmlspecialchars($data['nama_barang'] ?? '-') . '</td>';
					echo '<td>' . htmlspecialchars($data['nama_peminjam'] ?? '-') . '</td>';

					if (!empty($data['foto'])) {
						$foto_url = '/uploads/foto_barang/' . $data['foto'];
						echo '<td><a href="' . $foto_url . '">' . $foto_url . '</a></td>';
					} else {
						echo '<td>-</td>';
					}

					echo '<td>' . htmlspecialchars($data['Keterangan'] ?? '-') . '</td>';
					echo '</tr>';
				}
			}

			echo '</table></body></html>';
			exit();
		} catch (Exception $e) {
			echo "Error Export Excel: " . $e->getMessage();
			exit();
		}
	}
	private function export_csv($db = null)
	{
		try {
			if (!$db) {
				$db = $this->GetModel();
			}

			while (ob_get_level()) {
				ob_end_clean();
			}

			$records = $db->get('peminjaman'); // Ganti 'peminjaman' jika nama tabel berbeda
			$filename = 'Data_Peminjaman_' . date('Ymd_His') . '.csv';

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
				'Tgl Peminjaman',
				'Tgl Pengembalian',
				'Kode Barang',
				'Nama Barang',
				'Nama Peminjam',
				'Foto',
				'Keterangan'
			]);

			// Data CSV
			$no = 1;
			foreach ($records as $row) {
				fputcsv($output, [
					$no++,
					$row['tgl_peminjaman'] ?? '-',
					$row['tgl_pengembalian'] ?? '-',
					$row['kode_barang'] ?? '-',
					$row['nama_barang'] ?? '-',
					$row['nama_peminjam'] ?? '-',
					$row['foto'] ?? '-',
					$row['Keterangan'] ?? '-'
				]);
			}

			fclose($output);
			exit();
		} catch (Exception $e) {
			echo "Error CSV Export: " . $e->getMessage();
			exit();
		}
	}

	private function export_word($db = null)
	{
		try {
			if (!$db) {
				$db = $this->GetModel();
			}

			while (ob_get_level()) {
				ob_end_clean();
			}

			$records = $db->get('peminjaman'); // Ganti jika nama tabel berbeda
			$filename = 'Data_Peminjaman_' . date('Ymd_His') . '.doc';

			if (!headers_sent()) {
				header('Content-Type: application/msword; charset=UTF-8');
				header('Content-Disposition: attachment; filename="' . $filename . '"');
				header('Cache-Control: max-age=0');
			}

			echo '<html><head><meta charset="UTF-8">';
			echo '<style>
			table { border-collapse: collapse; width: 100%; }
			th, td { border: 1px solid black; padding: 5px; }
			th { background-color: #f0f0f0; font-weight: bold; text-align: center; }
			td { vertical-align: top; }
		</style>';
			echo '</head><body>';

			echo '<h1 style="text-align:center;">DATA PEMINJAMAN BARANG</h1>';
			echo '<h2 style="text-align:center;">SMA NEGERI 16 PEKANBARU</h2>';
			echo '<p style="text-align:center;">Diekspor pada: ' . date('d F Y H:i:s') . ' WIB</p>';

			echo '<table>';
			echo '<tr>
			<th>No</th>
			<th>Tgl Peminjaman</th>
			<th>Tgl Pengembalian</th>
			<th>Kode Barang</th>
			<th>Nama Barang</th>
			<th>Nama Peminjam</th>
			<th>Foto</th>
			<th>Keterangan</th>
		</tr>';

			$no = 1;
			foreach ($records as $row) {
				echo '<tr>';
				echo '<td>' . $no++ . '</td>';
				echo '<td>' . htmlspecialchars($row['tgl_peminjaman'] ?? '-') . '</td>';
				echo '<td>' . htmlspecialchars($row['tgl_pengembalian'] ?? '-') . '</td>';
				echo '<td>' . htmlspecialchars($row['kode_barang'] ?? '-') . '</td>';
				echo '<td>' . htmlspecialchars($row['nama_barang'] ?? '-') . '</td>';
				echo '<td>' . htmlspecialchars($row['nama_peminjam'] ?? '-') . '</td>';

				// Jika ingin menyertakan gambar kecil dalam Word (opsional):
				if (!empty($row['foto']) && file_exists('uploads/foto_barang/' . $row['foto'])) {
					$imgPath = 'uploads/foto_barang/' . $row['foto'];
					echo '<td><img src="' . $imgPath . '" style="max-height:60px;"></td>';
				} else {
					echo '<td>-</td>';
				}

				echo '<td>' . htmlspecialchars($row['Keterangan'] ?? '-') . '</td>';
				echo '</tr>';
			}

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
		$this->redirect("peminjaman?format=print");
	}
}
