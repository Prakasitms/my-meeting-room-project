<!-- Sidebar -->
 <div class="sidebar">
        <a href="#" class="logo">
            <i class="fa-brands fa-meetup"></i>
            <div class="logo-name"><span>Sys</span>Room</div>
        </a>


 
        <div class="menu">
            <div class="text"><h5>Dashboard</h5></div> 
        </div>

        <ul class="nav-links">



         
      <li class="<?php if (isset($_GET['page']) && $_GET['page'] == 'dashboard'){echo"active";}else{echo"#";}?>">
        <a href="program?page=dashboard">
          
          <i class='bx bx-grid-alt'></i>
          <span class="link_name">Dashboard</span>
        </a>
        <ul class="sub-menu blank">
          <li><a class="link_name" href="program?page=dashboard">Dashboard</a></li>
        </ul>
      </li>
     
<li class="
  <?php if (isset($_GET['page'])){
    if( $_GET['page'] == 'reserve' || $_GET['page'] == 'reserve_info' || $_GET['page'] == 'approve')
    {
      echo"showMenu";
    }else{ 
      echo"#";
    }
  }
      ?>">
        <div class="iocn-link">
          <a href="program?page=reserve">
            <i class='bx bxs-plus-circle'></i>
            <span class="link_name">Reserve</span>
          </a>
          <i class='bx bxs-chevron-down arrow'></i>
        </div>
        <ul class="sub-menu">
          <li><a class="link_name" href="#">Reserve</a></li>
          <li class="<?php if (isset($_GET['page']) && $_GET['page'] == 'reserve'){echo"active";}else{echo"#";}?>"><a href="program?page=reserve">Reserve</a></li>
          <li class="<?php if (isset($_GET['page']) && $_GET['page'] == 'reserve_info'){echo"active";}else{echo"#";}?>"><a href="program?page=reserve_info">Reserve_info</a></li>
          <!-- ตรวจสอบสถานะ -->
          <?php if($status != 3) {?> 
        
          <li class="<?php if (isset($_GET['page']) && $_GET['page'] == 'approve'){echo"active";}else{echo"#";}?>"><a href="program?page=approve">Approve</a></li>
        </ul>
      </li>

      <div class="menu">
    <div class="text"><h5>Room</h5></div>
</div>


<li class="
  <?php if (isset($_GET['page'])){
    if( $_GET['page'] == 'room' || $_GET['page'] == 'requirement' || $_GET['page'] == 'rstatus')
    {
      echo"showMenu";
    }else{ 
      echo"#";
    }
  }
      ?>">
        <div class="iocn-link">
        <a href="program?page=room">
            <i class='bx bxs-plus-circle'></i>
            <span class="link_name">Room</span>
          </a>
          <i class='bx bxs-chevron-down arrow'></i>
        </div>
        <ul class="sub-menu">
          <li><a class="link_name" href="#">Room</a></li>
          <li class="<?php if (isset($_GET['page']) && $_GET['page'] == 'room'){echo"active";}else{echo"#";}?>"><a href="program?page=room">room</a></li>
          <li class="<?php if (isset($_GET['page']) && $_GET['page'] == 'requirement'){echo"active";}else{echo"#";}?>"><a href="program?page=requirement">requirement</a></li>
          <?php if($status == 3) {?> 
          <li class="<?php if (isset($_GET['page']) && $_GET['page'] == 'rstatus'){echo"active";}else{echo"#";}?>"><a href="program?page=rstatus">สถานะห้อง</a></li>
        <?php } ?>
        </ul>
      </li>

     
      <div class="menu">
    <div class="text"><h5>Members</h5></div>
</div>

<li class="
  <?php if (isset($_GET['page'])){
    if( $_GET['page'] == 'member' || $_GET['page'] == 'position')
    {
      echo"showMenu";
    }else{ 
      echo"#";
    }
  }
      ?>">
        <div class="iocn-link ">
          <a href="program?page=member">
            <i class='bx bx-cog' ></i>
            <span class="link_name">Members</span>
          </a>
          <i class='bx bxs-chevron-down arrow' ></i>
        </div>
        <ul class="sub-menu">
          <li><a class="link_name" href="#">Members</a></li>
          <li class="<?php if (isset($_GET['page']) && $_GET['page'] == 'member'){echo"active";}else{echo"#";}?>"><a href="program?page=member">Members</a></li>
          <li class="<?php if (isset($_GET['page']) && $_GET['page'] == 'position'){echo"active";}else{echo"#";}?>"><a href="program?page=position">Position</a></li>
        </ul>
      </li>
<!-- admin -->
      <?php if($status == 1) {?>   
  <div class="menu">
    <div class="text"><h5>Settings</h5></div>
</div>
  
  <li class="
  <?php if (isset($_GET['page'])){
    if( $_GET['page'] == 'title' || $_GET['page'] == 'status')
    {
      echo"showMenu";
    }else{ 
      echo"#";
    }
  }
      ?>">
        <div class="iocn-link ">
          <a href="program?page=title">
            <i class='bx bx-cog' ></i>
            <span class="link_name">Settings</span>
          </a>
          <i class='bx bxs-chevron-down arrow' ></i>
        </div>
        <ul class="sub-menu">
          <li><a class="link_name" href="program?page=title">Setting</a></li>
          <li class="<?php if (isset($_GET['page']) && $_GET['page'] == 'title'){echo"active";}else{echo"#";}?>"><a href="program?page=title">Title</a></li>
          <li class="<?php if (isset($_GET['page']) && $_GET['page'] == 'status'){echo"active";}else{echo"#";}?>"><a href="program?page=status">status</a></li>
        </ul>
      </li>
      
      <?php }}else {
        ?>
          </ul>
      </li>
        <?php
      } ?>
</ul>

<ul class="side-menu-bottom">
        <li>
                <a href="#" class="logout" id="logout" onclick="logout()">
                    <i class='bx bx-log-out-circle' ></i>
                    Logout
                </a>
            </li>
        </ul>
       
    
        
    </div>
    <!-- End of Sidebar -->

    <!-- Main Content -->
    <div class="content">
        <!-- Navbar -->
        <nav>
            <i class='bx bx-menu'></i>
         
                <div class="title">

                    <h1>ระบบการจองห้องประชุม</h1>
                    <!-- <input type="search" placeholder="Search..."> -->
                    <!-- <button class="search-btn" type="submit" hidden> -->
                        <!-- <i class='bx bx-search'></i> -->
                    <!-- </button> -->
                </div>
   

            
            
         

            <div>
	<input type="checkbox" class="checkbox" id="theme-toggle" onClick="save()"/>
	<label class="label" for="theme-toggle">

		
  <i class="fas fa-sun"></i>
    <i class="fas fa-moon"></i>
		<div class="ball"></div>
	</label>
</div>

            
            </label>
<?php if($status != 3){ ?>
            <!-- notification -->
<?php

$stmt_notice = $con->prepare("SELECT * FROM notice As n
INNER JOIN member As m ON n.member_id = m.member_id
ORDER BY n.notice_id DESC LIMIT 5");
$stmt_notice->execute();
$result = $stmt_notice->fetchAll();


$notice = $con->prepare("SELECT * FROM notice As n
INNER JOIN member As m ON n.member_id = m.member_id
WHERE n.nstatus = 0 ORDER BY n.notice_id DESC LIMIT 5");
$notice->execute();
$row_notice = $notice->rowCount();

?>

            <div class="btn-group" style="margin-bottom:6px;">
    <a href="#" class="notif dropdown" data-bs-toggle="dropdown">
<?php  if($row_notice > 0){ ?>
      <span class="count"><?php echo $row_notice; ?></span> 
<?php } ?>
      <i class="fa-solid fa-bell"></i></a>
						
						  <div class="dropdown-menu">			
              <p style="margin-left: 10px;">You have <?php echo $row_notice; ?> new messages</p>
              <hr style="margin-bottom: 0">


              <?php 
              if (!$result) {
                echo "<p><center>No Notification Found</center></p>";
              } else {
              
              foreach($result as $data)  {
?>
      <div class="notification-list <?php if($data['nstatus'] == 0){echo "notification-list--unread";} ?>">
            <a class="dropdown-item d-flex" href="program?page=approve">
                <div class="img">
                    <img src="uploads/<?php if($data['img'] == ''){echo "No_image.png"; }else{echo $data['img'];}?>" class="rounded" alt="">
                  </div>
              
						    	<div class="text pl-3">
						    		<h4><span style="font-weight:450"><?php echo $data['notice_subject'] ?></span></h4>
                    <h4><span><?php echo $data['notice_detail'] ?></span></h4>
						    		<span class="time"><?php echo $data['created_at']." ".$data['fname']."   ".$data['lname'] ?></span>
						    	</div>
						    </a>
      </div>
<?php
              }
            }
              
              ?>
						    
                
				
						    <a class="dropdown-item text-center btn-link" href="program?page=approve" value="">
                <h4 style="font-size:16px;margin-top:6px;color:#000">View All</h4>
						    	<span class="ion-ios-arrow-round-forward"></span>
						    </a>
						  </div></div>

		 <!-- END notification -->
         <?php } ?>
            <h5 class="welcome"><?php echo $_SESSION['fname'] ." ". $_SESSION['lname']; ?></h5>
            <img src="uploads/<?php if($_SESSION['img'] == ''){echo "No_image.png"; }else{echo $_SESSION['img'];}?>" class="profile" onclick="toggleMenu()">
            
            <div class="sub-menu-wrap" id="subMenu">
                <div class="sub-menu">
                    <div class="user-info">
                    <img src="uploads/<?php if($_SESSION['img'] == ''){echo "No_image.png"; }else{echo $_SESSION['img'];}?>" class="rounded-circle" alt="">
                        <h4 style="font-size: 18px;"> <?php echo $_SESSION['fname'] ." ". $_SESSION['lname']; ?> </h4>
                    </div>
                    <hr>

                    <a href="#" class="sub-menu-link" data-bs-toggle="modal" data-bs-target="#profile_all<?php echo $row_member['member_id']; ?>" id="btn" >
                    <i class="fa-solid fa-user"></i>
                        <p>Profile</p>
                        <span> > </span>
                    </a>
                  

                    <a href="#" class="sub-menu-link" style="color: var(--danger);" id="logout" onclick="logout()">
                    <i class="fa-solid fa-right-from-bracket fa-rotate-180"></i>
                        <p>Logout</p>
                        <span> > </span>
                    </a>

                </div>
                
            </div>

            
        </nav>
  
        <!-- End of Navbar -->

        <?php include ("profile.php"); ?>
