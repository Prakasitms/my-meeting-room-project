
<?php 
 include ("footer.php");


if (isset($_POST['update'])) {
    $room_id = $_POST['room_id'];
    $room_name = $_POST['room_name'];
    $room_place = $_POST['room_place'];
    $room_capacity = $_POST['room_capacity'];
    $room_detail = $_POST['room_detail'];
    $rstatus = $_POST['rstatus'];

    $img = $_FILES['img'];
    
    $img2 = $_POST['img2'];
    $upload = $_FILES['img']['name'];

    if ($upload != '') {
        $allow = array('jpg', 'jpeg', 'png');
        $extension = explode('.', $img['name']);
        $fileActExt = strtolower(end($extension));
        $fileNew = "pic_" . rand() . "." . $fileActExt;  // rand function create the rand number 
        
        $filePath = 'images/'.$fileNew;

        if (in_array($fileActExt, $allow)) {
            if ($img['size'] > 0 && $img['error'] == 0) {
               move_uploaded_file($img['tmp_name'], $filePath);
            }
        }

    } else {
        $fileNew = $img2;
    }

    $sql = $con->prepare("UPDATE room SET room_name = :room_name, room_place = :room_place, room_capacity = :room_capacity, room_detail = :room_detail,
    rstatus = :rstatus, img = :img WHERE room_id = :room_id");

    $sql->bindParam(":room_id", $room_id);
    $sql->bindParam(":room_name", $room_name);
    $sql->bindParam(":room_place", $room_place);
    $sql->bindParam(":room_capacity", $room_capacity);
    $sql->bindParam(":room_detail", $room_detail);
    $sql->bindParam(":rstatus", $rstatus);
    $sql->bindParam(":img", $fileNew);
    $sql->execute();


    if ($sql) {
        $_SESSION['success'] = "ข้อมูลได้รับการอัปเดตเรียบร้อยแล้ว";
        echo "<script>
            $(document).ready(function() {
                Swal.fire({
                    title: 'success',
                    text: 'อัปเดตข้อมูลเรียบร้อยแล้ว!',
                    icon: 'success',
                    timer: 1000,
                    showConfirmButton: false
                });
            })
        </script>";
        header("refresh:2; url=program?page=room");
    } else {
        $_SESSION['error'] = "เกิดข้อผิดพลาด";
        header("location: program?page=room");
    }
      
                
}


?>