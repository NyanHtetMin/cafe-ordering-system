<!-- Checkout Modal -->
<div class="modal fade" id="checkoutModal" tabindex="-1" role="dialog" aria-labelledby="checkoutModal" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content" style="border-radius:15px; overflow:hidden; box-shadow:0 8px 30px rgba(0,0,0,0.2);">
      
      <!-- Modal Header -->
      <div class="modal-header" style="background-color:#6f4e37; color:#fff; border-radius:15px 15px 0 0; padding:20px;">
        <h5 class="modal-title" id="checkoutModal" style="font-weight:700; font-size:22px;">Enter Your Details</h5>
        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="font-size:24px;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
      <!-- Modal Body -->
      <div class="modal-body" style="background-color:#fff; padding:30px 40px; font-family: 'Arial', sans-serif;">
        <form action="partials/_manageCart.php" method="post">
          
          <!-- Address -->
          <div class="form-group">
            <label for="address" style="font-weight:600;">Address</label>
            <input type="text" class="form-control" id="address" name="address" placeholder="Enter your address" required minlength="3" maxlength="500" style="border-radius:10px; padding:12px; font-size:16px;">
          </div>
          
          <!-- Address Line 2 -->
          <div class="form-group">
            <label for="address1" style="font-weight:600;">Address Line 2 (Optional)</label>
            <input type="text" class="form-control" id="address1" name="address1" placeholder="e.g. near st, Surat, Gujarat" style="border-radius:10px; padding:12px; font-size:16px;">
          </div>

          <!-- Phone Number -->
          <div class="form-group">
            <label for="phone" style="font-weight:600;">Phone No</label>
            <div class="input-group mb-3" style="display:flex; align-items:center;">
              <div class="input-group-prepend">
                <span class="input-group-text" id="basic-addon" style="background-color:#6f4e37; color:#fff; border-radius:10px 0 0 10px;">+95</span>
              </div>
              <input type="tel" class="form-control" id="phone" name="phone" placeholder="Enter Phone Number" required pattern="[0-9]{10}" maxlength="10" style="border-radius:0 10px 10px 0; font-size:16px; padding:12px;">
            </div>
          </div>

          <!-- Password -->
          <div class="form-group">
            <label for="password" style="font-weight:600;">Password</label>
            <input type="password" class="form-control" id="password" name="password" placeholder="Enter Password" required minlength="4" maxlength="21" style="border-radius:10px; padding:12px; font-size:16px;">
          </div>

          <!-- Modal Footer -->
          <div class="modal-footer" style="border-top:none; padding-top:20px;">
            <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius:8px; background-color:#f5f5f5; color:#6f4e37; font-weight:600; padding:10px 20px; font-size:16px;">Cancel</button>
            <input type="hidden" name="amount" value="<?php echo $totalPrice; ?>">
            <button type="submit" name="checkout" class="btn btn-primary" style="border-radius:8px; background-color:#6f4e37; color:#fff; font-weight:600; padding:10px 20px; font-size:16px;">Place Order</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
