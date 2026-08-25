<?php

include "../config/db.php";

$email = "citizen@gmail.com";
$new_password = "citizen123";

$hashed_password = password_hash(
    $new_password,
    PASSWORD_DEFAULT
);

$stmt = mysqli_prepare(
    $conn,
    "UPDATE citizens
     SET password = ?
     WHERE email = ?"
);

mysqli_stmt_bind_param(
    $stmt,
    "ss",
    $hashed_password,
    $email
);

if (mysqli_stmt_execute($stmt)) {

    if (mysqli_stmt_affected_rows($stmt) > 0) {

        echo "<h2>Citizen Password Reset Successfully!</h2>";
        echo "<p>Email: <strong>citizen@gmail.com</strong></p>";
        echo "<p>Password: <strong>citizen123</strong></p>";
        echo "<p><a href='login.php'>Go to Citizen Login</a></p>";

    } else {

        echo "<h2>No citizen found with this email.</h2>";
    }

} else {

    echo "<h2>Password Reset Failed</h2>";
    echo "<p>" . htmlspecialchars(mysqli_stmt_error($stmt)) . "</p>";
}

mysqli_stmt_close($stmt);

?>