<!DOCTYPE html>
<html lang="en">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>Guest Portal | Hotel Relex</title>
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
     <a class="role-nav-link" href="service_requests.html">
      Service Requests
     </a>
     <a class="role-nav-link logout-link" href="../logout.html" title="Logout from your account">Logout</a>
    </nav>
   </div>
  </div>
  <main class="container">
   <?php echo $formResult ?? ''; ?>
   <h2 class="section-heading">Your Pages</h2>
   <section class="page-links">
    <a class="page-card" href="room_search.html">
     <span class="arrow"></span>
     <strong>Room Search</strong>
     <span>Open Room Search page</span>
    </a>
    <a class="page-card" href="room_details.html">
     <span class="arrow"></span>
     <strong>Room Details</strong>
     <span>Open Room Details page</span>
    </a>
    <a class="page-card" href="my_bookings.html">
     <span class="arrow"></span>
     <strong>My Bookings</strong>
     <span>Open My Bookings page</span>
    </a>
    <a class="page-card" href="booking_details.html">
     <span class="arrow"></span>
     <strong>Booking Details</strong>
     <span>Open Booking Details page</span>
    </a>
    <a class="page-card" href="profile.html">
     <span class="arrow"></span>
     <strong>Profile</strong>
     <span>Open Profile page</span>
    </a>
    <a class="page-card" href="reviews.html">
     <span class="arrow"></span>
     <strong>Reviews</strong>
     <span>Open Reviews page</span>
    </a>
    <a class="page-card" href="service_requests.html">
     <span class="arrow"></span>
     <strong>Service Requests</strong>
     <span>Open Service Requests page</span>
    </a>
   </section>
  </main>

 

    <footer>
        <p>&copy; 2026 Hotel Relax. All rights reserved. | Developed by HASAN</p>
    </footer>

</body>
</html>
