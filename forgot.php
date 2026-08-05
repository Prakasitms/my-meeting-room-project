<?php 

    session_start();
    require('connect.php');

 

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">

    <link rel="stylesheet" href="css/style.css">
    <script src="https://kit.fontawesome.com/a81368914c.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/css/all.min.css">

    <title>ลืมรหัสผ่าน</title>
</head>
<body>
    
    <!----------------------- Main Container -------------------------->
     <div class="container d-flex justify-content-center align-items-center min-vh-100">
        
    <!----------------------- Login Container -------------------------->
    
       <div class="row border rounded-5 p-3 bg-dark shadow box-area"style="width: 550px;">

    <!-------------------- ------ Right Box ---------------------------->
        
   
          <div class="row align-items-center" >
                <!-- <div class="header-text mb-4"> -->
                <div style="text-align: center;">
                <img src="images/avatar.svg"style="width:25%;">
              
                <!-- </div> -->
               <div style="margin-top:25px;margin-bottom:25px;color:#f6f6f9">
                <h2>Forgot Password</h2>  
                
                </div>
                <div class="login-content">
			<form action="send-password-reset" id="forgot" method="post" style="margin: 0 auto;" >
			
            <div class="input-div one">
           		   <div class="i">
           		   		<i class="fas fa-envelope"></i>
           		   </div>
           		   <div class="div">
           		   		<input type="email" pattern="[A-Za-z0-9._+\-']+@[A-Za-z0-9.\-]+\.[A-Za-z]{2,}" name="email" placeholder="Enter email address" id="email" class="input" required>
           		   </div>
           		</div>
           		
        
                   <div class=" mb-3 d-flex justify-content-between">
              
                    <button class="btn btn-lg btn-secondary w-100 fs-6"style="margin-right:10px;" onclick="window.location.href = '/index.php';">cancel</button>
                    <button class="btn btn-lg btn-primary w-100 fs-6">continue</button>

                </div>
               
            </form>
            
           

        </div>
</div>
</div> 
          </div>
       </div> 
      </div>
 

    <script type="text/javascript" src="js/main.js"></script>



</body>

</html>


<?php 

if (isset($_SESSION['checkmail'])){ ?>


<script>
const Toastmail = Swal.mixin({
  toast: true,
  position: "top-end",
  showConfirmButton: false,
  timer: 3000,
  timerProgressBar: true,
  didOpen: (toast) => {
    Toastmail.onmouseenter = Swal.stopTimer;
    Toastmail.onmouseleave = Swal.resumeTimer;
  }
});
Toastmail.fire({
  icon: "error",
  title: "This email address was not found in database. Please try again."
});

   </script>




<?php unset($_SESSION['checkmail']); }elseif (isset($_SESSION['ex'])) {

  $exp = $_SESSION['ex'];
  $date = date('Y-m-d H:i:s');
  $time = (strtotime($exp) - strtotime($date))% (60 * 60)/60;
  $times = round($time);

    if($exp > $date){ ?>

<script>
const Toast3 = Swal.mixin({
  toast: true,
  position: "top-end",
  showConfirmButton: false,
  timer: 3000,
  timerProgressBar: true,
  didOpen: (toast) => {
    Toast3.onmouseenter = Swal.stopTimer;
    Toast3.onmouseleave = Swal.resumeTimer;
  }
});
Toast3.fire({
  icon: "error",
  title: "An email was sent and then waited <?php echo $times; ?> minutes"
});

   </script>

<?php

}}elseif (isset($_SESSION['send'])) { ?>

<script>
const Toast = Swal.mixin({
  toast: true,
  position: "top-end",
  showConfirmButton: false,
  timer: 3000,
  timerProgressBar: true,
  didOpen: (toast) => {
    toast.onmouseenter = Swal.stopTimer;
    toast.onmouseleave = Swal.resumeTimer;
  }
});
Toast.fire({
  icon: "success",
  title: "Message sent, please check your inbox."
});

   </script>

<?php unset($_SESSION['send']);  }else{ ?>

<script>
const Toast2 = Swal.mixin({
  toast: true,
  position: "top-end",
  showConfirmButton: false,
  timer: 3000,
  timerProgressBar: true,
  didOpen: (toast2) => {
    toast2.onmouseenter = Swal.stopTimer;
    toast2.onmouseleave = Swal.resumeTimer;
  }
});
Toast2.fire({
  icon: "error",
  title: "Message could not be sent. Mailer error: {<?php $_SESSION['mail']->ErrorInfo ?>}"
});

   </script>

<?php unset($_SESSION['send']);  } ?>