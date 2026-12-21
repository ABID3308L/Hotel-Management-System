<!DOCTYPE html>
<html>
 <head>
  <title>Maintenance Reports Form</title>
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
     <a class="role-nav-link current" href="maintenance.html">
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
       <legend>Maintenance Reports Form</legend>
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
          <label for="severity">Defect Severity</label>
         </td>
         <td>
          <select id="severity" name="severity">
          <span class="error" id="severityError"></span>
           <option value="low">Low (Light bulb)</option>
           <option selected="" value="medium">Medium (AC filter)</option>
           <option value="high">High (Broken lock, leak)</option>
          </select>
         </td>
        </tr>
        <tr>
         <td>
          <label for="description">Issue Description</label>
         </td>
         <td>
          <textarea cols="30" id="description" name="description" rows="3">
                                        </textarea>
          <span class="error" id="descriptionError"></span>
         </td>
        </tr>
        <tr>
         <td>
          <label for="status">Report Status</label>
         </td>
         <td>
          <select id="status" name="status">
           <option selected="" value="open">Open / Pending</option>
           <option value="in_progress">In Progress</option>
           <option value="resolved">Resolved</option>
          </select>
         </td>
        </tr>
        <tr>
         <td>
         </td>
         <td>
          <input type="submit" value="Report Maintenance Issue"/>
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

  <script src="js/maintenance.js"></script>


    <footer>
        <p>&copy; 2026 Hotel Relax. All rights reserved. | Developed by ABID</p>
    </footer>

</body>
</html>
