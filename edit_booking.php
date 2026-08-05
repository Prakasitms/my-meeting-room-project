<main>
<div class="header">
                <div class="left">
                    <h1>การจองห้องประชุม</h1>
                    <ul class="breadcrumb">
                        <li><a href="#">
                        การจองห้องประชุม
                            </a></li>
                        /
                        <li><a href="#" class="active">แก้ไขการจองห้องประชุม</a></li>
                    </ul>
                </div>
                <!-- <a href="#" class="report">
                    <i class='bx bx-cloud-download'></i>
                    <span>Download</span>
                </a> -->
</div>   

<div class="bottom-data">
                <div class="orders" style="max-width:70%;margin:0 auto;">

  <form action="program?page=update_booking" method="post" enctype="multipart/form-data" class="row gy-3 gx-5">
    
  <?php

if (isset($_GET['booking_code'])) {
  $booking_code = $_GET['booking_code'];

  $stmt = $con->query("SELECT * FROM booking As b 
  INNER JOIN member As m On b.member_id = m.member_id
  INNER JOIN room As r On b.room_id = r.room_id

  WHERE b.booking_code = '$booking_code' ");


  $stmt->execute();
  $data = $stmt->fetch(PDO::FETCH_ASSOC);

  $start_time = $data['s_time'];
  $end_time = $data['e_time'];

  $s_time = date('h:i A', strtotime($start_time));
  $e_time = date('h:i A', strtotime($end_time));


  $sql_list = $con->prepare("SELECT * FROM booking_detail As bd
  INNER JOIN requirement As rq On bd.require_id = rq.require_id
  INNER JOIN booking As b On bd.booking_id = b.booking_id 
  WHERE b.booking_code = '$booking_code'");
  
  $sql_list->execute();
  $list = $sql_list->fetchAll();        



 $require_data = [];

 $sql_list->execute();
 $list = $sql_list->fetchAll();

foreach($list as $list) { 
  $require_data[]=$list['require_id'];
 }
 
}
 
 ?>

 

<div class="col-md-12">
<img class="rounded image_resize" src="images/<?php if($data['img'] == ''){echo "No_image.png"; }else{echo $data['img'];}?>" alt="">
</div>

  <div class="col-md-4">
    <label for="" class="form-label">วันที่</label>
     <div class="input-group has-validation">
      <span class="input-group-text" id=""><i class="fa-solid fa-calendar-days"></i></span>
      <input type="date" class="form-control" min="<?php echo date('Y-m-d');?>" value="<?php echo $data['datemeet'];?>" name="datemeet" required>
      <div>
       
      </div>
    </div>
  </div>


  <div class="col-md-4">
    <label for="" class="form-label">เวลา</label>
    <div class="input-group has-validation">
      <span class="input-group-text" id=""><i class="fa-solid fa-clock"></i></span>
      <input type="text" id="edit_start_time" class="form-control" name="s_time" value="<?php echo $s_time; ?>" required>
      <div>
       
       </div>
    </div>
  </div>


  <div class="col-md-4">
    <label for="validationCustomUsername" class="form-label">ถึงเวลา</label>
    <div class="input-group has-validation">
      <span class="input-group-text" id=""><i class="fa-solid fa-clock fa-rotate-90"></i></span>
      <input type="text" id="edit_end_time" class="form-control" name="e_time" value="<?php echo $e_time;?>" required>

      <div>
       
       </div>
    </div>
  </div>

  

  <div class="col-md-12">
<label for="" class="form-label">วาระการประชุม/หัวข้อ</label>
    <div class="input-group has-validation">
      <span class="input-group-text" id=""><i class="fa-solid fa-pen"></i></span>
      <input  type="text" class="form-control" name="subject" value="<?php echo $data['subject'];?>" required>
      <div>
       
       </div>
    </div>
  </div>
  


  <div class="col-md-6">
  <label for="" class="form-label">ชื่อผู้จอง</label>
    <div class="input-group has-validation">
      <span class="input-group-text" id=""><i class="fa-solid fa-user-tie"></i></span>
      <input type="text" class="form-control" value="<?php echo $data['fname'] ." ". $data['lname'];?>" readonly>
      <div>
       
       </div>
    </div>
  </div>


  <div class="col-md-6">
<label for="" class="form-label">โทรศัพท์</label>
    <div class="input-group has-validation">
      <span class="input-group-text" id=""><i class="fa-solid fa-phone"></i></span>
      <input type="text" class="form-control" value="<?php echo $data['telephone'];?>" readonly>
      <div>
       
       </div>
    </div>
  </div>


  <div class="col-md-4">
  <label for="" class="form-label">ห้องประชุม</label>
     <div class="input-group has-validation">
      <span class="input-group-text" id=""><i class="fa-solid fa-clipboard"></i></span>

      <input type="text" class="form-control" name="room_name" value="<?php echo $data['room_name'];?>" readonly>
      <div>
       
      </div>
    </div>
  </div>


  <div class="col-md-4">
    <label for="" class="form-label">จำนวน (คน)</label>
    <div class="input-group has-validation">
      <span class="input-group-text" id=""><i class="fa-solid fa-people-group"></i></span>
      <input type="number" min="1" class="form-control" value="<?php echo $data['participants'];?>" name="participants" required>
      <div>
       
       </div>
    </div>
  </div>



  <div class="col-md-4">
<label for="" class="form-label">ประธาน</label>
    <div class="input-group has-validation">
      <span class="input-group-text" id="" ><i class="fa-solid fa-circle-user"></i></span>
      <input type="text" class="form-control" name="chairman" value="<?php echo $data['chairman'];?>" required>
      <div>
       
       </div>
    </div>
  </div>
  

  

  <div class="col-md-12">
  <label for="" class="form-label">ผู้เข้าร่วมประชุม</label>
    <div class="input-group has-validation">
      <span class="input-group-text" id=""><i class="fa-solid fa-people-line"></i></span>
      <textarea class="form-control" id="nlist" name="nlist" rows="1"><?php echo $data['nlist'];?></textarea>
      <div>
       
       </div>
    </div>
  </div>
  
<div class="col-md-12">
  <label for="" class="form-label">รายการที่ต้องการ</label>
     <div class="input-group has-validation" >
      <span class="input-group-text" id=""><i class="fa-solid fa-list-ol"></i></span>
      
 <select class="form-select" data-placeholder="" id="select2-options-multiple-field" name="require[]" multiple="multiple">
 
 <?php 
 
 foreach($row_require as $rowlist) { ?>
                      <option value="<?=$rowlist['require_id'];?>" <?php if(in_array($rowlist['require_id'],$require_data)) echo 'selected'; ?>><?=$rowlist['require_name'];?></option>
                 
              <?php } ?>

    </select><div></div></div></div>


  <div class="col-md-12">
  <label for="" class="form-label">รายละเอียดอื่น ๆ ที่ต้องการ</label>
    <div class="input-group has-validation">
      <span class="input-group-text" id=""><i class="fa-solid fa-note-sticky"></i></span>
      <textarea class="form-control" id="note" name="note"rows="1"><?php echo $data['note'];?></textarea>
    </div>
    <div>
       
       </div>
  </div>


  <input type="hidden" name="booking_date" id="booking_date" value="<?php echo date('Y-m-d H:i:s'); ?>" readonly>
  <input type="hidden" class="form-control" name="booking_id" value="<?php echo $data['booking_id']; ?>" readonly>
  <input type="hidden" class="form-control" name="room_id" value="<?php echo $data['room_id']; ?>" readonly>

  <div class="col-12" style="text-align: center;">
  <a href="program?page=reserve_info" class="btn btn-danger"><i class="fa-solid fa-xmark"></i> | ยกเลิก</button></a>
  <button class="btn btn-primary" name="update"><i class="fas fa-save"></i> | บันทึก</button>

  </div>
</form>

  </div>
</div>
</main>
</div>
