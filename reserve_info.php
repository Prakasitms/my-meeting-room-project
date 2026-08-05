
<?php 

if (isset($_GET['cancel'])) {
    $cancel_id = $_GET['cancel'];

    $bstatus = 4;

    $sql = $con->prepare("UPDATE approve SET bstatus = :bstatus WHERE booking_id = :cancel_id");
    $sql->bindParam(":bstatus", $bstatus);
    $sql->bindParam(":cancel_id", $cancel_id);
    $sql->execute();

    if ($sql) {
        echo "<script>alert('ยกเลิกข้อมูลการจองแล้ว');</script>";
        $_SESSION['success'] = "ยกเลิกข้อมูลการจองแล้ว";
        header("refresh:1; url=program?page=reserve_info");

 
    }
    
}
//--


?>
<main>
    
<div class="header">
                <div class="left">
                    <h1>Reserve</h1>
                    <ul class="breadcrumb">
                        <li><a href="program?page=reserve">
                      
                        Reserve
                            </a></li>
                        /
                        <li><a href="#" class="active">Reserve info</a></li>
                    </ul>
                </div>
                <!-- <a href="#" class="report">
                    <i class='bx bx-cloud-download'></i>
                    <span>Download</span>
                </a> -->
</div>     


<div class="bottom-data">
                <div class="orders" style="margin:0 auto;">


                    <div class="header">
                        
                    <i class="fa fa-list-alt" aria-hidden="true"></i>


                        <h3>Reserve</h3>
                        
                   
                    </div>
                


                    <table id="myTable" class="display nowrap" style="width:100%">
                        <thead>
                            <tr>
                                <th width="10%;" scope="col">เลขที่การจอง</th>
                                <th scope="col">ห้องประชุม</th>
                                <th scope="col">วันที่</th>
                                <th scope="col">เวลา</th>
                                <th scope="col">วาระการประชุม/หัวข้อ</th>
                                <th scope="col">สถานะ</th>
                                <th width="18%;" scope="col">Action</th>
                               
                            </tr>
                        </thead>
                        <tbody>
                            

<?php 

if($status !=3)
{
    $stmt_booking = $con->prepare("SELECT * FROM booking As b
    INNER JOIN member As m On b.member_id = m.member_id
    INNER JOIN room As r On b.room_id = r.room_id
    INNER JOIN approve As ap On b.booking_id = ap.booking_id
    INNER JOIN bstatus As bs ON ap.bstatus = bs.bstatus");

}else{
    $stmt_booking = $con->prepare("SELECT * FROM booking As b
    INNER JOIN member As m On b.member_id = m.member_id
    INNER JOIN room As r On b.room_id = r.room_id
    INNER JOIN approve As ap On b.booking_id = ap.booking_id
    INNER JOIN bstatus As bs ON ap.bstatus = bs.bstatus WHERE b.member_id = :member_id " );

    $stmt_booking->bindParam(":member_id", $member_id);
}


$stmt_booking->execute();
$result = $stmt_booking->fetchAll();

                    if ($result) {
                       

                    foreach($result as $data)  {  

                        $s_time = substr($data['s_time'],0,-3);
                        $e_time = substr($data['e_time'],0,-3);
                        $bstatus = $data['bstatus'];
  

                        $sql_list = $con->prepare("SELECT * FROM booking_detail As bd
                        INNER JOIN requirement As rq On bd.require_id = rq.require_id
                        INNER JOIN booking As b On bd.booking_id = b.booking_id 
                        WHERE b.booking_id =".$data['booking_id']."");
                        
                        $sql_list->execute();
                        $list = $sql_list->fetchAll();                    
                      

  ?>
                        <!-- TBODY -->
                        <tr>

                            <td style="margin-top:7px;"><?php echo $data['booking_code']; ?></td>
                            <td><?php echo $data['room_name']; ?></td>
                            <td><?php echo $data['datemeet']; ?></td>
                            <td><?php echo $s_time ." - ". $e_time ?></td>
                            <td><?php echo $data['subject']; ?></td>
                            <td>
                                <span class="status <?php if($data['bstatus'] == 1){echo "pending";}elseif($data['bstatus'] == 2){echo "success";}elseif($data['bstatus'] == 3){echo "cancel";}else{echo "cancel";} ?>
                                "><?php echo $data['bname']; ?></span>
                            </td>

                            <td>
                                <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#booking<?php echo $data['booking_code']; ?>" id="btn" value="<?php echo $data['booking_code']; ?>">
                                <i class="fa-solid fa-eye"></i> แสดง
                                </button>

<?php if($bstatus == 3 OR $bstatus == 4){}


elseif($bstatus == 2 && ($data['datemeet'] <= date("Y-m-d")) && ($data['s_time'] <= date("H-i"))){ ?>
<?php }else{?> 
    <a href="?page=edit_booking&booking_code=<?php echo $data['booking_code']; ?>" class="btn btn-primary"><i class="fa-solid fa-pen-to-square"></i> แก้ไข</a>
    <a data-id="<?php echo $data['booking_id']; ?>" href="?page=reserve_info?cancel=<?php echo $data['booking_id']; ?>" class="btn btn-danger cancel_booking"><i class="fa fa-ban" aria-hidden="true"></i> ยกเลิก</a>
     <?php } ?>                       
                            </td>                         
                        </tr>
          
                            <?php    
                          include ("booking_info.php");  }}  ?>
                        </tbody>
                    </table>
                </div>
                
</div>

</main>


</div>



