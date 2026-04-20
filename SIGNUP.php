<?php
  session_start();
  include 'db.php';
  if($_SERVER["REQUEST_METHOD"]=="POST"){
    $fullname=$_POST['fullname'];
    $gender=$_POST['gender'];
    $username=$_POST['uname'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $profession=$_POST['profession'];
    $salary=$_POST['salary'];
    $budget=$_POST['budget'];
  }

  if(!empty($email) && !empty($password) && !is_numeric($email)){
    $query="INSERT INTO signup(fullname,gender,username,email,password,profession,salary,budget) VALUES ('$fullname','$gender','$username','$email','$password','$profession','$salary','$budget')";

    mysqli_query($conn,$query);
    
    echo "<script type='text/javascript'>alert('Registration Successful')</script>";
    
  }else{
    echo "<script type='text/javascript'>alert('Please provide appropriate and all values')</script>";
  }
  mysqli_close($conn);
?>


<!DOCTYPE html>
<html lang="en" >

<head>

  <meta charset="UTF-8">

  <link href="https://fonts.googleapis.com/css?family=Staatliches&display=swap" rel="stylesheet">
  <style media="screen">
body{
  margin:0;
  padding:0;
  font-family:sans-serif;
  background-image: url("https://img.freepik.com/free-photo/top-view-budget-planning-note-with-pens-gray-surface-job-copybook-school-student-business-work-college-money-budget_179666-19724.jpg?size=626&ext=jpg&ga=GA1.1.1199994501.1700936564&semt=ais");
  background-repeat: no-repeat;
  background-size: cover;
  min-height: 100vh;
}
.center,.content{
  position:absolute;
  top:50%;
  left:50%;
  transform:translate(-50%,-50%);
}

.content{
  opacity: 20;
  visibility:hidden;  

  width: 400px;
  height: auto;

  background: rgba(66, 65, 65, 0.66);
  padding: 30px 35px 40px;
  box-sizing: border-box;
  border-radius: 5px;
  box-shadow: -6px -6px 10px rgba(35, 30, 30, 0.8),
               6px 6px 10px rgba(0, 0, 0, 0.2);
}

#times{
  position:absolute;
  right:10px;
  top:20px;
  font-size:25px;
  background: rgba(41, 201, 158, 0.8);
  padding: 3px;
  padding-left: 11px;
  padding-right: 11px;
  border-radius: 50%;

  box-shadow: -4px -4px 7px #fffdfdb7,
              3px 3px 5px rgba(94, 104, 121, 0.24);
  cursor:pointer;
}


.content{
  opacity:1;
  visibility:visible;
}

.text{
  font-size: 30px;
  color: #ffffff;
  font-weight: 600;
  text-align: center;
  letter-spacing: 2px;
}
form{
    margin-top: 10px;
}

::placeholder{
    color: #272626;
    padding-left: 10px;
}


button{
  align-items: center;
  width: 100%;
}
button{
  
  margin-top: 10px;
  padding: 12px;
  background: #dde1e7;
  border: none;
  font-size: 17px;
  font-weight: 600;
  margin-bottom: 10px;
  box-shadow: -4px -4px 7px #656464b7,
                3px 3px 5px rgba(94, 104, 121, 0.388);
}
button:hover{
	box-shadow: inset -3px -3px 7px #ffffffb0, inset 3px 3px 5px rgba(94, 104, 121, 0.692);
}

label{
  color: white;
}

table{
  color: white;
}
th{
  height: 20px;
}

  </style>
</head>

<body>
    <div class="center">
    <div class="content">
      <div class="text">
        SIGN UP
      </div>

      <form method="POST">
        <table>
          <tr> <th>FULL NAME</th> <td><input type="text" id="fullname" name="fullname"> </td> </tr>
          <tr> <th colspan="2">GENDER</th>  </tr>
          <tr> <th><input type="radio" name="gender" id="male" value="male">Male</th>
            <th><input type="radio" name="gender" id="female" value="female">Female</th> </tr>
          <tr> <td>Username</td> <th><input type="text" placeholder="enter a username" id="username" name="uname"></th></tr>
          <tr> <td>Email ID</td> <th><input type="email" placeholder="Enter your mail ID" id="email" name="email"></th></tr>
          <tr> <td>Password</td> <th><input type="password" placeholder="Enter a Password" id="password" name="password"></th></tr>
          <tr> <td>Re-enter Password</td> <th><input type="password" placeholder="confirm your password" id="confirmpassword" name="confpass"></th></tr>
          <tr> <td>Profession</td> <th><input type="text" placeholder="Enter your profession" id="profession" name="profession"></th></tr>
          <tr> <td>Salary</td> <th><input type="number" placeholder="Enter your salary" id="salary" name="salary"></th></tr>
          <tr> <td>Budget</td> <th><input type="number" placeholder="Enter your budget" id="budget" name="budget"></th></tr>
          <tr> <th colspan="2"><button formaction="Dashboard.php" name="signup">Sign Up</button></th> <th></th></tr>
        </table>

      </form>
    </div>
  </div>
</div>
</body>
</html>
<!--<label for="name">Full Name</label>
<input type="text" placeholder="enter your full name" id="fullname" name="fullname">

<label for="username">Username</label>
<input type="text" placeholder="enter a username" id="username" name="uname">

<label for="email">Email</label>
<input type="email" placeholder="Enter your mail ID" id="email" name="email">

<label for="password">Password</label>
<input type="password" placeholder="Enter a Password" id="password" name="password">

<label for="confirm password">Re-enter your password</label>
<input type="password" placeholder="confirm your password" id="confirmpassword" name="confpass">

<label for="profession">Job profession</label>
<input type="text" placeholder="Enter your profession" id="profession" name="profession">

<label for="salary">Salary</label>
<input type="number" placeholder="Enter your salary" id="salary" name="salary">

<label for="Budget">Budget</label>
<input type="number" placeholder="Enter your budget" id="budget" name="budget">

<button formaction="ANIKITA_PROJECT.html" name="signup">Sign Up</button>-->