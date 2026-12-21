<?php ob_start(); if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<head>
<link rel="stylesheet" href="css/receptionist.css">
 <title>Guest Check-in &amp; Room Assignment Form</title>
</head>
<body>
 <div class="role-navigation extracted-inline-1">
  <div class="role-navigation-inner">
   <a class="role-home-link" href="index.html">Hotel Relax Home
   </a>
   <nav aria-label="Role pages" class="role-navigation-links">
    <a class="role-nav-link" href="Receptionist - Guest Registration Form.html"> Guest Registration</a>

    <a class="role-nav-link current" href="Receptionist - Guest Check-in & Room Assignment Form.html"> Guest Check-in</a>

    <a class="role-nav-link" href="Receptionist - Guest Checkout & Clearance Form.html">Guest Checkout</a>

    <a class="role-nav-link" href="Receptionist - Walk-in Guest & Immediate Check-in Form.html"> Walk-in Guest</a>

    <a class="role-nav-link" href="Receptionist - Modify Booking Schedule Form.html">Modify Booking</a>
    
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
<?php
if (isset($_SESSION['guest_registration_success'])) {
    echo "<p>" . htmlspecialchars($_SESSION['guest_registration_success']) . "</p>";
    unset($_SESSION['guest_registration_success']);
}
?>
 <form id="receptionistForm" novalidate class="extracted-inline-2" method="post" action="">
  <table align="center" border="1">
   <tr>
    <td>
     <fieldset>
      <legend>Guest Check-in & Room Assignment Form</legend>
      <table>
       <tr>
        <td>
         <label for="checkin_booking_id">Booking ID</label>
        </td>
        <td>
         <input id="checkin_booking_id" name="booking_id" type="text"/>
         <span class="validation-error" id="checkin_booking_idError"></span>
        </td>
       </tr>
       <tr>
        <td>
         <label for="checkin_room_select">Assign Physical Room</label>
        </td>
        <td>
         <select id="checkin_room_select" name="room_id">
          <option value="">Select clean room...</option>
<?php adminOptions("room"); ?>
</select>
          <span class="validation-error" id="checkin_room_selectError"></span>
        </td>
       </tr>
       <tr>
        <td colspan="2">
         <label><input name="id_verified" type="checkbox" value="valid"/> Physical Photo ID and Passport inspected also verified</label>
         <span class="validation-error" id="id_verifiedError"></span>
        </td>
       </tr>
       <tr>
        <td align="center">
         <button type="submit">Confirm Guest Check-in</button>
        </td>
       </tr>
      </table>
     </fieldset>
    </td>
   </tr>
  </table>
 </form>
<?php echo $formResult ?? ''; ?>

 <script src="js/guest_checkin.js"></script>


    <footer>
        <p>&copy; 2026 Hotel Relax. All rights reserved. | Developed by ANKON</p>
    </footer>

</body>
