 <!------- Modal ------->

<div class="modal fade" id="detail<?php echo $data['room_id']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content" style="color: #363949">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">รายละเอียดห้องประชุม</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
     
      <img class="rounded image_reserve" src="images/<?php if($data['img'] == ''){echo "No_image.png"; }else{echo $data['img'];}?>" alt="">


      
  <div class="col-md-12 mt-2">
<label for="" class="form-label">ชื่อห้องประชุม</label>
    <div class="input-group has-validation">
      <span class="input-group-text" id=""><i class="fa-solid fa-clipboard"></i></span>
      <input type="text" class="form-control"  value="<?php echo $data['room_name']; ?>" readonly>
      <div class="invalid-feedback">
    
      </div>
    </div>
  </div>

        
  <div class="col-md-12 mt-2">
<label for="" class="form-label">รายละเอียดห้อง</label>
    <div class="input-group has-validation">
      <span class="input-group-text" id=""><i class="fa fa-info-circle" aria-hidden="true"></i></span>
      <input type="text" class="form-control"  value="<?php echo $data['room_detail']; ?>" readonly>
      <div class="invalid-feedback">
      
      </div>
    </div>
  </div>

  <div class="col-md-12 mt-2">
<label for="" class="form-label">อาคาร / สถานที่</label>
    <div class="input-group has-validation">
      <span class="input-group-text" id=""><i class="fa fa-building" aria-hidden="true"></i></span>
      <input type="text" class="form-control"  value="<?php echo $data['room_place']; ?>" readonly>
      <div class="invalid-feedback">
      
      </div>
    </div>
  </div>

  <div class="col-md-12 mt-2">
<label for="" class="form-label">จำนวนที่นั่ง</label>
    <div class="input-group has-validation">
      <span class="input-group-text" id=""><i class="fa-solid fa-chair"></i></span>
      <input type="text" class="form-control"  value="<?php echo $data['room_capacity']; ?>" readonly>
      <div class="invalid-feedback">
      
      </div>
    </div>
  </div>



      </div>
   
    </div>
  </div>
</div>


<!-- ---------------END --------------------- -->
