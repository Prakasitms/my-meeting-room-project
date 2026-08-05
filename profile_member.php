<div class="modal fade" id="profile<?php echo $data['member_id']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content" style="color: #363949">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">รายละเอียดสมาชิก</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

      <img class="rounded image_resize" src="uploads/<?php if($data['img'] == ''){echo "No_image.png"; }else{echo $data['img'];}?>" alt="">





      <div class="col-md-12 mt-2">
<label for="" class="form-label">รหัสประจำตัว</label>
    <div class="input-group has-validation">
      <span class="input-group-text" id="">
      <i class="fa-solid fa-id-card"></i>
    </span>
      <input type="text" class="form-control"  value="<?php echo $data['username']; ?>" readonly>
      <div class="invalid-feedback">
    
      </div>
    </div>
  </div>

  

  <div class="col-md-12 mt-2">
<label for="" class="form-label">ชื่อ - นามสกุล</label>
    <div class="input-group has-validation">
      <span class="input-group-text" id="">
      <i class="fa-solid fa-file-signature"></i>
    </span>
      <input type="text" class="form-control"  value="<?php echo $data['title'] . " " .$data['fname'] . " ". $data['lname']; ?>" readonly>
      <div class="invalid-feedback">
    
      </div>
    </div>
  </div>

  <div class="col-md-12 mt-2">
<label for="" class="form-label">เบอร์ติดต่อ</label>
    <div class="input-group has-validation">
      <span class="input-group-text" id="">
      <i class="fa-solid fa-phone"></i>
    </span>
      <input type="text" class="form-control"  value="<?php echo $data['telephone']; ?>" readonly>
      <div class="invalid-feedback">
    
      </div>
    </div>
  </div>

  <div class="col-md-12 mt-2">
<label for="" class="form-label">อีเมล</label>
    <div class="input-group has-validation">
      <span class="input-group-text" id="">
      <i class="fa-solid fa-envelope"></i>
    </span>
      <input type="email" class="form-control"  value="<?php echo $data['email']; ?>" readonly>
      <div class="invalid-feedback">
    
      </div>
    </div>
  </div>

  <div class="col-md-12 mt-2">
<label for="" class="form-label">วันเดือนปีเกิด</label>
    <div class="input-group has-validation">
      <span class="input-group-text" id="">
      <i class="fa-solid fa-calendar-days"></i>
    </span>
      <input type="date" class="form-control"  value="<?php echo $data['bdate']; ?>" readonly>
      <div class="invalid-feedback">
    
      </div>
    </div>
  </div>

  <div class="col-md-12 mt-2">
<label for="" class="form-label">ตำแหน่ง</label>
    <div class="input-group has-validation">
      <span class="input-group-text" id="">
      <i class="fa-solid fa-circle-user"></i>
    </span>
      <input type="text" class="form-control"  value="<?php echo $data['p_name']; ?>" readonly>
      <div class="invalid-feedback">
    
      </div>
    </div>
  </div>

  <div class="col-md-12 mt-2">
<label for="" class="form-label">สถานะ</label>
    <div class="input-group has-validation">
      <span class="input-group-text" id="">
      <i class="fa-solid fa-users"></i>
    </span>
      <input type="text" class="form-control"  value="<?php echo $data['statusName']; ?>" readonly>
      <div class="invalid-feedback">
    
      </div>
    </div>
  </div>

       

            </div>
   
   </div>
 </div>
</div>


