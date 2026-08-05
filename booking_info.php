<div class="modal fade" id="booking<?php echo $data['booking_code']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <div class="modal-content" style="color: #363949">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">รายละเอียด
        <span class="status_info <?php if($data['bstatus'] == 1){echo "pending";}elseif($data['bstatus'] == 2){echo "success";}elseif($data['bstatus'] == 3){echo "cancel";}else{echo "cancel";} ?>
                                "><?php echo $data['bname']; ?></span>
        </h5>
    
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

  
      <img class="rounded image_resize" src="images/<?php if($data['img'] == ''){echo "No_image.png"; }else{echo $data['img'];}?>" alt="">


      <div class="row">
      <div class="col-md-6 mt-2">
        
      
      <label for="" class="form-label">เลขที่การจอง</label>
    <div class="input-group has-validation">
      <span class="input-group-text" id=""><i class="fa-solid fa-xmarks-lines"></i></span>
      <input type="text" class="form-control"  value="<?php echo $data['booking_code']; ?>" readonly>
      <div class="invalid-feedback">
    
      </div></div></div>



        <div class="col-md-6 mt-2">
     
      <label for="" class="form-label">วันที่ / เวลา (นัดประชุม)</label>
    <div class="input-group has-validation">
      <span class="input-group-text" id=""><i class="fa-solid fa-calendar-check"></i></span>
      <input type="text" class="form-control"  value="<?php echo $data['datemeet']. " ( ". $s_time ." - ". $e_time . " )" ?>" readonly>
      <div class="invalid-feedback">
    
      </div></div></div></div>
   



    <div class="row">
      <div class="col-md-12 mt-2">
        

      <label for="" class="form-label">วาระการประชุม/หัวข้อ</label>
    <div class="input-group has-validation">
    <span class="input-group-text" id=""><i class="fa-solid fa-pen"></i></span>
      <input type="text" class="form-control"  value="<?php echo $data['subject']; ?>" readonly>
      <div class="invalid-feedback">
    
      </div></div></div></div>


      <div class="row">
      <div class="col-md-6 mt-2">
        
      
      <label for="" class="form-label">ชื่อผู้จอง</label>
    <div class="input-group has-validation">
    <span class="input-group-text" id=""><i class="fa-solid fa-user-tie"></i></span>
      <input type="text" class="form-control"  value="<?php echo $data['fname'] ." ". $data['lname'];?>" readonly>
      <div class="invalid-feedback">
    
      </div></div></div>



        <div class="col-md-6 mt-2">
     
      <label for="" class="form-label">โทรศัพท์</label>
    <div class="input-group has-validation">
    <span class="input-group-text" id=""><i class="fa-solid fa-phone"></i></span>
        <input type="text" class="form-control"  value="<?php echo $data['telephone']; ?>" readonly>
      <div class="invalid-feedback">
    
      </div></div></div></div>




      <div class="row">
      <div class="col-md-4 mt-2">

      <label for="" class="form-label">ห้องประชุม</label>
    <div class="input-group has-validation">
    <span class="input-group-text" id=""><i class="fa-solid fa-clipboard"></i></span>

    <input type="text" class="form-control"  value="<?php echo $data['room_name']; ?>" readonly>
      <div class="invalid-feedback">
    
      </div></div></div>
        
      <div class="col-md-4 mt-2">
      <label for="" class="form-label">จำนวน (คน)</label>
    <div class="input-group has-validation">
    <span class="input-group-text" id=""><i class="fa-solid fa-people-group"></i></span>
    <input type="text" class="form-control"  value="<?php echo $data['participants']; ?>" readonly>
      <div class="invalid-feedback">
    
      </div></div></div>



        <div class="col-md-4 mt-2">
     
      <label for="" class="form-label">ประธาน</label>
    <div class="input-group has-validation">
    <span class="input-group-text" id="" ><i class="fa-solid fa-circle-user"></i></span>
        <input type="text" class="form-control"  value="<?php echo $data['chairman']; ?>" readonly>
      <div class="invalid-feedback">
    
      </div></div></div></div>


      <div class="row">
      <div class="col-md-12 mt-2">
        

      <label for="" class="form-label">ผู้เข้าร่วมประชุม</label>
    <div class="input-group has-validation">
    <span class="input-group-text" id=""><i class="fa-solid fa-people-line"></i></span>
      <input type="text" class="form-control"  value="<?php echo $data['nlist']; ?>" readonly>
      <div class="invalid-feedback">
    
      </div></div></div></div>


  
    <div class="row">
      <div class="col-md-12 mt-2">
        
      <label for="" class="form-label">รายการที่ต้องการ</label>
    <div class="input-group has-validation">
    <span class="input-group-text" id=""><i class="fa-solid fa-list-ol"></i></span>
    <input type="text" class="form-control"  value="<?php if(!$list){
      echo "ไม่พบรายการที่ต้องการ";
    }else{foreach($list as $rows)  {  echo $rows['require_name']."     ";}} ?>" readonly>
     
      <div class="invalid-feedback">
    
      </div></div></div></div>

      
    <div class="row">
      <div class="col-md-12 mt-2">
        

      <label for="" class="form-label">รายละเอียดอื่น ๆ ที่ต้องการ</label>
    <div class="input-group has-validation">
    <span class="input-group-text" id=""><i class="fa-solid fa-note-sticky"></i></span>
      <input type="text" class="form-control"  value="<?php echo $data['note']; ?>" readonly>
      <div class="invalid-feedback">
    
      </div></div></div></div>

   
   </div>
 </div>
</div>


