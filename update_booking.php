
<?php 
 include ("footer.php");

if (isset($_POST['update'])) {

    $booking_id = $_POST['booking_id'];
    $booking_date = $_POST['booking_date'];
    $room_id = $_POST['room_id'];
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

     
    
        $sql_list = $con->prepare("SELECT * FROM booking_detail As bd
        INNER JOIN requirement As rq On bd.require_id = rq.require_id
        INNER JOIN booking As b On bd.booking_id = b.booking_id 
        WHERE bd.booking_id = '$booking_id'");
        
        $sql_list->execute();
        $list = $sql_list->fetchAll();        

        $require_data = [];
        foreach($list as $fetchrow) { 
        $require_data[]=$fetchrow['require_id'];
        }

    if($s_time >= $e_time){

        $_SESSION['time'] = "time!";
        header("location: program?page=reserve_info");
        exit(0);

        }else{


                        
            // ตรวจสอบว่าวันนี้มีรายการจองทั้งหมดกี่รายการ 
            $numInDay=$con->prepare("SELECT COUNT(b.booking_id) FROM booking As b INNER JOIN approve As ap On b.booking_id = ap.booking_id WHERE 
(ap.bstatus = 1 OR ap.bstatus = 2) AND (b.datemeet = '$datemeet') AND (b.room_id != '$room_id')");
$numInDay->execute();
$numDay = $numInDay->fetchColumn();

            // ตรวจสอบ รายการจอง ที่ไม่ทับซ้อนกับเวลาที่ตรวจสอบ
            $q = $con->prepare("SELECT * FROM booking As b INNER JOIN approve As ap On b.booking_id = ap.booking_id 
WHERE (ap.bstatus = 1 OR ap.bstatus = 2) AND (b.datemeet = '$datemeet') AND ((s_time>'".$s_time."'AND s_time>'".$e_time."'AND e_time>'".$s_time."') 
            OR (e_time<'".$s_time."'AND e_time<'".$e_time."' AND s_time<'".$e_time."' )) AND (b.room_id != '$room_id') ");
$q->execute();
$num = $q->rowCount();

            if($numDay == $num){
            

            $sql = $con->prepare("UPDATE booking SET booking_date = :booking_date, subject = :subject, nlist = :nlist,
            datemeet = :datemeet, s_time = :s_time, e_time = :e_time, chairman = :chairman, participants = :participants, note = :note WHERE booking_id = :booking_id");
            $sql->bindParam(":booking_date", $booking_date);
            $sql->bindParam(":subject", $subject);
            $sql->bindParam(":nlist", $nlist);
            $sql->bindParam(":datemeet", $datemeet);
            $sql->bindParam(":s_time", $s_time);
            $sql->bindParam(":e_time", $e_time);
            $sql->bindParam(":chairman", $chairman);
            $sql->bindParam(":participants", $participants);
            $sql->bindParam(":note", $note);
            $sql->bindParam(":booking_id", $booking_id);
            $sql->execute();

   
              //insert newly added data
              if(!$require){

                foreach($require_data as $row){

                        $delete_stmt = $con->query("DELETE FROM booking_detail WHERE booking_id = '$booking_id' AND require_id = '$row' ");
                        $delete_stmt->execute();

                }


              }else{
         
              foreach($require as $req){

                if(!in_array($req,$require_data))
                {

                    $sql2 = $con->prepare("INSERT INTO booking_detail (booking_id, require_id) 
                    VALUES (:booking_id, :require_id)");

                    $sql2->bindParam(":booking_id", $booking_id);
                    $sql2->bindParam(":require_id", $req);
                    $sql2->execute();

                }

            }
            //delete added data
            foreach($require_data as $row){

                if(!in_array($row,$require))
                {

                    $delete_stmt = $con->query("DELETE FROM booking_detail WHERE booking_id = '$booking_id' AND require_id = '$row' ");
                    $delete_stmt->execute();
                }

            }
        }

        
            if ($sql || $sql2) {
                $_SESSION['update_success'] = "อัพเดทห้องประชุมเรียบร้อยแล้ว";
                header("refresh:2; url=program?page=reserve_info");
                exit(0);
            } else {
            $_SESSION['update_failed'] = "อัพเดทห้องประชุมไม่สำเร็จ";
            header("location: program?page=reserve_info");
            exit(0);
                    }
                }else{
    
                    // $sql_update = $con->prepare("UPDATE room SET rstatus = :rstatus WHERE room_id = :room_id");
                    // $sql_update->bindParam(":room_id", $room_id);
                    // $sql_update->bindParam(":rstatus", $rstatus);
                    // $sql_update->execute();
                
                    $_SESSION['reserve_failed'] = "ห้องประชุมเต็ม";
                    header("location: program?page=reserve_info");
                    exit(0);
                
                
                    }

        }
    

}


?>