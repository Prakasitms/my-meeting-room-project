<?php

include ("footer.php");


if (isset($_POST['submit'])) {

    $member_id = $_POST['member_id'];
    $booking_id = $_POST['booking_id'];
    $bstatus = $_POST['bstatus'];
    $approve_note = $_POST['approve_note'];

    $stmt_member = $con->prepare("SELECT * FROM member WHERE member_id = $member_id");
    $stmt_member->execute();
    $result = $stmt_member->fetch(PDO::FETCH_ASSOC);
    $email = $result['email'];
    $fname = $result['fname'];
    $lname = $result['lname'];

    $stmt_book = $con->prepare("SELECT * FROM booking WHERE booking_id = $booking_id");
    $stmt_book->execute();
    $data = $stmt_book->fetch(PDO::FETCH_ASSOC);
    
    $booking_code = $data['booking_code'];



 
    $sql = $con->prepare("UPDATE approve SET bstatus = :bstatus, approve_note = :approve_note WHERE booking_id = :booking_id");
    $sql->bindParam(":bstatus", $bstatus);
    $sql->bindParam(":approve_note", $approve_note);
    $sql->bindParam(":booking_id", $booking_id);
    
    $sql->execute();
    if ($sql) 
    {
        if($bstatus == 2)
        {
        
                    $mail = require __DIR__ . "/mailer.php";
                    $mail->setFrom("noreply@example.com");
                    $mail->addAddress($email);
                    $mail->Subject =  "=?UTF-8?B?".base64_encode("จองห้องประชุม SysRoom")."?=";
                   

                    $mail->Body = <<<END
                    เรียนคุณ $fname   $lname <br>
                    การจองห้องประชุม เลขที่การจอง $booking_code ได้รับการอนุมัติ การเข้าใช้งานห้องประชุม SysRoom

                    END;
                                    
                    $mail->send();

        }else{
                    $mail = require __DIR__ . "/mailer.php";
                    $mail->setFrom("noreply@example.com");
                    $mail->addAddress($email);
                    $mail->Subject = "=?UTF-8?B?".base64_encode("จองห้องประชุม SysRoom")."?=";
                    $mail->Body = <<<END
                    เรียนคุณ $fname   $lname <br>
                    การจองห้องประชุม เลขที่การจอง $booking_code ไม่ได้รับการอนุมัติ การเข้าใช้งานห้องประชุม SysRoom

                    END;

                    $mail->send();
        }
                        
            $_SESSION['success'] = "อัพเดทข้อมูลเรียบร้อยแล้ว";

            echo "<script>
            $(document).ready(function() {
                Swal.fire({
                    title: 'success',
                    text: 'อัพเดทข้อมูลเรียบร้อยแล้ว!',
                    icon: 'success',
                    timer: 1000,
                    showConfirmButton: false
                });
            })
        </script>";

            header("refresh:2; url=?page=approve");
        } else {
        $_SESSION['error'] = "อัพเดทข้อมูลไม่สำเร็จ";
        header("location: ?page=approve");
                }
        }
  
          
       
   

?>