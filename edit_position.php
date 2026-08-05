

<main>
    
<div class="header">
                <div class="left">
                    <h1>Members</h1>
                    <ul class="breadcrumb">
                        <li><a href="program?page=position">
                      
                           Position
                            </a></li>
                        /
                        <li><a href="#" class="active">Edit position</a></li>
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
                        <h3>Edit Position</h3>
                </div>
                <hr style="border: 1px solid var(--dark);">
              

                <div class="modal-body">


<form action="program?page=update_setting" method="post" enctype="multipart/form-data">
<?php
                if (isset($_GET['p_id'])) {
                        $p_id = $_GET['p_id'];
                        $stmt = $con->query("SELECT * FROM position WHERE p_id = $p_id");
                        $stmt->execute();
                        $data = $stmt->fetch();
                }
            ?>

                <div class="mb-3">
                    <label for="p_name" class="col-form-label">ตำแหน่ง :</label>
                    <input type="text" value="<?php echo $data['p_name']; ?>" required class="form-control" name="p_name">
                    <input type="hidden" name="p_id" value="<?php echo $p_id ?>">
                </div>

         
            <div style="text-align:right;">
                <a href="program?page=position" class="btn btn-secondary">ย้อนกลับ</a>
                <button type="submit" name="update_position" class="btn btn-primary">อัพเดท</button>
          
            </div> 
  </form>


</div>


                
                </div>
</div>


</main>
</div>
