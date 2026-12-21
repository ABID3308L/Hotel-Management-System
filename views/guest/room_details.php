<!DOCTYPE html>
<html>
 <head>
  <title>Room Details Form</title>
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
     <a class="role-nav-link current" href="room_details.html">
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
     <a class="role-nav-link" href="service_requests.html">
      Service Requests
     </a>
     <a class="role-nav-link logout-link" href="../logout.html" title="Logout from your account">Logout</a>
    </nav>
   </div>
  </div>
  <form id="room_detailsForm" novalidate method="post" action="room_details.html">
   <table align="center" border="1">
    <tr>
     <td>
      <fieldset>
       <legend>Room Details Form</legend>
       <table>
        <tr>
         <td>
          <label for="room type">Room Type</label>
         </td>
         <td>
          <input id="room type" name="room type" type="text"/>
            <span id="room_details_roomtypeError" class="error"></span>
         </td>
        </tr>
        <tr>
         <td>
          <label for="room price">Room Price</label>
         </td>
         <td>
          <input id="room price" name="room price" type="text"/>
            <span id="room_details_roompriceError" class="error"></span>
         </td>
        </tr>
        <tr>
         <td>
          <label for="capacity">Capacity</label>
         </td>
         <td>
          <input id="capacity" name="capacity" type="text"/>
            <span id="room_details_capacityError" class="error"></span>
         </td>
        </tr>
        <tr>
         <td>
          <label for="room_description">Room Description</label>
         </td>
         <td>
          <textarea cols="30" id="room description" name="room description" rows="3">
                                        </textarea>
            <span id="room_details_roomdescriptionError" class="error"></span>
         </td>
        </tr>
        <tr>
         <td colspan="2" class="guest-action-cell">
          <a class="guest-action-link" href="room_search.html">Back to Search</a>
          <input type="submit" value="Continue to Booking"/>
         </td>
        </tr>
       </table>
      </fieldset>
     </td>
    </tr>
   </table>
  </form>
<?php echo $formResult ?? ''; ?>

     <script src="js/room_details.js"></script>


    <footer>
        <p>&copy; 2026 Hotel Relax. All rights reserved. | Developed by HASAN</p>
    </footer>

</body>
</html>
