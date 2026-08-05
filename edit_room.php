<?php 


$stmt = $con->prepare("SELECT * FROM rstatus");
$stmt->execute();
$rs = $stmt->fetchAll();
   

?>


<main>
    
<div class="header">
                <div class="left">
                    <h1>Rooms</h1>
                    <ul class="breadcrumb">
                        <li><a href="#">
                        Rooms
                            </a></li>
                        /
                        <li><a href="#" class="active">Edit Rooms</a></li>
                    </ul>
                </div>
</div>     


<div class="bottom-data">
                <div class="orders" style="max-width:600px;margin:0 auto;">
                <div class="header">
                        
                        <i class="fa-solid fa-users-gear"></i>
                        <h3>Edit Rooms</h3>
                </div>
                <hr style="border: 1px solid var(--dark);">
              

                <div class="modal-body">


<form action="program?page=update_room" method="post" enctype="multipart/form-data">
<?php
                if (isset($_GET['room_id'])) {
                        $room_id = $_GET['room_id'];
                        $stmt = $con->query("SELECT *,s.rstatusName FROM room As r INNER JOIN rstatus As s On r.rstatus = s.rstatus WHERE room_id = $room_id");
                        $stmt->execute();
                        $data = $stmt->fetch();
                }
            ?>
      
                <div class="mb-3">
                    <label for="room_name" class="col-form-label">ชื่อห้องประชุม :</label>
                    <input type="text" value="<?php echo $data['room_name']; ?>" required class="form-control" name="room_name">
                </div>
                <div class="mb-3">
                    <label for="room_place" class="col-form-label">สถานที่ :</label>
                    <input type="text" value="<?php echo $data['room_place']; ?>" required class="form-control" name="room_place">
                </div>
                <div class="mb-3">
                    <label for="room_capacity" class="col-form-label">จำนวนที่รองรับ :</label>
                    <input type="number" value="<?php echo $data['room_capacity']; ?>" required class="form-control" name="room_capacity">
                </div>
                <div class="mb-3">
                    <label for="room_detail" class="col-form-label">รายละเอียดห้อง :</label>
                    <input type="text" value="<?php echo $data['room_detail']; ?>" required class="form-control" name="room_detail">
                </div>

        <div class="mb-3">
              <label for="rstatus" class="form-label">สถานะห้อง :</label>
                  <select class="form-select" id="rstatus" name="rstatus" required>
                       <option value="<?php echo $data['rstatus']; ?>" select hidden value><?php echo $data['rstatusName']?></option>
                       <?php foreach($rs as $row) { ?>
                      <option value="<?=$row['rstatus'];?>"><?=$row['rstatusName'];?></option>
              <?php } ?>
                  </select>
        </div>

          <div class="mb-3">
              <label for="imgInput" class="col-form-label">รูปภาพ :</label>
              <input type="file" class="form-control" id="imgInput" name="img">
              <img style="display: block;margin-left: auto;margin-right: auto;margin-top:8px;width: 70%;" src="uploads/<?php echo $data['img']; ?>" id="previewImg" alt="">
             
          </div>

          <input type="hidden" value="<?php echo $data['img']; ?>" required class="form-control" name="img2" >
          <input type="hidden" name="room_id" value="<?php echo $room_id ?>">

            <div style="text-align:right;">
                <a href="program?page=room" class="btn btn-secondary">ย้อนกลับ</a>
                <button type="submit" name="update" class="btn btn-primary">อัพเดท</button>
          
            </div> 
  </form>


</div>


                
                </div>
</div>


</main>
</div>
