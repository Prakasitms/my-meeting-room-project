
<?php 
 include ("footer.php");


if (isset($_POST['update_title'])) {
    $title_id = $_POST['title_id'];
    $title = $_POST['title'];

    $sql = $con->prepare("UPDATE title SET title = :title WHERE title_id = :title_id");

    $sql->bindParam(":title_id", $title_id);
    $sql->bindParam(":title", $title);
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
        header("refresh:2; url=program?page=title");
    } else {
        $_SESSION['error'] = "เกิดข้อผิดพลาด";
        header("location: program?page=title");
    }
      
                
}elseif (isset($_POST['update_position'])) {
    $p_id = $_POST['p_id'];
    $p_name = $_POST['p_name'];

    $sql = $con->prepare("UPDATE position SET p_name = :p_name WHERE p_id = :p_id");
    $sql->bindParam(":p_id", $p_id);
    $sql->bindParam(":p_name", $p_name);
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
        header("refresh:2; url=program?page=position");
    } else {
        $_SESSION['error'] = "เกิดข้อผิดพลาด";
        header("location: program?page=position");
    }
      
                
}elseif (isset($_POST['update_status'])) {
    $status = $_POST['status'];
    $statusName = $_POST['statusName'];

    $sql = $con->prepare("UPDATE status SET statusName = :statusName WHERE status = :status");
    $sql->bindParam(":status", $status);
    $sql->bindParam(":statusName", $statusName);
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
        header("refresh:2; url=program?page=status");
    } else {
        $_SESSION['error'] = "เกิดข้อผิดพลาด";
        header("location: program?page=status");
    }

}elseif (isset($_POST['update_requirement'])) {
    $require_id = $_POST['require_id'];
    $require_name = $_POST['require_name'];

    $sql = $con->prepare("UPDATE requirement SET require_name = :require_name WHERE require_id = :require_id");
    $sql->bindParam(":require_id", $require_id);
    $sql->bindParam(":require_name", $require_name);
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
        header("refresh:2; url=program?page=requirement");
    } else {
        $_SESSION['error'] = "เกิดข้อผิดพลาด";
        header("location: program?page=requirement");
    }
}elseif (isset($_POST['update_rstatus'])) {
    $rstatus = $_POST['rstatus'];
    $rstatusName = $_POST['rstatusName'];

    $sql = $con->prepare("UPDATE rstatus SET rstatusName = :rstatusName WHERE rstatus = :rstatus");
    $sql->bindParam(":rstatus", $rstatus);
    $sql->bindParam(":rstatusName", $rstatusName);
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
        header("refresh:2; url=program?page=rstatus");
    } else {
        $_SESSION['error'] = "เกิดข้อผิดพลาด";
        header("location: program?page=rstatus");
    }
}




?>