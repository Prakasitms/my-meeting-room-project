<?php 

if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    $deletestmt = $con->query("DELETE FROM title WHERE title_id = $delete_id");
    $deletestmt->execute();

    if ($deletestmt) {
        echo "<script>alert('ลบข้อมูลเรียบร้อยแล้ว');</script>";
        $_SESSION['success'] = "ข้อมูลถูกลบเรียบร้อยแล้ว";
        header("refresh:1; url=program?page=title");
    }
    
}

   ?>
   
   
   
   <!------- Modal ------->
<div class="modal fade" id="titleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">
 เพิ่มคำนำหน้า</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">


      <form action="program?page=insert_setting" method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label for="title" class="col-form-label">คำนำหน้า :</label>
                    <input type="text" required class="form-control" name="title">
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" name="submit_title" class="btn btn-primary">ยืนยัน</button>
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
                    <h1>Setting</h1>
                    <ul class="breadcrumb">
                        <li><a href="#">
                        Setting
                            </a></li>
                        /
                        <li><a href="#" class="active">Title</a></li>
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
                        <h3>Title</h3>
                        
             


                        <button type="button" class="btn btn-primary" style="color:var(--dark);font-weight: 600;" data-bs-toggle="modal" data-bs-target="#titleModal" data-bs-whatever="@mdo">เพิ่มคำนำหน้า</button>

                    </div>
                
                    <table id="myTable" class="display nowrap" style="width:100%">
                        <thead>
                            <tr>
                                <th width="15%;" scope="col">ลำดับ</th>
                                <th scope="col">คำนำหน้า</th>
                                <th width="25%;" scope="col">Action</th>
                               
                            </tr>
                        </thead>
                        <tbody>

<?php 

$no = 1;
$stmt_t = $con->prepare("SELECT * FROM title");
$stmt_t->execute();
$result = $stmt_t->fetchAll();
   

                    if ($result) {
                       
                    foreach($result as $data)  {  
                ?>
                        <!-- TBODY -->
                        <tr>
                            <td style="margin-top:7px;"><?php echo $no; ?></td>
                            <td><?php echo $data['title']; ?></td>
                            <td> 
                                <a href="?page=edit_title&title_id=<?php echo $data['title_id']; ?>" class="btn btn-primary"><i class="fa-solid fa-pen-to-square"></i> Edit</a>
                                <a data-id="<?php echo $data['title_id']; ?>" href="?page=title?delete=<?php echo $data['title_id']; ?>" class="btn btn-danger delete_title"><i class="fa-solid fa-trash-can"></i> Delete</a>
                            </td>                         
                        </tr>
          
                            <?php $no++ ;}  } ?>
                        </tbody>
                    </table>
                </div>
                
</div>

</main>

</div>


