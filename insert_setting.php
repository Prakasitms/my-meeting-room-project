<?php

include ("footer.php");

if (isset($_POST['submit_title'])) {
    $title = $_POST['title'];

                    
                        $sql = $con->prepare("INSERT INTO title (title) VALUES (:title)");
                        $sql->bindParam(":title", $title);
                        $sql->execute();
                        

                        if ($sql) {
                            $_SESSION['success'] = "เพิ่มข้อมูลเรียบร้อยแล้ว";
                            header("location: program?page=title");
                        } else {
                        $_SESSION['error'] = "เพิ่มข้อมูลไม่สำเร็จ";
                        header("location: program?page=title");
                                }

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
                
                                    header("refresh:2; url=program?page=title");
                                } else {
                                $_SESSION['error'] = "เพิ่มข้อมูลไม่สำเร็จ";
                                header("location: program?page=title");
                                        }


 }elseif (isset($_POST['submit_position'])) {
                        
                        $p_name = $_POST['p_name'];
                    
                        $sql = $con->prepare("INSERT INTO position (p_name) VALUES (:p_name)");
                        $sql->bindParam(":p_name", $p_name);
                        $sql->execute();

                        if ($sql) {
                            $_SESSION['success'] = "เพิ่มข้อมูลเรียบร้อยแล้ว";
                            header("location: program?page=position");
                        } else {
                        $_SESSION['error'] = "เพิ่มข้อมูลไม่สำเร็จ";
                        header("location: program?page=position");
                                }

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
                
                                    header("refresh:2; url=program?page=position");
                                } else {
                                $_SESSION['error'] = "เพิ่มข้อมูลไม่สำเร็จ";
                                header("location: program?page=position");
                                        }
}elseif (isset($_POST['submit_status'])) {
                        
    $statusName = $_POST['statusName'];

    $sql = $con->prepare("INSERT INTO status (statusName) VALUES (:statusName)");
    $sql->bindParam(":statusName", $statusName);
    $sql->execute();

    if ($sql) {
        $_SESSION['success'] = "เพิ่มข้อมูลเรียบร้อยแล้ว";
        header("location: program?page=status");
    } else {
    $_SESSION['error'] = "เพิ่มข้อมูลไม่สำเร็จ";
    header("location: program?page=status");
            }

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

                header("refresh:2; url=program?page=status");
            } else {
            $_SESSION['error'] = "เพิ่มข้อมูลไม่สำเร็จ";
            header("location: program?page=status");
                    }
}elseif (isset($_POST['submit_requirement'])) {
                        
    $require_name = $_POST['require_name'];

    $sql = $con->prepare("INSERT INTO requirement (require_name) VALUES (:require_name)");
    $sql->bindParam(":require_name", $require_name);
    $sql->execute();

    if ($sql) {
        $_SESSION['success'] = "เพิ่มข้อมูลเรียบร้อยแล้ว";
        header("location: program?page=requirement");
    } else {
    $_SESSION['error'] = "เพิ่มข้อมูลไม่สำเร็จ";
    header("location: program?page=requirement");
            }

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

                header("refresh:2; url=program?page=requirement");
            } else {
            $_SESSION['error'] = "เพิ่มข้อมูลไม่สำเร็จ";
            header("location: program?page=requirement");
                    }
}elseif (isset($_POST['submit_rstatus'])) {
                        
    $rstatusName = $_POST['rstatusName'];

    $sql = $con->prepare("INSERT INTO rstatus (rstatusName) VALUES (:rstatusName)");
    $sql->bindParam(":rstatusName", $rstatusName);
    $sql->execute();

    if ($sql) {
        $_SESSION['success'] = "เพิ่มข้อมูลเรียบร้อยแล้ว";
        header("location: program?page=rstatus");
    } else {
    $_SESSION['error'] = "เพิ่มข้อมูลไม่สำเร็จ";
    header("location: program?page=rstatus");
            }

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

                header("refresh:2; url=program?page=rstatus");
            } else {
            $_SESSION['error'] = "เพิ่มข้อมูลไม่สำเร็จ";
            header("location: program?page=rstatus");
                    }
}


?>