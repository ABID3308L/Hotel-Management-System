<!DOCTYPE html>
<head>
<link rel="stylesheet" href="css/receptionist.css">

 <title>Billing Payment Form</title>
</head>
<body>
 <div class="role-navigation extracted-inline-1">
  <div class="role-navigation-inner">
   <a class="role-home-link" href="index.html">
    Hotel Relax Home
   </a>
   <nav aria-label="Role pages" class="role-navigation-links">
    <a class="role-nav-link" href="Receptionist - Guest Registration Form.html">
     Guest Registration
    </a>
    <a class="role-nav-link" href="Receptionist - Guest Check-in & Room Assignment Form.html">
     Guest Check-in
    </a>
    <a class="role-nav-link" href="Receptionist - Guest Checkout & Clearance Form.html">
     Guest Checkout
    </a>
    <a class="role-nav-link" href="Receptionist - Walk-in Guest & Immediate Check-in Form.html">
     Walk-in Guest
    </a>
    <a class="role-nav-link" href="Receptionist - Modify Booking Schedule Form.html">
     Modify Booking
    </a>
    <a class="role-nav-link current" href="Receptionist - Billing Payment & Loyalty Redemption Form.html">
     Billing &amp; Payment
    </a>
    <a class="role-nav-link" href="Receptionist - Live Room Status Board Form.html">
     Live Room Status
    </a>
    <a class="role-nav-link" href="Receptionist - Service Request Status Update Form.html">
     Service Request Status
    </a>
     <a class="role-nav-link logout-link" href="../logout.html" title="Logout from your account">Logout</a>
    </nav>
  </div>
 </div>
 <form id="receptionistForm" novalidate class="extracted-inline-2" method="post" action="">
  <table align="center" border="1">
   <tr>
    <td>
     <fieldset>
      <legend>Billing Payment</legend>
      <table>
       <tr>
        <td>
         <label for="pay_billing_id">Billing Reference ID</label>
        </td>
        <td>
         <input id="pay_billing_id" name="billing_id" type="text"/>
         <span class="validation-error" id="pay_billing_idError"></span>
        </td>
       </tr>
       <tr>
        <td>
         <label for="payment_method">Payment Method</label>
        </td>
        <td>
         <select id="payment_method" name="payment_method">
          <option selected="" value="">Please select one</option>
          <option value="cash">Cash</option>
          <option value="card">Credit/Debit Card</option>
          <option value="bkash">Bkash Online</option>
          <option value="bank">Direct Bank Transfer</option>
         </select>
          <span class="validation-error" id="payment_methodError"></span>
        </td>
       </tr>
       <tr>
        <td>
         <label for="amount_tendered">Amount Paid ($)</label>
        </td>
        <td>
         <input id="amount_tendered" name="amount" type="number" min="0.01" step="0.01"/>
         <span class="validation-error" id="amount_tenderedError"></span>
        </td>
       </tr>
       <tr>
        <td align="center">
         <button type="submit">Confirm Payment</button>
        </td>
       </tr>
      </table>
     </fieldset>
    </td>
   </tr>
  </table>
 </form>
<?php echo $formResult ?? ''; ?>

 <script src="js/billing_payment.js"></script>


    <footer>
        <p>&copy; 2026 Hotel Relax. All rights reserved. | Developed by ANKON</p>
    </footer>

</body>
