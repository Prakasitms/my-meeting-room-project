<?php 

if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    $deletestmt = $con->query("DELETE FROM rstatus WHERE rstatus = $delete_id");
    $deletestmt->execute();

    if ($deletestmt) {
        echo "<script>alert('ลบข้อมูลเรียบร้อยแล้ว');</script>";
        $_SESSION['success'] = "ข้อมูลถูกลบเรียบร้อยแล้ว";
        header("refresh:1; url=program?page=rstatus");
    }
    
}

   ?>
   
   
   
   <!------- Modal ------->
<div class="modal fade" id="rstatusModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">
 เพิ่มสถานะห้อง <i class="fa-solid fa-plus"></i></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">


      <form action="program?page=insert_setting" method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label for="rstatusName" class="col-form-label">สถานะห้อง :</label>
                    <input type="text" required class="form-control" name="rstatusName">
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" name="submit_rstatus" class="btn btn-primary">ยืนยัน</button>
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
                    <h1>ห้องประชุม</h1>
                    <ul class="breadcrumb">
                        <li><a href="program?page=room">
                        ห้องประชุม
                            </a></li>
                        /
                        <li><a href="#" class="active">สถานะห้อง</a></li>
                    </ul>
                </div>
            
</div>     


<div class="bottom-data">
            <div class="orders" style="max-width:600px;margin:0 auto;">

   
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
                        
                    <i class="fa-solid fa-house"></i>
                        <h3>สถานะห้อง</h3>
                        
             


                        <button type="button" class="btn btn-primary" style="color:var(--dark);font-weight: 600;" data-bs-toggle="modal" data-bs-target="#rstatusModal" data-bs-whatever="@mdo">เพิ่มสถานะห้อง <i class="fa-solid fa-plus"></i></button>

                    </div>
                
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">ลำดับ</th>
                                <th scope="col">สถานะห้อง</th>
                                <th width="32%;" scope="col">Action</th>
                               
                            </tr>
                        </thead>
                        <tbody>

<?php 

$no = 1;
$stmt_t = $con->prepare("SELECT * FROM rstatus");
$stmt_t->execute();
$result = $stmt_t->fetchAll();
   

                    if ($result) {
                        
                    foreach($result as $data)  {  
                ?>
                        <!-- TBODY -->
                        <tr>
                            <td style="margin-top:7px;"><?php echo $no; ?></td>
                            <td><?php echo $data['rstatusName']; ?></td>
                            <td> 
                                <a href="?page=edit_rstatus&rstatus=<?php echo $data['rstatus']; ?>" class="btn btn-primary"><i class="fa-solid fa-pen-to-square"></i> Edit</a>
                                <a data-id="<?php echo $data['rstatus']; ?>" href="?page=rstatus?delete=<?php echo $data['rstatus']; ?>" class="btn btn-danger delete_rstatus"><i class="fa-solid fa-trash-can"></i> Delete</a>
                            </td>                         
                        </tr>
          
                            <?php $no++ ;}  } ?>
                        </tbody>
                    </table>
                </div>
                
</div>

</main>

</div>


