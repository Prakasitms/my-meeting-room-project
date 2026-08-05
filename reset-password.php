<?php

 session_start();
 require ('connect.php');


// $token = $_GET["token"];

// $token_hash = hash("sha256", $token);

// $sql = "SELECT * FROM member
//         WHERE reset_token_hash = ?";

// $stmt = $con->prepare($sql);

// $stmt->bindParam(1, $token_hash);

// $stmt->execute();

// $result = $stmt->fetch( PDO::FETCH_ASSOC );

// if ($result === null) {
//     die("token not found");
// }

// if (strtotime($result["reset_token_expires_at"]) <= time()) {
//     die("token has expired");
// }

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

    <title>Reset Password</title>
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
                <h2>Reset Password</h2>
                
                </div>
                <div class="login-content">
			<form action="process-reset-password" id="reset-pass" method="post" style="margin: 0 auto;" >
           

                   <div class="input-div pass">
           		   <div class="i"> 
           		    	<i class="fas fa-lock"></i>
           		   </div>
           		   <div class="div">


           		    	<input type="password" name="password" id="password" placeholder="Enter New Password" class="input" required>
                           <i class="far fa-eye fa-lg" id="togglePassword" style="color:#fff;float:right;margin-top:20px; cursor: pointer;"></i>
            	   </div>
            	</div>

                <div class="input-div pass">
           		   <div class="i"> 
           		    	<i class="fas fa-lock"></i>
           		   </div>
           		   <div class="div">


           		    	<input type="password" name="password_confirmation" id="password_confirmation" placeholder="Enter Repeat password" class="input" required>
                           <i class="far fa-eye fa-lg" id="togglePassword2" style="color:#fff;float:right;margin-top:20px; cursor: pointer;"></i>
            	   </div>
            	</div>

                   <div class=" mb-3 d-flex justify-content-between">
              
                    <button class="btn btn-lg btn-secondary w-100 fs-6"style="margin-right:10px;" onclick="window.location.href = '/index';">cancel</button>
                    <button class="btn btn-lg btn-primary w-100 fs-6">continue</button>
                   
                </div>
                <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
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
    const togglePassword2 = document.querySelector('#togglePassword2');
  const password_confirmation = document.querySelector('#password_confirmation');

  togglePassword2.addEventListener('click', function (e) {
    // toggle the type attribute
    const type = password_confirmation.getAttribute('type') === 'password' ? 'text' : 'password';
    password_confirmation.setAttribute('type', type);
    // toggle the eye slash icon
    this.classList.toggle('fa-eye-slash');
});
</script>

</body>
</html>

