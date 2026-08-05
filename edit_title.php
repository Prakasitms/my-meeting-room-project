

<main>
    
<div class="header">
                <div class="left">
                    <h1>Title</h1>
                    <ul class="breadcrumb">
                        <li><a href="#">
                            Title
                            </a></li>
                        /
                        <li><a href="#" class="active">Edit Title</a></li>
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
                        <h3>Edit Title</h3>
                </div>
                <hr style="border: 1px solid var(--dark);">
              

                <div class="modal-body">


<form action="program?page=update_setting" method="post" enctype="multipart/form-data">
<?php
                if (isset($_GET['title_id'])) {
                        $title_id = $_GET['title_id'];
                        $stmt = $con->query("SELECT * FROM title WHERE title_id = $title_id");
                        $stmt->execute();
                        $data = $stmt->fetch();
                }
            ?>

                <div class="mb-3">
                    <label for="title" class="col-form-label">คำนำหน้า :</label>
                    <input type="text" value="<?php echo $data['title']; ?>" required class="form-control" name="title">
                    <input type="hidden" name="title_id" value="<?php echo $title_id ?>">
                </div>

         
            <div style="text-align:right;">
                <a href="program?page=title" class="btn btn-secondary">ย้อนกลับ</a>
                <button type="submit" name="update_title" class="btn btn-primary">อัพเดท</button>
          
            </div> 
  </form>


</div>


                
                </div>
</div>


</main>
</div>
