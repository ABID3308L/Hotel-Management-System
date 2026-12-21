<!DOCTYPE html>
<html>
 <head>
  <title>Supervisor Profile Form</title>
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
     <a class="role-nav-link" href="report.html">
      Reports
     </a>
     <a class="role-nav-link current" href="profile.html">
      Profile
     </a>
     <a class="role-nav-link logout-link" href="../logout.html" title="Logout from your account">Logout</a>
    </nav>
   </div>
  </div>
  <form id="housekeepingForm" novalidate method="post" action="" enctype="multipart/form-data">
   <table align="center" border="1">
    <tr>
     <td>
      <fieldset>
       <legend>Supervisor Profile Form</legend>
       <table cellpadding="3">
        <tr>
         <td>
          <label for="profile_pic">Profile Avatar Image</label>
         </td>
         <td>
          <input id="profile_pic" name="profile_pic" type="file"/>
         </td>
        </tr>
        <tr>
         <td>
          <label for="name">Full Name</label>
         </td>
         <td>
          <input id="name" name="name" type="text"/>
          <span class="error" id="nameError"></span>
         </td>
        </tr>
        <tr>
         <td>
          <label for="email">Email Address</label>
         </td>
         <td>
          <input id="email" name="email" type="email"/>
          <span class="error" id="emailError"></span>
         </td>
        </tr>
        <tr>
         <td>
          <label for="phone">Phone Number</label>
         </td>
         <td>
          <input id="phone" name="phone" type="tel"/>
          <span class="error" id="phoneError"></span>
         </td>
        </tr>
        <tr>
         <td>
          <label for="new_password">New Password</label>
         </td>
         <td>
          <input id="new_password" name="new_password" type="password"/>
          <span class="error" id="new_passwordError"></span>
         </td>
        </tr>
        <tr>
         <td>
         </td>
         <td>
          <input type="submit" value="Save Changes"/>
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

  <script src="js/profile.js"></script>


    <footer>
        <p>&copy; 2026 Hotel Relax. All rights reserved. | Developed by ABID</p>
    </footer>

</body>
</html>
