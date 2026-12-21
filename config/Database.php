
<?php

function getConnection() {
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "hotel_relax";

    
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $conn->set_charset("utf8mb4");

    return $conn;
}


// 1. CREATE TABLE

function createGuestTable() {

    $conn = getConnection();

    $sql = "CREATE TABLE IF NOT EXISTS guests (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        firstname VARCHAR(30) NOT NULL,
        lastname VARCHAR(30) NOT NULL,
        email VARCHAR(50),
        reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";

    if ($conn->query($sql) === TRUE) {
        echo "Table created successfully";
    } else {
        echo "Error creating table: " . $conn->error;
    }

    $conn->close();
}


// 2. INSERT DATA

function insertGuest($firstname, $lastname, $email) {

    $conn = getConnection();

    $firstname = $conn->real_escape_string($firstname);
    $lastname = $conn->real_escape_string($lastname);
    $email = $conn->real_escape_string($email);

    $sql = "INSERT INTO guests (firstname, lastname, email)
    VALUES ('$firstname', '$lastname', '$email')";

    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $conn->error;
    }

    $conn->close();
}


// 3. SELECT DATA

function selectGuest() {

    $conn = getConnection();

    $sql = "SELECT * FROM guests";
    $result = $conn->query($sql);

    $guests = array();

    if ($result->num_rows > 0) {

        while ($row = $result->fetch_assoc()) {
            $guests[] = $row;
        }

    }

    $conn->close();

    return $guests;
}


// 4. UPDATE DATA

function updateGuest($id, $lastname) {

    $conn = getConnection();

    $id = (int)$id;
    $lastname = $conn->real_escape_string($lastname);

    $sql = "UPDATE guests SET lastname='$lastname' WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "Record updated successfully";
    } else {
        echo "Error updating record: " . $conn->error;
    }

    $conn->close();
}


// 5. DELETE DATA

function deleteGuest($id) {

    $conn = getConnection();

    $id = (int)$id;

    $sql = "DELETE FROM guests WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "Record deleted successfully";
    } else {
        echo "Error deleting record: " . $conn->error;
    }

    $conn->close();
}

?>
