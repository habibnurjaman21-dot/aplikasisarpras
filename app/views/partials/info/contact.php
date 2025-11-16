<div class="container">
	<div class="jumbotron text-center">
		<h3>Get in touch! We're here for you...</h3>
	</div>
	<div style="margin:40px 0">
		<div class="row">
			<div class="col-sm-5">
				<div class="panel-body panel">
					<?php $this::display_page_errors(); ?>
					<h4>Share Info With Us Via Email</h4>
					<hr />
					<form method="post" action="<?php print_link("info/contact"); ?>">
						<div class="form-group">
							<input type="text" class="form-control" required id="name" name="name" placeholder="Enter Your name *">
						</div>

						<div class="form-group">
							<input type="email" class="form-control" required id="email" name="email" placeholder="Enter Your email *">
						</div>

						<div class="form-group">
							<textarea class="form-control" id="msg" name="msg" rows="4" required placeholder="Enter your Message *"></textarea>
						</div>
						<button type="submit" class="btn btn-primary">Submit</button>
					</form>

				</div>
			</div>

			<div class="col-sm-7">
				<div class="panel panel-body">
					<h4>Other Ways To Reach Us:</h4>
					<hr />

					<p>
						<b class="chead"><span class="material-icons"> Location</b><br />
						<p class="adr clearfix">
							<span class="adr-group">
								<span class="street-address">Jalan Pramuka Lembah Sari, Kec. Rumbai Pesisir, Kota Pekanbaru - Riau</span><br>
								<span class="postal-code">KODE POS: 28261</span><br>
								<span class="country-name">Pekanbaru - Riau</span>
							</span>
						</p>
					</p>
					<hr />
					<p>
						<b class="chead"><span class="material-icons"></span> Email</b><br />
						<a href="#" class="editContent">sman16pekanbaru@gmail.com</a>
					</p>
				</div>
			</div>
		</div>
	</div>
	<?php
	if (DEVELOPMENT_MODE) {
	?>
	<?php
	}
	?>

</div>