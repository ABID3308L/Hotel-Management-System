<?php

require_once __DIR__ . '/../config/Database.php';

/* Return the configured price and capacity for a room type. */
function getGuestRoomPricing($roomType) {
    $roomPrices = array(
        'Single Room' => array('price' => 1500, 'capacity' => 1),
        'Double Room' => array('price' => 2500, 'capacity' => 2),
        'Twin Room' => array('price' => 2500, 'capacity' => 2),
        'Deluxe Room' => array('price' => 3500, 'capacity' => 2),
        'Suite Room' => array('price' => 5000, 'capacity' => 3),
        'Family Room' => array('price' => 6000, 'capacity' => 4)
    );

    return $roomPrices[$roomType] ?? null;
}

/* Check that a date string uses YYYY-MM-DD format and is a real date. */
function isValidBookingDate($date) {
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        return false;
    }
    $parts = explode('-', $date);
    return checkdate((int)$parts[1], (int)$parts[2], (int)$parts[0]);
}

/* Find the Guest profile or create it from the signed-in user account. */
function getOrCreateGuestId($conn, $userId) {
    $sql = "SELECT id FROM guests WHERE user_id = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return 0;
    }

    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $guest = $result ? $result->fetch_assoc() : null;
    $stmt->close();

    if ($guest) {
        return (int)$guest['id'];
    }

    // Create the guest profile when an account was created by an administrator.
    $sql = "SELECT full_name, username, email, phone FROM users WHERE id = ? AND role = 'guest' LIMIT 1";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return 0;
    }

    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result ? $result->fetch_assoc() : null;
    $stmt->close();

    if (!$user) {
        return 0;
    }

    $name = $user['full_name'];
    $email = $user['email'] ?: ($user['username'] . '@guest.local');
    $phone = $user['phone'] ?? '';

    $sql = "INSERT INTO guests (user_id, full_name, email, phone) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return 0;
    }

    $stmt->bind_param("isss", $userId, $name, $email, $phone);
    $saved = $stmt->execute();
    $guestId = $saved ? (int)$conn->insert_id : 0;
    $stmt->close();

    return $guestId;
}

/* Validate and save a booking submitted by a Guest. */
function createGuestBooking($userId, $data) {
    $roomType = trim($data['room_type'] ?? '');
    $checkIn = trim($data['check_in_date'] ?? '');
    $checkOut = trim($data['check_out_date'] ?? '');
    $guestCount = (int)($data['number_of_guests'] ?? 0);
    $roomInfo = getGuestRoomPricing($roomType);

    if (!$roomInfo) {
        return array('success' => false, 'message' => 'Please select a valid room type.');
    }

    if (!isValidBookingDate($checkIn) || !isValidBookingDate($checkOut)) {
        return array('success' => false, 'message' => 'Please enter valid check-in and check-out dates.');
    }

    if ($checkOut <= $checkIn) {
        return array('success' => false, 'message' => 'Check-out date must be after check-in date.');
    }

    if ($guestCount < 1 || $guestCount > (int)$roomInfo['capacity']) {
        return array('success' => false, 'message' => 'The selected room cannot accommodate this number of guests.');
    }

    $nights = (int)round((strtotime($checkOut) - strtotime($checkIn)) / 86400);
    $totalPrice = (float)$roomInfo['price'] * $nights;
    $details = json_encode(array(
        'room_type' => $roomType,
        'room_price_per_night' => (float)$roomInfo['price'],
        'capacity' => (int)$roomInfo['capacity'],
        'number_of_nights' => $nights
    ));

    $conn = getConnection();
    $guestId = getOrCreateGuestId($conn, (int)$userId);

    if ($guestId < 1) {
        $conn->close();
        return array('success' => false, 'message' => 'Your Guest profile was not found. Please contact the hotel administrator.');
    }

    // The receptionist assigns a physical room later; the guest books a room type here.
    $sql = "INSERT INTO bookings (guest_id, room_id, checkin_date, checkout_date, guests_count, total_price, status, details_json)
            VALUES (?, NULL, ?, ?, ?, ?, 'Pending', ?)";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        $conn->close();
        return array('success' => false, 'message' => 'Booking could not be saved. Please check the database.');
    }

    $stmt->bind_param("issids", $guestId, $checkIn, $checkOut, $guestCount, $totalPrice, $details);
    $saved = $stmt->execute();
    $bookingId = $saved ? (int)$conn->insert_id : 0;

    $stmt->close();
    $conn->close();

    if (!$saved || $bookingId < 1) {
        return array('success' => false, 'message' => 'Booking could not be saved. Please try again.');
    }

    return array(
        'success' => true,
        'id' => $bookingId,
        'booking_code' => 'BK-' . str_pad((string)$bookingId, 6, '0', STR_PAD_LEFT),
        'total_price' => $totalPrice
    );
}

/* Return bookings that belong to the signed-in Guest. */
function getGuestBookings($userId, $filters = array()) {
    $conn = getConnection();

    $sql = "SELECT b.id, b.checkin_date, b.checkout_date, b.guests_count, b.total_price, b.status, b.details_json, b.created_at, r.room_number, r.room_type
            FROM bookings b
            INNER JOIN guests g ON g.id = b.guest_id
            LEFT JOIN rooms r ON r.id = b.room_id
            WHERE g.user_id = ?";

    $types = "i";
    $values = array((int)$userId);

    $bookingSearch = strtoupper(trim($filters['booking_id'] ?? ''));
    if ($bookingSearch !== '') {
        if (stripos($bookingSearch, 'BK-') === 0) {
            $bookingSearch = substr($bookingSearch, 3);
        }

        if (ctype_digit($bookingSearch)) {
            $sql .= " AND b.id = ?";
            $types .= "i";
            $values[] = (int)$bookingSearch;
        } else {
            $sql .= " AND 1 = 0";
        }
    }

    $status = trim($filters['booking_status'] ?? '');
    $allowedStatuses = array('Pending', 'Confirmed', 'Checked In', 'Checked Out', 'Cancelled');
    if ($status !== '' && in_array($status, $allowedStatuses, true)) {
        $sql .= " AND b.status = ?";
        $types .= "s";
        $values[] = $status;
    }

    $checkIn = trim($filters['check_in_date'] ?? '');
    if ($checkIn !== '') {
        $sql .= " AND b.checkin_date = ?";
        $types .= "s";
        $values[] = $checkIn;
    }

    $sql .= " ORDER BY b.created_at DESC, b.id DESC";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        $conn->close();
        return array();
    }

    // Dynamic filter query: unpack values into bind_param.
    $stmt->bind_param($types, ...$values);
    $stmt->execute();
    $result = $stmt->get_result();

    $bookings = array();
    while ($result && ($row = $result->fetch_assoc())) {
        $details = json_decode($row['details_json'] ?? '', true);
        $row['booking_code'] = 'BK-' . str_pad((string)$row['id'], 6, '0', STR_PAD_LEFT);
        $row['room_type'] = $row['room_type'] ?: ($details['room_type'] ?? 'Not specified');
        $row['room_number'] = $row['room_number'] ?: 'To be assigned';
        $bookings[] = $row;
    }

    $stmt->close();
    $conn->close();

    return $bookings;
}

/* Find one booking by its database ID and verify Guest ownership. */
function getGuestBookingById($userId, $bookingId) {
    $bookings = getGuestBookings($userId, array('booking_id' => (string)(int)$bookingId));
    return count($bookings) > 0 ? $bookings[0] : null;
}

/* Find one booking by its readable booking code. */
function getGuestBookingByCode($userId, $bookingCode) {
    $bookings = getGuestBookings($userId, array('booking_id' => trim($bookingCode)));
    return count($bookings) > 0 ? $bookings[0] : null;
}

?>
