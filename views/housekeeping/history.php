<!DOCTYPE html>
<html>
 <head>
  <title>History Form</title>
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
     <a class="role-nav-link" href="schedule.html">
      Schedule
     </a>
     <a class="role-nav-link" href="maintenance.html">
      Maintenance
     </a>
     <a class="role-nav-link current" href="history.html">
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
       <legend>Task History Form</legend>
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
          <label for="task_type">Task Type</label>
         </td>
         <td>
          <select id="task_type" name="task_type">
          <span class="error" id="task_typeError"></span>
           <option selected="" value="">All Task Types</option>
           <option value="cleaning">Cleaning</option>
           <option value="inspection">Inspection</option>
           <option value="maintenance">Maintenance</option>
          </select>
         </td>
        </tr>
        <tr>
         <td>
          <label for="scheduled_date">Scheduled Date</label>
         </td>
         <td>
          <input id="scheduled_date" name="scheduled_date" type="date"/>
          <span class="error" id="scheduled_dateError"></span>
         </td>
        </tr>
        <tr>
         <td>
          <label for="priority">Priority</label>
         </td>
         <td>
          <select id="priority" name="priority">
          <span class="error" id="priorityError"></span>
           <option selected="" value="">All Priorities</option>
           <option value="normal">Normal</option>
           <option value="urgent">Urgent</option>
          </select>
         </td>
        </tr>
        <tr>
         <td>
          <label for="status">Status</label>
         </td>
         <td>
          <select id="status" name="status">
          <span class="error" id="statusError"></span>
           <option selected="" value="">All Statuses</option>
           <option value="pending">Pending</option>
           <option value="in_progress">In Progress</option>
           <option value="done">Done</option>
          </select>
         </td>
        </tr>
        <tr>
         <td>
         </td>
         <td>
          <input type="submit" value="Search"/>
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

  <script src="js/history.js"></script>


    <footer>
        <p>&copy; 2026 Hotel Relax. All rights reserved. | Developed by ABID</p>
    </footer>

</body>
</html>
