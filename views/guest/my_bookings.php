<!DOCTYPE html>
<html lang="en">
 <head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>My Bookings | Hotel Relax</title>
  <link href="guest.css" rel="stylesheet"/>
 </head>
 <body>
  <div class="role-navigation">
   <div class="role-navigation-inner">
    <a class="role-home-link" href="index.html">Hotel Relax Home</a>
    <nav aria-label="Role pages" class="role-navigation-links">
     <a class="role-nav-link" href="room_search.html">Room Search</a>
     <a class="role-nav-link" href="room_details.html">Room Details</a>
     <a class="role-nav-link current" href="my_bookings.html">My Bookings</a>
     <a class="role-nav-link" href="booking_details.html">Booking Details</a>
     <a class="role-nav-link" href="profile.html">Profile</a>
     <a class="role-nav-link" href="reviews.html">Reviews</a>
     <a class="role-nav-link" href="service_requests.html">Service Requests</a>
     <a class="role-nav-link logout-link" href="../logout.html" title="Logout from your account">Logout</a>
    </nav>
   </div>
  </div>

  <form id="my_bookingsForm" novalidate method="post" action="my_bookings.html">
   <table align="center" border="1">
    <tr>
     <td>
      <fieldset>
       <legend>Search My Bookings</legend>
       <p class="form-note">Your bookings are listed below automatically. You can use these filters to find a specific booking.</p>
       <table>
        <tr>
         <td><label for="booking_id">Booking ID</label></td>
         <td>
          <input id="booking_id" name="booking_id" type="text" value="<?php echo htmlspecialchars($myBookingFilters['booking_id'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="Example: BK-000001"/>
          <span id="my_bookings_bookingidError" class="error"></span>
         </td>
        </tr>
        <tr>
         <td><label for="booking_status">Booking Status</label></td>
         <td>
          <select id="booking_status" name="booking_status">
           <option value="" <?php echo empty($myBookingFilters['booking_status']) ? 'selected' : ''; ?>>All Status</option>
           <?php foreach (array('Pending', 'Confirmed', 'Checked In', 'Checked Out', 'Cancelled') as $statusOption): ?>
            <option value="<?php echo htmlspecialchars($statusOption, ENT_QUOTES, 'UTF-8'); ?>" <?php echo (($myBookingFilters['booking_status'] ?? '') === $statusOption) ? 'selected' : ''; ?>><?php echo htmlspecialchars($statusOption, ENT_QUOTES, 'UTF-8'); ?></option>
           <?php endforeach; ?>
          </select>
         </td>
        </tr>
        <tr>
         <td><label for="check_in_date">Check-in Date</label></td>
         <td><input id="check_in_date" name="check_in_date" type="date" value="<?php echo htmlspecialchars($myBookingFilters['check_in_date'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"/></td>
        </tr>
        <tr>
         <td colspan="2" class="guest-action-cell">
          <input type="submit" value="Search Booking"/>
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

  <main class="container">
   <h2 class="section-heading">My Booking History</h2>
   <?php if (!empty($guestBookings)): ?>
    <div class="booking-table-wrapper">
     <table class="booking-results">
      <thead>
       <tr>
        <th>Booking ID</th>
        <th>Room No.</th>
        <th>Room Type</th>
        <th>Check-in</th>
        <th>Check-out</th>
        <th>Total Amount</th>
        <th>Status</th>
        <th>Action</th>
       </tr>
      </thead>
      <tbody>
       <?php foreach ($guestBookings as $booking): ?>
        <tr>
         <td><?php echo htmlspecialchars($booking['booking_code'], ENT_QUOTES, 'UTF-8'); ?></td>
         <td><?php echo htmlspecialchars($booking['room_number'], ENT_QUOTES, 'UTF-8'); ?></td>
         <td><?php echo htmlspecialchars($booking['room_type'], ENT_QUOTES, 'UTF-8'); ?></td>
         <td><?php echo htmlspecialchars($booking['checkin_date'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
         <td><?php echo htmlspecialchars($booking['checkout_date'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
         <td><?php echo number_format((float)$booking['total_price'], 2); ?> BDT</td>
         <td><?php echo htmlspecialchars($booking['status'], ENT_QUOTES, 'UTF-8'); ?></td>
         <td class="booking-actions">
          <a class="guest-action-link" href="booking_details.html?view=<?php echo (int)$booking['id']; ?>">View</a>
          <a class="guest-action-link" href="service_requests.html?booking_id=<?php echo rawurlencode($booking['booking_code']); ?>">Request Service</a>
         </td>
        </tr>
       <?php endforeach; ?>
      </tbody>
     </table>
    </div>
   <?php else: ?>
    <p class="empty-bookings-message">No bookings found. Start by searching for a room or change your search filters.</p>
    <a class="guest-action-link" href="room_search.html">Search Rooms</a>
   <?php endif; ?>
  </main>

  <script src="js/my_bookings.js"></script>
  <footer>
   <p>&copy; 2026 Hotel Relax. All rights reserved. | Developed by HASAN</p>
  </footer>
 </body>
</html>
