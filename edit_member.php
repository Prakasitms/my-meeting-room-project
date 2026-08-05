<?php 


$stmt = $con->prepare("SELECT * FROM title");
$stmt->execute();
$rs = $stmt->fetchAll();

$stmt_p = $con->prepare("SELECT * FROM position");
$stmt_p->execute();
$rs_p = $stmt_p->fetchAll();

$stmt_s = $con->prepare("SELECT * FROM status");
$stmt_s->execute();
$rs_s = $stmt_s->fetchAll();

   

?>


<main>
    
<div class="header">
                <div class="left">
                    <h1>Member</h1>
                    <ul class="breadcrumb">
                        <li><a href="#">
                            Member
                            </a></li>
                        /
                        <li><a href="#" class="active">Edit Member</a></li>
                    </ul>
                </div>
                <!-- <a href="#" class="report">
                    <i class='bx bx-cloud-download'></i>
                    <span>Download</span>
                </a> -->
</div>     


<div class="bottom-data">
                <div class="orders" style="max-width:600px;margin:0 auto;">
                <div class="header">
                        
                        <i class="fa-solid fa-users-gear"></i>
                        <h3>Edit Members</h3>
                </div>
                <hr style="border: 1px solid var(--dark);">
              

                <div class="modal-body">


<form action="program?page=update_member" method="post" enctype="multipart/form-data">
<?php
                if (isset($_GET['member_id'])) {
                        $member_id = $_GET['member_id'];
                        $stmt = $con->query("SELECT *,p.p_name,t.title,s.statusName FROM member As m INNER JOIN position As p On m.p_id = p.p_id
                        INNER JOIN title As t On m.title_id = t.title_id 
                        INNER JOIN status As s On m.status = s.status WHERE member_id = $member_id");
                        $stmt->execute();
                        $data = $stmt->fetch();
                }
            ?>

          <div class="mb-3">
              <label for="username" class="col-form-label">รหัสประจำตัว :</label>
              <input style="font-weight: bold;background: var(--dark-grey);" type="text" class="form-control" name="username" value="<?php echo $data['username']; ?>" readonly>
          </div>

          <div class="mb-3">
              <label for="title_id" class="form-label">คำนำหน้า :</label>
                  <select class="form-select" id="title_id" name="title_id" required>
                       <option value="<?php echo $data['title_id']; ?>" select hidden value><?php echo $data['title']?></option>
                       <?php foreach($rs as $row) { ?>
                      <option value="<?=$row['title_id'];?>"><?=$row['title'];?></option>
              <?php } ?>
                  </select>

          </div>

          <div class="mb-3">
              <label for="fname" class="col-form-label">ชื่อ :</label>
              <input type="text" value="<?php echo $data['fname']; ?>" required class="form-control" name="fname">
          </div>
          <div class="mb-3">
              <label for="lname" class="col-form-label">นามสกุล :</label>
              <input type="text" value="<?php echo $data['lname']; ?>" required class="form-control" name="lname">
          </div>
          <div class="mb-3">
              <label for="telephone" class="col-form-label">เบอร์ติดต่อ :</label>
              <input type="tel" value="<?php echo $data['telephone']; ?>" placeholder="012-3456789" pattern="[0-9]{3}-[0-9]{7}" maxlength="11" required class="form-control" name="telephone">
          </div>
          <div class="mb-3">
              <label for="email" class="col-form-label">อีเมล :</label>
              <input type="email" value="<?php echo $data['email']; ?>" pattern="[A-Za-z0-9._+\-']+@[A-Za-z0-9.\-]+\.[A-Za-z]{2,}" required class="form-control" name="email">
          </div>
          <div class="mb-3">
              <label for="bdate" class="col-form-label">วันเดือนปีเกิด :</label>
              <input type="date" value="<?php echo $data['bdate']; ?>" required class="form-control" name="bdate">
          </div>



          <div class="mb-3">
              <label for="p_id" class="form-label">ตำแหน่ง :</label>
                  <select class="form-select" id="p_id" name="p_id" required>
                       <option value="<?php echo $data['p_id']; ?>" select hidden value><?php echo $data['p_name']?></option>
                       <?php foreach($rs_p as $row) { ?>
                      <option value="<?=$row['p_id'];?>"><?=$row['p_name'];?></option>
              <?php } ?>
                  </select>
          </div>

          <div class="mb-3">
              <label for="status" class="form-label">สถานะ :</label>
                  <select class="form-select" id="status" name="status" required>
                       <option value="<?php echo $data['status']; ?>" select hidden value><?php echo $data['statusName']?></option>
                       <?php foreach($rs_s as $row) { ?>
                      <option value="<?=$row['status'];?>"><?=$row['statusName'];?></option>
              <?php } ?>
                  </select>
          </div>

          <div class="mb-3">
              <label for="imgInput" class="col-form-label">รูปภาพ :</label>
              <input type="file" class="form-control" id="imgInput" name="img">
              <img style="display: block;margin-left: auto;margin-right: auto;margin-top:8px;width: 70%;" src="uploads/<?php echo $data['img']; ?>" id="previewImg" alt="">
             
          </div>

          <input type="hidden" value="<?php echo $data['img']; ?>" required class="form-control" name="img2" >
          <input type="hidden" name="member_id" value="<?php echo $member_id ?>">

            <div style="text-align:right;">
                <a href="program?page=member" class="btn btn-secondary">ย้อนกลับ</a>
                <button type="submit" name="update" class="btn btn-primary">อัพเดท</button>
          
            </div> 
  </form>


</div>


                
                </div>
</div>


</main>
</div>
