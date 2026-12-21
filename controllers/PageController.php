<?php
require_once __DIR__ . '/../models/Page.php';
require_once __DIR__ . '/FormController.php';
require_once __DIR__ . '/AuthController.php';
require_once __DIR__ . '/../models/Booking.php';

function showPageController($route) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $roleForRoute = null;
    if (strpos($route, 'admin/') === 0) $roleForRoute = 'admin';
    elseif (strpos($route, 'Receptionist/') === 0) $roleForRoute = 'receptionist';
    elseif (strpos($route, 'guest/') === 0) $roleForRoute = 'guest';
    elseif (strpos($route, 'housekeeping/') === 0) $roleForRoute = 'housekeeping';

    if ($roleForRoute !== null && (!($_SESSION['hotel_relax_logged_in'] ?? false) || ($_SESSION['hotel_relax_role'] ?? '') !== $roleForRoute)) {
        header('Location: ../login/index.html');
        exit();
    }

    $viewPath = findView($route);
    if ($viewPath === null) {
        http_response_code(404);
        echo '404 - Page Not Found';
        return;
    }

    $formResult = '';
    if (strpos($route, 'login/') === 0) {
        $formResult = handleAuthController($route);
    } else {
        $formResult = handleFormController($route);
    }

    // Load only the signed-in Guest's own booking records for the Guest pages.
    $guestBookings = array();
    $myBookingFilters = array('booking_id' => '', 'booking_status' => '', 'check_in_date' => '');
    $viewBooking = null;
    $viewBookingNotFound = false;
    $selectedServiceBooking = null;
    $serviceBookingCode = '';
    $reviewBookingCode = '';
    $bookingFormData = array();
    $currentGuestUserId = (int)($_SESSION['hotel_relax_user_id'] ?? 0);

    if ($route === 'guest/my_bookings.html') {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $myBookingFilters = array(
                'booking_id' => trim($_POST['booking_id'] ?? ''),
                'booking_status' => trim($_POST['booking_status'] ?? ''),
                'check_in_date' => trim($_POST['check_in_date'] ?? '')
            );
        }
        $guestBookings = getGuestBookings($currentGuestUserId, $myBookingFilters);
    }

    if ($route === 'guest/booking_details.html') {
        if (isset($_GET['view'])) {
            $viewBooking = getGuestBookingById($currentGuestUserId, (int)$_GET['view']);
            $viewBookingNotFound = ($viewBooking === null);
        } else {
            $searchData = $_SESSION['guest_room_search'] ?? array();
            $roomData = $_SESSION['guest_room_details'] ?? array();
            $bookingFormData = array(
                'roomType' => $roomData['roomType'] ?? ($searchData['roomType'] ?? ''),
                'checkInDate' => $searchData['checkInDate'] ?? '',
                'checkOutDate' => $searchData['checkOutDate'] ?? '',
                'numberOfGuests' => $searchData['numberOfGuests'] ?? ''
            );
        }
    }

    if ($route === 'guest/service_requests.html') {
        $serviceBookingCode = trim($_GET['booking_id'] ?? '');
        if ($serviceBookingCode !== '') {
            $selectedServiceBooking = getGuestBookingByCode($currentGuestUserId, $serviceBookingCode);
            $serviceBookingCode = $selectedServiceBooking['booking_code'] ?? '';
        }
    }

    if ($route === 'guest/reviews.html') {
        $reviewBookingCode = trim($_SESSION['guest_selected_booking_code'] ?? ($_SESSION['guest_last_booking_code'] ?? ''));
    }

    if ($roleForRoute !== null) {
        require_once __DIR__ . '/../models/Admin.php';
        require_once __DIR__ . '/../views/helpers.php';
    }
    require $viewPath;
}
?>
