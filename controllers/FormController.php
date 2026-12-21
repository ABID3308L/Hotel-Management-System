<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Activity.php';
require_once __DIR__ . '/../models/Booking.php';
/**
 * Handles server-side validation for the Hotel Relax forms.
 * Validation is kept in the controller, following the instructor's MVC example.
 */
function handleFormController($route) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            if (!empty($_SESSION['hotel_relax_flash_message'])) {
                $flashMessage = $_SESSION['hotel_relax_flash_message'];
                unset($_SESSION['hotel_relax_flash_message']);
                return '<p class="database-success">' . htmlspecialchars($flashMessage, ENT_QUOTES, 'UTF-8') . '</p>';
            }
            return '';
        }
        if ($route === 'admin/Admin - Financial Revenue Report Filter Form.html') {
            require_once __DIR__ . '/../models/Admin.php';
            require_once __DIR__ . '/../views/helpers.php';
            $period = $_POST['period'] ?? 'this_month';
            $startDate = $_POST['start_date'] ?? '';
            $endDate = $_POST['end_date'] ?? '';
            $report = getRevenueReportData($period, $startDate, $endDate);
            return renderRevenueReport($report);
        }
        if (in_array($route, ['housekeeping/history.html', 'housekeeping/rooms.html'], true)) {
            require_once __DIR__ . '/../models/Admin.php';
            require_once __DIR__ . '/../views/helpers.php';
            $result = getSearchResultsData($route, $_POST);
            return renderSearchResults($result);
        }
        $currentUserId = isset($_SESSION['hotel_relax_user_id']) ? (int)$_SESSION['hotel_relax_user_id'] : null;
        ob_start();
        switch ($route) {
            case 'housekeeping/profile.html':
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $profile_pic = trim($_POST['profile_pic'] ?? "");
                    $name = trim($_POST['name'] ?? "");
                    $email = trim($_POST['email'] ?? "");
                    $phone = trim($_POST['phone'] ?? "");
                    $new_password = trim($_POST['new_password'] ?? "");
                
                    if (empty($name) || empty($email) || empty($phone)) {
                        echo "All required fields must be filled in.";
                    }
                    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        echo "Invalid email format.";
                    }
                    elseif (!preg_match("/^[0-9]{11}$/", $phone)) {
                        echo "Phone number must be exactly 11 digits.";
                    }
                    elseif ($new_password != "" && strlen($new_password) < 6) {
                        echo "New password must be at least 6 characters.";
                    }
                    elseif (!empty($_FILES["profile_pic"]["name"]) && (!isset($_FILES["profile_pic"]["tmp_name"]) || !is_uploaded_file($_FILES["profile_pic"]["tmp_name"]) || getimagesize($_FILES["profile_pic"]["tmp_name"]) == false)) {
                        echo "Please select a valid profile image.";
                    }
                    elseif (!empty($_FILES["profile_pic"]["name"]) && $_FILES["profile_pic"]["size"] > 2097152) {
                        echo "Profile image must be 2 MB or smaller.";
                    }
                    else {
                        echo "Form submitted successfully.<br>";
                        echo "Full Name: " . htmlspecialchars($name) . "<br>";
                        echo "Email Address: " . htmlspecialchars($email) . "<br>";
                        echo "Phone Number: " . htmlspecialchars($phone) . "<br>";
                    }
                }
                break;
            case 'housekeeping/schedule.html':
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $schedule_date = trim($_POST['schedule_date'] ?? "");
                    $room_number = trim($_POST['room_number'] ?? "");
                    $guest_name = trim($_POST['guest_name'] ?? "");
                    $checkout_time = trim($_POST['checkout_time'] ?? "");
                    $checkin_time = trim($_POST['checkin_time'] ?? "");
                    $cleaning_status = trim($_POST['cleaning_status'] ?? "");
                
                    if (empty($schedule_date) || empty($room_number) || empty($guest_name) || empty($checkout_time) || empty($checkin_time) || empty($cleaning_status)) {
                        echo "All required fields must be filled in.";
                    }
                    elseif ($schedule_date !== "" && (!preg_match("/^\\d{4}-\\d{2}-\\d{2}$/", $schedule_date) || !checkdate((int)substr($schedule_date, 5, 2), (int)substr($schedule_date, 8, 2), (int)substr($schedule_date, 0, 4)))) {
                        echo "Enter a valid schedule date.";
                    }
                    else {
                        echo "Form submitted successfully.<br>";
                        echo "Schedule Date: " . htmlspecialchars($schedule_date) . "<br>";
                        echo "Room Number: " . htmlspecialchars($room_number) . "<br>";
                        echo "Guest Name: " . htmlspecialchars($guest_name) . "<br>";
                        echo "Check-out Time: " . htmlspecialchars($checkout_time) . "<br>";
                        echo "Check-in Time: " . htmlspecialchars($checkin_time) . "<br>";
                        echo "Cleaning Status: " . htmlspecialchars($cleaning_status) . "<br>";
                    }
                }
                break;
            case 'housekeeping/tasks.html':
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $room_id = trim($_POST['room_id'] ?? "");
                    $task_type = trim($_POST['task_type'] ?? "");
                    $priority = trim($_POST['priority'] ?? "");
                    $scheduled_date = trim($_POST['scheduled_date'] ?? "");
                    $assigned_to = trim($_POST['assigned_to'] ?? "");
                    $notes = trim($_POST['notes'] ?? "");
                
                    if (empty($room_id) || empty($task_type) || empty($priority) || empty($scheduled_date)) {
                        echo "All required fields must be filled in.";
                    }
                    elseif ($scheduled_date !== "" && (!preg_match("/^\\d{4}-\\d{2}-\\d{2}$/", $scheduled_date) || !checkdate((int)substr($scheduled_date, 5, 2), (int)substr($scheduled_date, 8, 2), (int)substr($scheduled_date, 0, 4)))) {
                        echo "Enter a valid scheduled date.";
                    }
                    else {
                        echo "Form submitted successfully.<br>";
                        echo "Room Number: " . htmlspecialchars($room_id) . "<br>";
                        echo "Task Type: " . htmlspecialchars($task_type) . "<br>";
                        echo "Priority Level: " . htmlspecialchars($priority) . "<br>";
                        echo "Scheduled Date: " . htmlspecialchars($scheduled_date) . "<br>";
                        echo "Assigned Housekeeper: " . htmlspecialchars($assigned_to) . "<br>";
                        echo "Instructions / Notes: " . htmlspecialchars($notes) . "<br>";
                    }
                }
                break;
            case 'housekeeping/report.html':
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $report_date = trim($_POST['report_date'] ?? "");
                    $tasks_assigned = trim($_POST['tasks_assigned'] ?? "");
                    $completed_tasks = trim($_POST['completed_tasks'] ?? "");
                    $pending_tasks = trim($_POST['pending_tasks'] ?? "");
                    $rooms_ready = trim($_POST['rooms_ready'] ?? "");
                
                    if (empty($report_date) || $tasks_assigned === "" || $completed_tasks === "" || $pending_tasks === "" || $rooms_ready === "") {
                        echo "All required fields must be filled in.";
                    }
                    elseif ($report_date !== "" && (!preg_match("/^\\d{4}-\\d{2}-\\d{2}$/", $report_date) || !checkdate((int)substr($report_date, 5, 2), (int)substr($report_date, 8, 2), (int)substr($report_date, 0, 4)))) {
                        echo "Enter a valid report date.";
                    }
                    elseif (filter_var($tasks_assigned, FILTER_VALIDATE_INT) === false || $tasks_assigned < 0) {
                        echo "Tasks assigned must be a valid number.";
                    }
                    elseif (filter_var($completed_tasks, FILTER_VALIDATE_INT) === false || $completed_tasks < 0) {
                        echo "Completed tasks must be a valid number.";
                    }
                    elseif (filter_var($pending_tasks, FILTER_VALIDATE_INT) === false || $pending_tasks < 0) {
                        echo "Pending tasks must be a valid number.";
                    }
                    elseif (filter_var($rooms_ready, FILTER_VALIDATE_INT) === false || $rooms_ready < 0) {
                        echo "Rooms ready must be a valid number.";
                    }
                    else {
                        echo "Form submitted successfully.<br>";
                        echo "Report Date: " . htmlspecialchars($report_date) . "<br>";
                        echo "Tasks Assigned: " . htmlspecialchars($tasks_assigned) . "<br>";
                        echo "Completed Tasks: " . htmlspecialchars($completed_tasks) . "<br>";
                        echo "Pending Tasks: " . htmlspecialchars($pending_tasks) . "<br>";
                        echo "Rooms Ready for Check-in: " . htmlspecialchars($rooms_ready) . "<br>";
                    }
                }
                break;
            case 'housekeeping/maintenance.html':
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $room_id = trim($_POST['room_id'] ?? "");
                    $severity = trim($_POST['severity'] ?? "");
                    $description = trim($_POST['description'] ?? "");
                    $status = trim($_POST['status'] ?? "");
                
                    if (empty($room_id) || empty($severity) || empty($description) || empty($status)) {
                        echo "All required fields must be filled in.";
                    }
                    else {
                        echo "Form submitted successfully.<br>";
                        echo "Room Number: " . htmlspecialchars($room_id) . "<br>";
                        echo "Defect Severity: " . htmlspecialchars($severity) . "<br>";
                        echo "Issue Description: " . htmlspecialchars($description) . "<br>";
                        echo "Report Status: " . htmlspecialchars($status) . "<br>";
                    }
                }
                break;
            case 'Receptionist/Receptionist - Guest Registration Form.html':
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $name = trim($_POST['name'] ?? "");
                    $email = trim($_POST['email'] ?? "");
                    $username = trim($_POST['username'] ?? "");
                    $phone = trim($_POST['phone'] ?? "");
                    $nationality = trim($_POST['nationality'] ?? "");
                    $national_id = trim($_POST['national_id'] ?? "");
                
                    if (empty($name) || empty($email) || empty($username) || empty($phone) || empty($nationality) || empty($national_id)) {
                        echo "All required fields must be filled in.";
                    }
                    elseif (!preg_match("/^[A-Za-z .\'-]{2,60}$/", $name)) {
                        echo "Enter a valid guest name.";
                    }
                    elseif (!preg_match("/^[A-Za-z0-9_.-]{3,20}$/", $username)) {
                        echo "Username must be 3 to 20 characters and use letters, numbers, dot, underscore or hyphen.";
                    }
                    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        echo "Invalid email format.";
                    }
                    elseif (!preg_match("/^[0-9]{11}$/", $phone)) {
                        echo "Phone number must be exactly 11 digits.";
                    }
                    elseif (strlen($national_id) < 5 || strlen($national_id) > 25) {
                        echo "National ID / Passport must be 5 to 25 characters.";
                    }
                    else {
                        try {
                            $guestSaved = saveGuestRegistration($name, $email, $phone, $nationality, $national_id);
                            if (!$guestSaved) {
                                echo "Guest could not be saved. Check database connection and duplicate details.";
                                break;
                            }
                            saveActivity('receptionist', $route, $_POST, $currentUserId);
                            $_SESSION['guest_registration_success'] = "Guest registration completed successfully. Guest information saved to database. You can now continue with Guest Check-in.";
                            ob_clean();
                            header("Location: ../Receptionist/Receptionist%20-%20Guest%20Check-in%20%26%20Room%20Assignment%20Form.html");
                            exit;
                        } catch (Throwable $e) { echo "Guest could not be saved. Check database connection and duplicate details."; }
                    }
                }
                break;
            case 'Receptionist/Receptionist - Guest Checkout & Clearance Form.html':
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $booking_id = trim($_POST['booking_id'] ?? "");
                    $room_number = trim($_POST['room_number'] ?? "");
                    $keys_returned = isset($_POST['keys_returned']);
                    $minibar_settled = isset($_POST['minibar_settled']);
                
                    if (empty($booking_id) || empty($room_number) || !$keys_returned || !$minibar_settled) {
                        echo "All required fields must be filled in.";
                    }
                    else {
                        echo "Form submitted successfully.<br>";
                        echo "Active Booking ID: " . htmlspecialchars($booking_id) . "<br>";
                        echo "Room Number: " . htmlspecialchars($room_number) . "<br>";
                    }
                }
                break;
            case 'Receptionist/Receptionist - Service Request Status Update Form.html':
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $id = trim($_POST['id'] ?? "");
                    $status = trim($_POST['status'] ?? "");
                
                    if (empty($id) || empty($status)) {
                        echo "All required fields must be filled in.";
                    }
                    else {
                        echo "Form submitted successfully.<br>";
                        echo "Request Ticket ID: " . htmlspecialchars($id) . "<br>";
                        echo "Update Progress Status: " . htmlspecialchars($status) . "<br>";
                    }
                }
                break;
            case 'Receptionist/Receptionist - Walk-in Guest & Immediate Check-in Form.html':
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $name = trim($_POST['name'] ?? "");
                    $email = trim($_POST['email'] ?? "");
                    $phone = trim($_POST['phone'] ?? "");
                    $national_id = trim($_POST['national_id'] ?? "");
                    $nationality = trim($_POST['nationality'] ?? "");
                    $username = trim($_POST['username'] ?? "");
                    $checkin_date = trim($_POST['checkin_date'] ?? "");
                    $checkout_date = trim($_POST['checkout_date'] ?? "");
                    $num_guests = trim($_POST['num_guests'] ?? "");
                    $room_type_id = trim($_POST['room_type_id'] ?? "");
                    $room_id = trim($_POST['room_id'] ?? "");
                    $special_requests = trim($_POST['special_requests'] ?? "");
                
                    if (empty($name) || empty($email) || empty($phone) || empty($national_id) || empty($nationality) || empty($username) || empty($checkin_date) || empty($checkout_date) || empty($num_guests) || empty($room_type_id) || empty($room_id)) {
                        echo "All required fields must be filled in.";
                    }
                    elseif ($checkout_date !== "" && (!preg_match("/^\\d{4}-\\d{2}-\\d{2}$/", $checkout_date) || !checkdate((int)substr($checkout_date, 5, 2), (int)substr($checkout_date, 8, 2), (int)substr($checkout_date, 0, 4)))) {
                        echo "Enter a valid checkout date.";
                    }
                    elseif ($checkin_date !== "" && (!preg_match("/^\\d{4}-\\d{2}-\\d{2}$/", $checkin_date) || !checkdate((int)substr($checkin_date, 5, 2), (int)substr($checkin_date, 8, 2), (int)substr($checkin_date, 0, 4)))) {
                        echo "Enter a valid checkin date.";
                    }
                    elseif (!preg_match("/^[A-Za-z .\'-]{2,60}$/", $name)) {
                        echo "Enter a valid guest name.";
                    }
                    elseif (!preg_match("/^[A-Za-z0-9_.-]{3,20}$/", $username)) {
                        echo "Username must be 3 to 20 characters and use letters, numbers, dot, underscore or hyphen.";
                    }
                    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        echo "Invalid email format.";
                    }
                    elseif (!preg_match("/^[0-9]{11}$/", $phone)) {
                        echo "Phone number must be exactly 11 digits.";
                    }
                    elseif ($checkout_date <= $checkin_date) {
                        echo "Check-out date must be after check-in date.";
                    }
                    elseif (filter_var($num_guests, FILTER_VALIDATE_INT) === false || $num_guests < 1) {
                        echo "Number of guests must be at least 1.";
                    }
                    elseif (strlen($national_id) < 5 || strlen($national_id) > 25) {
                        echo "National ID / Passport must be 5 to 25 characters.";
                    }
                    else {
                        echo "Form submitted successfully.<br>";
                        echo "Guest Full Name: " . htmlspecialchars($name) . "<br>";
                        echo "Email Address: " . htmlspecialchars($email) . "<br>";
                        echo "Phone Number: " . htmlspecialchars($phone) . "<br>";
                        echo "National ID / Passport: " . htmlspecialchars($national_id) . "<br>";
                        echo "Nationality: " . htmlspecialchars($nationality) . "<br>";
                        echo "Guest Portal Username: " . htmlspecialchars($username) . "<br>";
                        echo "Check-in Date: " . htmlspecialchars($checkin_date) . "<br>";
                        echo "Check-out Date: " . htmlspecialchars($checkout_date) . "<br>";
                        echo "Total Guests: " . htmlspecialchars($num_guests) . "<br>";
                        echo "Selected Room Type: " . htmlspecialchars($room_type_id) . "<br>";
                        echo "Available Physical Room: " . htmlspecialchars($room_id) . "<br>";
                    }
                }
                break;
            case 'Receptionist/Receptionist - Live Room Status Board Form.html':
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $id = trim($_POST['id'] ?? "");
                    $status = trim($_POST['status'] ?? "");
                
                    if (empty($id) || empty($status)) {
                        echo "All required fields must be filled in.";
                    }
                    else {
                        echo "Form submitted successfully.<br>";
                        echo "Room Number: " . htmlspecialchars($id) . "<br>";
                        echo "New Room Status: " . htmlspecialchars($status) . "<br>";
                    }
                }
                break;
            case 'Receptionist/Receptionist - Guest Check-in & Room Assignment Form.html':
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $booking_id = trim($_POST['booking_id'] ?? "");
                    $room_id = trim($_POST['room_id'] ?? "");
                    $id_verified = isset($_POST['id_verified']);
                
                    if (empty($booking_id) || empty($room_id) || !$id_verified) {
                        echo "All required fields must be filled in.";
                    }
                    else {
                        echo "Form submitted successfully.<br>";
                        echo "Booking ID: " . htmlspecialchars($booking_id) . "<br>";
                        echo "Assign Physical Room: " . htmlspecialchars($room_id) . "<br>";
                    }
                }
                break;
            case 'Receptionist/Receptionist - Billing Payment & Loyalty Redemption Form.html':
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $billing_id = trim($_POST['billing_id'] ?? "");
                    $payment_method = trim($_POST['payment_method'] ?? "");
                    $amount = trim($_POST['amount'] ?? "");
                
                    if (empty($billing_id) || empty($payment_method) || empty($amount)) {
                        echo "All required fields must be filled in.";
                    }
                    elseif (!is_numeric($amount) || $amount <= 0) {
                        echo "Amount must be greater than 0.";
                    }
                    else {
                        echo "Form submitted successfully.<br>";
                        echo "Billing Reference ID: " . htmlspecialchars($billing_id) . "<br>";
                        echo "Payment Method: " . htmlspecialchars($payment_method) . "<br>";
                        echo "Amount Paid (BDT): " . htmlspecialchars($amount) . "<br>";
                    }
                }
                break;
            case 'Receptionist/Receptionist - Modify Booking Schedule Form.html':
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $booking_id = trim($_POST['booking_id'] ?? "");
                    $checkin_date = trim($_POST['checkin_date'] ?? "");
                    $checkout_date = trim($_POST['checkout_date'] ?? "");
                
                    if (empty($booking_id) || empty($checkin_date) || empty($checkout_date)) {
                        echo "All required fields must be filled in.";
                    }
                    elseif ($checkout_date !== "" && (!preg_match("/^\\d{4}-\\d{2}-\\d{2}$/", $checkout_date) || !checkdate((int)substr($checkout_date, 5, 2), (int)substr($checkout_date, 8, 2), (int)substr($checkout_date, 0, 4)))) {
                        echo "Enter a valid checkout date.";
                    }
                    elseif ($checkin_date !== "" && (!preg_match("/^\\d{4}-\\d{2}-\\d{2}$/", $checkin_date) || !checkdate((int)substr($checkin_date, 5, 2), (int)substr($checkin_date, 8, 2), (int)substr($checkin_date, 0, 4)))) {
                        echo "Enter a valid checkin date.";
                    }
                    elseif ($checkout_date <= $checkin_date) {
                        echo "Check-out date must be after check-in date.";
                    }
                    else {
                        echo "Form submitted successfully.<br>";
                        echo "Booking ID to Modify: " . htmlspecialchars($booking_id) . "<br>";
                        echo "Revised Check-in Date: " . htmlspecialchars($checkin_date) . "<br>";
                        echo "Revised Check-out Date: " . htmlspecialchars($checkout_date) . "<br>";
                    }
                }
                break;
            case 'admin/Admin - Broadcast Announcement Form.html':
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $title = trim($_POST['title'] ?? "");
                    $content = trim($_POST['content'] ?? "");
                    $valid_until = trim($_POST['valid_until'] ?? "");
                    $status = trim($_POST['status'] ?? "");
                
                    if (empty($title) || empty($content) || empty($valid_until) || empty($status)) {
                        echo "All required fields must be filled in.";
                    }
                    elseif ($valid_until !== "" && (!preg_match("/^\\d{4}-\\d{2}-\\d{2}$/", $valid_until) || !checkdate((int)substr($valid_until, 5, 2), (int)substr($valid_until, 8, 2), (int)substr($valid_until, 0, 4)))) {
                        echo "Enter a valid valid until date.";
                    }
                    else {
                        echo "Form submitted successfully.<br>";
                        echo "Announcement Title: " . htmlspecialchars($title) . "<br>";
                        echo "Message Content: " . htmlspecialchars($content) . "<br>";
                        echo "Valid Until: " . htmlspecialchars($valid_until) . "<br>";
                        echo "Publication Status: " . htmlspecialchars($status) . "<br>";
                    }
                }
                break;
            case 'admin/Admin - Add  Edit Guest Profile Form.html':
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $name = trim($_POST['name'] ?? "");
                    $username = trim($_POST['username'] ?? "");
                    $email = trim($_POST['email'] ?? "");
                    $phone = trim($_POST['phone'] ?? "");
                    $nationality = trim($_POST['nationality'] ?? "");
                    $national_id = trim($_POST['national_id'] ?? "");
                    $is_active = trim($_POST['is_active'] ?? "");
                    $password = trim($_POST['password'] ?? "");
                
                    if (empty($name) || empty($username) || empty($email) || empty($phone) || empty($nationality) || empty($national_id) || $is_active === "" || empty($password)) {
                        echo "All required fields must be filled in.";
                    }
                    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        echo "Invalid email format.";
                    }
                    elseif (!preg_match("/^[0-9]{11}$/", $phone)) {
                        echo "Phone number must be exactly 11 digits.";
                    }
                    elseif (strlen($password) < 6) {
                        echo "Password must be at least 6 characters.";
                    }
                    else {
                        echo "Form submitted successfully.<br>";
                        echo "Full Name: " . htmlspecialchars($name) . "<br>";
                        echo "Username: " . htmlspecialchars($username) . "<br>";
                        echo "Email Address: " . htmlspecialchars($email) . "<br>";
                        echo "Phone Number: " . htmlspecialchars($phone) . "<br>";
                        echo "Nationality: " . htmlspecialchars($nationality) . "<br>";
                        echo "National ID / Passport: " . htmlspecialchars($national_id) . "<br>";
                        echo "Account Status: " . htmlspecialchars($is_active) . "<br>";
                    }
                }
                break;
            case 'admin/Admin - Service & Maintenance Dispatch Form.html':
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $category = trim($_POST['category'] ?? "");
                    $service_type = trim($_POST['service_type'] ?? "");
                    $severity = trim($_POST['severity'] ?? "");
                    $room_id = trim($_POST['room_id'] ?? "");
                    $reported_by = trim($_POST['reported_by'] ?? "");
                    $status = trim($_POST['status'] ?? "");
                    $description = trim($_POST['description'] ?? "");
                
                    if (empty($category) || empty($service_type) || empty($severity) || empty($room_id) || empty($reported_by) || empty($status) || empty($description)) {
                        echo "All required fields must be filled in.";
                    }
                    else {
                        echo "Form submitted successfully.<br>";
                        echo "Category: " . htmlspecialchars($category) . "<br>";
                        echo "Service / Issue Type: " . htmlspecialchars($service_type) . "<br>";
                        echo "Severity / Priority: " . htmlspecialchars($severity) . "<br>";
                        echo "Room Number: " . htmlspecialchars($room_id) . "<br>";
                        echo "Reported By: " . htmlspecialchars($reported_by) . "<br>";
                        echo "Ticket Status: " . htmlspecialchars($status) . "<br>";
                        echo "Description / Details: " . htmlspecialchars($description) . "<br>";
                    }
                }
                break;
            case 'admin/Admin - Add  Edit Physical Room Form.html':
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $room_number = trim($_POST['room_number'] ?? "");
                    $floor = trim($_POST['floor'] ?? "");
                    $room_type_id = trim($_POST['room_type_id'] ?? "");
                    $status = trim($_POST['status'] ?? "");
                    $notes = trim($_POST['notes'] ?? "");
                
                    if (empty($room_number) || $floor === "" || empty($room_type_id) || empty($status)) {
                        echo "All required fields must be filled in.";
                    }
                    elseif (filter_var($floor, FILTER_VALIDATE_INT) === false || $floor < 0) {
                        echo "Floor number must be 0 or greater.";
                    }
                    else {
                        echo "Form submitted successfully.<br>";
                        echo "Room Number: " . htmlspecialchars($room_number) . "<br>";
                        echo "Floor Number: " . htmlspecialchars($floor) . "<br>";
                        echo "Room Type Category: " . htmlspecialchars($room_type_id) . "<br>";
                        echo "Operational Status: " . htmlspecialchars($status) . "<br>";
                        echo "Notes / Remarks: " . htmlspecialchars($notes) . "<br>";
                    }
                }
                break;
            case 'admin/Admin - Add  Edit Room Type & Amenities Form.html':
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $type_name = trim($_POST['type_name'] ?? "");
                    $base_price = trim($_POST['base_price'] ?? "");
                    $max_guests = trim($_POST['max_guests'] ?? "");
                    $description = trim($_POST['description'] ?? "");
                    $image = trim($_POST['image'] ?? "");
                
                    if (empty($type_name) || empty($base_price) || empty($max_guests)) {
                        echo "All required fields must be filled in.";
                    }
                    elseif (!is_numeric($base_price) || $base_price <= 0) {
                        echo "Price must be greater than 0.";
                    }
                    elseif (filter_var($max_guests, FILTER_VALIDATE_INT) === false || $max_guests < 1) {
                        echo "Maximum guests must be at least 1.";
                    }
                    elseif (!empty($_FILES["image"]["name"]) && getimagesize($_FILES["image"]["tmp_name"]) == false) {
                        echo "Please select a valid image file.";
                    }
                    else {
                        echo "Form submitted successfully.<br>";
                        echo "Type Name: " . htmlspecialchars($type_name) . "<br>";
                        echo "Price / Night: " . htmlspecialchars($base_price) . "<br>";
                        echo "Max Guests Capacity: " . htmlspecialchars($max_guests) . "<br>";
                        echo "Public Description: " . htmlspecialchars($description) . "<br>";
                    }
                }
                break;
            case 'admin/Admin - Add  Edit Staff Member & Role Form.html':
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $name = trim($_POST['name'] ?? "");
                    $username = trim($_POST['username'] ?? "");
                    $email = trim($_POST['email'] ?? "");
                    $phone = trim($_POST['phone'] ?? "");
                    $role = trim($_POST['role'] ?? "");
                    $is_active = trim($_POST['is_active'] ?? "");
                    $password = trim($_POST['password'] ?? "");
                
                    if (empty($name) || empty($username) || empty($email) || empty($phone) || empty($role) || $is_active === "" || empty($password)) {
                        echo "All required fields must be filled in.";
                    }
                    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        echo "Invalid email format.";
                    }
                    elseif (!preg_match("/^[0-9]{11}$/", $phone)) {
                        echo "Phone number must be exactly 11 digits.";
                    }
                    elseif (strlen($password) < 6) {
                        echo "Password must be at least 6 characters.";
                    }
                    else {
                        echo "Form submitted successfully.<br>";
                        echo "Full Name: " . htmlspecialchars($name) . "<br>";
                        echo "System Username: " . htmlspecialchars($username) . "<br>";
                        echo "Email Address: " . htmlspecialchars($email) . "<br>";
                        echo "Phone Number: " . htmlspecialchars($phone) . "<br>";
                        echo "Assign Role: " . htmlspecialchars($role) . "<br>";
                        echo "Account Status: " . htmlspecialchars($is_active) . "<br>";
                    }
                }
                break;
            case 'admin/Admin - Seasonal Pricing Rule Form.html':
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $rule_name = trim($_POST['rule_name'] ?? "");
                    $room_type_id = trim($_POST['room_type_id'] ?? "");
                    $start_date = trim($_POST['start_date'] ?? "");
                    $end_date = trim($_POST['end_date'] ?? "");
                    $price_per_night = trim($_POST['price_per_night'] ?? "");
                
                    if (empty($rule_name) || empty($room_type_id) || empty($start_date) || empty($end_date) || empty($price_per_night)) {
                        echo "All required fields must be filled in.";
                    }
                    elseif ($end_date !== "" && (!preg_match("/^\\d{4}-\\d{2}-\\d{2}$/", $end_date) || !checkdate((int)substr($end_date, 5, 2), (int)substr($end_date, 8, 2), (int)substr($end_date, 0, 4)))) {
                        echo "Enter a valid end date.";
                    }
                    elseif ($start_date !== "" && (!preg_match("/^\\d{4}-\\d{2}-\\d{2}$/", $start_date) || !checkdate((int)substr($start_date, 5, 2), (int)substr($start_date, 8, 2), (int)substr($start_date, 0, 4)))) {
                        echo "Enter a valid start date.";
                    }
                    elseif ($end_date <= $start_date) {
                        echo "End date must be after start date.";
                    }
                    elseif (!is_numeric($price_per_night) || $price_per_night <= 0) {
                        echo "Price must be greater than 0.";
                    }
                    else {
                        echo "Form submitted successfully.<br>";
                        echo "Event / Rule Label: " . htmlspecialchars($rule_name) . "<br>";
                        echo "Apply to Room Type *: " . htmlspecialchars($room_type_id) . "<br>";
                        echo "Start Date: " . htmlspecialchars($start_date) . "<br>";
                        echo "End Date: " . htmlspecialchars($end_date) . "<br>";
                        echo "Special Price / Night ($): " . htmlspecialchars($price_per_night) . "<br>";
                    }
                }
                break;
            case 'admin/Admin - Add  Edit Booking Form.html':
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $guest_id = trim($_POST['guest_id'] ?? "");
                    $source = trim($_POST['source'] ?? "");
                    $room_type_id = trim($_POST['room_type_id'] ?? "");
                    $room_id = trim($_POST['room_id'] ?? "");
                    $checkin_date = trim($_POST['checkin_date'] ?? "");
                    $checkout_date = trim($_POST['checkout_date'] ?? "");
                    $num_guests = trim($_POST['num_guests'] ?? "");
                    $status = trim($_POST['status'] ?? "");
                    $total_price = trim($_POST['total_price'] ?? "");
                    $special_requests = trim($_POST['special_requests'] ?? "");
                
                    if (empty($guest_id) || empty($source) || empty($room_type_id) || empty($room_id) || empty($checkin_date) || empty($checkout_date) || empty($num_guests) || empty($status) || empty($total_price)) {
                        echo "All required fields must be filled in.";
                    }
                    elseif ($checkout_date !== "" && (!preg_match("/^\\d{4}-\\d{2}-\\d{2}$/", $checkout_date) || !checkdate((int)substr($checkout_date, 5, 2), (int)substr($checkout_date, 8, 2), (int)substr($checkout_date, 0, 4)))) {
                        echo "Enter a valid checkout date.";
                    }
                    elseif ($checkin_date !== "" && (!preg_match("/^\\d{4}-\\d{2}-\\d{2}$/", $checkin_date) || !checkdate((int)substr($checkin_date, 5, 2), (int)substr($checkin_date, 8, 2), (int)substr($checkin_date, 0, 4)))) {
                        echo "Enter a valid checkin date.";
                    }
                    elseif ($checkout_date <= $checkin_date) {
                        echo "Check-out date must be after check-in date.";
                    }
                    elseif (filter_var($num_guests, FILTER_VALIDATE_INT) === false || $num_guests < 1) {
                        echo "Guest count must be at least 1.";
                    }
                    elseif (!is_numeric($total_price) || $total_price <= 0) {
                        echo "Total price must be greater than 0.";
                    }
                    else {
                        echo "Form submitted successfully.<br>";
                        echo "Select Guest: " . htmlspecialchars($guest_id) . "<br>";
                        echo "Booking Source: " . htmlspecialchars($source) . "<br>";
                        echo "Room Type: " . htmlspecialchars($room_type_id) . "<br>";
                        echo "Assign Physical Room: " . htmlspecialchars($room_id) . "<br>";
                        echo "Check-in Date: " . htmlspecialchars($checkin_date) . "<br>";
                        echo "Check-out Date: " . htmlspecialchars($checkout_date) . "<br>";
                        echo "Guests Count: " . htmlspecialchars($num_guests) . "<br>";
                        echo "Booking Status: " . htmlspecialchars($status) . "<br>";
                        echo "Total Price (BDT): " . htmlspecialchars($total_price) . "<br>";
                    }
                }
                break;
            case 'guest/reviews.html':
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $booking_id = trim($_POST['booking_id'] ?? "");
                    $rating = trim($_POST['rating'] ?? "");
                    $your_review = trim($_POST['your_review'] ?? "");
                
                    if (empty($booking_id) || empty($rating) || empty($your_review)) {
                        echo "All required fields must be filled in.";
                    }
                    elseif (filter_var($rating, FILTER_VALIDATE_INT) === false || $rating < 1 || $rating > 5) {
                        echo "Rating must be between 1 and 5.";
                    }
                    else {
                        echo "Form submitted successfully.<br>";
                        echo "Booking ID: " . htmlspecialchars($booking_id) . "<br>";
                        echo "Rating: " . htmlspecialchars($rating) . "<br>";
                        echo "Your Review: " . htmlspecialchars($your_review) . "<br>";
                    }
                }
                break;
            case 'guest/profile.html':
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $full_name = trim($_POST['full_name'] ?? "");
                    $email = trim($_POST['email'] ?? "");
                    $phone_number = trim($_POST['phone_number'] ?? "");
                    $address = trim($_POST['address'] ?? "");
                
                    if (empty($full_name) || empty($email) || empty($phone_number) || empty($address)) {
                        echo "All required fields must be filled in.";
                    }
                    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        echo "Invalid email format.";
                    }
                    elseif (!preg_match("/^[0-9]{11}$/", $phone_number)) {
                        echo "Phone number must be exactly 11 digits.";
                    }
                    else {
                        echo "Form submitted successfully.<br>";
                        echo "Full Name: " . htmlspecialchars($full_name) . "<br>";
                        echo "Email: " . htmlspecialchars($email) . "<br>";
                        echo "Phone Number: " . htmlspecialchars($phone_number) . "<br>";
                        echo "Address: " . htmlspecialchars($address) . "<br>";
                    }
                }
                break;
            case 'guest/booking_details.html':
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $room_type = trim($_POST['room_type'] ?? "");
                    $check_in_date = trim($_POST['check_in_date'] ?? "");
                    $check_out_date = trim($_POST['check_out_date'] ?? "");
                    $number_of_guests = trim($_POST['number_of_guests'] ?? "");

                    $roomInformation = getGuestRoomPricing($room_type);
                    if (empty($room_type) || empty($check_in_date) || empty($check_out_date) || empty($number_of_guests)) {
                        echo "All required fields must be filled in.";
                    }
                    elseif (!$roomInformation) {
                        echo "Please select a valid room type.";
                    }
                    elseif ($check_out_date !== "" && (!preg_match("/^\\d{4}-\\d{2}-\\d{2}$/", $check_out_date) || !checkdate((int)substr($check_out_date, 5, 2), (int)substr($check_out_date, 8, 2), (int)substr($check_out_date, 0, 4)))) {
                        echo "Enter a valid check out date.";
                    }
                    elseif ($check_in_date !== "" && (!preg_match("/^\\d{4}-\\d{2}-\\d{2}$/", $check_in_date) || !checkdate((int)substr($check_in_date, 5, 2), (int)substr($check_in_date, 8, 2), (int)substr($check_in_date, 0, 4)))) {
                        echo "Enter a valid check in date.";
                    }
                    elseif ($check_out_date <= $check_in_date) {
                        echo "Check-out date must be after check-in date.";
                    }
                    elseif (filter_var($number_of_guests, FILTER_VALIDATE_INT) === false || (int)$number_of_guests < 1 || (int)$number_of_guests > (int)$roomInformation['capacity']) {
                        echo "The selected room cannot accommodate this number of guests.";
                    }
                    else {
                        $bookingResult = createGuestBooking((int)($_SESSION['hotel_relax_user_id'] ?? 0), array(
                            'room_type' => $room_type,
                            'check_in_date' => $check_in_date,
                            'check_out_date' => $check_out_date,
                            'number_of_guests' => $number_of_guests
                        ));

                        if (empty($bookingResult['success'])) {
                            echo htmlspecialchars($bookingResult['message'] ?? 'Booking could not be saved.', ENT_QUOTES, 'UTF-8');
                        } else {
                            $_SESSION['guest_last_booking_code'] = $bookingResult['booking_code'];
                            $_SESSION['guest_last_booking_id'] = $bookingResult['id'];
                            echo "Form submitted successfully.<br>Booking ID: " . htmlspecialchars($bookingResult['booking_code']) . "<br>Booking Status: Pending<br>Total Amount: " . number_format((float)$bookingResult['total_price'], 2) . " BDT<br>";
                        }
                    }
                }
                break;
            case 'guest/service_requests.html':
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $booking_id = trim($_POST['booking_id'] ?? "");
                    $service_type = trim($_POST['service_type'] ?? "");
                    $request_details = trim($_POST['request_details'] ?? "");
                    $selectedBooking = getGuestBookingByCode((int)($_SESSION['hotel_relax_user_id'] ?? 0), $booking_id);

                    if (empty($booking_id) || empty($service_type) || empty($request_details)) {
                        echo "All required fields must be filled in.";
                    }
                    elseif (!$selectedBooking) {
                        echo "Please select a valid booking from your My Bookings page.";
                    }
                    else {
                        echo "Form submitted successfully.<br>";
                        echo "Booking ID: " . htmlspecialchars($selectedBooking['booking_code']) . "<br>";
                        echo "Service Type: " . htmlspecialchars($service_type) . "<br>";
                        echo "Request Details: " . htmlspecialchars($request_details) . "<br>";
                    }
                }
                break;
            case 'guest/room_search.html':
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $checkInDate = trim($_POST['checkInDate'] ?? "");
                    $checkOutDate = trim($_POST['checkOutDate'] ?? "");
                    $numberOfGuests = trim($_POST['numberOfGuests'] ?? "");
                    $roomType = trim($_POST['roomType'] ?? "");
                
                    if (empty($checkInDate) || empty($checkOutDate) || empty($numberOfGuests) || empty($roomType)) {
                        echo "All required fields must be filled in.";
                    }
                    elseif ($checkOutDate !== "" && (!preg_match("/^\\d{4}-\\d{2}-\\d{2}$/", $checkOutDate) || !checkdate((int)substr($checkOutDate, 5, 2), (int)substr($checkOutDate, 8, 2), (int)substr($checkOutDate, 0, 4)))) {
                        echo "Enter a valid checkOutDate date.";
                    }
                    elseif ($checkInDate !== "" && (!preg_match("/^\\d{4}-\\d{2}-\\d{2}$/", $checkInDate) || !checkdate((int)substr($checkInDate, 5, 2), (int)substr($checkInDate, 8, 2), (int)substr($checkInDate, 0, 4)))) {
                        echo "Enter a valid checkInDate date.";
                    }
                    elseif ($checkOutDate <= $checkInDate) {
                        echo "Check-out date must be after check-in date.";
                    }
                    elseif (filter_var($numberOfGuests, FILTER_VALIDATE_INT) === false || $numberOfGuests < 1) {
                        echo "Number of guests must be at least 1.";
                    }
                    else {
                        echo "Form submitted successfully.<br>";
                        echo "Check in Date: " . htmlspecialchars($checkInDate) . "<br>";
                        echo "Check out Date: " . htmlspecialchars($checkOutDate) . "<br>";
                        echo "Number of Guests: " . htmlspecialchars($numberOfGuests) . "<br>";
                        echo "Room Type: " . htmlspecialchars($roomType) . "<br>";
                    }
                }
                break;
            case 'guest/room_details.html':
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $room_type = trim($_POST['room_type'] ?? "");
                    $room_price = trim($_POST['room_price'] ?? "");
                    $capacity = trim($_POST['capacity'] ?? "");
                    $room_description = trim($_POST['room_description'] ?? "");
                
                    if (empty($room_type) || empty($room_price) || empty($capacity) || empty($room_description)) {
                        echo "All required fields must be filled in.";
                    }
                    elseif (!is_numeric($room_price) || $room_price <= 0) {
                        echo "Room price must be greater than 0.";
                    }
                    elseif (filter_var($capacity, FILTER_VALIDATE_INT) === false || $capacity < 1) {
                        echo "Capacity must be at least 1.";
                    }
                    else {
                        echo "Form submitted successfully.<br>";
                        echo "Room Type: " . htmlspecialchars($room_type) . "<br>";
                        echo "Room Price: " . htmlspecialchars($room_price) . "<br>";
                        echo "Capacity: " . htmlspecialchars($capacity) . "<br>";
                        echo "Room Description: " . htmlspecialchars($room_description) . "<br>";
                    }
                }
                break;
            case 'guest/my_bookings.html':
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $booking_id = trim($_POST['booking_id'] ?? "");
                    $booking_status = trim($_POST['booking_status'] ?? "");
                    $check_in_date = trim($_POST['check_in_date'] ?? "");

                    if ($check_in_date !== "" && (!preg_match("/^\\d{4}-\\d{2}-\\d{2}$/", $check_in_date) || !checkdate((int)substr($check_in_date, 5, 2), (int)substr($check_in_date, 8, 2), (int)substr($check_in_date, 0, 4)))) {
                        echo "Enter a valid check in date.";
                    }
                    elseif ($booking_status !== "" && !in_array($booking_status, array('Pending', 'Confirmed', 'Checked In', 'Checked Out', 'Cancelled'), true)) {
                        echo "Please select a valid booking status.";
                    }
                    else {
                        $_SESSION['guest_booking_search'] = array(
                            'booking_id' => $booking_id,
                            'booking_status' => $booking_status,
                            'check_in_date' => $check_in_date
                        );
                        echo "Booking search completed.";
                    }
                }
                break;
            default:
                break;
        }
        $output = ob_get_clean();
        $redirectTo = null;
        $successMessage = '';

        // Guest navigation after successful actions. Booking searches remain on My Bookings.
        if (strpos($output, 'Form submitted successfully') !== false && strpos($route, 'guest/') === 0) {
            switch ($route) {
                case 'guest/room_search.html':
                    $_SESSION['guest_room_search'] = array(
                        'checkInDate' => trim($_POST['checkInDate'] ?? ''),
                        'checkOutDate' => trim($_POST['checkOutDate'] ?? ''),
                        'numberOfGuests' => trim($_POST['numberOfGuests'] ?? ''),
                        'roomType' => trim($_POST['roomType'] ?? '')
                    );
                    $redirectTo = 'room_details.html';
                    // Keep the Room Details page clean; do not show a success banner below it.
                    $successMessage = '';
                    break;

                case 'guest/room_details.html':
                    $_SESSION['guest_room_details'] = array(
                        'roomType' => trim($_POST['room_type'] ?? ''),
                        'roomPrice' => trim($_POST['room_price'] ?? ''),
                        'capacity' => trim($_POST['capacity'] ?? ''),
                        'roomDescription' => trim($_POST['room_description'] ?? '')
                    );
                    $redirectTo = 'booking_details.html';
                    $successMessage = 'Room details confirmed. Continue with booking details.';
                    break;

                case 'guest/booking_details.html':
                    $redirectTo = 'my_bookings.html';
                    $successMessage = 'Booking ' . ($_SESSION['guest_last_booking_code'] ?? '') . ' was created successfully. You can view it in My Bookings.';
                    break;

                case 'guest/service_requests.html':
                    $_SESSION['guest_selected_booking_code'] = trim($_POST['booking_id'] ?? '');
                    $redirectTo = 'index.html';
                    $successMessage = 'Service request submitted successfully. Welcome back to your Guest Dashboard.';
                    break;

                case 'guest/reviews.html':
                    $redirectTo = 'index.html';
                    $successMessage = 'Review submitted successfully. Welcome back to your Guest Dashboard.';
                    break;

                case 'guest/profile.html':
                    $redirectTo = 'index.html';
                    $successMessage = 'Profile form submitted successfully. Welcome back to your Guest Dashboard.';
                    break;
            }
        }

        // Move Admin, Receptionist and Housekeeping through the next page
        // after a successful submission. Invalid forms remain on their current page.
        if ($redirectTo === null && strpos($output, 'Form submitted successfully') !== false) {
            $nextPageByRoute = [
                // Admin workflow follows the exact order shown in the Admin dashboard/sidebar.









                // Receptionist workflow. Guest Registration already redirects to Guest Check-in.
                'Receptionist/Receptionist - Guest Check-in & Room Assignment Form.html' => 'Receptionist - Guest Checkout & Clearance Form.html',
                'Receptionist/Receptionist - Guest Checkout & Clearance Form.html' => 'Receptionist - Billing Payment & Loyalty Redemption Form.html',
                'Receptionist/Receptionist - Walk-in Guest & Immediate Check-in Form.html' => 'Receptionist - Billing Payment & Loyalty Redemption Form.html',
                'Receptionist/Receptionist - Modify Booking Schedule Form.html' => 'Receptionist - Guest Check-in & Room Assignment Form.html',
                'Receptionist/Receptionist - Billing Payment & Loyalty Redemption Form.html' => 'Receptionist - Live Room Status Board Form.html',
                'Receptionist/Receptionist - Live Room Status Board Form.html' => 'Receptionist - Service Request Status Update Form.html',
                'Receptionist/Receptionist - Service Request Status Update Form.html' => 'index.html',

                // Housekeeping workflow.
                'housekeeping/rooms.html' => 'tasks.html',
                'housekeeping/tasks.html' => 'schedule.html',
                'housekeeping/schedule.html' => 'maintenance.html',
                'housekeeping/maintenance.html' => 'history.html',
                'housekeeping/history.html' => 'report.html',
                'housekeeping/report.html' => 'profile.html',
                'housekeeping/profile.html' => 'index.html'
            ];

            if (isset($nextPageByRoute[$route])) {
                $redirectTo = $nextPageByRoute[$route];
                $nextPageName = basename($redirectTo, '.html');
                $successMessage = 'Form submitted successfully. Continue to ' . str_replace('-', ' ', $nextPageName) . '.';
            }
        }

        // Keep the activity log behavior for all successfully validated forms.
        if ((strpos($output, 'Form submitted successfully') !== false || strpos($output, 'Guest registration completed successfully') !== false) && $route !== 'guest/my_bookings.html') {
            require_once __DIR__ . '/../models/Activity.php';
            $role = str_starts_with($route, 'admin/') ? 'admin' : (str_starts_with($route, 'Receptionist/') ? 'receptionist' : (str_starts_with($route, 'guest/') ? 'guest' : 'housekeeping'));
            try {
                if (!saveActivity($role, $route, $_POST, $currentUserId)) {
                    throw new RuntimeException('Database save failed');
                }
                $output .= '<p class="database-success">Saved successfully to the Hotel Relax database.</p>';
            } catch (Throwable $e) {
                $redirectTo = null; // Never advance when the database save fails.
                $output = '<p class="database-error">The form could not be saved. Verify the selected records and database setup.</p>'; error_log($e->getMessage());
            }
        }

        if ($redirectTo !== null) {
            if ($successMessage !== '') {
                $_SESSION['hotel_relax_flash_message'] = $successMessage;
            } else {
                unset($_SESSION['hotel_relax_flash_message']);
            }
            // Encode spaces and special characters in page filenames while keeping folder slashes.
            $redirectPath = implode('/', array_map('rawurlencode', explode('/', $redirectTo)));
            header('Location: ' . $redirectPath);
            exit();
        }

        return $output;
    }
?>
