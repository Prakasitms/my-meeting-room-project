<div class="modal fade" id="approve_info<?php echo $data['booking_code']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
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

      <form action="program?page=approve_room" method="post" enctype="multipart/form-data">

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
      


      <div class="row">
      <div class="col-md-12 mt-2">
        
                    <label for="bstatus" class="form-label">สถานะการจอง :</label>
                    <div class="input-group has-validation" >
      <span class="input-group-text" id=""><i class="fa-solid fa-list-check"></i>
</span>

                    <select class="form-select" data-placeholder="" id="select2-options-single-field" name="bstatus">
 <?php foreach($sta as $row) { ?>
                      <option value="<?=$row['bstatus'];?>"><?=$row['bname'];?></option>
                      
              <?php } ?>
    </select>

                     
                        <div class="invalid-feedback">
    
    </div></div></div></div>


    <div class="row">
      <div class="col-md-12 mt-2">
        

      <label for="" class="form-label">หมายเหตุ</label>
    <div class="input-group has-validation">
    <span class="input-group-text" id=""><i class="fa-solid fa-note-sticky"></i></span>
    <textarea class="form-control" id="approve_note" name="approve_note"rows="1"><?php echo $data['approve_note'];?></textarea>
      <div class="invalid-feedback">
    
      </div></div></div></div>

    <input type="hidden" class="form-control" name="member_id" value="<?php echo $data['member_id']; ?>" readonly>  
    <input type="hidden" class="form-control" name="booking_id" value="<?php echo $data['booking_id']; ?>" readonly>
    <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" name="submit" class="btn btn-primary">ยืนยัน</button>
                </div>

      </form>
            </div>
   
   </div>
 </div>
</div>


