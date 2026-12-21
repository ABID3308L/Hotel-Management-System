<?php

require_once __DIR__ . '/../config/Database.php';

/* Find an active user for login. */
function findLogin($identity, $role) {
    $conn = getConnection();

    $sql = "SELECT * FROM users
            WHERE (username = ? OR email = ?)
            AND role = ? AND is_active = 1
            LIMIT 1";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        $conn->close();
        return null;
    }

    $stmt->bind_param("sss", $identity, $identity, $role);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result ? $result->fetch_assoc() : null;

    $stmt->close();
    $conn->close();

    return $user ?: null;
}

/* Check whether a username or email is already registered. */
function usernameExists($username, $email) {
    $conn = getConnection();

    $sql = "SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        $conn->close();
        return true;
    }

    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $exists = ($result && $result->num_rows > 0);

    $stmt->close();
    $conn->close();

    return $exists;
}

/* Create a Guest account and its Guest profile together. */
function createGuest($data) {
    $conn = getConnection();

    $fullName = $data['fullName'];
    $username = $data['username'];
    $email = $data['email'];
    $phone = $data['phone'];
    $passwordHash = password_hash($data['password'], PASSWORD_DEFAULT);
    $role = 'guest';

    $conn->begin_transaction();

    $sql1 = "INSERT INTO users (full_name, username, email, phone, password_hash, role)
             VALUES (?, ?, ?, ?, ?, ?)";
    $stmt1 = $conn->prepare($sql1);

    if (!$stmt1) {
        $conn->rollback();
        $conn->close();
        return false;
    }

    $stmt1->bind_param("ssssss", $fullName, $username, $email, $phone, $passwordHash, $role);
    $userSaved = $stmt1->execute();
    $stmt1->close();

    if (!$userSaved) {
        $conn->rollback();
        $conn->close();
        return false;
    }

    $userId = (int)$conn->insert_id;

    $sql2 = "INSERT INTO guests (user_id, full_name, email, phone) VALUES (?, ?, ?, ?)";
    $stmt2 = $conn->prepare($sql2);

    if (!$stmt2) {
        $conn->rollback();
        $conn->close();
        return false;
    }

    $stmt2->bind_param("isss", $userId, $fullName, $email, $phone);
    $guestSaved = $stmt2->execute();
    $stmt2->close();

    if ($guestSaved) {
        $conn->commit();
        $conn->close();
        return true;
    }

    $conn->rollback();
    $conn->close();
    return false;
}

/* Save a Guest profile submitted by Receptionist/Admin. */
function saveGuestRegistration($name, $email, $phone, $nationality, $nationalId) {
    $conn = getConnection();

    $sql = "INSERT INTO guests (full_name, email, phone, nationality, national_id)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        $conn->close();
        return false;
    }

    $stmt->bind_param("sssss", $name, $email, $phone, $nationality, $nationalId);
    $saved = $stmt->execute();

    $stmt->close();
    $conn->close();

    return $saved;
}

?>
