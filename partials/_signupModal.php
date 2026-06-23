<!-- Sign up Modal -->
<div class="modal fade" id="signupModal" tabindex="-1" role="dialog" aria-labelledby="signupModal" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content" style="border-radius:12px; overflow:hidden; box-shadow:0 8px 20px rgba(0,0,0,0.3);">
      
      <!-- Modal Header -->
      <div class="modal-header" style="background-color:#6f4e37; color:#fff;">
        <h5 class="modal-title" id="signupModal">Sign Up</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
      <!-- Modal Body -->
      <div class="modal-body" style="background-color:#f5f5f5;">
        <form action="partials/_handleSignup.php" method="post" id="signupForm">

          <div class="form-group">
            <label for="username"><strong>Username</strong></label>
            <input type="text" class="form-control" id="username" name="username" placeholder="Choose a unique username" required minlength="3" maxlength="11" style="border-radius:8px;">
          </div>

          <div class="form-group">
            <label for="email"><strong>Email</strong></label>
            <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required style="border-radius:8px;">
          </div>

          <div class="form-group">
            <label for="phone"><strong>Phone No</strong></label>
            <div class="input-group mb-3">
              <div class="input-group-prepend">
                <span class="input-group-text" id="basic-addon" style="background-color:#6f4e37; color:#fff;">+95</span>
              </div>
              <input type="tel" class="form-control" id="phone" name="phone" placeholder="Enter your phone number" required pattern="[0-9]{10}" maxlength="10" style="border-radius:0 8px 8px 0;">
            </div>
          </div>

          <div class="form-group">
            <label for="password"><strong>Password</strong></label>
            <input type="password" class="form-control" id="password" name="password" placeholder="Enter password" required minlength="6" maxlength="21" style="border-radius:8px;">
            <div id="password-strength" class="mt-2" style="height:6px; background-color:#e0e0e0; border-radius:3px;">
              <div id="password-strength-bar" style="height:6px; width:0%; background-color:red; border-radius:3px;"></div>
            </div>
            <small id="password-strength-text" class="form-text text-muted"></small>
          </div>

          <div class="form-group">
            <label for="cpassword"><strong>Confirm Password</strong></label>
            <input type="password" class="form-control" id="cpassword" name="cpassword" placeholder="Re-enter password" required minlength="6" maxlength="21" style="border-radius:8px;">
            <small id="password-match-message" class="form-text"></small>
          </div>

          <button type="submit" id="signup-btn" class="btn btn-block" style="background-color:#6f4e37; color:#fff; border-radius:8px;" disabled>Submit</button>
        </form>

        <p class="text-center mt-3 mb-0" style="font-size:14px;">
          Already have an account? <a href="#" data-dismiss="modal" data-toggle="modal" data-target="#loginModal" style="color:#6f4e37; font-weight:bold;">Login here</a>.
        </p>
      </div>
    </div>
  </div>
</div>

<!-- Password Strength + Match Validation Script -->
<script>
  const passwordInput = document.getElementById('password');
  const cpasswordInput = document.getElementById('cpassword');
  const strengthBar = document.getElementById('password-strength-bar');
  const strengthText = document.getElementById('password-strength-text');
  const matchMessage = document.getElementById('password-match-message');
  const signupBtn = document.getElementById('signup-btn');

  // Password strength meter
  passwordInput.addEventListener('input', function() {
    const val = passwordInput.value;
    let strength = 0;

    if(val.length >= 6) strength += 1;
    if(val.match(/[a-z]/)) strength += 1;
    if(val.match(/[A-Z]/)) strength += 1;
    if(val.match(/[0-9]/)) strength += 1;
    if(val.match(/[^a-zA-Z0-9]/)) strength += 1;

    const percent = (strength / 5) * 100;
    strengthBar.style.width = percent + '%';

    if(strength <= 2) {
      strengthBar.style.backgroundColor = 'red';
      strengthText.textContent = 'Weak';
    } else if(strength <= 4) {
      strengthBar.style.backgroundColor = 'orange';
      strengthText.textContent = 'Medium';
    } else {
      strengthBar.style.backgroundColor = 'green';
      strengthText.textContent = 'Strong';
    }

    checkPasswords();
  });

  // Password match validation
  function checkPasswords() {
    if (!passwordInput.value || !cpasswordInput.value) {
      matchMessage.textContent = '';
      signupBtn.disabled = true;
      return;
    }

    if (passwordInput.value !== cpasswordInput.value) {
      matchMessage.textContent = 'Passwords do not match';
      matchMessage.style.color = 'red';
      signupBtn.disabled = true;
    } else {
      matchMessage.textContent = 'Passwords match';
      matchMessage.style.color = 'green';
      signupBtn.disabled = false;
    }
  }

  cpasswordInput.addEventListener('input', checkPasswords);
</script>
