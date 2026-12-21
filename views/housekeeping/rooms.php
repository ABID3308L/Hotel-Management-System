<!DOCTYPE html>
<html>
 <head>
  <title>Room Status Board Form</title>
  <link href="css/housekeeping.css" rel="stylesheet"/>
 </head>
 <body>
  <div class="role-navigation extracted-inline-1">
   <div class="role-navigation-inner">
    <a class="role-home-link" href="index.html">
     Hotel Relax Home
    </a>
    <nav aria-label="Role pages" class="role-navigation-links">
     <a class="role-nav-link current" href="rooms.html">
      Rooms
     </a>
     <a class="role-nav-link" href="tasks.html">
      Tasks
     </a>
     <a class="role-nav-link" href="schedule.html">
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
       <legend>Room Status Board Form</legend>
       <table cellpadding="3">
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
          <label for="room_type">Room Type</label>
         </td>
         <td>
          <select id="room_type" name="room_type">
           <option selected="" value="">Select room type...</option>
           <option value="single">Single</option>
           <option value="double">Double</option>
           <option value="suite">Suite</option>
          </select>
          <span class="error" id="room_typeError"></span>
         </td>
        </tr>
        <tr>
         <td>
          <label for="room_status">Room Status</label>
         </td>
         <td>
          <select id="room_status" name="room_status">
           <option selected="" value="">Select status...</option>
           <option value="available">Available</option>
           <option value="occupied">Occupied</option>
           <option value="maintenance">Maintenance</option>
           <option value="blocked">Blocked</option>
          </select>
          <span class="error" id="room_statusError"></span>
         </td>
        </tr>
        <tr>
         <td>
          <label for="cleaning_status">Cleaning Status</label>
         </td>
         <td>
          <select id="cleaning_status" name="cleaning_status">
           <option selected="" value="">Select cleaning status...</option>
           <option value="dirty">Dirty</option>
           <option value="in_progress">In Progress</option>
           <option value="clean">Clean</option>
          </select>
          <span class="error" id="cleaning_statusError"></span>
         </td>
        </tr>
        <tr>
         <td>
         </td>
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

  <script src="js/rooms.js"></script>


    <footer>
        <p>&copy; 2026 Hotel Relax. All rights reserved. | Developed by ABID</p>
    </footer>

</body>
</html>
