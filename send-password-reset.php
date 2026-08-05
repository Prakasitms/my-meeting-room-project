<?php
session_start();
require ('connect.php');

$email = $_POST["email"];
$token = bin2hex(random_bytes(16));
$token_hash = hash("sha256", $token);
$expiry = date('Y-m-d H:i:s', strtotime(' +5 minutes '));

$stmt1 = $con->prepare("SELECT * FROM member WHERE email = '$email'");
$stmt1->execute();
$row = $stmt1->fetch( PDO::FETCH_ASSOC );
$exp = $row['reset_token_expires_at'];
$date = date('Y-m-d H:i:s');

if($row == 0)
{
    $_SESSION['checkmail'] = 'Not Found Email';
    header('location: forgot');

}elseif($exp > $date)
{
    $_SESSION['ex'] = $exp;
    header('location: forgot');

}else{

$stmt = $con->prepare("UPDATE member SET reset_token_hash = ?,reset_token_expires_at = ? WHERE email = ?");

$stmt->bindParam(1, $token_hash, PDO::PARAM_STR);
$stmt->bindParam(2, $expiry, PDO::PARAM_STR);
$stmt->bindParam(3, $email, PDO::PARAM_STR);
$stmt->execute();

if ($stmt->rowCount()){

    $mail = require __DIR__ . "/mailer.php";

    $mail->setFrom("noreply@example.com");
    $mail->addAddress($email);
    $mail->Subject = "Password Reset";
    $mail->Body = <<<END
    

    Click <a href="https://localhost/reset-password?token=$token">here</a> to reset your password.

    END;

    try {

        $mail->send();

        $_SESSION['send'] = "send!";
        header('location: forgot');

    } catch (Exception $e) {

        $_SESSION['mail'] = "$mail";
        header('location: forgot');
    }

}

}


?>