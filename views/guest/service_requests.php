<!DOCTYPE html>
<html>
 <head>
  <title>Service Request Form</title>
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
     <a class="role-nav-link" href="profile.html">
      Profile
     </a>
     <a class="role-nav-link" href="reviews.html">
      Reviews
     </a>
     <a class="role-nav-link current" href="service_requests.html">
      Service Requests
     </a>
     <a class="role-nav-link logout-link" href="../logout.html" title="Logout from your account">Logout</a>
    </nav>
   </div>
  </div>
  <form id="service_requestsForm" novalidate method="post" action="">
   <table align="center" border="1">
    <tr>
     <td>
      <fieldset>
       <legend>Service Request Form</legend>
       <table>
        <tr>
         <td>
          <label for="booking id">Booking ID</label>
         </td>
         <td>
          <input id="booking id" name="booking id" type="text" value="<?php echo htmlspecialchars($serviceBookingCode ?? '', ENT_QUOTES, 'UTF-8'); ?>" <?php echo !empty($selectedServiceBooking) ? 'readonly' : ''; ?>/>
            <span id="service_requests_bookingidError" class="error"></span>
         </td>
        </tr>
        <tr>
         <td>
          <label for="service type">Service Type</label>
         </td>
         <td>
          <select id="service type" name="service type" required>
             <option value="">Select Service Type</option>
             <option value="Room Cleaning">Room Cleaning</option>
             <option value="Housekeeping">Housekeeping</option>
             <option value="Food / Room Service">Food / Room Service</option>
          </select>
            <span id="service_requests_servicetypeError" class="error"></span>
         </td>
        </tr>
        <tr>
         <td>
          <label for="request details">Request Details</label>
         </td>
         <td>
          <textarea cols="30" id="request details" name="request details" rows="3">
                                        </textarea>
            <span id="service_requests_requestdetailsError" class="error"></span>
         </td>
        </tr>
        <tr>
         <td>
          <input type="submit" value="Submit Request"/>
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

     <script src="js/service_requests.js"></script>


    <footer>
        <p>&copy; 2026 Hotel Relax. All rights reserved. | Developed by HASAN</p>
    </footer>

</body>
</html>
