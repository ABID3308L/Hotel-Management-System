<?php ob_start(); if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>Hotel Relex | Login</title>
  <link href="login.css" rel="stylesheet"/>
 </head>
 <body>
  <main class="login-card">
   <h1>Welcome </h1>
   <div class="brand">
    Hotel Relex
   </div>
   
   <form id="loginForm" method="post" action="">
    <label for="role">Select Your Role</label>
    <select id="role" name="role">
     <option value="">-- Select Role --</option>
     <option value="admin">Admin</option>
     <option value="guest">Guest</option>
     <option value="receptionist">Receptionist</option>
     <option value="housekeeping">Housekeeping</option>
    </select>
    <label for="username">Username or Email Address</label>
    <input autocomplete="username" id="username" name="username" placeholder="Enter your username" type="text"/>
    <label for="password">Password</label>
    <input autocomplete="current-password" id="password" name="password" placeholder="Enter your password" type="password"/>
    <label class="remember"><input name="remember" type="checkbox"/> Remember me </label>
    <button class="submit" type="submit">Sign In</button>
    <div class="error" id="error" role="alert"></div>
   </form>
<?php echo $formResult ?? ''; ?>

   <a class="back" href="signup.html">New Guest? Create an Account</a>
  </main>
  <script src="login.js"></script>
 

    <footer>
        <p>&copy; 2026 Hotel Relax. All rights reserved.</p>
    </footer>

</body>
</html>
