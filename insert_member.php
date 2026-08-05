<?php

include ("footer.php");


if (isset($_POST['submit'])) {
    $title_id = $_POST['title_id'];
    $username = $_POST['username'];
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $telephone = $_POST['telephone'];
    $email = $_POST['email'];
    $bdate = $_POST['bdate'];
    $p_id = $_POST['p_id'];
    $img = $_FILES['img'];

    
    $check_start = $con->prepare("SELECT * FROM member");
    $check_start->execute();
    $count_member = $check_start->rowCount();
    
    {
        if(!$count_member)
        {
               $status= '3';
        }
        else{
            $status= '1';
        }
    }

 

    $password = date("dmY",strtotime($bdate));
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $check_email = $con->prepare("SELECT email FROM member WHERE email = '$email'");
    $check_email->execute();
    $num = $check_email->fetchColumn();


        $allow = array('jpg', 'jpeg', 'png');
        $extension = explode('.', $img['name']);
        $fileActExt = strtolower(end($extension));
        $fileNew = "pic_" . $username . "." . $fileActExt;  // rand function create the rand number 
        $filePath = 'uploads/'.$fileNew;

        if (in_array($fileActExt, $allow)) {
            if ($img['size'] > 0 && $img['error'] == 0) {
                if (move_uploaded_file($img['tmp_name'], $filePath)) {
                    
                   
                    if ($num > 0) {
                        $_SESSION['warning'] = "มีอีเมลนี้อยู่ในระบบแล้ว";
                        header("location: program?page=member");
                    }else{

                  
                    
                        $sql = $con->prepare("INSERT INTO member (username, password,fname,lname,telephone,email,bdate,img,title_id,p_id,status) 
                        VALUES (:username, :password, :fname, :lname, :telephone, :email, :bdate, :img, :title_id, :p_id, :status)");
                        $sql->bindParam(":username", $username);
                        $sql->bindParam(":password", $passwordHash);
                        $sql->bindParam(":fname", $fname);
                        $sql->bindParam(":lname", $lname);
                        $sql->bindParam(":telephone", $telephone);
                        $sql->bindParam(":email", $email);
                        $sql->bindParam(":bdate", $bdate);
                        $sql->bindParam(":img", $fileNew);
                        $sql->bindParam(":title_id", $title_id);
                        $sql->bindParam(":p_id", $p_id);
                        $sql->bindParam(":status", $status);
                        $sql->execute();

                        if ($sql) {
                            $_SESSION['success'] = "เพิ่มข้อมูลเรียบร้อยแล้ว";
                            header("location: program?page=member");
                        } else {
                        $_SESSION['error'] = "เพิ่มข้อมูลไม่สำเร็จ";
                        header("location: program?page=member");
                                }
                        }
                }
            }
        }else{

            if ($num > 0) {
                $_SESSION['warning'] = "มีอีเมลนี้อยู่ในระบบแล้ว";
                header("location: program?page=member");
            }else{

                $img = 'No_image.png';
            
                $sql = $con->prepare("INSERT INTO member(username, password,fname,lname,telephone,email,bdate,title_id,p_id,status,img) 
                VALUES(:username, :password, :fname, :lname, :telephone, :email, :bdate, :title_id, :p_id, :status,:img)");
                $sql->bindParam(":username", $username);
                $sql->bindParam(":password", $passwordHash);
                $sql->bindParam(":fname", $fname);
                $sql->bindParam(":lname", $lname);
                $sql->bindParam(":telephone", $telephone);
                $sql->bindParam(":email", $email);
                $sql->bindParam(":bdate", $bdate);
                $sql->bindParam(":title_id", $title_id);
                $sql->bindParam(":p_id", $p_id);
                $sql->bindParam(":status", $status);
                $sql->bindParam(":img", $fileNew);
                $sql->execute();

                if ($sql) {
                    $_SESSION['success'] = "เพิ่มข้อมูลเรียบร้อยแล้ว";

                    echo "<script>
                    $(document).ready(function() {
                        Swal.fire({
                            title: 'success',
                            text: 'เพิ่มข้อมูลเรียบร้อยแล้ว!',
                            icon: 'success',
                            timer: 1000,
                            showConfirmButton: false
                        });
                    })
                </script>";

                    header("refresh:2; url=program?page=member");
                } else {
                $_SESSION['error'] = "เพิ่มข้อมูลไม่สำเร็จ";
                header("location: program?page=member");
                        }
                }

        }
}


?>