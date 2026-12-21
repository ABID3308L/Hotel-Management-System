<!DOCTYPE html>
<head>
 <link rel="stylesheet" href="css/receptionist.css">

 <title>Live Room Status Form</title>

</head>
<body>
 <div class="role-navigation extracted-inline-1">
  <div class="role-navigation-inner">
   <a class="role-home-link" href="index.html">
    Hotel Relax Home
   </a>
   <nav aria-label="Role pages" class="role-navigation-links">
    <a class="role-nav-link" href="Receptionist - Guest Registration Form.html">
     Guest Registration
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
    <a class="role-nav-link" href="Receptionist - Modify Booking Schedule Form.html">
     Modify Booking
    </a>
    <a class="role-nav-link" href="Receptionist - Billing Payment & Loyalty Redemption Form.html">
     Billing & Payment
    </a>
    <a class="role-nav-link current" href="Receptionist - Live Room Status Board Form.html">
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
      <legend>Live Room Status Form</legend>
      <table>
       <tr>
        <td>
         <label for="status_room_id">Room Number</label>
        </td>
        <td>
         <select id="status_room_id" name="id">
          <option value="">Select Room...</option>
<?php adminOptions("room"); ?>
</select>
          <span class="validation-error" id="status_room_idError"></span>
        </td>
       </tr>
       <tr>
        <td>
         <label for="new_room_status">New Room Status</label>
        </td>
        <td>
         <select id="new_room_status" name="status">
          <span class="validation-error" id="new_room_statusError"></span>
          <option value="available">Available and Clean</option>
          <option value="occupied">Occupied</option>
          <option value="dirty">Dirty</option>
          <option value="maintenance">Under Maintenance</option>
          <option value="blocked">Blocked</option>
         </select>
        </td>
       </tr>
       <tr>
        <td align="center" colspan="2">
         <button type="submit">Update Room Status</button>
        </td>
       </tr>
      </table>
     </fieldset>
    </td>
   </tr>
  </table>
 </form>
<?php echo $formResult ?? ''; ?>

 <script src="js/room_status.js"></script>


    <footer>
        <p>&copy; 2026 Hotel Relax. All rights reserved. | Developed by ANKON</p>
    </footer>

</body>
