
<?php 
//แสดงข้อมูล

$current = date("Y-m-d");
$stmt_reserve = $con->prepare("SELECT * FROM booking WHERE booking_date >= CURRENT_DATE AND booking_date < CURRENT_DATE + INTERVAL 1 DAY");
$stmt_reserve->execute();
$row_reserve = $stmt_reserve->rowCount();

$stmt_approve = $con->prepare("SELECT * FROM booking As b
INNER JOIN approve As ap ON b.booking_id = ap.booking_id WHERE booking_date >= CURRENT_DATE AND booking_date < CURRENT_DATE + INTERVAL 1 DAY AND ap.bstatus = 2");
$stmt_approve->execute();
$row_approve = $stmt_approve->rowCount();

$stmt_room = $con->prepare("SELECT * FROM room");
$stmt_room->execute();
$row_room = $stmt_room->rowCount();


  $stmt_mem = $con->prepare("SELECT * FROM member WHERE status = 3");
  $stmt_mem->execute();
  $row_mem = $stmt_mem->rowCount();

  $stmt_staff = $con->prepare("SELECT * FROM member WHERE status != 3");
  $stmt_staff->execute();
  $row_staff  = $stmt_staff->rowCount();
//END 


$stmt_booking = $con->prepare("SELECT * FROM booking As b
INNER JOIN member As m On b.member_id = m.member_id
INNER JOIN approve As ap On b.booking_id = ap.booking_id
INNER JOIN bstatus As bs ON ap.bstatus = bs.bstatus WHERE b.booking_date >= CURRENT_DATE AND b.booking_date < CURRENT_DATE + INTERVAL 1 DAY");
$stmt_booking->execute();
$result = $stmt_booking->fetchAll();

?>


<main>
            <div class="header">
                <div class="left">
                    <h1>Dashboard</h1>
                    <ul class="breadcrumb">
                        <li><a href="#">
                        Dashboard
                            </a></li>
                        /
                        <li><a href="#" class="active">Main</a></li>
                    </ul>
                </div>
                <!-- <a href="#" class="report">
                    <i class='bx bx-cloud-download'></i>
                    <span>Download</span>
                </a> -->
            </div>


            <?php if($status == 1){ ?>
            <!-- Insights -->
            <ul class="insights">
                <li>
                    <i class='bx bx-calendar'></i>
                    <span class="info">
                        <h3>
                            <?php echo $row_reserve; ?>
                        </h3>
                        <p>จองห้องประชุมวันนี้</p>
                    </span>
                </li>

                <li>
                    <i class='bx bxs-calendar-check'></i>
                    <span class="info">
                        <h3>
                        <?php echo $row_approve; ?>
                        </h3>
                        <p>อนุมัติห้องประชุมวันนี้</p>
                    </span>
                </li>

                <li><i class='bx bxs-building' ></i>
                    <span class="info">
                        <h3>
                        <?php echo $row_room; ?>
                        </h3>
                        <p>ห้องประชุมทั้งหมด</p>
                    </span>
                </li>
                <li><i class='bx bx-pie-chart'></i>
                    <span class="info">
                        <h3>
                        <?php echo $row_mem; ?>
                        </h3>
                        <p>ผู้ใช้งานทั้งหมด</p>
                    </span>
                </li>
                <li><i class='bx bxs-group' ></i>
                    <span class="info">
                        <h3>
                        <?php echo $row_staff; ?>
                        </h3>
                        <p>ผู้ดูแล</p>
                    </span>
                </li>
            </ul>
            <!-- End of Insights -->
            <?php } ?>
   <?php if($status != 3){ ?>
            <div class="bottom-data" >
                <div class="orders"style="margin-left: 30px;">
             
                    
                    <div class="header">
                        <i class='bx bx-receipt'></i>
                        <h3>คำร้องขอ</h3>
                       
                    </div>
                    <table class="display nowrap" style="width:100%">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>

                        <?php 
                         if ($result) {
                          
                         foreach($result as $data)  {  

                        ?>
                            <tr>
                                <td>
                                <img src="uploads/<?php if($data['img'] == ''){echo "No_image.png"; }else{echo $data['img'];}?>">
                                <?php echo $data['fname'] ." ". $data['lname'];?>
                                    
                                </td>
                                <td><?php echo $data['booking_date']; ?></td>
                                <td><span class="status <?php if($data['bstatus'] == 1){echo "pending";}elseif($data['bstatus'] == 2){echo "success";}elseif($data['bstatus'] == 3){echo "cancel";}else{echo "cancel";} ?>"><?php echo $data['bname']; ?></span></td>
                            </tr>
                            
                            <?php 
                        }}

                        ?>
                        </tbody>
                    </table>
                    
                </div>

                <!-- Reminders -->
                <div class="reminders" style="max-height:320px">
                    <div class="header">
                        <i class='bx bx-note'></i>
                        <h3>เตือนความจำ</h3>
                      
                        <button type="button" class="btn btn-link" style="color:var(--dark)" data-bs-toggle="modal" data-bs-target="#ReminderAddModal">
                        <i class='bx bx-plus'></i>
                        </button>
                    </div>
                    <ul class="task-list" id="reminder_result">
                        <?php
                        $member_id = $row_member['member_id'];
                        
                        $stmt = $con->prepare("SELECT * FROM reminder WHERE member_id = $member_id ORDER BY reminder_id DESC");
                        $stmt->execute();
                        $result = $stmt->fetchAll();
                        

                    if ($result) {
                    foreach($result as $data)  { 
                        if($data['status'] == 0){
?>
                  
                  
                        <li class="not-completed">   
                            <div class="task-title">     
        <button type="button" class="updateReminderBtn btn btn-link" style="color:var(--dark);margin:0 auto;padding:0;" value="<?=$data['reminder_id'];?>" >
        <i class='bx bxs-check-circle'></i>
        </button>
        <?php }else{?>
                        <li class="completed">
                        <div class="task-title">
            <?php }?>
         
                                <div style="padding-left:8px;margin-bottom:3px;"><?php echo $data['reminder_subject']?></div>
                            </div>
                           

<button type="button" class="deleteReminderBtn btn btn-link" style="color:var(--dark); position: absolute;right: 50px;margin:0 auto;" value="<?=$data['reminder_id'];?>" >
                            <i class='bx bxs-minus-circle'></i>
        </button>

                           
                        </li>
                        <?php 
                    }}else{?>
                        

<div style="text-align:center;">ไม่พบรายการ</div>

                  <?php  } ?>
                      
                    </ul>
                </div>

                <!-- End of Reminders-->
              

                <div class="container">
                    <h4><i class="fa fa-table" aria-hidden="true"></i> ปฏิทินการใช้ห้องประชุม</h4>
                    <hr class="new">            
            <div id='calendar'></div>

            </div>
            </div>
             <?php }else{?>
                <div class="bottom-data" >
                
                <div class="container">
                    <h4><i class="fa fa-table" aria-hidden="true"></i> ปฏิทินการใช้ห้องประชุม</h4>
                    <hr class="new">   
                             
            <div id='calendar'></div>

            </div>
            </div>

            <?php } ?>
        </main>
        
<!-- Add Reminder -->
<div class="modal fade" id="ReminderAddModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Add Reminder</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="saveReminder">
            <div class="modal-body">

                <div id="errorMessage" class="alert alert-warning d-none"></div>

                <div class="mb-3">
                    <label for="">Reminder</label>
                    <textarea class="form-control" id="reminder" name="reminder" rows="1"></textarea>
                </div>
            </div>
        
            <input type="hidden" name="member_id" id="member_id" value="<?php echo $row_member['member_id']?>">
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                <button type="submit" class="btn btn-primary">ยืนยัน</button>
            </div>
        </form>
        </div>
    </div>
</div>
<!-- END Reminder -->