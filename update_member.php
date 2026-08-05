
<?php 
 include ("footer.php");


if (isset($_POST['update'])) {
    $member_id = $_POST['member_id'];
    $username = $_POST['username'];
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $telephone = $_POST['telephone'];
    $email = $_POST['email'];
    $bdate = $_POST['bdate'];
    $title_id = $_POST['title_id'];
    $p_id = $_POST['p_id'];
    $img = $_FILES['img'];
    
    $img2 = $_POST['img2'];
    $upload = $_FILES['img']['name'];

    if ($upload != '') {
        $allow = array('jpg', 'jpeg', 'png');
        $extension = explode('.', $img['name']);
        $fileActExt = strtolower(end($extension));
        $fileNew = "pic_" . $username . "." . $fileActExt;
        
        $filePath = 'uploads/'.$fileNew;

        if (in_array($fileActExt, $allow)) {
            if ($img['size'] > 0 && $img['error'] == 0) {
               move_uploaded_file($img['tmp_name'], $filePath);
            }
        }

    } else {
        $fileNew = $img2;
    }

    $sql = $con->prepare("UPDATE member SET username = :username, fname = :fname, lname = :lname, telephone = :telephone,
    email = :email, bdate = :bdate, img = :img, title_id = :title_id, p_id = :p_id, status= :status WHERE member_id = :member_id");

    $sql->bindParam(":member_id", $member_id);
    $sql->bindParam(":username", $username);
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
        header("refresh:2; url=program?page=member");
    } else {
        $_SESSION['error'] = "เกิดข้อผิดพลาด";
        header("location: program?page=member");
    }
      
                
}


?>