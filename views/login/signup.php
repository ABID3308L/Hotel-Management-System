<?php ob_start(); if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Relex | Guest Sign Up</title>
    <link rel="stylesheet" href="login.css">
    <link rel="stylesheet" href="signup.css">
</head>
<body>
    <main class="login-card signup-card">
        
        <h1>Guest Sign Up</h1>
    
        <form id="signupForm" action="" method="post">
            <table align="center">
                <tr>
                    <td>
                        <fieldset>
                            <legend>Guest Registration Form</legend>

                            <table class="signup-table">
                                <tr>
                                    <td>
                                        <label for="fullName">Full Name</label>
                                    </td>
                                    <td>
                                        <input type="text" id="fullName" name="fullName">
                                        <span class="field-error" id="nameError"></span>
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <label for="email">Email Address</label>
                                    </td>
                                    <td>
                                        <input type="email" id="email" name="email">
                                        <span class="field-error" id="emailError"></span>
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <label for="username">Username</label>
                                    </td>
                                    <td>
                                        <input type="text" id="username" name="username">
                                        <span class="field-error" id="usernameError"></span>
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <label for="phone">Phone Number</label>
                                    </td>
                                    <td>
                                        <input type="tel" id="phone" name="phone">
                                        <span class="field-error" id="phoneError"></span>
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <label for="password">Password</label>
                                    </td>
                                    <td>
                                        <input type="password" id="password" name="password">
                                        <span class="field-error" id="passwordError"></span>
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <label for="confirmPassword">Confirm Password</label>
                                    </td>
                                    <td>
                                        <input type="password" id="confirmPassword" name="confirmPassword">
                                        <span class="field-error" id="confirmPasswordError"></span>
                                    </td>
                                </tr>

                                <tr>
                                    <td colspan="2" align="center">
                                        <label class="terms">
                                            <input type="checkbox" id="terms" name="terms" value="yes">
                                            I agree to the terms and conditions
                                        <span class="field-error" id="termsError"></span>
                                        </label>
                                    </td>
                                </tr>

                                <tr>
                                    <td colspan="2" align="center">
                                        <button class="submit" type="submit">Create Guest Account</button>
                                        <button class="clear-button" type="reset">Clear</button>
                                    </td>
                                </tr>
                            </table>
                        </fieldset>
                    </td>
                </tr>
            </table>

            <div class="error" id="error"></div>
           
        </form>
<?php echo $formResult ?? ''; ?>


        <a class="back" href="index.html">Already have an account? Sign In</a>
        <p class="note">Guest registration is available for Guest accounts only.</p>
    </main>
    <script src="login.js"></script>


    <footer>
        <p>&copy; 2026 Hotel Relax. All rights reserved.</p>
    </footer>

</body>
</html>
