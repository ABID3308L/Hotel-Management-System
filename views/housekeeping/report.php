<!DOCTYPE html>
<html>
 <head>
  <title>Daily Report Form</title>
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
     <a class="role-nav-link" href="history.html">
      History
     </a>
     <a class="role-nav-link current" href="report.html">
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
       <legend>Daily Report Form</legend>
       <table cellpadding="3">
        <tr>
         <td>
          <label for="report_date">Report Date</label>
         </td>
         <td>
          <input id="report_date" name="report_date" type="date"/>
          <span class="error" id="report_dateError"></span>
         </td>
        </tr>
        <tr>
         <td>
          <label for="tasks_assigned">Tasks Assigned</label>
         </td>
         <td>
          <input id="tasks_assigned" name="tasks_assigned" type="number" min="0" step="1"/>
          <span class="error" id="tasks_assignedError"></span>
         </td>
        </tr>
        <tr>
         <td>
          <label for="completed_tasks">Completed Tasks</label>
         </td>
         <td>
          <input id="completed_tasks" name="completed_tasks" type="number" min="0" step="1"/>
          <span class="error" id="completed_tasksError"></span>
         </td>
        </tr>
        <tr>
         <td>
          <label for="pending_tasks">Pending Tasks</label>
         </td>
         <td>
          <input id="pending_tasks" name="pending_tasks" type="number" min="0" step="1"/>
          <span class="error" id="pending_tasksError"></span>
         </td>
        </tr>
        <tr>
         <td>
          <label for="rooms_ready">Rooms Ready for Check-in</label>
         </td>
         <td>
          <input id="rooms_ready" name="rooms_ready" type="number" min="0" step="1"/>
          <span class="error" id="rooms_readyError"></span>
         </td>
        </tr>
        <tr>
         <td>
         </td>
         <td>
          <input type="submit" value="View Report"/>
         </td>
        </tr>
       </table>
      </fieldset>
     </td>
    </tr>
   </table>
  </form>
<?php echo $formResult ?? ''; ?>

  <script src="js/report.js"></script>


    <footer>
        <p>&copy; 2026 Hotel Relax. All rights reserved. | Developed by ABID</p>
    </footer>

</body>
</html>
