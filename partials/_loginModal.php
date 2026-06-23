<!-- Login Modal -->
<div class="modal fade" id="loginModal" tabindex="-1" role="dialog" aria-labelledby="loginModal" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content" style="border-radius:12px; overflow:hidden; box-shadow:0 8px 20px rgba(0,0,0,0.3);">
      
      <!-- Modal Header -->
      <div class="modal-header" style="background-color:#6f4e37; color:#fff;">
        <h5 class="modal-title" id="loginModal">Login</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
      <!-- Modal Body -->
      <div class="modal-body" style="background-color:#f5f5f5;">
        <form action="partials/_handleLogin.php" method="post">

          <div class="form-group">
            <label for="loginusername"><strong>Username</strong></label>
            <input type="text" class="form-control" id="loginusername" name="loginusername" placeholder="Enter your username" required style="border-radius:8px;">
          </div>

          <div class="form-group">
            <label for="loginpassword"><strong>Password</strong></label>
            <input type="password" class="form-control" id="loginpassword" name="loginpassword" placeholder="Enter your password" required style="border-radius:8px;">
          </div>

          <button type="submit" class="btn btn-block" style="background-color:#6f4e37; color:#fff; border-radius:8px;">Login</button>
        </form>

        <p class="text-center mt-3 mb-0" style="font-size:14px;">
          Don't have an account? <a href="#" data-dismiss="modal" data-toggle="modal" data-target="#signupModal" style="color:#6f4e37; font-weight:bold;">Sign up now</a>.
        </p>
      </div>
    </div>
  </div>
</div>
