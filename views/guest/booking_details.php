<!DOCTYPE html>
<html lang="en">
 <head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Booking Details | Hotel Relax</title>
  <link href="guest.css" rel="stylesheet"/>
 </head>
 <body>
  <div class="role-navigation">
   <div class="role-navigation-inner">
    <a class="role-home-link" href="index.html">Hotel Relax Home</a>
    <nav aria-label="Role pages" class="role-navigation-links">
     <a class="role-nav-link" href="room_search.html">Room Search</a>
     <a class="role-nav-link" href="room_details.html">Room Details</a>
     <a class="role-nav-link" href="my_bookings.html">My Bookings</a>
     <a class="role-nav-link current" href="booking_details.html">Booking Details</a>
     <a class="role-nav-link" href="profile.html">Profile</a>
     <a class="role-nav-link" href="reviews.html">Reviews</a>
     <a class="role-nav-link" href="service_requests.html">Service Requests</a>
     <a class="role-nav-link logout-link" href="../logout.html" title="Logout from your account">Logout</a>
    </nav>
   </div>
  </div>

  <?php if (!empty($viewBooking)): ?>
   <main class="container">
    <h2 class="section-heading">Booking Details</h2>
    <table class="booking-results">
     <tr><th>Booking ID</th><td><?php echo htmlspecialchars($viewBooking['booking_code'], ENT_QUOTES, 'UTF-8'); ?></td></tr>
     <tr><th>Room Number</th><td><?php echo htmlspecialchars($viewBooking['room_number'], ENT_QUOTES, 'UTF-8'); ?></td></tr>
     <tr><th>Room Type</th><td><?php echo htmlspecialchars($viewBooking['room_type'], ENT_QUOTES, 'UTF-8'); ?></td></tr>
     <tr><th>Check-in Date</th><td><?php echo htmlspecialchars($viewBooking['checkin_date'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td></tr>
     <tr><th>Check-out Date</th><td><?php echo htmlspecialchars($viewBooking['checkout_date'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td></tr>
     <tr><th>Number of Guests</th><td><?php echo (int)$viewBooking['guests_count']; ?></td></tr>
     <tr><th>Total Amount</th><td><?php echo number_format((float)$viewBooking['total_price'], 2); ?> BDT</td></tr>
     <tr><th>Booking Status</th><td><?php echo htmlspecialchars($viewBooking['status'], ENT_QUOTES, 'UTF-8'); ?></td></tr>
    </table>
    <p>
     <a class="guest-action-link" href="my_bookings.html">Back to My Bookings</a>
     <a class="guest-action-link" href="service_requests.html?booking_id=<?php echo rawurlencode($viewBooking['booking_code']); ?>">Request Service</a>
    </p>
   </main>
  <?php elseif (!empty($viewBookingNotFound)): ?>
   <main class="container">
    <p class="database-error">Booking was not found in your account.</p>
    <a class="guest-action-link" href="my_bookings.html">Back to My Bookings</a>
   </main>
  <?php else: ?>
   <form id="booking_detailsForm" novalidate method="post" action="booking_details.html">
    <table align="center" border="1">
     <tr>
      <td>
       <fieldset>
        <legend>Booking Details</legend>
        <p class="form-note">Booking ID is generated automatically after you confirm. Booking status will start as Pending.</p>
        <table>
         <tr>
          <td><label for="room_type">Room Type</label></td>
          <td>
           <input id="room_type" name="room_type" type="text" value="<?php echo htmlspecialchars($bookingFormData['roomType'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" readonly/>
           <span id="booking_details_roomtypeError" class="error"></span>
          </td>
         </tr>
         <tr>
          <td><label for="check_in_date">Check-in Date</label></td>
          <td>
           <input id="check_in_date" name="check_in_date" type="date" value="<?php echo htmlspecialchars($bookingFormData['checkInDate'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" readonly/>
           <span id="booking_details_checkindateError" class="error"></span>
          </td>
         </tr>
         <tr>
          <td><label for="check_out_date">Check-out Date</label></td>
          <td>
           <input id="check_out_date" name="check_out_date" type="date" value="<?php echo htmlspecialchars($bookingFormData['checkOutDate'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" readonly/>
           <span id="booking_details_checkoutdateError" class="error"></span>
          </td>
         </tr>
         <tr>
          <td><label for="number_of_guests">Number of Guests</label></td>
          <td>
           <input id="number_of_guests" name="number_of_guests" type="number" min="1" step="1" value="<?php echo htmlspecialchars($bookingFormData['numberOfGuests'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" readonly/>
           <span id="booking_details_numberofguestsError" class="error"></span>
          </td>
         </tr>
         <tr>
          <td><label for="total_amount">Total Amount</label></td>
          <td>
           <input id="total_amount" name="total_amount" type="text" readonly placeholder="Automatically calculated"/>
           <span id="booking_details_totalamountError" class="error"></span>
          </td>
         </tr>
         <tr>
          <td colspan="2" class="guest-action-cell">
           <a class="guest-action-link" href="room_details.html">Back to Room Details</a>
           <input type="submit" value="Confirm Booking"/>
          </td>
         </tr>
        </table>
       </fieldset>
      </td>
     </tr>
    </table>
   </form>
  <?php endif; ?>

  <?php echo $formResult ?? ''; ?>

  <footer>
   <p>&copy; 2026 Hotel Relax. All rights reserved. | Developed by HASAN</p>
  </footer>

  <?php if (empty($viewBooking) && empty($viewBookingNotFound)): ?>
   <script src="js/booking_details.js"></script>
  <?php endif; ?>
 </body>
</html>
