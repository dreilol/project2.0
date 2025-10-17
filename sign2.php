<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/sign2.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=visibility" />
    <title>Document</title>
</head>
<body>
<div class="container">
        <h2>Create an Account</h2>
        <form action="includes/formhandler.inc.php" method="post">
            <div class="form-group">
                
                <input type="text" id="fullname" name="user" placeholder="Username" required>
            </div>
            
           
            
            <div class="form-group">
               
                <input type="password" id="password" name="pwd" placeholder="Password" onkeyup='check();'  required>
                <span class="toggle-password" onclick="togglePassword()"><span class="material-symbols-outlined">visibility</span></span>
            </div>
            
            <div class="form-group">
                
                <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm your password" onkeyup='check(); validatePassword();'  required>
              
            </div>  
            <span id="Message"></span>
            <button type="submit" class="btn">Sign Up</button>
           <p id="already"> Already have an account? <a href="login.php">Login</a></p>
            
        
        </form>
    </div>
    <script>
    function togglePassword() {
            const passwordInput = document.getElementById('password');
            const showPasswordCheckbox = document.getElementById('showPassword');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                showPasswordCheckbox.checked = true;
            } else {
                passwordInput.type = 'password';
                showPasswordCheckbox.checked = false;
            }
        }

</script>
<script>
 var check = function() {
  if (document.getElementById('password').value ==
    document.getElementById('confirm_password').value) {
    document.getElementById('confirm_password').style.background = 'green';
   
  } else {
    document.getElementById('confirm_password').style.background = 'red';
  
  }
}

</script>
<script>
    var password = document.getElementById("password");
  var confirm_password = document.getElementById("confirm_password");

function validatePassword(){
  if(password.value != confirm_password.value) {
    confirm_password.setCustomValidity("Passwords Don't Match");
  } else {
    confirm_password.setCustomValidity('');
  }
}

password.onchange = validatePassword;

</script>

</body>
</html>