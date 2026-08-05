<?php

session_start();

require 'connect.php';

    $username = $_POST['username'];
    $password = $_POST['password'];

    try {
        $stmt = $con->prepare("SELECT * FROM member WHERE username = ?");
        $stmt->execute([$username]);

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch();
            $hashedPassword = $row['password'];

            // Verify the password
            if (password_verify($password, $hashedPassword)) {
                echo json_encode(array("status" => "success", "msg" => "Login successful!"));
              
                $_SESSION['member_id'] = $row['member_id'];
				$_SESSION['username'] = $row['username'];
                $_SESSION['fname'] = $row['fname'];
                $_SESSION['lname'] = $row['lname'];
				$_SESSION['status'] = $row['status'];
                $_SESSION['img'] = $row['img'];


				if (!empty($_POST['remember'])) {
					setcookie('username', $_POST['username'], time() + (10 * 365 * 24 * 60 * 60));
					setcookie('password', $_POST['password'], time() + (10 * 365 * 24 * 60 * 60));
				} else {
					if (isset($_COOKIE['username'])) {
						setcookie('username', '');
		
						if (isset($_COOKIE['password'])) {
							setcookie('password', '');
						}
					}
				}

              
            } else {
                echo json_encode(array("status" => "error", "msg" => "Invalid Password"));
             
            }
        } else {
            // Invalid username
            echo json_encode(array("status" => "error", "msg" => "Invalid Username"));
         
        }
    } catch (PDOException $e) {
        // Login failed
        echo json_encode(array("status" => "error", "msg" => "Login Failed"));
     
    }

?>