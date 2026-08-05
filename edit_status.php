

<main>
    
<div class="header">
                <div class="left">
                    <h1>Status</h1>
                    <ul class="breadcrumb">
                        <li><a href="#">
                        Status
                            </a></li>
                        /
                        <li><a href="#" class="active">Edit Status</a></li>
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
                        <h3>Edit Status</h3>
                </div>
                <hr style="border: 1px solid var(--dark);">
              

                <div class="modal-body">


<form action="program?page=update_setting" method="post" enctype="multipart/form-data">
<?php
                if (isset($_GET['status'])) {
                        $status = $_GET['status'];
                        $stmt = $con->query("SELECT * FROM status WHERE status = $status");
                        $stmt->execute();
                        $data = $stmt->fetch();
                }
            ?>

                <div class="mb-3">
                    <label for="statusName" class="col-form-label">สถานะ :</label>
                    <input type="text" value="<?php echo $data['statusName']; ?>" required class="form-control" name="statusName">
                    <input type="hidden" name="status" value="<?php echo $status ?>">
                </div>

         
            <div style="text-align:right;">
                <a href="program?page=status" class="btn btn-secondary">ย้อนกลับ</a>
                <button type="submit" name="update_status" class="btn btn-primary">อัพเดท</button>
          
            </div> 
  </form>


</div>


                
                </div>
</div>


</main>
</div>
