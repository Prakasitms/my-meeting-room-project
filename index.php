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

    <link rel="stylesheet" type="text/css" href="css/style.css">
    <script src="https://kit.fontawesome.com/a81368914c.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/css/all.min.css">

    <title>Login</title>
</head>
<body>
    
    <!----------------------- Main Container -------------------------->
     <div class="container d-flex justify-content-center align-items-center min-vh-100">
        
    <!----------------------- Login Container -------------------------->
    
       <div class="gradient-border row rounded-3 p-3 bg-dark shadow box-area">
      
            <div style="color:#f6f6f9;text-align:center;"><h3>Meeting room booking system</h3></div>
    <!--------------------------- Left Box ----------------------------->
    
    <div class="col-md-6 rounded-4 d-flex justify-content-center align-items-center flex-column left-box" >
          
          <img src="images/meeting-room.png" class="img-fluid" style="margin-bottom:32px;max-width: 100%;height: auto;">
  
           </div> 
    <!-------------------- ------ Right Box ---------------------------->
        
       <div class="col-md-6 right-box">
          <div class="row align-items-center">
                <!-- <div class="header-text mb-4"> -->
                <div class="avatar">
                <img src="images/avatar.svg">
                </div>
                <!-- </div> -->
              
                <div class="login-content">
            <form action="login_db" id="loginForm" method="POST">


            <?php if (isset($_SESSION['error'])) { ?>
                <div class="alert alert-danger">
                    <?php
                    echo $_SESSION['error'];
                    unset($_SESSION['error']);
                    ?>
                </div>
            <?php } ?>

            
            <?php if(isset($msg)) { ?>
            <div class="alert alert-danger" role="alert">
                <?php echo $msg; ?>
            </div>
            <?php } ?>

           		<div class="input-div one">
           		   <div class="i">
           		   		<i class="fas fa-user"></i>
           		   </div>
           		   <div class="div">
            
           		   		<input type="text" name="username" id="username" placeholder="Username" class="input" value="<?php if (isset($_COOKIE['username'])) { echo $_COOKIE['username']; } ?>" required>
           		   </div>
           		</div>
           		<div class="input-div pass">
           		   <div class="i"> 
           		    	<i class="fas fa-lock"></i>
           		   </div>
           		   <div class="div">


           		    	<input type="password" name="password" id="password" placeholder="Password" class="input" value="<?php if (isset($_COOKIE['password'])) { echo $_COOKIE['password']; } ?>" required>
                           <i class="far fa-eye fa-lg" id="togglePassword" style="float:right;margin-top:20px; cursor: pointer;"></i>
            	   </div>
            	</div>

                <div class="input-group mb-5 d-flex justify-content-between">
                    <div class="form-check">
                                  <div class="form-group">
			        
                                    <input type="checkbox" name="remember" <?php if (isset($_COOKIE['username'])) { ?> checked <?php } ?> id="remember">
			                            <label for="remember">
				                        <span class="checkbox">
					                        <span class="check"></span>
				                        </span>
                                       Remember Me
			                        </label>
	                        	</div>
                      
                       
                    </div>
                   
                       <a href="forgot">Forgot Password?</a>
                   
                </div>

            	
                <div class="input-group mb-3">
                    <button class="btn btn-lg btn-primary w-100 fs-6" name="login" type="submit">Login</button>
                </div>

            </form>
       
        </div>
</div> 
          </div>
       </div> 
      </div>
    </div>
 
    <script type="text/javascript" src="js/main.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <script>  
    const togglePassword = document.querySelector('#togglePassword');
  const password = document.querySelector('#password');

  togglePassword.addEventListener('click', function (e) {
    // toggle the type attribute
    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
    password.setAttribute('type', type);
    // toggle the eye slash icon
    this.classList.toggle('fa-eye-slash');
});
</script>

<script>
        $(document).ready(function() {
            $("#loginForm").submit(function(e) {
                e.preventDefault();

                let formUrl = $(this).attr("action");
                let reqMethod = $(this).attr("method");
                let formData = $(this).serialize();

                $.ajax({
                    url: formUrl,
                    type: reqMethod,
                    data: formData,
                    success: function(data) {
                        let result = JSON.parse(data);
                        if (result.status == "success") {
                            console.log("Success", result)
                            Swal.fire("success!", result.msg, result.status).then(function() {
                                
                                window.location.href = "program";
                            });
                        } else {
                            console.log("Error", result)
                            Swal.fire("Failed!", result.msg, result.status);
                        }
                    }
                })
            })
        })
    </script>

</body>
</html>


<?php 

if (isset($_SESSION['reset-pass'])) { ?>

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
  title: "Password updated. You can now login."
})

   </script>
   
<?php unset($_SESSION['reset-pass']); } ?>