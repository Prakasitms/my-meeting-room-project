<?php

require('connect.php');

if(isset($_POST['saveReminder']))
{
    $reminder = $_POST['reminder'];
    $member_id = $_POST['member_id'];
    
    $status = 0;
    if($reminder == NULL)
    {
        $res = [
            'status' => 422,
            'message' => 'กรุณากรอกข้อมูลให้ครบ'
        ];
        echo json_encode($res);
        return;
    }

    $sql = $con->prepare("INSERT INTO reminder (reminder_subject, status,member_id) VALUES (:reminder_subject, :status, :member_id)");
    $sql->bindParam(":reminder_subject", $reminder);
    $sql->bindParam(":status", $status);
    $sql->bindParam(":member_id", $member_id);
    $sql->execute();


    if($sql)
    {
        $res = [
            'status' => 200,
            'message' => 'บันทึกข้อมูลเรียบร้อย'
        ];
        echo json_encode($res);
        return;
    }
    else
    {
        $res = [
            'status' => 500,
            'message' => 'เกิดข้อผิดพลาด'
        ];
        echo json_encode($res);
        return;
    }
}


if(isset($_POST['update_reminder'])) //อัพเดทข้อมูล
{
    $reminder_id = $_POST['reminder_id'];
    $status = 1;

    $update = $con->prepare("UPDATE reminder SET status = :status WHERE reminder_id = :reminder_id");

    $update->bindParam(":reminder_id", $reminder_id);
    $update->bindParam(":status", $status);
    $update->execute();

    if($update)
    {
        $res = [
            'status' => 200,
            'message' => 'อัพเดทข้อมูลเรียบร้อย'
        ];
        echo json_encode($res);
        return;
    }
    else
    {
        $res = [
            'status' => 500,
            'message' => 'ไม่สามารถอัพเดทข้อมูลได้'
        ];
        echo json_encode($res);
        return;
    }
}




if(isset($_POST['delete_reminder'])) //ลบข้อมูล
{
    $reminder_id = $_POST['reminder_id'];

    $delete = $con->query("DELETE FROM reminder WHERE reminder_id = $reminder_id");
    $delete->execute();

    if($delete)
    {
        $res = [
            'status' => 200,
            'message' => 'ลบข้อมูลเรียบร้อย'
        ];
        echo json_encode($res);
        return;
    }
    else
    {
        $res = [
            'status' => 500,
            'message' => 'ไม่สามารถลบข้อมูลได้'
        ];
        echo json_encode($res);
        return;
    }
}


?>

<!------------------------------ Reminder End --------------------------------->
