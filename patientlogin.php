<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>patientloginform</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-image: url('https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80');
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
        <h2>Patient Portal Login</h2>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="username">Username or Email</label>
                <input type="text" id="username" name="email" required>
               
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
              
            </div>
            <input type="submit" value="Login" class="submit-btn" name='submit'>
        </form>
        <div class="forgot-password">
            <a href="patientregform.php">Don't have account?</a>
        </div>
    </div>

<?php
      include 'dbconnect.php';
       if(isset($_POST['submit']))
{
$Email=$_POST['email'];
$Password=md5($_POST['password']);
$sql="select * from patient where Email='$Email' and Password='$Password'";
$result=mysqli_query($conn , $sql);
$row=mysqli_fetch_assoc($result);
$Id= $row['Id'];
$num=mysqli_num_rows($result);
if($num==1)
{
    echo"   <script> 
        window.location.href='http://localhost/project/pateint/patientportal.php?Id=$Id'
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