<?php 

if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    $deletestmt = $con->query("DELETE FROM requirement WHERE require_id = $delete_id");
    $deletestmt->execute();

    if ($deletestmt) {
        echo "<script>alert('ลบข้อมูลเรียบร้อยแล้ว');</script>";
        $_SESSION['success'] = "ข้อมูลถูกลบเรียบร้อยแล้ว";
        header("refresh:1; url=program?page=requirement");
    }
    
}

   ?>
   
   
   
   <!------- Modal ------->
<div class="modal fade" id="requireModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">
 เพิ่มความต้องการ <i class="fa-solid fa-plus"></i></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">


      <form action="program?page=insert_setting" method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label for="require_name" class="col-form-label">ความต้องการ :</label>
                    <input type="text" required class="form-control" name="require_name">
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" name="submit_requirement" class="btn btn-primary">ยืนยัน</button>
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
                    <h1>Room</h1>
                    <ul class="breadcrumb">
                        <li><a href="program?page=room">
                        Room
                            </a></li>
                        /
                        <li><a href="#" class="active">Requirement</a></li>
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
                        
                    <i class="fa fa-cogs" aria-hidden="true"></i>

                        <h3>Requirement</h3>
                        
             


                        <button type="button" class="btn btn-primary" style="color:var(--dark);font-weight: 600;" data-bs-toggle="modal" data-bs-target="#requireModal" data-bs-whatever="@mdo">เพิ่มความต้องการ <i class="fa-solid fa-plus"></i></button>

                    </div>
                
                    <table id="myTable" class="display nowrap" style="width:100%">
                        <thead>
                            <tr>
                            <th width="15%;" scope="col">ลำดับ</th>
                                <th scope="col">ความต้องการ</th>
                                <th width="25%;" scope="col">Action</th>
                               
                            </tr>
                        </thead>
                        <tbody>

<?php 

$no = 1;
$stmt = $con->prepare("SELECT * FROM requirement");
$stmt->execute();
$result = $stmt->fetchAll();
   

                    if ($result) {
                       
                    foreach($result as $data)  {  
                ?>
                        <!-- TBODY -->
                        <tr>
                            <td style="margin-top:7px;"><?php echo $no; ?></td>
                            <td><?php echo $data['require_name']; ?></td>
                            <td> 
                                <a href="?page=edit_requirement&require_id=<?php echo $data['require_id']; ?>" class="btn btn-primary"><i class="fa-solid fa-pen-to-square"></i> Edit</a>
                                <a data-id="<?php echo $data['require_id']; ?>" href="?page=requirement?delete=<?php echo $data['require_id']; ?>" class="btn btn-danger delete_requirement"><i class="fa-solid fa-trash-can"></i> Delete</a>
                            </td>                         
                        </tr>
          
                            <?php $no++ ;}  } ?>
                        </tbody>
                    </table>
                </div>
                
</div>

</main>

</div>


