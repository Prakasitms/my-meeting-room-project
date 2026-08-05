

<main>
    
<div class="header">
                <div class="left">
                    <h1>Requirement</h1>
                    <ul class="breadcrumb">
                        <li><a href="#">
                        Requirement
                            </a></li>
                        /
                        <li><a href="#" class="active">Edit Requirement</a></li>
                    </ul>
                </div>
           
</div>     


<div class="bottom-data">
                <div class="orders" style="max-width:600px;margin:0 auto;">
                <div class="header">
                        
                <i class="fa fa-cogs" aria-hidden="true"></i>

                        <h3>Edit Requirement</h3>
                </div>
                <hr style="border: 1px solid var(--dark);">
              

                <div class="modal-body">


<form action="program?page=update_setting" method="post" enctype="multipart/form-data">
<?php
                if (isset($_GET['require_id'])) {
                        $require_id = $_GET['require_id'];
                        $stmt = $con->query("SELECT * FROM requirement WHERE require_id = $require_id");
                        $stmt->execute();
                        $data = $stmt->fetch();
                }
            ?>

                <div class="mb-3">
                    <label for="require_name" class="col-form-label">ความต้องการ :</label>
                    <input type="text" value="<?php echo $data['require_name']; ?>" required class="form-control" name="require_name">
                    <input type="hidden" name="require_id" value="<?php echo $require_id ?>">
                </div>

         
            <div style="text-align:right;">
                <a href="program?page=requirement" class="btn btn-secondary">ย้อนกลับ</a>
                <button type="submit" name="update_requirement" class="btn btn-primary">อัพเดท</button>
          
            </div> 
  </form>


</div>


                
                </div>
</div>


</main>
</div>
