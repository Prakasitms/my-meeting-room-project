

<main>
    
<div class="header">
                <div class="left">
                    <h1>ห้องประชุม</h1>
                    <ul class="breadcrumb">
                        <li><a href="#">
                        ห้องประชุม
                            </a></li>
                        /
                        <li><a href="#" class="active">แก้ไขสถานะห้อง</a></li>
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
                        <h3>แก้ไขสถานะห้อง</h3>
                </div>
                <hr style="border: 1px solid var(--dark);">
              

                <div class="modal-body">


<form action="program?page=update_setting" method="post" enctype="multipart/form-data">
<?php
                if (isset($_GET['rstatus'])) {
                        $rstatus = $_GET['rstatus'];
                        $stmt = $con->query("SELECT * FROM rstatus WHERE rstatus = $rstatus");
                        $stmt->execute();
                        $data = $stmt->fetch();
                }
            ?>

                <div class="mb-3">
                    <label for="rstatusName" class="col-form-label">สถานะห้อง :</label>
                    <input type="text" value="<?php echo $data['rstatusName']; ?>" required class="form-control" name="rstatusName">
                    <input type="hidden" name="rstatus" value="<?php echo $rstatus ?>">
                </div>

         
            <div style="text-align:right;">
                <a href="program?page=rstatus" class="btn btn-secondary">ย้อนกลับ</a>
                <button type="submit" name="update_rstatus" class="btn btn-primary">อัพเดท</button>
          
            </div> 
  </form>


</div>


                
                </div>
</div>


</main>
</div>
