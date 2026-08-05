<?php

session_start();

require ('connect.php');

$token = $_POST["token"];

$token_hash = hash("sha256", $token);

$sql = "SELECT * FROM member
        WHERE reset_token_hash = ?";

$stmt = $con->prepare($sql);

$stmt->bindParam(1, $token_hash);

$stmt->execute();

$result = $stmt->fetch( PDO::FETCH_ASSOC );

if ($result === null) {
    die("token not found");
}

if (strtotime($result["reset_token_expires_at"]) <= time()) {
    die("token has expired");
}

if (strlen($_POST["password"]) < 6) {
    die("Password must be at least 8 characters");
}

if ( ! preg_match("/[a-z]/i", $_POST["password"])) {
    die("Password must contain at least one letter");
}

if ( ! preg_match("/[0-9]/", $_POST["password"])) {
    die("Password must contain at least one number");
}

if ($_POST["password"] !== $_POST["password_confirmation"]) {
    die("Passwords must match");
}


$password = password_hash($_POST["password"], PASSWORD_DEFAULT);


$sql1 = "UPDATE member
        SET password = ?,
            reset_token_hash = NULL,
            reset_token_expires_at = NULL
        WHERE member_id = ?";

$stmt = $con->prepare($sql1);

$stmt->bindParam(1, $password);
$stmt->bindParam(2, $result["member_id"]);

$pass = $stmt->execute();

$_SESSION['reset-pass'] = "reset password";

header('location: index');