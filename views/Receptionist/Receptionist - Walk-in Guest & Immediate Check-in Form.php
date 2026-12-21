<!DOCTYPE html>
<head>
<link rel="stylesheet" href="css/receptionist.css">

 <title>Walk-in Guest & Immediate Check-in Form</title>
</head>
<body>
 <div class="role-navigation extracted-inline-1">

  <div class="role-navigation-inner">
    
   <a class="role-home-link" href="index.html">Hotel Relax Home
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
    <a class="role-nav-link current" href="Receptionist - Walk-in Guest & Immediate Check-in Form.html">
     Walk-in Guest
    </a>
    <a class="role-nav-link" href="Receptionist - Modify Booking Schedule Form.html">
     Modify Booking
    </a>
    <a class="role-nav-link" href="Receptionist - Billing Payment & Loyalty Redemption Form.html">
     Billing &amp; Payment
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
      <legend>Walk-in Guest & Immediate Check-in Form</legend>
      <table>
       <tr>
        <th align="left">
         Guest Profile Details
        </th>
       </tr>
       <tr>
        <td>
         <label for="walkin_name">Guest Full Name</label>
        </td>
        <td>
         <input id="walkin_name" name="name" type="text"/>
         <span class="validation-error" id="walkin_nameError"></span>
        </td>
       </tr>
       <tr>
        <td>
         <label for="walkin_email">Email Address</label>
        </td>
        <td>
         <input id="walkin_email" name="email" type="email"/>
         <span class="validation-error" id="walkin_emailError"></span>
        </td>
       </tr>
       <tr>
        <td>
         <label for="walkin_phone">Phone Number</label>
        </td>
        <td>
         <input id="walkin_phone" name="phone" type="tel"/>
         <span class="validation-error" id="walkin_phoneError"></span>
        </td>
       </tr>
       <tr>
        <td>
         <label for="walkin_nid">National ID / Passport</label>
        </td>
        <td>
         <input id="walkin_nid" name="national_id" type="text"/>
         <span class="validation-error" id="walkin_nidError"></span>
        </td>
       </tr>
       <tr>
        <td>
         <label for="walkin_nationality">Nationality</label>
        </td>
        <td>
         <input id="walkin_nationality" name="nationality" type="text"/>
         <span class="validation-error" id="walkin_nationalityError"></span>
        </td>
       </tr>
       <tr>
        <td>
         <label for="walkin_username">Guest Portal Username</label>
        </td>
        <td>
         <input id="walkin_username" name="username" type="text"/>
         <span class="validation-error" id="walkin_usernameError"></span>
        </td>
       </tr>
       <tr>
        <th align="left"> Stay & Room Assignment</th>
       </tr>
       <tr>
        <td>
         <label for="walkin_checkin">Check-in Date</label>
        </td>
        <td>
         <input id="walkin_checkin" name="checkin_date" type="date"/>
         <span class="validation-error" id="walkin_checkinError"></span>
        </td>
       </tr>
       <tr>
        <td>
         <label for="walkin_checkout">Check-out Date</label>
        </td>
        <td>
         <input id="walkin_checkout" name="checkout_date" type="date"/>
         <span class="validation-error" id="walkin_checkoutError"></span>
        </td>
       </tr>
       <tr>
        <td>
         <label for="walkin_guests">Total Guests</label>
        </td>
        <td>
         <input id="walkin_guests" name="num_guests" type="number" min="1" step="1"/>
         <span class="validation-error" id="walkin_guestsError"></span>
        </td>
       </tr>
       <tr>
        <td>
         <label for="walkin_room_type">Selected Room Type</label>
        </td>
        <td>
         <select id="walkin_room_type" name="room_type_id">
          <option value="">Select Room Type...</option>
<?php adminOptions("type"); ?>
</select>
          <span class="validation-error" id="walkin_room_typeError"></span>
        </td>
       </tr>
       <tr>
        <td>
         <label for="walkin_room">Available Physical Room</label>
        </td>
        <td>
         <select id="walkin_room" name="room_id">
          <option value="">Select available room...</option>
<?php adminOptions("room"); ?>
</select>
          <span class="validation-error" id="walkin_roomError"></span>
        </td>
       </tr>
       <tr>
        <td>
         <label for="walkin_requests">Special Requests</label>
        </td>
        <td>
         <textarea id="walkin_requests" name="special_requests">
          <span class="validation-error" id="walkin_requestsError"></span>
                                    </textarea>
        </td>
       </tr>
       <tr>
        <td align="center">
         <button name="create_walkin" type="submit">Create-Check In</button>
         <button type="reset">Clear</button>
        </td>
       </tr>
      </table>
     </fieldset>
    </td>
   </tr>
  </table>
 </form>
<?php echo $formResult ?? ''; ?>

 <script src="js/walkin_checkin.js"></script>


    <footer>
        <p>&copy; 2026 Hotel Relax. All rights reserved. | Developed by ANKON</p>
    </footer>

</body>
