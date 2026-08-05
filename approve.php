

<main>
    
<div class="header">
                <div class="left">
                    <h1>Reserve</h1>
                    <ul class="breadcrumb">
                        <li><a href="program?page=approve">
                      
                        Reserve
                            </a></li>
                        /
                        <li><a href="#" class="active">Approve</a></li>
                    </ul>
                </div>
             
</div>     


<div class="bottom-data">
        <div class="orders" style="margin:0 auto;">

                    <div class="header">
                        
                    <i class="fa-solid fa-clipboard-check"></i>


                        <h3>Approve</h3>
                        
                   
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

$stmt = $con->prepare("SELECT * FROM bstatus WHERE bname = 'อนุมัติ' OR bname = 'ไม่อนุมัติ'");
$stmt->execute();
$sta = $stmt->fetchAll();


$stmt_booking = $con->prepare("SELECT * FROM booking As b
INNER JOIN member As m On b.member_id = m.member_id
INNER JOIN room As r On b.room_id = r.room_id
INNER JOIN approve As ap On b.booking_id = ap.booking_id
INNER JOIN bstatus As bs ON ap.bstatus = bs.bstatus WHERE ap.bstatus = 1 " );


$stmt_booking->execute();
$result = $stmt_booking->fetchAll();

                    if ($result) {

                    foreach($result as $data)  {  

                        $s_time = substr($data['s_time'],0,-3);
                        $e_time = substr($data['e_time'],0,-3);
  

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
                                <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#approve_info<?php echo $data['booking_code']; ?>" id="btn" value="<?php echo $data['booking_code']; ?>">
                                <i class="fa-solid fa-eye"></i> แสดง
                                </button>
                            </td>                         
                        </tr>
          
                            <?php    
                          include ("approve_info.php");  }}  ?>
                        </tbody>
                    </table>
                </div>
                
</div>

</main>


</div>



