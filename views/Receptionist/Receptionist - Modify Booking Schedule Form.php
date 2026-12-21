<!DOCTYPE html>
<head>
 <link rel="stylesheet" href="css/receptionist.css">

 <title>Modify Booking Schedule Form</title>

</head>
<body>
 <div class="role-navigation extracted-inline-1">
  <div class="role-navigation-inner">
   <a class="role-home-link" href="index.html">Hotel Relax Home</a>

   <nav aria-label="Role pages" class="role-navigation-links">

    <a class="role-nav-link" href="Receptionist - Guest Registration Form.html">Guest Registration
    </a>
    <a class="role-nav-link" href="Receptionist - Guest Check-in & Room Assignment Form.html">
     Guest Check-in
    </a>
    <a class="role-nav-link" href="Receptionist - Guest Checkout & Clearance Form.html">
     Guest Checkout
    </a>
    <a class="role-nav-link" href="Receptionist - Walk-in Guest & Immediate Check-in Form.html">
     Walk-in Guest
    </a>
    <a class="role-nav-link current" href="Receptionist - Modify Booking Schedule Form.html">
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
      <legend>Modify Booking Schedule Form</legend>
      <table>
       <tr>
        <td>
         <label for="modify_booking_id">Booking ID to Modify</label>
        </td>
        <td>
         <input id="modify_booking_id" name="booking_id" type="text"/>
         <span class="validation-error" id="modify_booking_idError"></span>
        </td>
       </tr>
       <tr>
        <td>
         <label for="new_checkin_date">Revised Check-in Date</label>
        </td>
        <td>
         <input id="new_checkin_date" name="checkin_date" type="date"/>
         <span class="validation-error" id="new_checkin_dateError"></span>
        </td>
       </tr>
       <tr>
        <td>
         <label for="new_checkout_date">Revised Check-out Date</label>
        </td>
        <td>
         <input id="new_checkout_date" name="checkout_date" type="date"/>
         <span class="validation-error" id="new_checkout_dateError"></span>
        </td>
       </tr>
       <tr>
        <td align="center">
         <button type="submit">Update Reservation Dates</button>
        </td>
       </tr>
      </table>
     </fieldset>
    </td>
   </tr>
  </table>
 </form>
<?php echo $formResult ?? ''; ?>

 <script src="js/modify_booking.js"></script>


    <footer>
        <p>&copy; 2026 Hotel Relax. All rights reserved. | Developed by ANKON</p>
    </footer>

</body>
