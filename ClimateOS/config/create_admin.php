<?php

require_once "db.php";


$government_id = "PUNE-GOV-001";

$full_name = "Pune Administrator";

$password = "admin123";

$department = "Pune Municipal Government";

$role = "Administrator";


$hashed_password =
    password_hash(
        $password,
        PASSWORD_DEFAULT
    );


$sql = "
INSERT INTO government_users
(
    government_id,
    full_name,
    password,
    department,
    role
)
VALUES (?, ?, ?, ?, ?)
";


$stmt = $conn->prepare($sql);


$stmt->bind_param(
    "sssss",
    $government_id,
    $full_name,
    $hashed_password,
    $department,
    $role
);


if ($stmt->execute()) {

    echo "<h2>Government Admin Created Successfully!</h2>";

    echo "<p>Government ID: PUNE-GOV-001</p>";

    echo "<p>Password: admin123</p>";

} else {

    echo "Error: " . $stmt->error;

}


$stmt->close();

$conn->close();

?>