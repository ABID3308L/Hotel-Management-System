<!DOCTYPE html>
<html>
 <head>
  <title>Check-out & Check-in Schedule Form</title>
  <link href="css/housekeeping.css" rel="stylesheet"/>
 </head>
 <body>
  <div class="role-navigation extracted-inline-1">
   <div class="role-navigation-inner">
    <a class="role-home-link" href="index.html">
     Hotel Relax Home
    </a>
    <nav aria-label="Role pages" class="role-navigation-links">
     <a class="role-nav-link" href="rooms.html">
      Rooms
     </a>
     <a class="role-nav-link" href="tasks.html">
      Tasks
     </a>
     <a class="role-nav-link current" href="schedule.html">
      Schedule
     </a>
     <a class="role-nav-link" href="maintenance.html">
      Maintenance
     </a>
     <a class="role-nav-link" href="history.html">
      History
     </a>
     <a class="role-nav-link" href="report.html">
      Reports
     </a>
     <a class="role-nav-link" href="profile.html">
      Profile
     </a>
     <a class="role-nav-link logout-link" href="../logout.html" title="Logout from your account">Logout</a>
    </nav>
   </div>
  </div>
  <form id="housekeepingForm" novalidate method="post" action="">
   <table align="center" border="1">
    <tr>
     <td>
      <fieldset>
       <legend>Check-out & Check-in Schedule Form</legend>
       <table cellpadding="3">
        <tr>
         <td>
          <label for="schedule_date">Schedule Date</label>
         </td>
         <td>
          <input id="schedule_date" name="schedule_date" type="date"/>
          <span class="error" id="schedule_dateError"></span>
         </td>
        </tr>
        <tr>
         <td>
          <label for="room_number">Room Number</label>
         </td>
         <td>
          <input id="room_number" name="room_number" type="text"/>
          <span class="error" id="room_numberError"></span>
         </td>
        </tr>
        <tr>
         <td>
          <label for="guest_name">Guest Name</label>
         </td>
         <td>
          <input id="guest_name" name="guest_name" type="text"/>
          <span class="error" id="guest_nameError"></span>
         </td>
        </tr>
        <tr>
         <td>
          <label for="checkout_time">Check-out Time</label>
         </td>
         <td>
          <input id="checkout_time" name="checkout_time" type="time"/>
          <span class="error" id="checkout_timeError"></span>
         </td>
        </tr>
        <tr>
         <td>
          <label for="checkin_time">Check-in Time</label>
         </td>
         <td>
          <input id="checkin_time" name="checkin_time" type="time"/>
          <span class="error" id="checkin_timeError"></span>
         </td>
        </tr>
        <tr>
         <td>
          <label for="cleaning_status">Cleaning Status</label>
         </td>
         <td>
          <select id="cleaning_status" name="cleaning_status">
          <span class="error" id="cleaning_statusError"></span>
           <option selected="" value="pending">Pending</option>
           <option value="in_progress">In Progress</option>
           <option value="done">Done</option>
          </select>
         </td>
        </tr>
        <tr>
         <td>
         </td>
         <td>
          <input type="submit" value="Search Schedule"/>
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

  <script src="js/schedule.js"></script>


    <footer>
        <p>&copy; 2026 Hotel Relax. All rights reserved. | Developed by ABID</p>
    </footer>

</body>
</html>
