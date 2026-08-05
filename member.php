<?php 

$stmt = $con->prepare("SELECT * FROM title");
$stmt->execute();
$rs = $stmt->fetchAll();

$stmt_p = $con->prepare("SELECT * FROM position");
$stmt_p->execute();
$rs_p = $stmt_p->fetchAll();


$first = "1611051541";
$stmt_user = $con->prepare("SELECT MAX(username) AS last_id FROM member");
$stmt_user->execute();
$row = $stmt_user->fetch();
$maxId = substr($row['last_id'], -3);
$maxId = ($maxId + 1); 

$maxId = substr("00".$maxId, -3);
$nextId = $first.$maxId;

if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];

    $select_stmt = $con->prepare("SELECT * FROM member WHERE member_id = :member_id");
    $select_stmt->bindParam(":member_id", $delete_id);
    $select_stmt->execute();
    $row = $select_stmt->fetch(PDO::FETCH_ASSOC);
    unlink("uploads/".$row['img']);

    $delete_stmt = $con->query("DELETE FROM member WHERE member_id = :member_id");
    $delete_stmt->bindParam(":member_id", $delete_id);
    $delete_stmt->execute();

    if ($delete_stmt) {
        echo "<script>alert('ลบข้อมูลเรียบร้อยแล้ว');</script>";
        $_SESSION['success'] = "ข้อมูลถูกลบเรียบร้อยแล้ว";
        header("refresh:1; url=program?page=member");
    }
    
}
//-----------------------------Pagination---------------------------


   ?>
   
   
   
   <!------- Modal ------->
<div class="modal fade" id="memberModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">
 เพิ่มสมาชิก <i class="fa fa-user-plus" aria-hidden="true"></i></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">


      <form action="program?page=insert_member" method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label for="username" class="col-form-label">รหัสประจำตัว :</label>
                    <input type="text" class="form-control" name="username" value="<?php echo $nextId; ?>" readonly>
                </div>

                <div class="mb-3">
                    <label for="title_id" class="form-label">คำนำหน้า :</label>
                        <select class="form-select" id="title_id" name="title_id" required>
                             <option style="font-weight:bold;" selected disabled value="">- เลือกคำนำหน้า -</option>
                             <?php foreach($rs as $row) { ?>
                            <option value="<?=$row['title_id'];?>"><?=$row['title'];?></option>
                    <?php } ?>
                        </select>
                <div class="invalid-feedback"> กรุณากรอกคำนำหน้าชื่อ </div>
                </div>

                <div class="mb-3">
                    <label for="fname" class="col-form-label">ชื่อ :</label>
                    <input type="text" required class="form-control" name="fname">
                </div>
                <div class="mb-3">
                    <label for="lname" class="col-form-label">นามสกุล :</label>
                    <input type="text" required class="form-control" name="lname">
                </div>
                <div class="mb-3">
                    <label for="telephone" class="col-form-label">เบอร์ติดต่อ :</label>
                    <input type="tel" placeholder="012-3456789" pattern="[0-9]{3}-[0-9]{7}" maxlength="11" required class="form-control" name="telephone">
                </div>
                <div class="mb-3">
                    <label for="email" class="col-form-label">อีเมล :</label>
                    <input type="email" pattern="[A-Za-z0-9._+\-']+@[A-Za-z0-9.\-]+\.[A-Za-z]{2,}" required class="form-control" name="email">
                </div>
                <div class="mb-3">
                    <label for="bdate" class="col-form-label">วันเดือนปีเกิด :</label>
                    <input type="date" required class="form-control" name="bdate">
                </div>



                <div class="mb-3">
                    <label for="p_id" class="form-label">ตำแหน่ง :</label>
                        <select class="form-select" id="p_id" name="p_id" required>
                             <option style="font-weight:bold;" selected disabled value="">- เลือกตำแหน่ง -</option>
                             <?php foreach($rs_p as $row) { ?>
                            <option value="<?=$row['p_id'];?>"><?=$row['p_name'];?></option>
                    <?php } ?>
                        </select>
                <div class="invalid-feedback"> กรุณากรอกตำแหน่ง</div>
                </div>

                <div class="mb-3">
                    <label for="imgInput" class="col-form-label">รูปภาพ :</label>
                    <input type="file" class="form-control" id="imgInput" name="img">
                   <img loading="lazy" style="display: block;margin-left: auto;margin-right: auto;margin-top:8px;width: 70%;" id="previewImg" alt="">
                   
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" name="submit" class="btn btn-primary">ยืนยัน</button>
                </div>
        </form>


      </div>
      
    </div>
  </div>
</div>

<!-- ---------------END --------------------- -->


<main>
<div class="header">
                <div class="left">
                    <h1>Members</h1>
                    <ul class="breadcrumb">
                        <li><a href="#" style="pointer-events: none;">
                        Members
                            </a></li>
                        /
                        <li><a href="#" class="active" style="pointer-events: none;">Main</a></li>
                    </ul>
                </div>
                <!-- <a href="#" class="report">
                    <i class='bx bx-cloud-download'></i>
                    <span>Download</span>
                </a> -->
</div>     


<div class="bottom-data">
        <div class="orders" style="margin:0 auto;">

   
   <?php if(isset($_SESSION['warning'])) { ?>
                <div class="alert alert-warning" role="alert">
                    <?php 
                        echo $_SESSION['warning'];
                        unset($_SESSION['warning']);
                    ?>
                </div>
            <?php } ?>
    <?php if (isset($_SESSION['success'])) { ?>
            <div class="alert alert-success">
                <?php 
                    echo $_SESSION['success'];
                    unset($_SESSION['success']); 
                    ?>
                </div>
            <?php } ?>
    <?php if (isset($_SESSION['error'])) { ?>
            <div class="alert alert-danger">
                <?php 
                    echo $_SESSION['error'];
                    unset($_SESSION['error']); 
                    ?>
                </div>
            <?php } ?>


                    <div class="header">
                        
                        <i class="fa-solid fa-user-group"></i>
                        <h3>Members</h3>
                          

                        <button type="button" class="btn btn-primary" style="color:var(--dark);font-weight: 600;" data-bs-toggle="modal" data-bs-target="#memberModal" data-bs-whatever="@mdo">เพิ่มสมาชิก <i class="fa fa-user-plus" aria-hidden="true"></i></button>

                    </div>
                
                    <table id="myTable" class="display nowrap" style="width:100%">
                        <thead>
                            <tr>
                                <th width="4%;" scope="col">ลำดับ</th>
                                <th scope="col">รหัสประจำตัว</th>
                                <th scope="col">ชื่อ - นามสกุล</th>
                                <th scope="col">เบอร์ติดต่อ</th>
                                <th scope="col">อีเมล</th>
                                <th scope="col">วันเดือนปีเกิด</th>
                                <th scope="col">ตำแหน่ง</th>
                                <th width="18%;" scope="col">Action</th>
                               
                            </tr>
                        </thead>
                        <tbody>

<?php 

$no = 1;
$stmt_m = $con->prepare("SELECT *,p.p_name,t.title,s.statusName FROM member As m INNER JOIN position As p On m.p_id = p.p_id
                        INNER JOIN title As t On m.title_id = t.title_id 
                        INNER JOIN status As s On m.status = s.status");
$stmt_m->execute();
$result = $stmt_m->fetchAll();
   

                    if ($result) {
                      
                    foreach($result as $data)  {  
                ?>
                        <!-- TBODY -->
                        <tr>
                            <td style="margin-top:7px;"><?php echo $no; ?></td>
                            <td><?php echo $data['username']; ?></td>
                            <td><?php echo $data['fname'] ." ". $data['lname'];?></td>
                            <td><?php echo $data['telephone']; ?></td>
                            <td><?php echo $data['email']; ?></td>
                            <td><?php echo $data['bdate']; ?></td>
                            <td><?php echo $data['p_name']; ?></td>  
                            <td>

                                <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#profile<?php echo $data['member_id']; ?>" id="btn" value="<?php echo $data['member_id']; ?>">
                                <i class="fa-solid fa-eye"></i> View
                                </button>
                                <a href="?page=edit_member&member_id=<?php echo $data['member_id']; ?>" class="btn btn-primary"><i class="fa-solid fa-pen-to-square"></i> Edit</a>
                                <a data-id="<?php echo $data['member_id']; ?>" href="?page=member?delete=<?php echo $data['member_id']; ?>" class="btn btn-danger delete_member"><i class="fa-solid fa-trash-can"></i> Delete</a>
                            </td>                         
                        </tr>
          
                            <?php $no++ ; include ("profile_member.php");}  } ?>
                        </tbody>
                    </table>
                </div>
                
</div>

</main>


  <!-- <ul class="pagination justify-content-center">
    <li class="page-item disabled">
      <a class="page-link">First</a>
    </li>

    <li class="page-item">
      <a class="page-link" href="#" aria-label="Previous">
        <span aria-hidden="true">&laquo;</span>
      </a>
    </li>

    <li class="page-item"><a class="page-link" href="#">1</a></li>
    <li class="page-item"><a class="page-link" href="#">2</a></li>
    <li class="page-item"><a class="page-link" href="#">3</a></li>

    <li class="page-item">
      <a class="page-link" href="#" aria-label="Next">
        <span aria-hidden="true">&raquo;</span>
      </a>
    </li>

    <li class="page-item">
      <a class="page-link" href="#">Last</a>
    </li>
    
  </ul> -->


</div>



