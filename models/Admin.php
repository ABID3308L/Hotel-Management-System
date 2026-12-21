<?php

require_once __DIR__ . '/../config/Database.php';

/* Check that a date string uses YYYY-MM-DD format and is a real date. */
function isValidAdminDate($date) {
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        return false;
    }
    $parts = explode('-', $date);
    return checkdate((int)$parts[1], (int)$parts[2], (int)$parts[0]);
}

/* Fetch dropdown option rows (id, label) from the database. */
function getAdminOptionRows($kind) {
    $queries = array(
        'guest' => 'SELECT id, full_name AS label FROM guests ORDER BY full_name',
        'type' => 'SELECT id, type_name AS label FROM room_types ORDER BY type_name',
        'room' => 'SELECT id, CONCAT(room_number, " - ", COALESCE(room_type, "")) AS label FROM rooms ORDER BY room_number',
        'room_number' => 'SELECT room_number AS id, room_number AS label FROM rooms ORDER BY room_number',
        'housekeeper' => "SELECT id, full_name AS label FROM users WHERE role = 'housekeeping' AND is_active = 1 ORDER BY full_name",
        'reporter' => 'SELECT id, CONCAT(full_name, " (", role, ")") AS label FROM users ORDER BY full_name'
    );

    if (!isset($queries[$kind])) {
        return array();
    }

    $conn = getConnection();
    $result = $conn->query($queries[$kind]);

    if (!$result) {
        $conn->close();
        return null;
    }

    $rows = array();
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }

    $result->free();
    $conn->close();

    return $rows;
}

/* Fetch payment data and total revenue for the given period/date range. */
function getRevenueReportData($period = 'this_month', $startDate = '', $endDate = '') {
    $today = date('Y-m-d');

    switch ($period) {
        case 'today':
            $startDate = $today;
            $endDate = $today;
            break;

        case 'last_month':
            $startDate = date('Y-m-01', strtotime('first day of last month'));
            $endDate = date('Y-m-t', strtotime('last day of last month'));
            break;

        case 'this_year':
            $startDate = date('Y-01-01');
            $endDate = date('Y-12-31');
            break;

        case 'this_month':
            $startDate = date('Y-m-01');
            $endDate = date('Y-m-t');
            break;

        case 'custom':
            break;

        default:
            return array('error' => 'Invalid period.');
    }

    if (!isValidAdminDate($startDate) || !isValidAdminDate($endDate)) {
        return array('error' => 'Select valid dates.');
    }

    if ($startDate > $endDate) {
        return array('error' => 'End date must be on or after start date.');
    }

    $conn = getConnection();
    $sql = "SELECT id, booking_id, amount, payment_method, status, created_at
            FROM payments
            WHERE created_at BETWEEN ? AND ?
            AND status IN ('recorded', 'paid', 'completed', 'success')
            ORDER BY created_at DESC";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        $conn->close();
        return array('error' => 'Unable to load revenue. Check database setup.', 'is_db_error' => true);
    }

    $startDateTime = $startDate . ' 00:00:00';
    $endDateTime = $endDate . ' 23:59:59';
    $stmt->bind_param("ss", $startDateTime, $endDateTime);

    if (!$stmt->execute()) {
        $stmt->close();
        $conn->close();
        return array('error' => 'Unable to load revenue. Check database setup.', 'is_db_error' => true);
    }

    $result = $stmt->get_result();
    $rows = array();
    $total = 0;

    while ($result && ($row = $result->fetch_assoc())) {
        $rows[] = $row;
        $total += (float)$row['amount'];
    }

    $stmt->close();
    $conn->close();

    return array(
        'start_date' => $startDate,
        'end_date' => $endDate,
        'total' => $total,
        'rows' => $rows
    );
}

/* Search room or housekeeping history records and return raw rows. */
function getSearchResultsData($route, $data) {
    $isHistory = ($route === 'housekeeping/history.html');
    $table = $isHistory ? 'housekeeping_tasks' : 'rooms';

    if ($isHistory) {
        $columns = array('room_number', 'task_type', 'scheduled_date', 'priority', 'status');
    } else {
        $columns = array('room_number', 'room_type', 'status', 'cleaning_status');
    }

    $conditions = array();
    $types = '';
    $values = array();

    foreach ($columns as $column) {
        $inputName = ($column === 'status' && !$isHistory) ? 'room_status' : $column;
        $value = trim($data[$inputName] ?? '');

        if ($value !== '') {
            $conditions[] = $column . ' LIKE ?';
            $types .= 's';
            $values[] = '%' . $value . '%';
        }
    }

    $sql = 'SELECT ' . implode(', ', $columns) . ' FROM ' . $table;
    if (!empty($conditions)) {
        $sql .= ' WHERE ' . implode(' AND ', $conditions);
    }
    $sql .= ' ORDER BY id DESC';

    $conn = getConnection();
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        $conn->close();
        return array('error' => 'Unable to load records. Check database setup.');
    }

    // Dynamic filter query: unpack values only when filters are provided.
    if ($types !== '' && !empty($values)) {
        $stmt->bind_param($types, ...$values);
    }

    if (!$stmt->execute()) {
        $stmt->close();
        $conn->close();
        return array('error' => 'Unable to load records. Check database setup.');
    }

    $result = $stmt->get_result();
    $rows = array();

    while ($result && ($row = $result->fetch_assoc())) {
        $rows[] = $row;
    }

    $stmt->close();
    $conn->close();

    return array(
        'columns' => $columns,
        'rows' => $rows
    );
}

/* Fetch formatted record rows for the current Admin page. */
function getAdminRecordsData($route) {
    $pages = array(
        'Admin - Add  Edit Booking Form.html' => array(
            'All Booking History',
            "SELECT b.id,
                    COALESCE(g.full_name, 'Unassigned') AS Guest,
                    COALESCE(r.room_number, 'To be assigned') AS `Room No.`,
                    r.room_type AS `Room Type`,
                    b.details_json,
                    b.checkin_date AS `Check-in`,
                    b.checkout_date AS `Check-out`,
                    b.total_price AS `Total Amount (BDT)`,
                    b.status AS Status
             FROM bookings b
             LEFT JOIN guests g ON g.id = b.guest_id
             LEFT JOIN rooms r ON r.id = b.room_id
             ORDER BY b.id DESC"
        ),

        'Admin - Add  Edit Guest Profile Form.html' => array(
            'Guest Profiles',
            'SELECT id AS ID, full_name AS Name, email AS Email, phone AS Phone,
                    nationality AS Nationality, created_at AS Registered
             FROM guests ORDER BY id DESC'
        ),

        'Admin - Add  Edit Physical Room Form.html' => array(
            'Physical Room Records',
            'SELECT id AS ID, room_number AS `Room No.`, room_type AS `Room Type`,
                    floor_no AS Floor, status AS Status,
                    cleaning_status AS `Cleaning Status`, notes AS Notes
             FROM rooms ORDER BY room_number'
        ),

        'Admin - Add  Edit Room Type & Amenities Form.html' => array(
            'Room Types & Amenities',
            'SELECT id AS ID, type_name AS `Room Type`, base_price AS `Price (BDT)`,
                    max_guests AS Capacity, description AS Description
             FROM room_types ORDER BY id DESC'
        ),

        'Admin - Add  Edit Staff Member & Role Form.html' => array(
            'Staff Members',
            "SELECT id AS ID, full_name AS Name, username AS Username, email AS Email,
                    phone AS Phone, role AS Role,
                    IF(is_active = 1, 'Active', 'Inactive') AS Status
             FROM users WHERE role <> 'guest' ORDER BY id DESC"
        ),

        'Admin - Broadcast Announcement Form.html' => array(
            'Announcement History',
            'SELECT id AS ID, title AS Title, content AS Message,
                    valid_until AS `Valid Until`, status AS Status,
                    created_at AS Created
             FROM announcements ORDER BY id DESC'
        ),

        'Admin - Seasonal Pricing Rule Form.html' => array(
            'Seasonal Pricing Rules',
            'SELECT p.id AS ID, p.rule_name AS Rule, t.type_name AS `Room Type`,
                    p.start_date AS `Start Date`, p.end_date AS `End Date`,
                    p.price_per_night AS `Price (BDT)`
             FROM pricing_rules p
             LEFT JOIN room_types t ON t.id = p.room_type_id
             ORDER BY p.id DESC'
        ),

        'Admin - Service & Maintenance Dispatch Form.html' => array(
            'Maintenance Requests',
            'SELECT id AS ID, room_id AS `Room Reference`, severity AS Severity,
                    description AS Description, status AS Status,
                    created_at AS Created
             FROM maintenance_requests ORDER BY id DESC'
        )
    );

    $pageName = basename($route);
    if (!isset($pages[$pageName])) {
        return null;
    }

    $title = $pages[$pageName][0];
    $sql = $pages[$pageName][1];

    $conn = getConnection();
    $result = $conn->query($sql);

    if (!$result) {
        $conn->close();
        return array(
            'title' => $title,
            'rows' => array(),
            'error' => 'Unable to load records. Check the database connection.'
        );
    }

    $rows = array();
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }

    $result->free();
    $conn->close();

    // Format booking code and fallback room type in PHP instead of complex SQL.
    if ($pageName === 'Admin - Add  Edit Booking Form.html') {
        $formattedRows = array();
        foreach ($rows as $row) {
            $details = json_decode($row['details_json'] ?? '', true);
            $roomType = $row['Room Type'] ?: ($details['room_type'] ?? 'Not specified');

            $formattedRows[] = array(
                'Booking ID' => 'BK-' . str_pad((string)$row['id'], 6, '0', STR_PAD_LEFT),
                'Guest' => $row['Guest'],
                'Room No.' => $row['Room No.'],
                'Room Type' => $roomType,
                'Check-in' => $row['Check-in'],
                'Check-out' => $row['Check-out'],
                'Total Amount (BDT)' => $row['Total Amount (BDT)'],
                'Status' => $row['Status']
            );
        }
        $rows = $formattedRows;
    }

    return array(
        'title' => $title,
        'rows' => $rows
    );
}

?>
