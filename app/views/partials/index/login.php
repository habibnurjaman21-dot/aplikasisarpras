<!-- Bungkus seluruh halaman dengan wrapper flex-column -->
<div class="d-flex flex-column min-vh-100 bg-light">
  
  <!-- BAGIAN LOGIN (centered) -->
  <div class="flex-grow-1 d-flex justify-content-center align-items-center">
    <div class="card shadow-lg rounded-3 overflow-hidden" style="width: 900px; max-width: 100%;">
      <div class="row no-gutters">
        <!-- Bagian kiri -->
        <div class="col-md-6 d-none d-md-flex align-items-center justify-content-center flex-column" style="background-color: #009688; color: white;">
          <div class="text-center px-4">
            <!-- Logo kecil -->
            <img src="assets/img/logo-removebg.png" alt="Logo" style="width: 200px; height: 200px; object-fit: contain;" class="mb-2">
            <h3 class="mb-2">Welcome</h3>
            <p>SMA NEGERI 16 PEKANBARU</p>
          </div>
        </div>
        
        <!-- Bagian kanan -->
        <div class="col-md-6 bg-white d-flex flex-column p-4">
          <div class="form-check mb-3">
            Don't Have an Account?
            <a href="<?php print_link('index/register') ?>" class="btn">Register <i class="fa fa-user"></i></a>
          </div>

          <h4 class="text-center mb-4">Log in</h4>
          <?php $this::display_page_errors(); ?>

          <form name="loginForm" action="<?php print_link('index/login/?csrf_token=' . Csrf::$token); ?>" method="post">
            <input type="text" name="username" class="form-control mb-3" placeholder="Username" required>
            <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
            <div class="form-check mb-3">
              <input class="form-check-input" type="checkbox" onclick="togglePassword()"> Show my Password
              <a href="#" class="float-end">Forgot Password?</a>
            </div>
            <button type="submit" class="btn w-100 text-white" style="background-color: #009688;">Log in</button>
          </form>

          <div class="text-center mt-4">
            <p>Or with</p>
            <a href="#"><img src="https://img.icons8.com/color/48/google-logo.png" width="32"></a>
            <a href="#"><img src="https://img.icons8.com/color/48/facebook-new.png" width="32"></a>
            <a href="#"><img src="https://img.icons8.com/color/48/twitter--v1.png" width="32"></a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- FOOTER -->
  <footer class="text-center py-3 bg-white shadow-sm">
    <small class="text-muted">&copy; 2025 SMA NEGERI 16 Pekanbaru</small>
  </footer>
</div>

<script>
function togglePassword() {
  var x = document.getElementsByName("password")[0];
  x.type = x.type === "password" ? "text" : "password";
}
</script>
