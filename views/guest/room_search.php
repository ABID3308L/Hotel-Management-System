<!DOCTYPE html>
<html>
 <head>
  <title>Search Room Form</title>
  <link href="guest.css" rel="stylesheet"/>
 </head>
 <body>
  <div class="role-navigation extracted-inline-1">
   <div class="role-navigation-inner">
    <a class="role-home-link" href="index.html">
     Hotel Relex Home
    </a>
    <nav aria-label="Role pages" class="role-navigation-links">
     <a class="role-nav-link current" href="room_search.html">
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
  <form id="room_searchForm" novalidate method="post" action="">
        <table align="center" border="1">
            <tr>
                <td>
                    <fieldset>

                        <legend>Search Room Form</legend>

                        <table>

                            <tr>
                                <td>
                                    <label for="checkInDate">
                                        Check in Date
                                    </label>
                                </td>

                                <td>
                                    <input
                                        id="checkInDate"
                                        name="checkInDate"
                                        type="date"
                                        required
                                    />
            <span id="room_search_checkInDateError" class="error"></span>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <label for="checkOutDate">
                                        Check out Date
                                    </label>
                                </td>

                                <td>
                                    <input
                                        id="checkOutDate"
                                        name="checkOutDate"
                                        type="date"
                                        required
                                    />
            <span id="room_search_checkOutDateError" class="error"></span>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <label for="numberOfGuests">
                                        Number of Guests
                                    </label>
                                </td>

                                <td>
                                    <input
                                        id="numberOfGuests"
                                        name="numberOfGuests"
                                        type="number"
                                        min="1"
                                        step="1"
                                        required
                                    />
            <span id="room_search_numberOfGuestsError" class="error"></span>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <label for="roomType">
                                        Room Type
                                    </label>
                                </td>

                                <td>
                                    <select
                                        id="roomType"
                                        name="roomType"
                                        required
                                    >
                                        <option value="">
                                            Select Room Type
                                        </option>

                                        <option value="Single Room">
                                            Single Room
                                        </option>

                                        <option value="Double Room">
                                            Double Room
                                        </option>

                                        <option value="Twin Room">
                                            Twin Room
                                        </option>

                                        <option value="Deluxe Room">
                                            Deluxe Room
                                        </option>

                                        <option value="Suite Room">
                                            Suite Room
                                        </option>

                                        <option value="Family Room">
                                            Family Room
                                        </option>

                                    </select>
                                    <span id="room_search_roomTypeError" class="error"></span>
                                </td>
                            </tr>

                            <tr>
                                <td>
                                    <input type="submit" value="Search Room"/>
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


    <script src="js/room_search.js"></script>


    <footer>
        <p>&copy; 2026 Hotel Relax. All rights reserved. | Developed by HASAN</p>
    </footer>

</body>
</html>