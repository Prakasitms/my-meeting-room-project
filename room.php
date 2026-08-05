<?php 

if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];

    $select_stmt = $con->prepare("SELECT * FROM room WHERE room_id = :room_id");
    $select_stmt->bindParam(":room_id", $delete_id);
    $select_stmt->execute();
    $row = $select_stmt->fetch(PDO::FETCH_ASSOC);
    unlink("images/".$row['img']);

    $delete_stmt = $con->query("DELETE FROM room WHERE room_id = :room_id");
    $delete_stmt->bindParam(":room_id", $delete_id);
    $delete_stmt->execute();

    if ($delete_stmt) {
        echo "<script>alert('ลบข้อมูลเรียบร้อยแล้ว');</script>";
        $_SESSION['success'] = "ข้อมูลถูกลบเรียบร้อยแล้ว";
        header("refresh:1; url=program?page=room");
    }
    
}
//-----------------------------Pagination---------------------------


   ?>
   
   
   
   <!------- Modal ------->
<div class="modal fade" id="roomModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLongTitle">
 เพิ่มห้องประชุม <i class="fa-solid fa-file-circle-plus"></i></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">


      <form action="program?page=insert_room" method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label for="room_name" class="col-form-label">ชื่อห้องประชุม :</label>
                    <input type="text" required class="form-control" name="room_name">
                </div>
                <div class="mb-3">
                    <label for="room_place" class="col-form-label">สถานที่ :</label>
                    <input type="text" required class="form-control" name="room_place">
                </div>
                <div class="mb-3">
                    <label for="room_capacity" class="col-form-label">จำนวนที่รองรับ :</label>
                    <input type="number" min="0" required class="form-control" name="room_capacity">
                </div>
       
                <div class="mb-3">
                    <label for="room_detail" class="col-form-label">รายละเอียดห้อง :</label>
                    <textarea style="resize:none;" class="form-control" id="room_detail" name="room_detail" rows="3"></textarea>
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
                    <h1>Room</h1>
                    <ul class="breadcrumb">
                        <li><a href="#" style="pointer-events: none;">
                        Room
                            </a></li>
                        /
                        <li><a href="#" class="active" style="pointer-events: none;">Main</a></li>
                    </ul>
                </div>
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
                        
                    <i class="fa-solid fa-people-roof"></i>
                        <h3>Rooms</h3>
                        
              

                        <button type="button" class="btn btn-primary" style="color:var(--dark);font-weight: 600;" data-bs-toggle="modal" data-bs-target="#roomModal" data-bs-whatever="@mdo">เพิ่มห้องประชุม <i class="fa-solid fa-file-circle-plus"></i></button>

                    </div>
                
                    <table id="myTable" class="display nowrap" style="width:100%">
                        <thead>
                            <tr>
                                <th style="width:20%" scope="col">รูปภาพห้องประชุม</th>
                                <th scope="col">ชื่อห้องประชุม</th>
                                <th scope="col">สถานที่</th>
                                <th scope="col">จำนวนที่รองรับ</th>
                                <th scope="col">รายละเอียดห้อง</th>
                                <th scope="col">สถานะห้อง</th>
                                
                                <th width="18%;" scope="col">Action</th>
                               
                            </tr>
                        </thead>
                        <tbody>

<?php 


$stmt_m = $con->prepare("SELECT *,s.rstatusName FROM room As r INNER JOIN rstatus As s On r.rstatus = s.rstatus");
$stmt_m->execute();
$result = $stmt_m->fetchAll();
   

                    if ($result) {

                    foreach($result as $data)  {  
                ?>
                        <!-- TBODY -->
                        <tr>
                            <td ><img style="width: 50%;height: auto;" src="images/<?php if($data['img'] == ''){echo "No_image.png"; }else{echo $data['img'];}?>" class="rounded" alt=""></td>
                            <td><?php echo $data['room_name']; ?></td>
                            <td><?php echo $data['room_place']; ?></td>
                            <td><?php echo $data['room_capacity']; ?></td>
                            <td><?php echo $data['room_detail']; ?></td>
                            <td style="color:<?php if($data['rstatus'] == 1){
                                echo "var(--primary)";
                            }elseif($data['rstatus'] == 2){
                                echo "var(--danger)";
                            }else{
                                echo "var(--warning)";
                            }?>"><?php echo $data['rstatusName']; ?></td>  
                            <td>  
                                <a href="?page=edit_room&room_id=<?php echo $data['room_id']; ?>" class="btn btn-primary"><i class="fa-solid fa-pen-to-square"></i> Edit</a>
                                <a data-id="<?php echo $data['room_id']; ?>" href="?page=room?delete=<?php echo $data['room_id']; ?>" class="btn btn-danger delete_room"><i class="fa-solid fa-trash-can"></i> Delete</a>
                            </td>                         
                        </tr>
          
                            <?php }  } ?>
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



