<?php

include ("footer.php");


if (isset($_POST['submit'])) {
    $room_name = $_POST['room_name'];
    $room_place = $_POST['room_place'];
    $room_capacity = $_POST['room_capacity'];
    $room_detail = $_POST['room_detail'];
    $img = $_FILES['img'];

    $rstatus= '1';

    $allow = array('jpg', 'jpeg', 'png');
    $extension = explode('.', $img['name']);
    $fileActExt = strtolower(end($extension));
    $fileNew = "pic_" . rand() . "." . $fileActExt;  // rand function create the rand number 
    $filePath = 'images/'.$fileNew;

    if (in_array($fileActExt, $allow)) {
        if ($img['size'] > 0 && $img['error'] == 0) {
            move_uploaded_file($img['tmp_name'], $filePath);

            $sql = $con->prepare("INSERT INTO room (room_name, room_place, room_capacity, room_detail, rstatus, img) 
            VALUES (:room_name, :room_place, :room_capacity, :room_detail, :rstatus, :img)");
            $sql->bindParam(":room_name", $room_name);
            $sql->bindParam(":room_place", $room_place);
            $sql->bindParam(":room_capacity", $room_capacity);
            $sql->bindParam(":room_detail", $room_detail);
            $sql->bindParam(":rstatus", $rstatus);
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
            
                                header("refresh:2; url=program?page=room");
                            } else {
                            $_SESSION['error'] = "เพิ่มข้อมูลไม่สำเร็จ";
                            header("location: program?page=room");
                                    }
        }
    }else{

        $sql = $con->prepare("INSERT INTO room (room_name, room_place, room_capacity, room_detail, rstatus) 
        VALUES (:room_name, :room_place, :room_capacity, :room_detail, :rstatus)");
        $sql->bindParam(":room_name", $room_name);
        $sql->bindParam(":room_place", $room_place);
        $sql->bindParam(":room_capacity", $room_capacity);
        $sql->bindParam(":room_detail", $room_detail);
        $sql->bindParam(":rstatus", $rstatus); 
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
        
                            header("refresh:2; url=program?page=room");
                        } else {
                        $_SESSION['error'] = "เพิ่มข้อมูลไม่สำเร็จ";
                        header("location: program?page=room");
                                }


    }
          
       
                        }
   

?>