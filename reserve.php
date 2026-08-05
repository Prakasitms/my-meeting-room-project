<main>
<div class="header">
                <div class="left">
                    <h1>Reserve</h1>
                    <ul class="breadcrumb">
                        <li><a href="#" style="pointer-events: none;">
                        Reserve
                            </a></li>
                        /
                        <li><a href="#" class="active" style="pointer-events: none;">Main</a></li>
                    </ul>
                </div>
</div>     


<div class="bottom-data">
            <div class="orders" style="margin:0 auto;">

                    <div class="header">
                        
                    <i class="fa-solid fa-people-roof"></i>
                        <h3>Rooms</h3>      
                        <h3></h3>      
                    </div>

                
                    <table id="myTable" class="display nowrap" style="width:100%">
                        <thead>
                            <tr>
                            <th>รูปภาพ</th>
                            <th style="text-align:center;">รายละเอียดห้องประชุม</th>   
                            <th width="32%;" scope="col">Action</th>
                             
                            </tr>
                        </thead>
                        <tbody>

<?php 


$stmt_m = $con->prepare("SELECT *,s.rstatusName FROM room As r INNER JOIN rstatus As s On r.rstatus = s.rstatus WHERE s.rstatus = '1'");
$stmt_m->execute();
$result = $stmt_m->fetchAll();
   

                    if ($result) {
                        

                    foreach($result as $data)  {  
                ?>
                        <!-- TBODY -->
                        <tr>
                            <td width="10%"><img style="width: 90%;height: auto;" src="images/<?php if($data['img'] == ''){echo "No_image.png"; }else{echo $data['img'];}?>" class="rounded" alt=""></td>
                            <td style="vertical-align: baseline;padding-left:60px;"><div class="rname"><?php echo $data['room_name']; ?></div>
                            <?php echo $data['room_detail']; ?></td>
                            <td width="20%">  
                            <a href="?page=reserve_room&room_id=<?php echo $data['room_id']; ?>" class="btn btn-primary"><i class="fa-solid fa-basket-shopping"></i> จองห้องประชุม</a>
                            
                            
                                <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#detail<?php echo $data['room_id']; ?>" id="btn" value="<?php echo $data['room_id']; ?>">
                                    <i class="fa-solid fa-circle-info"></i> รายละเอียด
                                </button>

                        
                        </td>    
                                          
                        </tr>
          
                            <?php  include ("reserve_modal.php"); }  } ?>
                        </tbody>
                    </table>

              
                </div>      
</div>


</main>


</div>



