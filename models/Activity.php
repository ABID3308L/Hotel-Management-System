 <?php

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/Booking.php';

/* Convert values like "12" or "BK-000012" into a numeric ID. */
function parseRecordId($value) {
    $text = trim((string)$value);
    if (stripos($text, 'BK-') === 0) {
        $text = substr($text, 3);
    }

    if (!ctype_digit($text) || (int)$text < 1) {
        throw new Exception("Invalid record ID.");
    }

    return (int)$text;
}

/* Make sure a record exists in an allowed table and return it. */
function requireRecord($conn, $table, $id) {
    $allowedTables = array('bookings', 'rooms', 'guests', 'room_types', 'service_requests');
    if (!in_array($table, $allowedTables, true)) {
        throw new Exception("Invalid table name.");
    }

    $sql = "SELECT * FROM $table WHERE id = ? LIMIT 1";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        throw new Exception("Database query failed.");
    }

    $recordId = (int)$id;
    $stmt->bind_param("i", $recordId);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result ? $result->fetch_assoc() : null;
    $stmt->close();

    if (!$row) {
        throw new Exception("Record not found.");
    }

    return $row;
}

/* Save submitted form data in the role activity table and its main domain table. */
function saveActivity($role, $route, $data, $userId = null) {
    $tables = array(
        'admin' => 'admin_records',
        'receptionist' => 'receptionist_records',
        'guest' => 'guest_records',
        'housekeeping' => 'housekeeping_records'
    );

    if (!isset($tables[$role])) {
        return false;
    }

    $conn = getConnection();
    $table = $tables[$role];

    // Never store passwords inside activity JSON logs.
    $auditData = $data;
    unset($auditData['password'], $auditData['new_password']);

    $json = json_encode($auditData);
    $formName = basename($route);
    $submittedBy = ($userId !== null && (int)$userId > 0) ? (int)$userId : null;

    $conn->begin_transaction();

    try {
        $sql = "INSERT INTO $table (form_name, data_json, submitted_by) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("Database prepare failed.");
        }

        $stmt->bind_param("ssi", $formName, $json, $submittedBy);
        $saved = $stmt->execute();
        $stmt->close();

        if (!$saved) {
            throw new Exception("Activity log save failed.");
        }

        saveDomainRecord($conn, $route, $data, $json, $submittedBy);

        $conn->commit();
        $conn->close();
        return true;
    } catch (Exception $e) {
        $conn->rollback();
        $conn->close();
        throw $e;
    }
}

/* Send each submitted form to the matching database save function. */
function saveDomainRecord($conn, $route, $data, $details, $userId = null) {
    if ($route === 'housekeeping/history.html' || $route === 'housekeeping/rooms.html') {
        return;
    }

    if ($route === 'guest/profile.html' || $route === 'housekeeping/profile.html') {
        updateUserProfile($conn, $data, $userId);
    } elseif (strpos($route, 'Service Request Status Update') !== false) {
        $id = parseRecordId($data['id'] ?? '');
        requireRecord($conn, 'service_requests', $id);
        $status = $data['status'] ?? '';

        $stmt = $conn->prepare("UPDATE service_requests SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        $saved = $stmt->execute();
        $stmt->close();
        if (!$saved) {
            throw new Exception("Could not update service request.");
        }
    } elseif (strpos($route, 'Live Room Status') !== false) {
        $id = parseRecordId($data['id'] ?? '');
        requireRecord($conn, 'rooms', $id);
        $status = $data['status'] ?? '';

        $stmt = $conn->prepare("UPDATE rooms SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        $saved = $stmt->execute();
        $stmt->close();
        if (!$saved) {
            throw new Exception("Could not update room status.");
        }
    } elseif (strpos($route, 'Modify Booking') !== false) {
        $id = parseRecordId($data['booking_id'] ?? '');
        requireRecord($conn, 'bookings', $id);
        $checkIn = $data['checkin_date'] ?? '';
        $checkOut = $data['checkout_date'] ?? '';

        $stmt = $conn->prepare("UPDATE bookings SET checkin_date = ?, checkout_date = ? WHERE id = ?");
        $stmt->bind_param("ssi", $checkIn, $checkOut, $id);
        $saved = $stmt->execute();
        $stmt->close();
        if (!$saved) {
            throw new Exception("Could not modify booking.");
        }
    } elseif (strpos($route, 'Guest Checkout') !== false) {
        processGuestCheckOut($conn, $data);
    } elseif (strpos($route, 'Guest Check-in &') !== false) {
        processGuestCheckIn($conn, $data);
    } elseif (strpos($route, 'housekeeping/tasks') !== false || strpos($route, 'housekeeping/schedule') !== false) {
        saveHousekeepingTask($conn, $data, $details);
    } elseif (strpos($route, 'housekeeping/maintenance') !== false || strpos($route, 'Service & Maintenance') !== false) {
        saveMaintenanceRequest($conn, $data, $details);
    } elseif (strpos($route, 'housekeeping/report') !== false) {
        saveHousekeepingReport($conn, $data);
    } elseif (strpos($route, 'Billing Payment') !== false) {
        savePaymentRecord($conn, $data, $details);
    } elseif (strpos($route, 'guest/service_requests') !== false || strpos($route, 'Service Request') !== false) {
        saveServiceRequest($conn, $data, $details, $userId);
    } elseif (strpos($route, 'guest/reviews') !== false) {
        saveGuestReview($conn, $data, $userId);
    } elseif (strpos($route, 'Physical Room') !== false) {
        saveRoomRecord($conn, $data);
    } elseif (strpos($route, 'Broadcast Announcement') !== false) {
        $title = $data['title'] ?? 'Announcement';
        $content = $data['content'] ?? '';
        $validUntil = $data['valid_until'] ?? null;
        $status = $data['status'] ?? 'active';

        $stmt = $conn->prepare("INSERT INTO announcements (title, content, valid_until, status) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $title, $content, $validUntil, $status);
        $saved = $stmt->execute();
        $stmt->close();
        if (!$saved) {
            throw new Exception("Could not save announcement.");
        }
    } elseif (strpos($route, 'Seasonal Pricing') !== false) {
        $ruleName = $data['rule_name'] ?? 'Seasonal rule';
        $roomTypeId = (!empty($data['room_type_id']) && (int)$data['room_type_id'] > 0) ? (int)$data['room_type_id'] : null;
        $startDate = $data['start_date'] ?? null;
        $endDate = $data['end_date'] ?? null;
        $price = (float)($data['price_per_night'] ?? 0);

        $stmt = $conn->prepare("INSERT INTO pricing_rules (rule_name, room_type_id, start_date, end_date, price_per_night) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sissd", $ruleName, $roomTypeId, $startDate, $endDate, $price);
        $saved = $stmt->execute();
        $stmt->close();
        if (!$saved) {
            throw new Exception("Could not save pricing rule.");
        }
    } elseif (strpos($route, 'Room Type') !== false) {
        $typeName = $data['type_name'] ?? 'Room';
        $basePrice = (float)($data['base_price'] ?? 0);
        $maxGuests = (int)($data['max_guests'] ?? 1);
        $description = $data['description'] ?? '';

        $stmt = $conn->prepare("INSERT INTO room_types (type_name, base_price, max_guests, description) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sdis", $typeName, $basePrice, $maxGuests, $description);
        $saved = $stmt->execute();
        $stmt->close();
        if (!$saved) {
            throw new Exception("Could not save room type.");
        }
    } elseif (strpos($route, 'Add  Edit Booking') !== false || strpos($route, 'Walk-in Guest') !== false) {
        saveBookingRecord($conn, $route, $data, $details);
    } elseif (strpos($route, 'Add  Edit Staff Member') !== false) {
        saveStaffRecord($conn, $data);
    } elseif (strpos($route, 'Guest Profile Form') !== false) {
        saveGuestProfileRecord($conn, $data);
    }
}

/* Update the signed-in user's profile and optional password. */
function updateUserProfile($conn, $data, $userId) {
    $userId = (int)$userId;
    if ($userId < 1) {
        throw new Exception("User not signed in.");
    }

    $name = $data['full_name'] ?? $data['name'];
    $email = $data['email'];
    $phone = $data['phone_number'] ?? $data['phone'];

    $stmt1 = $conn->prepare("UPDATE users SET full_name = ?, email = ?, phone = ? WHERE id = ?");
    $stmt1->bind_param("sssi", $name, $email, $phone, $userId);
    $saved1 = $stmt1->execute();
    $stmt1->close();
    if (!$saved1) {
        throw new Exception("Could not update user profile.");
    }

    $stmt2 = $conn->prepare("UPDATE guests SET full_name = ?, email = ?, phone = ? WHERE user_id = ?");
    $stmt2->bind_param("sssi", $name, $email, $phone, $userId);
    $saved2 = $stmt2->execute();
    $stmt2->close();
    if (!$saved2) {
        throw new Exception("Could not update guest profile.");
    }

    if (!empty($data['new_password'])) {
        $hash = password_hash($data['new_password'], PASSWORD_DEFAULT);
        $stmt3 = $conn->prepare("UPDATE users SET password_hash = ?, password = NULL WHERE id = ?");
        $stmt3->bind_param("si", $hash, $userId);
        $saved3 = $stmt3->execute();
        $stmt3->close();
        if (!$saved3) {
            throw new Exception("Could not update password.");
        }
    }
}

/* Check in a pending/confirmed booking into an available and clean room. */
function processGuestCheckIn($conn, $data) {
    $bookingId = parseRecordId($data['booking_id'] ?? '');
    $roomId = parseRecordId($data['room_id'] ?? '');

    $booking = requireRecord($conn, 'bookings', $bookingId);
    $room = requireRecord($conn, 'rooms', $roomId);

    if (strtolower($room['status']) !== 'available' || strtolower($room['cleaning_status']) !== 'clean') {
        throw new Exception("Room is not available and clean.");
    }

    if (!in_array(strtolower($booking['status']), array('pending', 'confirmed'), true)) {
        throw new Exception("Booking cannot be checked in.");
    }

    $stmt1 = $conn->prepare("UPDATE bookings SET room_id = ?, status = 'checked_in' WHERE id = ?");
    $stmt1->bind_param("ii", $roomId, $bookingId);
    $saved1 = $stmt1->execute();
    $stmt1->close();
    if (!$saved1) {
        throw new Exception("Could not update booking.");
    }

    $stmt2 = $conn->prepare("UPDATE rooms SET status = 'occupied' WHERE id = ?");
    $stmt2->bind_param("i", $roomId);
    $saved2 = $stmt2->execute();
    $stmt2->close();
    if (!$saved2) {
        throw new Exception("Could not update room.");
    }
}

/* Check out a guest and mark the room available and dirty for housekeeping. */
function processGuestCheckOut($conn, $data) {
    $bookingId = parseRecordId($data['booking_id'] ?? '');
    $booking = requireRecord($conn, 'bookings', $bookingId);

    if (strtolower($booking['status']) !== 'checked_in') {
        throw new Exception("Booking is not checked in.");
    }

    $roomId = (int)$booking['room_id'];
    $room = requireRecord($conn, 'rooms', $roomId);
    if ($room['room_number'] !== ($data['room_number'] ?? '')) {
        throw new Exception("Room does not match booking.");
    }

    $stmt1 = $conn->prepare("UPDATE bookings SET status = 'checked_out' WHERE id = ?");
    $stmt1->bind_param("i", $bookingId);
    $saved1 = $stmt1->execute();
    $stmt1->close();
    if (!$saved1) {
        throw new Exception("Could not update booking.");
    }

    $stmt2 = $conn->prepare("UPDATE rooms SET status = 'available', cleaning_status = 'dirty' WHERE id = ?");
    $stmt2->bind_param("i", $roomId);
    $saved2 = $stmt2->execute();
    $stmt2->close();
    if (!$saved2) {
        throw new Exception("Could not update room.");
    }
}

/* Save a housekeeping task or cleaning schedule. */
function saveHousekeepingTask($conn, $data, $details) {
    $roomNumber = $data['room_number'] ?? '';
    if (isset($data['room_id']) && $data['room_id'] !== '') {
        $room = requireRecord($conn, 'rooms', parseRecordId($data['room_id']));
        $roomNumber = $room['room_number'];
    }

    $taskType = $data['task_type'] ?? 'Cleaning';
    $priority = $data['priority'] ?? 'Normal';
    $scheduledDate = $data['scheduled_date'] ?? $data['schedule_date'] ?? null;
    $assignedTo = $data['assigned_to'] ?? $data['guest_name'] ?? '';
    $status = $data['status'] ?? $data['cleaning_status'] ?? 'pending';

    $sql = "INSERT INTO housekeeping_tasks (room_number, task_type, priority, scheduled_date, assigned_to, status, details_json)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssss", $roomNumber, $taskType, $priority, $scheduledDate, $assignedTo, $status, $details);
    $saved = $stmt->execute();
    $stmt->close();
    if (!$saved) {
        throw new Exception("Could not save housekeeping task.");
    }
}

/* Save a maintenance request. */
function saveMaintenanceRequest($conn, $data, $details) {
    $roomId = $data['room_id'] ?? '';
    $severity = $data['severity'] ?? 'Normal';
    $description = $data['description'] ?? '';
    $status = $data['status'] ?? 'pending';

    $sql = "INSERT INTO maintenance_requests (room_id, severity, description, status, details_json)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $roomId, $severity, $description, $status, $details);
    $saved = $stmt->execute();
    $stmt->close();
    if (!$saved) {
        throw new Exception("Could not save maintenance request.");
    }
}

/* Save a daily housekeeping report. */
function saveHousekeepingReport($conn, $data) {
    $reportDate = $data['report_date'] ?? null;
    $tasksAssigned = (int)($data['tasks_assigned'] ?? 0);
    $completedTasks = (int)($data['completed_tasks'] ?? 0);
    $pendingTasks = (int)($data['pending_tasks'] ?? 0);
    $roomsReady = (int)($data['rooms_ready'] ?? 0);

    $sql = "INSERT INTO housekeeping_reports (report_date, tasks_assigned, completed_tasks, pending_tasks, rooms_ready)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("siiii", $reportDate, $tasksAssigned, $completedTasks, $pendingTasks, $roomsReady);
    $saved = $stmt->execute();
    $stmt->close();
    if (!$saved) {
        throw new Exception("Could not save housekeeping report.");
    }
}

/* Save a payment for an existing booking. */
function savePaymentRecord($conn, $data, $details) {
    $bookingId = parseRecordId($data['billing_id'] ?? '');
    requireRecord($conn, 'bookings', $bookingId);

    $amount = (float)($data['amount'] ?? 0);
    $method = $data['payment_method'] ?? '';

    $stmt = $conn->prepare("INSERT INTO payments (booking_id, amount, payment_method, details_json) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("idss", $bookingId, $amount, $method, $details);
    $saved = $stmt->execute();
    $stmt->close();
    if (!$saved) {
        throw new Exception("Could not save payment.");
    }
}

/* Save a guest service request. */
function saveServiceRequest($conn, $data, $details, $userId) {
    $userId = (int)$userId;
    $guestId = $userId > 0 ? getOrCreateGuestId($conn, $userId) : 0;
    $guestIdOrNull = $guestId > 0 ? $guestId : null;
    $bookingId = (string)($data['booking_id'] ?? '');
    $serviceType = $data['service_type'] ?? 'General';
    $description = $data['request_details'] ?? $data['description'] ?? '';
    $status = $data['status'] ?? 'pending';

    $sql = "INSERT INTO service_requests (guest_id, booking_id, service_type, description, status, details_json)
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isssss", $guestIdOrNull, $bookingId, $serviceType, $description, $status, $details);
    $saved = $stmt->execute();
    $stmt->close();
    if (!$saved) {
        throw new Exception("Could not save service request.");
    }
}

/* Save a guest review after confirming the booking belongs to this guest. */
function saveGuestReview($conn, $data, $userId) {
    $userId = (int)$userId;
    $bookingId = (string)($data['booking_id'] ?? '');

    if ($userId < 1 || !getGuestBookingByCode($userId, $bookingId)) {
        throw new Exception("Invalid guest booking.");
    }

    $guestId = getOrCreateGuestId($conn, $userId);
    $rating = (int)($data['rating'] ?? 0);
    $reviewText = $data['your_review'] ?? '';

    $stmt = $conn->prepare("INSERT INTO reviews (guest_id, booking_id, rating, review_text) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isis", $guestId, $bookingId, $rating, $reviewText);
    $saved = $stmt->execute();
    $stmt->close();
    if (!$saved) {
        throw new Exception("Could not save review.");
    }
}

/* Add a new physical room or update it if the room number already exists. */
function saveRoomRecord($conn, $data) {
    $number = trim($data['room_number'] ?? '');
    if ($number === '') {
        return;
    }

    $roomType = $data['room_type'] ?? '';
    if (!empty($data['room_type_id'])) {
        $typeRow = requireRecord($conn, 'room_types', (int)$data['room_type_id']);
        $roomType = $typeRow['type_name'];
    }

    $floor = $data['floor'] ?? '';
    $status = $data['status'] ?? $data['room_status'] ?? 'available';
    $cleaning = $data['cleaning_status'] ?? 'clean';
    $notes = $data['notes'] ?? '';

    $check = $conn->prepare("SELECT id FROM rooms WHERE room_number = ? LIMIT 1");
    $check->bind_param("s", $number);
    $check->execute();
    $result = $check->get_result();
    $existing = $result ? $result->fetch_assoc() : null;
    $check->close();

    if ($existing) {
        $stmt = $conn->prepare("UPDATE rooms SET room_type = ?, floor_no = ?, status = ?, cleaning_status = ?, notes = ? WHERE room_number = ?");
        $stmt->bind_param("ssssss", $roomType, $floor, $status, $cleaning, $notes, $number);
    } else {
        $stmt = $conn->prepare("INSERT INTO rooms (room_number, room_type, floor_no, status, cleaning_status, notes) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $number, $roomType, $floor, $status, $cleaning, $notes);
    }

    $saved = $stmt->execute();
    $stmt->close();
    if (!$saved) {
        throw new Exception("Could not save room.");
    }
}

/* Save an admin booking or a walk-in guest check-in booking. */
function saveBookingRecord($conn, $route, $data, $details) {
    $isWalkIn = (strpos($route, 'Walk-in Guest') !== false);
    $guestId = (int)($data['guest_id'] ?? 0);

    if ($isWalkIn) {
        $name = $data['name'];
        $email = $data['email'];
        $phone = $data['phone'];
        $nationality = $data['nationality'];
        $nationalId = $data['national_id'];

        $stmt = $conn->prepare("INSERT INTO guests (full_name, email, phone, nationality, national_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $email, $phone, $nationality, $nationalId);
        $saved = $stmt->execute();
        $stmt->close();
        if (!$saved) {
            throw new Exception("Could not register walk-in guest.");
        }
        $guestId = (int)$conn->insert_id;
    }

    requireRecord($conn, 'guests', $guestId);

    $roomId = (int)($data['room_id'] ?? 0);
    $room = requireRecord($conn, 'rooms', $roomId);

    $checkin = $data['checkin_date'] ?? $data['check_in_date'] ?? null;
    $checkout = $data['checkout_date'] ?? $data['check_out_date'] ?? null;
    $guestCount = (int)($data['num_guests'] ?? $data['number_of_guests'] ?? 1);
    $status = $data['status'] ?? $data['booking_status'] ?? 'pending';

    $priceText = (string)($data['total_price'] ?? $data['total_amount'] ?? '0');
    $price = (float)str_replace(array(',', '$', ' '), '', $priceText);

    if ($isWalkIn) {
        if ($room['status'] !== 'available' || $room['cleaning_status'] !== 'clean') {
            throw new Exception("Room is unavailable.");
        }

        $roomType = requireRecord($conn, 'room_types', (int)$data['room_type_id']);
        $nights = (int)round((strtotime($checkout) - strtotime($checkin)) / 86400);
        $price = (float)$roomType['base_price'] * $nights;
        $status = 'checked_in';

        $stmtRoom = $conn->prepare("UPDATE rooms SET status = 'occupied' WHERE id = ?");
        $stmtRoom->bind_param("i", $roomId);
        $roomUpdated = $stmtRoom->execute();
        $stmtRoom->close();
        if (!$roomUpdated) {
            throw new Exception("Could not update room status.");
        }
    }

    if ($checkin && $checkout && $checkout > $checkin) {
        $sql = "INSERT INTO bookings (guest_id, room_id, checkin_date, checkout_date, guests_count, total_price, status, details_json)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmtBooking = $conn->prepare($sql);
        $stmtBooking->bind_param("iissidss", $guestId, $roomId, $checkin, $checkout, $guestCount, $price, $status, $details);
        $saved = $stmtBooking->execute();
        $stmtBooking->close();
        if (!$saved) {
            throw new Exception("Could not save booking.");
        }
    }
}

/* Add or update a staff member account. */
function saveStaffRecord($conn, $data) {
    $name = $data['name'] ?? '';
    $username = $data['username'] ?? '';
    $email = $data['email'] ?? '';
    $phone = $data['phone'] ?? '';
    $role = $data['role'] ?? 'receptionist';
    $password = $data['password'] ?? '';
    $isActive = (int)($data['is_active'] ?? 1);
    $allowedRoles = array('admin', 'receptionist', 'housekeeping', 'guest');

    if (!$name || !$username || !$password || !in_array($role, $allowedRoles, true)) {
        return;
    }

    // Guest accounts use password_hash(); staff demo accounts keep plain password.
    if ($role === 'guest') {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $plainPassword = null;
    } else {
        $passwordHash = null;
        $plainPassword = $password;
    }

    $check = $conn->prepare("SELECT id FROM users WHERE username = ? LIMIT 1");
    $check->bind_param("s", $username);
    $check->execute();
    $result = $check->get_result();
    $existing = $result ? $result->fetch_assoc() : null;
    $check->close();

    if ($existing) {
        $stmt = $conn->prepare("UPDATE users SET full_name = ?, email = ?, phone = ?, password_hash = ?, password = ?, role = ?, is_active = ? WHERE username = ?");
        $stmt->bind_param("ssssssis", $name, $email, $phone, $passwordHash, $plainPassword, $role, $isActive, $username);
    } else {
        $stmt = $conn->prepare("INSERT INTO users (full_name, username, email, phone, password_hash, password, role, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssi", $name, $username, $email, $phone, $passwordHash, $plainPassword, $role, $isActive);
    }

    $saved = $stmt->execute();
    $stmt->close();
    if (!$saved) {
        throw new Exception("Could not save staff member.");
    }
}

/* Add or update a guest user account and guest profile from Admin panel. */
function saveGuestProfileRecord($conn, $data) {
    $name = $data['name'] ?? '';
    $email = $data['email'] ?? '';
    if (!$name || !$email) {
        return;
    }

    $username = $data['username'] ?? '';
    $phone = $data['phone'] ?? '';
    $nationality = $data['nationality'] ?? '';
    $nationalId = $data['national_id'] ?? '';
    $passwordHash = password_hash($data['password'], PASSWORD_DEFAULT);
    $isActive = (int)($data['is_active'] ?? 1);

    $checkUser = $conn->prepare("SELECT id, role FROM users WHERE username = ? OR email = ?");
    $checkUser->bind_param("ss", $username, $email);
    $checkUser->execute();
    $result = $checkUser->get_result();
    $matches = $result ? $result->fetch_all(MYSQLI_ASSOC) : array();
    $checkUser->close();

    if (count($matches) > 1 || (!empty($matches) && $matches[0]['role'] !== 'guest')) {
        throw new Exception("Account conflict: username or email already belongs to another account.");
    }

    if (!empty($matches)) {
        $userId = (int)$matches[0]['id'];
        $stmtUser = $conn->prepare("UPDATE users SET full_name = ?, username = ?, email = ?, phone = ?, password_hash = ?, is_active = ? WHERE id = ?");
        $stmtUser->bind_param("sssssii", $name, $username, $email, $phone, $passwordHash, $isActive, $userId);
        $userSaved = $stmtUser->execute();
        $stmtUser->close();
        if (!$userSaved) {
            throw new Exception("Could not update guest account.");
        }
    } else {
        $stmtUser = $conn->prepare("INSERT INTO users (full_name, username, email, phone, password_hash, is_active, role) VALUES (?, ?, ?, ?, ?, ?, 'guest')");
        $stmtUser->bind_param("sssssi", $name, $username, $email, $phone, $passwordHash, $isActive);
        $userSaved = $stmtUser->execute();
        $stmtUser->close();
        if (!$userSaved) {
            throw new Exception("Could not create guest account.");
        }
        $userId = (int)$conn->insert_id;
    }

    $checkGuest = $conn->prepare("SELECT id FROM guests WHERE user_id = ? LIMIT 1");
    $checkGuest->bind_param("i", $userId);
    $checkGuest->execute();
    $guestResult = $checkGuest->get_result();
    $existingGuest = $guestResult ? $guestResult->fetch_assoc() : null;
    $checkGuest->close();

    if ($existingGuest) {
        $stmtGuest = $conn->prepare("UPDATE guests SET full_name = ?, email = ?, phone = ?, nationality = ?, national_id = ? WHERE user_id = ?");
        $stmtGuest->bind_param("sssssi", $name, $email, $phone, $nationality, $nationalId, $userId);
    } else {
        $stmtGuest = $conn->prepare("INSERT INTO guests (full_name, email, phone, nationality, national_id, user_id) VALUES (?, ?, ?, ?, ?, ?)");
        $stmtGuest->bind_param("sssssi", $name, $email, $phone, $nationality, $nationalId, $userId);
    }

    $guestSaved = $stmtGuest->execute();
    $stmtGuest->close();
    if (!$guestSaved) {
        throw new Exception("Could not save guest profile.");
    }
}

?>
