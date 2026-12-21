<!DOCTYPE html>
<html>
 <head>
  <link rel="stylesheet" href="css/receptionist.css">

  <title>Guest Checkout &amp; Clearance Form</title>
 </head>
 <body>
  <div class="role-navigation extracted-inline-1">

   <div class="role-navigation-inner">

    <a class="role-home-link" href="index.html">Hotel Relax Home</a>
    
    <nav aria-label="Role pages" class="role-navigation-links">
        
     <a class="role-nav-link" href="Receptionist - Guest Registration Form.html">
      Guest Registration
     </a>
     <a class="role-nav-link" href="Receptionist - Guest Check-in & Room Assignment Form.html">
      Guest Check-in
     </a>
     <a class="role-nav-link current" href="Receptionist - Guest Checkout & Clearance Form.html">
      Guest Checkout
     </a>
     <a class="role-nav-link" href="Receptionist - Walk-in Guest & Immediate Check-in Form.html">
      Walk-in Guest
     </a>
     <a class="role-nav-link" href="Receptionist - Modify Booking Schedule Form.html">
      Modify Booking
     </a>
     <a class="role-nav-link" href="Receptionist - Billing Payment & Loyalty Redemption Form.html">
      Billing & Payment
     </a>
     <a class="role-nav-link" href="Receptionist - Live Room Status Board Form.html">
      Live Room Status
     </a>
     <a class="role-nav-link" href="Receptionist - Service Request Status Update Form.html">
      Service Request Status
     </a>
     <a class="role-nav-link logout-link" href="../logout.html" title="Logout from your account">Logout</a>
    </nav>
   </div>
  </div>
  <form id="receptionistForm" novalidate class="extracted-inline-2" method="post" action="">
   <table align="center" border="1">
    <tr>
     <td>
      <fieldset>
       <legend>Guest Checkout & Clearance Form</legend>
       <table>
        <tr>
         <td>
          <label for="checkout_booking_id">Active Booking ID</label>
         </td>
         <td>
          <input id="checkout_booking_id" name="booking_id" type="text"/>
         <span class="validation-error" id="checkout_booking_idError"></span>
         </td>
        </tr>
        <tr>
         <td>
          <label for="checkout_room_number">Room Number</label>
         </td>
         <td>
          <input id="checkout_room_number" name="room_number" type="text"/>
         <span class="validation-error" id="checkout_room_numberError"></span>
         </td>
        </tr>
        <tr>
         <td colspan="2">
          <label><input name="keys_returned" type="checkbox"/> Room keycards returned by guest</label>
         <span class="validation-error" id="keys_returnedError"></span>
         </td>
        </tr>
        <tr>
         <td colspan="2">
          <label><input name="minibar_settled" type="checkbox"/> Minibar &amp; damages inspected and settled</label>
         <span class="validation-error" id="minibar_settledError"></span>
         </td>
        </tr>
        <tr>
         <td align="center">
          <button type="submit">Process Checkout &amp; Mark Room Dirty</button>
         </td>
        </tr>
       </table>
      </fieldset>
     </td>
    </tr>
   </table>
  </form>
<?php echo $formResult ?? ''; ?>

  <script src="js/guest_checkout.js"></script>


    <footer>
        <p>&copy; 2026 Hotel Relax. All rights reserved. | Developed by ANKON</p>
    </footer>

</body>
</html>
