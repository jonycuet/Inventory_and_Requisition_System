<?php
session_start();
$con=mysqli_connect("localhost","bbta","Abc@1234","onlinecourse");
if(strlen($_SESSION['login'])==0)
    {   
header('location:index.php');
}
else{
$id=intval($_GET['id']);
date_default_timezone_set('Asia/Dhaka');// change according timezone
$currentTime = date( 'd-m-Y h:i:s A', time () );
if(isset($_POST['submit']))
{
$email=$_POST['email'];
$participantname=$_POST['participantname'];
$participantdesig=$_POST['participantdesig'];
$participantsapid=$_POST['participantsapid'];
$participantdept=$_POST['participantdept'];
$participantorg=$_POST['participantorg'];
$participantsubject=$_POST['participantsubject'];
//$participantphoto=$_POST['participantphoto'];
//$participantphoto=$_FILES["photo"]["name"];
$deptorder=$_FILES["dept_order"]["name"];
 $monthlycourseid=$_POST['Monthlycourseid'];
$courseid=$_POST['courseid'];
$coursename=$_POST['coursename'];

move_uploaded_file($_FILES["dept_order"]["tmp_name"],"admin/departmentalorder/".$_FILES["dept_order"]["name"]);

 $ret=mysqli_query($con,"insert into courseenroll(Email,ParticipantName,Designation,ParticipantSapID,ParticipantDept,ParticipantOrg,ParticipantSubject,Dept_order,MonthlyCourseID,CourseID,CourseName) values ('$email','$participantname','$participantdesig','$participantsapid','$participantdept','$participantorg','$participantsubject','$deptorder','$monthlycourseid','$courseid','$coursename')");




if($ret)
{
$_SESSION['msg']="Course Enrollment Successfully !!";
}
else
{
  $_SESSION['msg']="Error : Course not enrolled";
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
    <title>Participant | Course Enrollment</title>
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
    <link href="assets/css/style.css" rel="stylesheet" />
</head>

<body>
<?php include('includes/header.php');?>
    <!-- LOGO HEADER END-->
<?php if($_SESSION['login']!="")
{
 include('includes/menubar.php');
}
 ?>
    <!-- MENU SECTION END-->
    <div class="content-wrapper">
        <div class="container">
              <div class="row">
                    <div class="col-md-12">
                        <h1 class="page-head-line">Course Enrollment  </h1>
                    </div>
                </div>
                <div class="row" >
                  <div class="col-md-3"></div>
                    <div class="col-md-6">
                        <div class="panel panel-default">
                        
<font color="green" align="center"><?php echo htmlentities($_SESSION['msg']);?><?php echo htmlentities($_SESSION['msg']="");?></font>

<?php $sql=mysqli_query($con,"select * from registered_user where email='".$_SESSION['login']."'");
$cnt=1;

while($row=mysqli_fetch_array($sql))
{ ?>


                        <div class="panel-body">
                       <form name="dept" method="post" enctype="multipart/form-data">

                        <div class="form-group">
    <label for="email">Participant's Email  </label>
    <input type="text" class="form-control" id="email" name="email" value="<?php echo htmlentities($row['email']);?>" readonly />
  </div>
  

   <div class="form-group">
    <label for="participantname">Participant's Name  </label>
    <input type="text" class="form-control" id="participantname" name="participantname" value="<?php echo htmlentities($row['name']);?>" readonly />
  </div>


<div class="form-group">
    <label for="participantdesig">Participant's Designation  </label>
    <input type="text" class="form-control" id="participantdesig" name="participantdesig" value="<?php echo htmlentities($row['Designation']);?>" readonly />
  </div>


<div class="form-group">
    <label for="participantsapid">Participant's Sap ID (For BB Only)  </label>
    <input type="text" class="form-control" id="participantsapid" name="participantsapid" value="<?php echo htmlentities($row['Sapid']);?>" readonly />
  </div>


<div class="form-group">
    <label for="participantdept">Participant's Department  </label>
    <input type="text" class="form-control" id="participantdept" name="participantdept" value="<?php echo htmlentities($row['Department']);?>"  />
  </div>


<div class="form-group">
    <label for="participantorg">Participant's Organization  </label>
    <input type="text" class="form-control" id="participantorg" name="participantorg" value="<?php echo htmlentities($row['Organization']);?>"  />
  </div>


<div class="form-group">
    <label for="participantsubject">Participant's Subject  </label>
    <input type="text" class="form-control" id="participantsubject" name="participantsubject" value="<?php echo htmlentities($row['Subject']);?>"  />
  </div>

<!--  photo here     -->
<div class="form-group">
    <label for="photo">(Optional)Participant's Photo(If You want to Upload/update photo, Please update from My profile menu. But it is optional) </label>
   <?php if($row['Photo']==""){ ?>
   <img src="studentphoto/noimage.png" width="100" height="100"><?php } else {?>
   <img src="studentphoto/<?php echo htmlentities($row['Photo']);?>" width="200" height="200">
   <?php } ?>
  </div>
 <?php } ?>



<div class="form-group">
    <label for="deptorder">(Optional)Upload Departmental noting (pdf only). It is optional </label>
    
    <input type="file" class="form-control" id="dept_order" name="dept_order"  value="<?php echo htmlentities($row['Dept_order']);?>" />
  </div>

<?php

$sql=mysqli_query($con,"select * from monthly_course_offer where id='$id'");
$cnt=1;
while($row=mysqli_fetch_array($sql))
{
?>



   <div class="form-group">
    <label for="coursecode">Course ID </label>
    <input type="text" class="form-control" id="courseid" name="courseid" placeholder="Course ID" value="<?php echo htmlentities($row['courseCode']);?>" readonly />
  </div>


<div class="form-group">
    <label for="seatlimit">Monthly Course ID</label>
    <input type="text" class="form-control" id="Monthlycourseid" name="Monthlycourseid" placeholder="Monthly Course ID" value="<?php echo htmlentities($row['MonthlyCourseID']);?>" readonly />
  </div>  

 <div class="form-group">
    <label for="coursename">Course Name  </label>
    <input type="text" class="form-control" id="coursename" name="coursename" placeholder="Course Name" value="<?php echo htmlentities($row['courseName']);?>" readonly />
  </div>

<?php } ?>
<div class="panel-heading">
                           <B>If all information is ok, Please click Enroll Button</B>
                        </div>
 <button type="submit" name="submit" class="btn btn-default"><i class=" fa fa-refresh "></i> Enroll</button>
</form>
                            </div>
                            </div>
                    </div>
                  
                </div>
                
            </div>





        </div>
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
<?php } ?>
