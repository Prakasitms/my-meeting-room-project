
<?php 
 include ("footer.php");

if (isset($_POST['update'])) {

    $booking_code = $_POST['booking_code'];
    $booking_date = $_POST['booking_date'];
    $room_id = $_POST['room_id'];
    $member_id = $_POST['member_id'];
    $bstatus = 1;

    $require = (isset($_POST['require'])) ? $_POST['require'] : '';
    
    $datemeet = $_POST['datemeet'];
    $start_time = $_POST['s_time'];
    $end_time = $_POST['e_time'];
    $subject = $_POST['subject'];
    $participants = $_POST['participants'];
    $chairman = $_POST['chairman'];
    $nlist = $_POST['nlist'];
    $note = $_POST['note'];

    $st = strtotime($start_time);  
    $s_time = date("H:i",$st);

    $et = strtotime($end_time);  
    $e_time = date("H:i",$et);
     

    $approve_note = "รหัส "."$booking_code"." เวลาที่จอง "."$booking_date";
    $rstatus = 2;

    $notice_subject = "การจองห้องประชุม รหัส "."$booking_code";
    $notice_detail = "หัวข้อ : ".$subject;
    $nstatus = 0;

// ตรวจสอบว่าวันนี้มีรายการจองทั้งหมดกี่รายการ 
$numInDay=$con->prepare("SELECT COUNT(b.booking_id) FROM booking As b INNER JOIN approve As ap On b.booking_id = ap.booking_id WHERE 
(ap.bstatus = 1 OR ap.bstatus = 2) AND (b.datemeet = '$datemeet') AND (b.room_id = '$room_id')");
$numInDay->execute();
$numDay = $numInDay->fetchColumn();



// ตรวจสอบ รายการจอง ที่ไม่ทับซ้อนกับเวลาที่ตรวจสอบ
$q = $con->prepare("SELECT * FROM booking As b INNER JOIN approve As ap On b.booking_id = ap.booking_id 
WHERE (ap.bstatus = 1 OR ap.bstatus = 2) AND (b.datemeet = '$datemeet') AND ((s_time>'".$s_time."'AND s_time>'".$e_time."'AND e_time>'".$s_time."') 
            OR (e_time<'".$s_time."'AND e_time<'".$e_time."' AND s_time<'".$e_time."' )) AND (b.room_id = '$room_id') ");
$q->execute();
$num = $q->rowCount();

if($numDay == $num){

    if($s_time >= $e_time){

        $_SESSION['time'] = "time!";
        header("location: program?page=reserve");
        exit(0);
        }else{
     
   
        $sql = $con->prepare("INSERT INTO booking (booking_code, booking_date, subject, nlist, datemeet, s_time, e_time, chairman, participants, note,  member_id, room_id) 
        VALUES (:booking_code, :booking_date, :subject, :nlist, :datemeet, :s_time, :e_time, :chairman, :participants, :note, :member_id , :room_id) ");
        $sql->bindParam(":booking_code", $booking_code);
        $sql->bindParam(":booking_date", $booking_date);
        $sql->bindParam(":subject", $subject);
        $sql->bindParam(":nlist", $nlist);
        $sql->bindParam(":datemeet", $datemeet);
        $sql->bindParam(":s_time", $s_time);
        $sql->bindParam(":e_time", $e_time);
        $sql->bindParam(":chairman", $chairman);
        $sql->bindParam(":participants", $participants);
        $sql->bindParam(":note", $note);
        $sql->bindParam(":member_id", $member_id);
        $sql->bindParam(":room_id", $room_id);
        $sql->execute();

        $last_id = $con->lastInsertId();
     

        if($require)
        {
                   
                    foreach($require as $require){

                    $sql2 = $con->prepare("INSERT INTO booking_detail (booking_id, require_id) 
                    VALUES (:last_id , :require)");
                    $sql2->bindParam(":last_id", $last_id);
                    $sql2->bindParam(":require", $require);
                   
                    $sql2->execute();

                    }
        }
        $sql_notice = $con->prepare("INSERT INTO notice (notice_subject, notice_detail, nstatus, member_id)
        VALUES (:notice_subject, :notice_detail, :nstatus, :member_id)");
            $sql_notice->bindParam(":notice_subject", $notice_subject);
            $sql_notice->bindParam(":notice_detail", $notice_detail);
            $sql_notice->bindParam(":nstatus", $nstatus);
            $sql_notice->bindParam(":member_id", $member_id);
            $sql_notice->execute();

        $sql_approve = $con->prepare("INSERT INTO approve (booking_id, bstatus, approve_note) 
        VALUES (:last_id , :bstatus, :approve_note)");
        $sql_approve->bindParam(":last_id", $last_id);
        $sql_approve->bindParam(":bstatus", $bstatus);
        $sql_approve->bindParam(":approve_note", $approve_note);
        $sql_approve->execute();

      
        if ($sql || $sql2) {
            $_SESSION['reserve_success'] = "จองห้องประชุมเรียบร้อยแล้ว";
            header("refresh:2; url=program?page=reserve_info");
            exit(0);
            } else {
            $_SESSION['reserve_failed'] = "จองห้องประชุมไม่สำเร็จ";
            header("location: program?page=reserve");
            exit(0);
                    }

            }
}else{
    
    // $sql_update = $con->prepare("UPDATE room SET rstatus = :rstatus WHERE room_id = :room_id");
    // $sql_update->bindParam(":room_id", $room_id);
    // $sql_update->bindParam(":rstatus", $rstatus);
    // $sql_update->execute();

    $_SESSION['reserve_failed'] = "ห้องประชุมเต็ม";
    header("location: program?page=reserve");
    exit(0);


    }

}


 ?>