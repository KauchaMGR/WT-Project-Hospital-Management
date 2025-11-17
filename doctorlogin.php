<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctorloginform</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-image: url(https://brt.com.sg/wp-content/uploads/elementor/thumbs/Article_Managed-Services-oylr5ruqrh0w6f26iyse7c6xlbq67m0j7g2tpr9yeo.png);
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        .login-container {
            background-color: rgba(255, 255, 255, 0.95); /* Semi-transparent white for readability */
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
        }
        .login-container h2 {
            text-align: center;
            color: #333;
            margin-bottom: 1.5rem;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #555;
        }
        .form-group input {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }
        .form-group input:focus {
            outline: none;
            border-color: #007bff;
        }
        .error {
            color: red;
            font-size: 0.875rem;
            margin-top: 0.25rem;
            display:none ;
        }
        .submit-btn {
            width: 100%;
            padding: 0.75rem;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        .submit-btn:hover {
            background-color: #0056b3;
        }
        .forgot-password {
            text-align: center;
            margin-top: 1rem;
        }
        .forgot-password a {
            color: #007bff;
            text-decoration: none;
        }
        .forgot-password a:hover {
            text-decoration: underline;
        }

    

    </style>
</head>
<body>

    <div class="form">
        <h2>Doctor Portal Login</h2>
        <form id="loginForm" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="username">Username or Email</label>
                <input type="text" id="username" name="email" required>
                <div id="usernameError" class="error">Please enter a valid username or email</div>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                <div id="passwordError" class="error">  Wrong Password </div>
            </div>
            <input type="submit"class="submit-btn" name="Submit">
        </form>
        <div class="forgot-password">
            <a href="#">Forgot Password?</a>
        </div>
    </div>
    <?php
      include 'dbconnect.php';
       if(isset($_POST['Submit']))
{
$Email=$_POST['email'];
$Password=$_POST['password'];
$sql="select * from doctor where Email='$Email' and Password='$Password'";
$result=mysqli_query($conn , $sql);
$row=mysqli_fetch_assoc($result);
$Did=$row['Did'];
$num=mysqli_num_rows($result);
if($num==1)
{
    echo"   <script> 
        window.location.href='http://localhost/project/doctor/doctorportal.php?Did=$Did'
        </script>";

}
else{
     echo"
        <script>alert('Not Valid ')
        </script>";

}

}
 ?>


    
</body>
</html>