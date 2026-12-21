<!DOCTYPE html>
<html>
 <head>
  <title>Manage Tasks Form</title>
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
     <a class="role-nav-link current" href="tasks.html">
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
       <legend>Manage Tasks Form</legend>
       <table cellpadding="3">
        <tr>
         <td>
          <label for="room_id">Room Number</label>
         </td>
         <td>
          <select id="room_id" name="room_id">
           <option selected="" value="">Select room...</option>
<?php adminOptions("room"); ?>
</select>
          <span class="error" id="room_idError"></span>
         </td>
        </tr>
        <tr>
         <td>
          <label for="task_type">Task Type</label>
         </td>
         <td>
          <select id="task_type" name="task_type">
          <span class="error" id="task_typeError"></span>
           <option selected="" value="cleaning">Routine Cleaning</option>
           <option value="inspection">Supervisor Inspection</option>
           <option value="deep_cleaning">Deep Sanitization</option>
          </select>
         </td>
        </tr>
        <tr>
         <td>
          <label for="priority">Priority Level</label>
         </td>
         <td>
          <select id="priority" name="priority">
          <span class="error" id="priorityError"></span>
           <option selected="" value="normal">Normal</option>
           <option value="urgent">Urgent</option>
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
          <label for="assigned_to">Assigned Housekeeper</label>
         </td>
         <td>
          <select id="assigned_to" name="assigned_to">
           <option selected="" value="">Auto-assign or Unassigned</option>
<?php adminOptions("housekeeper"); ?>
</select>
         </td>
        </tr>
        <tr>
         <td>
          <label for="notes">Instructions / Notes</label>
         </td>
         <td>
          <textarea cols="30" id="notes" name="notes" rows="3">
                                        </textarea>
         </td>
        </tr>
        <tr>
         <td>
         </td>
         <td>
          <input type="submit" value="Assign Task"/>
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

  <script src="js/tasks.js"></script>


    <footer>
        <p>&copy; 2026 Hotel Relax. All rights reserved. | Developed by ABID</p>
    </footer>

</body>
</html>
