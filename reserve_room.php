<?php

$first = "B1";
{
 
$booking = $con->prepare("SELECT MAX(booking_code) AS last_id FROM booking");
$booking->execute();
$row = $booking->fetch();


  $maxId = substr($row['last_id'], -4);
  $maxId = ((int)$maxId + 1); 
  $maxId = substr("000".$maxId, -4);
  $nextId = $first.$maxId;

}
?>

<main>
<div class="header">
                <div class="left">
                    <h1>เพิ่มการจองห้องประชุม</h1>
                    <ul class="breadcrumb">
                        <li><a href="#">
                        การจองห้องประชุม
                            </a></li>
                        /
                        <li><a href="#" class="active">หน้าหลัก</a></li>
                    </ul>
                </div>
                <!-- <a href="#" class="report">
                    <i class='bx bx-cloud-download'></i>
                    <span>Download</span>
                </a> -->
</div>   

<div class="bottom-data">
                <div class="orders" style="max-width:70%;margin:0 auto;">

  <form action="program?page=booking_room" method="post" enctype="multipart/form-data" class="row gy-3 gx-5">
    
  <?php
                if (isset($_GET['room_id'])) {
                        $room_id = $_GET['room_id'];
                        $stmt = $con->query("SELECT *,s.rstatusName FROM room As r INNER JOIN rstatus As s On r.rstatus = s.rstatus WHERE room_id = $room_id");
                        $stmt->execute();
                        $rows = $stmt->fetch();
                }
            ?>



<div class="col-md-12">
<img class="rounded image_resize" src="images/<?php if($rows['img'] == ''){echo "No_image.png"; }else{echo $rows['img'];}?>" alt="">
</div>

  <div class="col-md-4">
    <label for="" class="form-label">วันที่</label>
     <div class="input-group has-validation">
      <span class="input-group-text" id=""><i class="fa-solid fa-calendar-days"></i></span>
      <input type="date" class="form-control" min="<?php echo date('Y-m-d');?>" value="<?php echo date('Y-m-d');?>" name="datemeet" required>
      <div>
       
      </div>
    </div>
  </div>


  <div class="col-md-4">
    <label for="" class="form-label">เวลา</label>
    <div class="input-group has-validation">
      <span class="input-group-text" id=""><i class="fa-solid fa-clock"></i></span>
      <input type="text" id="start_time"  class="form-control" name="s_time" required>
      <div>
       
       </div>
    </div>
  </div>


  <div class="col-md-4">
    <label for="validationCustomUsername" class="form-label">ถึงเวลา</label>
    <div class="input-group has-validation">
      <span class="input-group-text" id=""><i class="fa-solid fa-clock fa-rotate-90"></i></span>
      <input type="text" id="end_time" class="form-control" name="e_time" required>
      <div>
       
       </div>
    </div>
  </div>

  

  <div class="col-md-12">
<label for="" class="form-label">วาระการประชุม/หัวข้อ</label>
    <div class="input-group has-validation">
      <span class="input-group-text" id=""><i class="fa-solid fa-pen"></i></span>
      <input  type="text" class="form-control" name="subject" id ="subject" required>
      <div>
       
       </div>
    </div>
  </div>
  


  <div class="col-md-6">
  <label for="" class="form-label">ชื่อผู้จอง</label>
    <div class="input-group has-validation">
      <span class="input-group-text" id=""><i class="fa-solid fa-user-tie"></i></span>
      <input type="text" class="form-control" value="<?php echo $row_member['fname'] ." ". $row_member['lname'];?>" readonly>
      <div>
       
       </div>
    </div>
  </div>


  <div class="col-md-6">
<label for="" class="form-label">โทรศัพท์</label>
    <div class="input-group has-validation">
      <span class="input-group-text" id=""><i class="fa-solid fa-phone"></i></span>
      <input type="text" class="form-control" value="<?php echo $row_member['telephone'];?>" readonly>
      <div>
       
       </div>
    </div>
  </div>


  <div class="col-md-4">
  <label for="" class="form-label">ห้องประชุม</label>
     <div class="input-group has-validation">
      <span class="input-group-text" id=""><i class="fa-solid fa-clipboard"></i></span>

      <input type="text" class="form-control" name="room_name" value="<?php echo $rows['room_name'];?>" readonly>
      <div>
       
      </div>
    </div>
  </div>


  <div class="col-md-4">
    <label for="" class="form-label">จำนวน (คน)</label>
    <div class="input-group has-validation">
      <span class="input-group-text" id=""><i class="fa-solid fa-people-group"></i></span>
      <input type="number" min="1" class="form-control" value="1" name="participants" required>
      <div>
       
       </div>
    </div>
  </div>



  <div class="col-md-4">
<label for="" class="form-label">ประธาน</label>
    <div class="input-group has-validation">
      <span class="input-group-text" id="" ><i class="fa-solid fa-circle-user"></i></span>
      <input type="text" class="form-control" name="chairman" required>
      <div>
       
       </div>
    </div>
  </div>
  

  

  <div class="col-md-12">
  <label for="" class="form-label">ผู้เข้าร่วมประชุม</label>
    <div class="input-group has-validation">
      <span class="input-group-text" id=""><i class="fa-solid fa-people-line"></i></span>
      <textarea class="form-control" id="nlist" name="nlist" rows="1"></textarea>
      <div>
       
       </div>
    </div>
  </div>


  <div class="col-md-12">
  <label for="" class="form-label">รายการที่ต้องการ</label>
     <div class="input-group has-validation" >
      <span class="input-group-text" id=""><i class="fa-solid fa-list-ol"></i></span>
      
 <select class="form-select" data-placeholder="" id="select2-options-multiple-field" name="require[]" multiple="multiple">
 <?php foreach($row_require as $row) { ?>
                      <option value="<?=$row['require_id'];?>"><?=$row['require_name'];?></option>
                      
              <?php } ?>
    </select>
    <div>
       
       </div>
    </div>
  </div>


  <div class="col-md-12">
  <label for="" class="form-label">รายละเอียดอื่น ๆ ที่ต้องการ</label>
    <div class="input-group has-validation">
      <span class="input-group-text" id=""><i class="fa-solid fa-note-sticky"></i></span>
      <textarea class="form-control" id="note" name="note" rows="1"></textarea>
    </div>
    <div>
       
       </div>
  </div>


  <input type="hidden" name="booking_date" id="booking_date" value="<?php echo date('Y-m-d H:i:s'); ?>" readonly>
  <input type="hidden" class="form-control" name="booking_code" id="booking_code" value="<?php echo $nextId; ?>" readonly>
  <input type="hidden" name="member_id" value="<?php echo $row_member['member_id'] ?>">
  <input type="hidden" name="room_id" value="<?php echo $room_id ?>">

  <div class="col-12" style="text-align: center;">
  <a href="program?page=reserve" class="btn btn-danger"><i class="fa-solid fa-xmark"></i> | ยกเลิก</button></a>
  <button class="btn btn-primary" name="update"><i class="fas fa-save"></i> | บันทึก</button>

  </div>
</form>

  </div>
</div>
</main>
</div>
