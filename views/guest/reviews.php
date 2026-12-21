<!DOCTYPE html>
<html>
 <head>
  <title>Review</title>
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
     <a class="role-nav-link current" href="reviews.html">
      Reviews
     </a>
     <a class="role-nav-link" href="service_requests.html">
      Service Requests
     </a>
     <a class="role-nav-link logout-link" href="../logout.html" title="Logout from your account">Logout</a>
    </nav>
   </div>
  </div>
  <form id="reviewsForm" novalidate method="post" action="">
   <table align="center" border="1">
    <tr>
     <td>
      <fieldset>
       <legend>Review</legend>
       <table>
        <tr>
         <td>
          <label for="booking id">Booking ID</label>
         </td>
         <td>
          <input id="booking id" name="booking id" type="text" value="<?php echo htmlspecialchars($reviewBookingCode ?? '', ENT_QUOTES, 'UTF-8'); ?>"/>
            <span id="reviews_bookingidError" class="error"></span>
         </td>
        </tr>
        <tr>
         <td>
          <label for="rating">Rating</label>
         </td>
         <td>
          <input id="rating" max="5" min="1" step="1" name="rating" type="number"/>
            <span id="reviews_ratingError" class="error"></span>
         </td>
        </tr>
        <tr>
         <td>
          <label for="your_review">Your Review</label>
         </td>
         <td>
          <textarea cols="30" id="your review" name="your review" rows="3">
                                        </textarea>
            <span id="reviews_yourreviewError" class="error"></span>
         </td>
        </tr>
        <tr>
         <td>
          <input type="submit" value="Submit Review"/>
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

     <script src="js/reviews.js"></script>


    <footer>
        <p>&copy; 2026 Hotel Relax. All rights reserved. | Developed by HASAN</p>
    </footer>

</body>
</html>
