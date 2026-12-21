<?php

/* Match a requested route with its PHP view file. */
function findView($route) {
    $routes = [
        'Receptionist/Receptionist - Billing Payment & Loyalty Redemption Form.html' => 'Receptionist/Receptionist - Billing Payment & Loyalty Redemption Form.php',
        'Receptionist/Receptionist - Guest Check-in & Room Assignment Form.html' => 'Receptionist/Receptionist - Guest Check-in & Room Assignment Form.php',
        'Receptionist/Receptionist - Guest Checkout & Clearance Form.html' => 'Receptionist/Receptionist - Guest Checkout & Clearance Form.php',
        'Receptionist/Receptionist - Guest Registration Form.html' => 'Receptionist/Receptionist - Guest Registration Form.php',
        'Receptionist/Receptionist - Live Room Status Board Form.html' => 'Receptionist/Receptionist - Live Room Status Board Form.php',
        'Receptionist/Receptionist - Modify Booking Schedule Form.html' => 'Receptionist/Receptionist - Modify Booking Schedule Form.php',
        'Receptionist/Receptionist - Service Request Status Update Form.html' => 'Receptionist/Receptionist - Service Request Status Update Form.php',
        'Receptionist/Receptionist - Walk-in Guest & Immediate Check-in Form.html' => 'Receptionist/Receptionist - Walk-in Guest & Immediate Check-in Form.php',
        'Receptionist/index.html' => 'Receptionist/index.php',
        'admin/Admin - Add  Edit Booking Form.html' => 'admin/Admin - Add  Edit Booking Form.php',
        'admin/Admin - Add  Edit Guest Profile Form.html' => 'admin/Admin - Add  Edit Guest Profile Form.php',
        'admin/Admin - Add  Edit Physical Room Form.html' => 'admin/Admin - Add  Edit Physical Room Form.php',
        'admin/Admin - Add  Edit Room Type & Amenities Form.html' => 'admin/Admin - Add  Edit Room Type & Amenities Form.php',
        'admin/Admin - Add  Edit Staff Member & Role Form.html' => 'admin/Admin - Add  Edit Staff Member & Role Form.php',
        'admin/Admin - Broadcast Announcement Form.html' => 'admin/Admin - Broadcast Announcement Form.php',
        'admin/Admin - Financial Revenue Report Filter Form.html' => 'admin/Admin - Financial Revenue Report Filter Form.php',
        'admin/Admin - Seasonal Pricing Rule Form.html' => 'admin/Admin - Seasonal Pricing Rule Form.php',
        'admin/Admin - Service & Maintenance Dispatch Form.html' => 'admin/Admin - Service & Maintenance Dispatch Form.php',
        'admin/index.html' => 'admin/index.php',
        'guest/booking_details.html' => 'guest/booking_details.php',
        'guest/index.html' => 'guest/index.php',
        'guest/my_bookings.html' => 'guest/my_bookings.php',
        'guest/profile.html' => 'guest/profile.php',
        'guest/reviews.html' => 'guest/reviews.php',
        'guest/room_details.html' => 'guest/room_details.php',
        'guest/room_search.html' => 'guest/room_search.php',
        'guest/service_requests.html' => 'guest/service_requests.php',
        'housekeeping/history.html' => 'housekeeping/history.php',
        'housekeeping/index.html' => 'housekeeping/index.php',
        'housekeeping/maintenance.html' => 'housekeeping/maintenance.php',
        'housekeeping/profile.html' => 'housekeeping/profile.php',
        'housekeeping/report.html' => 'housekeeping/report.php',
        'housekeeping/rooms.html' => 'housekeeping/rooms.php',
        'housekeeping/schedule.html' => 'housekeeping/schedule.php',
        'housekeeping/tasks.html' => 'housekeeping/tasks.php',
        'login/index.html' => 'login/index.php',
        'login/signup.html' => 'login/signup.php',
    ];
    if (!isset($routes[$route])) {
        return null;
    }
    $viewPath = __DIR__ . '/../views/' . $routes[$route];
    return is_file($viewPath) ? $viewPath : null;
}
?>
