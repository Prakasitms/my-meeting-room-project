<?php 

if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    $deletestmt = $con->query("DELETE FROM status WHERE status = $delete_id");
    $deletestmt->execute();

    if ($deletestmt) {
        echo "<script>alert('ลบข้อมูลเรียบร้อยแล้ว');</script>";
        $_SESSION['success'] = "ข้อมูลถูกลบเรียบร้อยแล้ว";
        header("refresh:1; url=program?page=status");
    }
    
}

   ?>
   
   
   
   <!--------------- Add Modal -------------->
<div class="modal fade" id="statusModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">
 เพิ่มสถานะ </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">


      <form id="saveStatus" enctype="multipart/form-data">

                <div class="mb-3">
                    <label for="statusName" class="col-form-label">สถานะ :</label>
                    <input type="text" required class="form-control" name="statusName">
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" name="submit_status" class="btn btn-primary">ยืนยัน</button>
                </div>
        </form>


      </div>
      
    </div>
  </div>
</div>

   <!--------------- Edit Modal -------------->
   <div class="modal fade" id="EditstatusModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">
 เพิ่มสถานะ </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">


      <form id="updateStatus" enctype="multipart/form-data">

                <div class="mb-3">
                    <label for="statusName" class="col-form-label">สถานะ :</label>
                    <input type="text" required class="form-control" name="statusName">
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" name="submit_status" class="btn btn-primary">ยืนยัน</button>
                </div>
                <input type="hidden" name="status" id="status">
        </form>


      </div>
      
    </div>
  </div>
</div>

<!-- ---------------END --------------------- -->


<main>
<div class="header">
                <div class="left">
                    <h1>Setting</h1>
                    <ul class="breadcrumb">
                        <li><a href="#">
                        Setting
                            </a></li>
                        /
                        <li><a href="#" class="active">Status</a></li>
                    </ul>
                </div>
            
</div>     


<div class="bottom-data">
            <div class="orders" style="max-width:800px;margin:0 auto;">

   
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
                        <h3>Status</h3>
                        
             


                        <button type="button" class="btn btn-primary" style="color:var(--dark);font-weight: 600;" data-bs-toggle="modal" data-bs-target="#statusModal" data-bs-whatever="@mdo">เพิ่มสถานะ</button>

                    </div>
                
                    <table id="myTable" class="display nowrap" style="width:100%">
                        <thead>
                            <tr>
                                <th width="15%;"scope="col">ลำดับ</th>
                                <th scope="col">สถานะ</th>
                                <th width="25%;" scope="col">Action</th>
                               
                            </tr>
                        </thead>
                        <tbody>

<?php 

$no = 1;
$stmt_t = $con->prepare("SELECT * FROM status");
$stmt_t->execute();
$result = $stmt_t->fetchAll();
   

                    if ($result) {
                       

                    foreach($result as $data)  {  
                ?>
                        <!-- TBODY -->
                        <tr>
                            <td style="margin-top:7px;"><?php echo $no; ?></td>
                            <td><?php echo $data['statusName']; ?></td>
                            <td> 
                                <a href="?page=edit_status&status=<?php echo $data['status']; ?>" class="btn btn-primary"><i class="fa-solid fa-pen-to-square"></i> Edit</a>
                                <a data-id="<?php echo $data['status']; ?>" href="?page=status?delete=<?php echo $data['status']; ?>" class="btn btn-danger delete_status"><i class="fa-solid fa-trash-can"></i> Delete</a>
                            </td>                         
                        </tr>
          
                            <?php $no++ ;}  } ?>
                        </tbody>
                  
                    </table>
                </div>
                
</div>

</main>

</div>


