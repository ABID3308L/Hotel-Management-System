<?php ob_start(); if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<head>
 <link rel="stylesheet" href="css/receptionist.css">
 <title>Guest Registration Form</title>
</head>
<body>
 <div class="role-navigation extracted-inline-1">
  <div class="role-navigation-inner">
   <a class="role-home-link" href="index.html">
    Hotel Relax Home
   </a>
   <nav aria-label="Role pages" class="role-navigation-links">
    <a class="role-nav-link current" href="Receptionist - Guest Registration Form.html">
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
      <legend>Guest Registration Form</legend>
      <table>
       <tr>
        <td>
         <label for="name">Full Name</label>
        </td>
        <td>
         <input id="name" name="name" type="text"/>
         <span class="validation-error" id="nameError"></span>
        </td>
       </tr>
       <tr>
        <td>
         <label for="email">Email Address</label>
        </td>
        <td>
         <input id="email" name="email" type="email"/>
         <span class="validation-error" id="emailError"></span>
        </td>
       </tr>
       <tr>
        <td>
         <label for="username">Portal Username</label>
        </td>
        <td>
         <input id="username" name="username" type="text"/>
         <span class="validation-error" id="usernameError"></span>
        </td>
       </tr>
       <tr>
        <td>
         <label for="phone">Phone Number</label>
        </td>
        <td>
         <input id="phone" name="phone" type="tel"/>
         <span class="validation-error" id="phoneError"></span>
        </td>
       </tr>
       <tr>
        <td>
         <label for="nationality">Nationality</label>
        </td>
        <td>
         <input id="nationality" name="nationality" type="text"/>
         <span class="validation-error" id="nationalityError"></span>
        </td>
       </tr>
       <tr>
        <td>
         <label for="nid">National ID / Passport</label>
        </td>
        <td>
         <input id="nid" name="national_id" type="text"/>
         <span class="validation-error" id="nidError"></span>
        </td>
       </tr>
       <tr>
        <td align="center">
         <button name="save_guest" type="submit">Save Guest Profile</button>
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

 <script src="js/guest_registration.js"></script>


    <footer>
        <p>&copy; 2026 Hotel Relax. All rights reserved. | Developed by ANKON</p>
    </footer>

</body>
