<!DOCTYPE html>
<head>
 <link href="admin.css?v=20261220" rel="stylesheet"/>
 <title>Add / Edit Physical Room Form</title>
<style>

.admin-results {width:95%;max-width:1500px;margin:30px auto;color:midnightblue;text-align:left;font-family:Arial,sans-serif;font-size:16px;}
.admin-results h2 {font-size:26px;margin:0 0 18px;}
.admin-table-wrap {width:100%;overflow-x:auto;border:1px solid #b8cce5;border-radius:6px;background:#fff;}
.admin-record-table {width:100%;min-width:900px;border-collapse:collapse;background:#fff;margin:0;table-layout:auto;}
.admin-record-table th,.admin-record-table td {padding:16px 12px;border:1px solid #b8cce5;text-align:left;vertical-align:middle;font-size:16px;line-height:1.4;}
.admin-record-table th {background:#164b40;color:#fff;white-space:nowrap;font-weight:bold;}
.admin-record-table td {background:#fff;color:midnightblue;overflow-wrap:anywhere;}
.admin-action-cell {white-space:nowrap;min-width:90px;}
.admin-results .admin-view-button {display:inline-block;background:#64748b;color:#fff;border:0;border-radius:5px;padding:9px 14px;cursor:pointer;font:inherit;margin:0;}
.admin-results .admin-view-button:hover {background:#334155;}
.admin-record-dialog {white-space:normal;width:min(560px,90vw);max-height:85vh;overflow:auto;border:1px solid #b8cce5;border-radius:8px;padding:24px;color:midnightblue;background:white;}
.admin-record-dialog::backdrop {background:rgba(0,0,0,.45);}
.admin-record-dialog dt {font-weight:bold;margin-top:10px;}
.admin-record-dialog dd {margin:4px 0;overflow-wrap:anywhere;}

</style>
</head>
<body>
 <div class="role-navigation extracted-inline-1">
  <div class="role-navigation-inner">
   <a class="role-home-link" href="index.html">
    Hotel Relex Home
   </a>
   <nav aria-label="Role pages" class="role-navigation-links">
    <a class="role-nav-link" href="Admin - Add  Edit Booking Form.html">
     Manage Bookings
    </a>
    <a class="role-nav-link" href="Admin - Add  Edit Guest Profile Form.html">
     Guest Profiles
    </a>
    <a class="role-nav-link current" href="Admin - Add  Edit Physical Room Form.html">
     Physical Rooms
    </a>
    <a class="role-nav-link" href="Admin - Add  Edit Room Type &amp; Amenities Form.html">
     Room Types
    </a>
    <a class="role-nav-link" href="Admin - Add  Edit Staff Member &amp; Role Form.html">
     Staff &amp; Roles
    </a>
    <a class="role-nav-link" href="Admin - Broadcast Announcement Form.html">
     Announcements
    </a>
    <a class="role-nav-link" href="Admin - Financial Revenue Report Filter Form.html">
     Revenue Reports
    </a>
    <a class="role-nav-link" href="Admin - Seasonal Pricing Rule Form.html">
     Seasonal Pricing
    </a>
    <a class="role-nav-link" href="Admin - Service &amp; Maintenance Dispatch Form.html">
     Maintenance Dispatch
    </a>
     <a class="role-nav-link logout-link" href="../logout.html" title="Logout from your account">Logout</a>
    </nav>
  </div>
 </div>
 <form id="adminForm" class="extracted-inline-2" novalidate method="post" action="">
  <table align="center" border="1">
   <tr>
    <td>
     <fieldset>
      <legend>Physical Room Form</legend>
      <table>
       <tr>
        <td>
         <label for="roomNumber">Room Number</label>
        </td>
        <td>
         <input id="roomNumber" name="room_number" type="text"/>
         <span class="error" id="roomNumberError"></span>
        </td>
       </tr>
       <tr>
        <td>
         <label for="floor">Floor Number</label>
        </td>
        <td>
         <input id="floor" name="floor" type="number" min="0" step="1"/>
         <span class="error" id="floorError"></span>
        </td>
       </tr>
       <tr>
        <td>
         <label for="roomType">Room Type Category</label>
        </td>
        <td>
            <select id="roomType" name="room_type_id"><option value="">Select a Room Type...</option><?php adminOptions("type"); ?></select>
            <span class="error" id="roomTypeError"></span>
        </td>
       </tr>
       <tr>
        <td>
         <label for="roomStatus">Operational Status</label>
        </td>
        <td>
         <select id="roomStatus" name="status">
          <option selected="" value="available">Available (Clean)</option>
          <option value="occupied">Occupied</option>
          <option value="dirty">Dirty</option>
          <option value="maintenance">Maintenance</option>
          <option value="blocked">Blocked</option>
         </select>
        </td>
       </tr>
       <tr>
        <td>
         <label for="roomNotes">Notes / Remarks</label>
        </td>
        <td>
         <textarea id="roomNotes" name="notes">
                                    </textarea>
        </td>
       </tr>
       <tr>
        <td align="center">
         <button name="save_room" type="submit">Save Room Details</button>
         <button type="reset">Reset</button>
        </td>
       </tr>
      </table>
     </fieldset>
    </td>
   </tr>
  </table>
 </form>
<?php echo $formResult ?? ''; adminRecordList($route); ?>

 <script src="js/physical_room.js"></script>


    <footer>
        <p>&copy; 2026 Hotel Relax. All rights reserved. | Developed by SHAHADAT</p>
    </footer>

</body>
