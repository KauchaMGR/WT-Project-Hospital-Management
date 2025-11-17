<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital Registration Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;


            margin: 0;
        }

        .form-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 10px 20px 10px rgba(35, 26, 26, 0.5);
            width: 300px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        /*input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }*/

        .button {
            width: 100%;
            padding: 10px;
            background-color: #28a745;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .button:hover {
            background-color: #218838;
        }
    </style>
</head>

<body>
    <div class="form-container">
        <h2>Hospital Registration Form</h2>
        <form  action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="firstName">First Name *</label>
                <input type="text" id="firstName" name="firstName" required>
            </div>
            <div class="form-group">
                <label for="lastName">Last Name *</label>
                <input type="text" id="lastName" name="lastName" required>
            </div>
            <div class="form-group">
                <label for="phone">Phone *</label>
                <input type="tel" id="phone" name="phone" required>
            </div>
            <div class="form-group">
                <label for="dob">Date of Birth *</label>
                <input type="date" id="dob" name="dob" required>
            </div>
            <div class="form-group">
                <label for="address">Address *</label>
                <input type="text" id="address" name="address" required>
            </div>

            <label for="Gender">Gender*</label>
            <input type="radio" name="gender" value="Male">Male
            <input type="radio" name="gender" value="Female">Female
            <input type="radio" name="gender" value="Other">Other

            <div class="form-group">
                <label for="age">Age *</label>
                <input type="number" id="age" name="age" required>
            </div>
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password *</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="password">Confirm Password *</label>
                <input type="password" id="password" name="Cpassword" required>
            </div>
            <input class="button" type="submit" name="submit">
        </form>
        <hr>
        <a href="patientlogin.php">I already have an account.</a>
    </div>

    <?php
    include 'dbconnect.php';
 if(isset($_POST['submit']))
 {
    $Fname=$_POST['firstName'];
    $Lname=$_POST['lastName'];
    $Phone=$_POST['phone'];
    $Dob=date('Y-m-d',strtotime($_POST['dob']));
    $Address=$_POST['address'];
    $Gender=$_POST['gender'];
    $Age=$_POST['age'];
    $Email=$_POST['email'];
    $Password=$_POST['password'];
    $Cpassword=$_POST['Cpassword'];
if(!filter_var($Email,FILTER_VALIDATE_EMAIL)){

     echo"
        <script>alert('invalid eamil format')
        </script>";

   } 
   else if($Password!=$Cpassword ){
       echo"
        <script>alert('please confirm the password')
        </script>";
   }
   else
   {

    $sql="select * from patient where Email='$Email'";
    $result=mysqli_query($conn,$sql);
    $num=mysqli_num_rows($result);
    if($num>0)
    {

     echo"
        <script>alert('Email is already taken.')
        </script>";

    }   
    else{

        $Pass=md5($Password);
         $sql="insert into patient(Fullname,	Lastname,Phone,Dob,Address,Age,Gender,	Email,Password) values('$Fname','$Lname','$Phone','$Dob','$Address','$Age','$Gender','$Email','$Pass')";

    $result=mysqli_query($conn,$sql);
    } 



   
    if($result){
        echo"
        <script>alert('Registration successfully')
        window.location.href='http://localhost/project/patientlogin.php';
        </script>";

    }
    else{
         echo"
        <script>alert('Registration  NOT successfully')
        </script>";
    }
}
}

 ?>

</body>

</html>