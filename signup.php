<?php
if (isset($_POST["submit"])) {
    include_once 'DBConnect.php';
    
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);
    $organization=$_POST['organization'];
    $department=$_POST['department'];
    $mobileno=$_POST['mobileno'];
    $designation=$_POST['designation'];
    $bloodgroup=$_POST['bloodgroup'];
    $eduqualification=$_POST['eduqualification'];
    $subject=$_POST['subject'];
    $sapid=$_POST['sapid'];
    $database = new dbConnect();
    
    $db = $database->openConnection();
    $sql1 = "select * from registered_user where email='$email'";
    
    $user = $db->query($sql1);
    $result = $user->fetchAll();
   //$_SESSION['emailname'] = $result[0]['email'];

    
    if (empty($result)) {
        $sql = "insert into registered_user (name,email,password,Organization,Department,Mobileno,Designation,Bloodgroup,Eduqualification,Subject,Sapid) values('$name','$email','$password','$organization','$department','$mobileno','$designation','$bloodgroup','$eduqualification','$subject','$sapid')";
        
        $db->exec($sql);
        
        $database->closeConnection();

       $response = array(
            "type" => "success",
            "message" => "Congratulation! You have registered successfully.<br/><a href='login.php'>Click here for login </a>."
        );
    } else {
        $response = array(
            "type" => "error",
            "message" => "Email already Registered."
        );
    }
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="description" content="" />
    <meta name="author" content="" />
<meta http-equiv="X-UA-Compatible" content="IE=11" >
    <title>Applicant sign up</title>
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
    <link href="assets/css/style.css" rel="stylesheet" />
</head>
<body>
    <?php include('includes/header.php');?>
    <div class="content-wrapper">
        <div class="container">
            <div class="row">
                
                <div class="col-md-12">
                    <h5 class="page-head-line">Participant Registration Form</h5>

                </div>

            </div>
             <span style="color:red;" ><?php echo htmlentities($_SESSION['errmsg']); ?><?php echo htmlentities($_SESSION['errmsg']="");?></span>




<link rel="stylesheet" type="text/css" href="styles.css">
<script>
    function signupvalidation(){
        var name = document.getElementById('name').value;
        var email = document.getElementById('email').value;
        var password = document.getElementById('password').value;
        var confirm_pasword = document.getElementById('confirm_pasword').value;
        var emailRegex = /^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?(?:\.[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?)*$/;
        
        var valid=true;

        if(name == ""){
            valid = false;
            document.getElementById('name_error').innerHTML = "required.";
        }

        if(email == ""){
            valid = false;
            document.getElementById('email_error').innerHTML = "required.";
        } else {
            if(!emailRegex.test(email)){
                valid = false;
                document.getElementById('email_error').innerHTML = "invalid.";
            }
        }

        if(password == "" ){
            valid = false;
            document.getElementById('password_error').innerHTML = "required.";
        }
        if(confirm_pasword == "" ){
            valid = false;
            document.getElementById('confirm_password_error').innerHTML = "required.";
        }

        if(password != confirm_pasword){
            valid = false;
            document.getElementById('confirm_password_error').innerHTML = "Both passwords must be same.";
        }

        return valid;
    }
    </script>
</head>
<body>
    <div class="demo-content">
        <?php
        if (! empty($response)) {
            ?>
        <div id="response" class="<?php echo $response["type"]; ?>"><?php echo $response["message"]; ?></div>
        <?php
        }
        ?>
        <form action="" method="POST"
            onsubmit="return signupvalidation()">
<div class="row">
                <label>Name (Format: Md. Razaul Karim)</label><span id="name_error"></span>
                <div>
                    <input type="text" class="form-control" name="name"
                        id="name" placeholder="Enter your name" required="required">

                </div>
            </div>

<div class="row">
                <label>Email Address</label><span id="email_error"></span>
                <div>
                    <input type="text" name="email" id="email"
                        class="form-control"
                        placeholder="Enter your Email Address" required="required">

                </div>
            </div>

 <div class="row">
                <label>Organization</label><span id="name_error"></span>
                <div>
                    <input type="text" class="form-control" name="organization"
                        id="organization" placeholder="Enter your organization name" value="Bangladesh Bank"required="required">

                </div>
            </div>


<div class="row">
                <label>Department (Full Department Name. Example: Bangladesh Bank Training Academy)</label><span id="name_error"></span>
                <div>
                    <input type="text" class="form-control" name="department"
                        id="department" placeholder="Enter your department name" required="required">

                </div>
            </div>

<div class="row">
                <label>Mobile No</label><span id="name_error"></span>
                <div>
                    <input type="text" class="form-control" name="mobileno"
                        id="mobileno" placeholder="Enter your mobile no" required="required">

                </div>
            </div>

<div class="row">
                <label>Designation (Format: Joint Director)</label><span id="name_error"></span>
                <div>
                    <input type="text" class="form-control" name="designation"
                        id="designation" placeholder="Enter your designation" required="required">

                </div>
            </div>

<div class="row">
                <label>Select Blood Group</label><span id="name_error"></span>
               
                    <select id="bloodgroup" name="bloodgroup" >
    <option value="A+">A+</option>
      <option value="O+">O+</option>
      <option value="B+">B+</option>
      <option value="AB+">AB+</option>
       <option value="A-">A-</option>
       <option value="O-">O-</option>
       <option value="B-">B-</option>
       <option value="AB-">AB-</option>
      </select>
               
            </div>



<div class="row">
                <label>Highest Educational Qualification (Format:MBA). Do not use any ,/:/'/"/./-/()</label><span id="name_error"></span>
                <div>
                    <input type="text" class="form-control" name="eduqualification"
                        id="eduqualification" placeholder="Enter your Highest qualification" required="required">

                </div>
            </div>
    <div class="row">
                <label>Subject (Subject of Highest Educational Qualification). Do not use any ,/:/'/"/./-/()</label><span id="name_error"></span>
                <div>
                    <input type="text" class="form-control" name="subject"
                        id="subject" placeholder="Suject of Highest qualification" required="required">

                </div>
            </div>
<div class="row">
                <label>SAP ID (For the Participant of BB)</label><span id="name_error"></span>
                <div>
                    <input type="text" class="form-control" name="sapid"
                        id="sapid" placeholder="SAP ID (For the Participant of BB)">

                </div>
            </div>

<div class="row">
                <label>Password</label><span id="password_error"></span>
                <div>
                    <input type="Password" name="password" id="password"
                        class="form-control"
                        placeholder="Enter your password">

                </div>
            </div>

<div class="row">
                <label>Confirm Password</label><span
                    id="confirm_password_error"></span>
                <div>
                    <input type="password" name="confirm_pasword"
                        id="confirm_pasword" class="form-control"
                        placeholder="Re-enter your password">

                </div>
            </div>


<div class="row">
                <div align="center">
                    <button type="submit" name="submit"
                        class="btn signup">Submit for Registration</button>
                </div>
            </div>

            <div class="row">
                <div>
                    <a href="login.php"><button type="button" name="submit"
                        class="btn login">Login</button></a>
                </div>
            </div>
    
    </div>



    </form>
    </div>
        <!-- CONTENT-WRAPPER SECTION END-->
    <?php include('includes/footer.php');?>
    <!-- FOOTER SECTION END-->
    <!-- JAVASCRIPT AT THE BOTTOM TO REDUCE THE LOADING TIME  -->
    <!-- CORE JQUERY SCRIPTS -->
    <script src="assets/js/jquery-1.11.1.js"></script>
    <!-- BOOTSTRAP SCRIPTS  -->
    <script src="assets/js/bootstrap.js"></script>
</body>
</html>