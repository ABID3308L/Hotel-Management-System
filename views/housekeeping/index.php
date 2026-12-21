<!DOCTYPE html>
<html lang="en">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>Housekeeping Portal | Hotel Relex</title>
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
     <a class="role-nav-link" href="profile.html">
      Profile
     </a>
     <a class="role-nav-link logout-link" href="../logout.html" title="Logout from your account">Logout</a>
    </nav>
   </div>
  </div>
  <main class="container">
   <?php echo $formResult ?? ''; ?>
   <h2 class="section-heading">Your Pages</h2>
   <section class="page-links">
    <a class="page-card" href="rooms.html">
     <span class="arrow">↗</span>
     <strong>Rooms</strong>
     <span>Open Rooms page</span>
    </a>
    <a class="page-card" href="tasks.html">
     <span class="arrow">↗</span>
     <strong>Tasks</strong>
     <span>Open Tasks page</span>
    </a>
    <a class="page-card" href="schedule.html">
     <span class="arrow">↗</span>
     <strong>Schedule</strong>
     <span>Open Schedule page</span>
    </a>
    <a class="page-card" href="maintenance.html">
     <span class="arrow">↗</span>
     <strong>Maintenance</strong>
     <span>Open Maintenance page</span>
    </a>
    <a class="page-card" href="history.html">
     <span class="arrow">↗</span>
     <strong>History</strong>
     <span>Open History page</span>
    </a>
    <a class="page-card" href="report.html">
     <span class="arrow">↗</span>
     <strong>Reports</strong>
     <span>Open Reports page</span>
    </a>
    <a class="page-card" href="profile.html">
     <span class="arrow">↗</span>
     <strong>Profile</strong>
     <span>Open Profile page</span>
    </a>
   </section>
  </main>

 

    <footer>
        <p>&copy; 2026 Hotel Relax. All rights reserved. | Developed by ABID</p>
    </footer>

</body>
</html>
