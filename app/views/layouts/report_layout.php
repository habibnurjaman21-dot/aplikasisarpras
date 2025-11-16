<!DOCTYPE html>
<html lang="id">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php echo $this->report_title; ?> - SMA NEGERI 16 PEKANBARU</title>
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

			th,
			td {
				border: 1px solid #000 !important;
				padding: 2px !important;
				font-size: 7px !important;
			}

			th {
				background-color: #e9ecef !important;
				text-align: center !important;
				font-weight: bold !important;
			}
		}

		body {
			font-family: Arial, sans-serif;
			font-size: 10px;
			margin: 15px;
			color: black;
		}

		.header {
			text-align: center;
			border-bottom: 3px solid #000;
			margin-bottom: 20px;
			padding-bottom: 10px;
		}

		.header h1 {
			font-size: 18px;
			margin: 5px 0;
			text-transform: uppercase;
		}

		.header h2,
		.header h3 {
			margin: 3px 0;
		}

		#report-title {
			text-align: center;
			font-size: 16px;
			margin-bottom: 20px;
			font-weight: bold;
			text-transform: uppercase;
		}

		table {
			width: 100%;
			border-collapse: collapse;
			margin-top: 20px;
		}

		th,
		td {
			border: 1px solid #000;
			padding: 4px 2px;
			font-size: 9px;
			word-wrap: break-word;
		}

		th {
			background-color: #e9ecef;
			text-align: center;
		}

		tbody tr:nth-child(even) {
			background-color: #f8f9fa;
		}

		.total-row {
			background-color: #d4edda;
			font-weight: bold;
			border-top: 3px solid #000;
		}

		.text-right {
			text-align: right;
		}

		.text-center {
			text-align: center;
		}
	</style>
</head>

<body>
	<div class="header">
		<img src="<?php print_link("assets/img/logo-removebg.png") ?>" width="60" height="60" style="position: absolute; left: 30px; top: 20px;">
		<h1>SMA NEGERI 16 PEKANBARU</h1>
		<h3>Jalan Pramuka Lembah Sari, Kec. Rumbai Pesisir, Kota Pekanbaru - Riau</h3>
		<h3>KODE POS: 28261 | Email: info@sma16.sch.id</h3>
	</div>

	<div id="report-title"><?php echo $this->report_title; ?></div>

	<div id="report-body">
		<?php $this->render_body(); ?>
	</div>

	<!-- Footer & Catatan -->
	<div style="margin-top: 30px; display: flex; justify-content: space-between; align-items: start; border-top: 2px solid #dee2e6; padding-top: 20px; page-break-inside: avoid;">
		<div style="flex: 1; font-size: 10px; color: #666;">
			<p><strong>Catatan:</strong></p>
			<ul style="margin-left: 20px; margin-top: 10px;">
				<li>Data SMA Negeri 16 Pekanbaru</li>
				<li>Dokumen ini dicetak secara otomatis dari Sistem Informasi Aset Sekolah</li>
				<li>Data yang ditampilkan: <?php echo $this->report_title; ?></li>

				<li>Untuk informasi lebih lanjut hubungi bagian sarana prasarana</li>
			</ul>
		</div>

		<div style="text-align: center; min-width: 250px; font-size: 11px;">
			<p>Pekanbaru, <?php echo date('d F Y'); ?></p>
			<p><strong>Mengetahui,</strong></p>
			<div style="border-bottom: 1px solid #000; height: 60px; margin: 15px 0;"></div>
			<p><strong>Kepala Sekolah</strong></p>
			<p><u>Dr. Hj. Nurhafni M.Pd</u></p>
			<p>NIP.  196904172000122001</p>
		</div>
	</div>




	<?php if ($this->force_print) { ?>
		<script>
			window.print();
		</script>
	<?php } ?>
</body>

</html>