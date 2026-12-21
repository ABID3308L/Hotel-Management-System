<!DOCTYPE html>
<head>
<link rel="stylesheet" href="css/receptionist.css">

 <title>Service Request Status Update Form</title>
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
    <a class="role-nav-link" href="Receptionist - Live Room Status Board Form.html">
     Live Room Status
    </a>
    <a class="role-nav-link current" href="Receptionist - Service Request Status Update Form.html">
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
      <legend>Service Request Status Update</legend>
      <table>
       <tr>
        <td>
         <label for="rec_req_id">Request Ticket ID</label>
        </td>
        <td>
         <input id="rec_req_id" name="id" type="text"/>
         <span class="validation-error" id="rec_req_idError"></span>
        </td>
       </tr>
       <tr>
        <td>
         <label for="rec_req_status">Update Progress Status</label>
        </td>
        <td>
         <select id="rec_req_status" name="status">
          <span class="validation-error" id="rec_req_statusError"></span>
          <option value="pending">Pending</option>
          <option value="in_progress">In Progress</option>
          <option value="completed">Completed / Closed</option>
         </select>
        </td>
       </tr>
       <tr>
        <td align="center">
         <button type="submit">Update Ticket Status</button>
        </td>
       </tr>
      </table>
     </fieldset>
    </td>
   </tr>
  </table>
 </form>
<?php echo $formResult ?? ''; ?>

 <script src="js/service_request_status.js"></script>


    <footer>
        <p>&copy; 2026 Hotel Relax. All rights reserved. | Developed by ANKON</p>
    </footer>

</body>
