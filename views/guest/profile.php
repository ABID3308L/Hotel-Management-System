<!DOCTYPE html>
<html>
 <head>
  <title>Guest Profile</title>
  <link href="guest.css" rel="stylesheet"/>
 </head>
 <body>
  <div class="role-navigation extracted-inline-1">
   <div class="role-navigation-inner">
    <a class="role-home-link" href="index.html">
     Hotel Relex Home
    </a>
    <nav aria-label="Role pages" class="role-navigation-links">
     <a class="role-nav-link" href="room_search.html">
      Room Search
     </a>
     <a class="role-nav-link" href="room_details.html">
      Room Details
     </a>
     <a class="role-nav-link" href="my_bookings.html">
      My Bookings
     </a>
     <a class="role-nav-link" href="booking_details.html">
      Booking Details
     </a>
     <a class="role-nav-link current" href="profile.html">
      Profile
     </a>
     <a class="role-nav-link" href="reviews.html">
      Reviews
     </a>
     <a class="role-nav-link" href="service_requests.html">
      Service Requests
     </a>
     <a class="role-nav-link logout-link" href="../logout.html" title="Logout from your account">Logout</a>
    </nav>
   </div>
  </div>
  <form id="profileForm" novalidate method="post" action="">
   <table align="center" border="1">
    <tr>
     <td>
      <fieldset>
       <legend>Guest Profile</legend>
       <table>
        <tr>
         <td>
          <label for="full name">Full Name</label>
         </td>
         <td>
          <input id="full name" name="full_name" type="text"/>
            <span id="profile_fullnameError" class="error"></span>
         </td>
        </tr>
        <tr>
         <td>
          <label for="email">Email</label>
         </td>
         <td>
          <input id="email" name="email" type="email"/>
            <span id="profile_emailError" class="error"></span>
         </td>
        </tr>
        <tr>
         <td>
          <label for="phone number">Phone Number</label>
         </td>
         <td>
          <input id="phone number" name="phone number" type="text"/>
            <span id="profile_phonenumberError" class="error"></span>
         </td>
        </tr>
        <tr>
         <td>
          <label for="address">Address</label>
         </td>
         <td>
          <input id="address" name="address" type="text"/>
            <span id="profile_addressError" class="error"></span>
         </td>
        </tr>
        <tr>
         <td>
          <input type="submit" value="Update Profile"/>
          <input type="reset" value="Reset"/>
         </td>
        </tr>
       </table>
      </fieldset>
     </td>
    </tr>
   </table>
  </form>
<?php echo $formResult ?? ''; ?>

     <script src="js/profile.js"></script>


    <footer>
        <p>&copy; 2026 Hotel Relax. All rights reserved. | Developed by HASAN</p>
    </footer>

</body>
</html>
