<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['emplogin'])==0)
    {   
header('location:index.php');
}
else{
$eid=$_SESSION['emplogin'];
if(isset($_POST['update']))
{

$name=$_POST['name'];

$Sapid=$_POST['Sapid']; 
$Designation=$_POST['Designation']; 
$Department=$_POST['Department']; 
$Mobileno=$_POST['Mobileno']; 
$Eduqualification=$_POST['Eduqualification']; 
$Subject=$_POST['Subject']; 
$area_of_interest=$_POST['area_of_interest']; 
$sql="update faculty set name=:name,Sapid=:Sapid,Designation=:Designation,Department=:Department,Mobileno=:Mobileno,Eduqualification=:Eduqualification,Subject=:Subject,area_of_interest=:area_of_interest where email=:eid";
$query = $dbh->prepare($sql);
$query->bindParam(':name',$name,PDO::PARAM_STR);
$query->bindParam(':Sapid',$Sapid,PDO::PARAM_STR);
$query->bindParam(':Designation',$Designation,PDO::PARAM_STR);
$query->bindParam(':Department',$Department,PDO::PARAM_STR);
$query->bindParam(':Mobileno',$Mobileno,PDO::PARAM_STR);
$query->bindParam(':Eduqualification',$Eduqualification,PDO::PARAM_STR);
$query->bindParam(':Subject',$Subject,PDO::PARAM_STR);
$query->bindParam(':area_of_interest',$area_of_interest,PDO::PARAM_STR);
$query->bindParam(':eid',$eid,PDO::PARAM_STR);
$query->execute();
$msg="Employee record updated Successfully";
}

    ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        
        <!-- Title -->
        <title>Admin | Update Employee</title>
        
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no"/>
        <meta charset="UTF-8">
        <meta name="description" content="Responsive Admin Dashboard Template" />
        <meta name="keywords" content="admin,dashboard" />
        <meta name="author" content="Steelcoders" />
        
        <!-- Styles -->
        <link type="text/css" rel="stylesheet" href="assets/plugins/materialize/css/materialize.min.css"/>
        <link href="http://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
        <link href="assets/plugins/material-preloader/css/materialPreloader.min.css" rel="stylesheet"> 
        <link href="assets/css/alpha.min.css" rel="stylesheet" type="text/css"/>
        <link href="assets/css/custom.css" rel="stylesheet" type="text/css"/>
  <style>
        .errorWrap {
    padding: 10px;
    margin: 0 0 20px 0;
    background: #fff;
    border-left: 4px solid #dd3d36;
    -webkit-box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
    box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
}
.succWrap{
    padding: 10px;
    margin: 0 0 20px 0;
    background: #fff;
    border-left: 4px solid #5cb85c;
    -webkit-box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
    box-shadow: 0 1px 1px 0 rgba(0,0,0,.1);
}
        </style>





    </head>
    <body>
  <?php include('includes/header.php');?>
            
       <?php include('includes/sidebar.php');?>
   <main class="mn-inner">
                <div class="row">
                    <div class="col s12">
                        <div class="page-title">Update employee info</div>
                    </div>
                    <div class="col s12 m12 l12">
                        <div class="card">
                            <div class="card-content">
                                <form id="example-form" method="post" name="updatemp">
                                    <div>
                                       
                                           <?php if($error){?><div class="errorWrap"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                else if($msg){?><div class="succWrap"><strong>SUCCESS</strong> : <?php echo htmlentities($msg); ?> </div><?php }?>
                                        <section>
                                            <div class="wizard-content">
                                                <div class="row">
                                                    <div class="col m6">
                                                        <div class="row">
<?php 
$eid=$_SESSION['emplogin'];
$sql = "SELECT * from  faculty where email=:eid";
$query = $dbh -> prepare($sql);
$query -> bindParam(':eid',$eid, PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{               ?> 
 <div class="input-field col  s12">
<label for="empcode">Sap id</label>
<input  name="Sapid" id="empcode" value="<?php echo htmlentities($result->Sapid);?>" type="text" autocomplete="off" readonly required>
<span id="empid-availability" style="font-size:12px;"></span> 
</div>


<div class="input-field col m6 s12">
<label for="firstName">Name</label>
<input id="firstName" name="name" value="<?php echo htmlentities($result->name);?>"  type="text" required>
</div>


<div class="input-field col s12">
<label for="email">Designation</label>
<input  name="Designation" type="email" id="email" value="<?php echo htmlentities($result->Designation);?>" readonly autocomplete="off" required>
<span id="emailid-availability" style="font-size:12px;"></span> 
</div>

<div class="input-field col s12">
<label for="phone">Department</label>
<input id="phone" name="Department" type="tel" value="<?php echo htmlentities($result->Department);?>" maxlength="10" autocomplete="off" required>
 </div>


                                                    


<div class="input-field col m6 s12">
<label for="address">Mobileno</label>
<input id="address" name="Mobileno" type="text"  value="<?php echo htmlentities($result->Mobileno);?>" autocomplete="off" required>
</div>

<div class="input-field col m6 s12">
<label for="city">Educational qualification</label>
<input id="city" name="Eduqualification" type="text"  value="<?php echo htmlentities($result->Eduqualification);?>" autocomplete="off" required>
 </div>
   
<div class="input-field col m6 s12">
<label for="country">Subject</label>
<input id="country" name="Subject" type="text"  value="<?php echo htmlentities($result->Subject);?>" autocomplete="off" required>
</div>

      <div class="input-field col m6 s12">
<label for="country">area of interest</label>
<input id="country" name="area_of_interest" type="text"  value="<?php echo htmlentities($result->area_of_interest);?>" autocomplete="off" required>
</div>                                                      

<?php }}?>
                                                        
<div class="input-field col s12">
<button type="submit" name="update"  id="update" class="waves-effect waves-light btn indigo m-b-xs">UPDATE</button>

</div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </section>
                                     
                                    
                                        </section>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
        <div class="left-sidebar-hover"></div>
        
        <!-- Javascripts -->
        <script src="assets/plugins/jquery/jquery-2.2.0.min.js"></script>
        <script src="assets/plugins/materialize/js/materialize.min.js"></script>
        <script src="assets/plugins/material-preloader/js/materialPreloader.min.js"></script>
        <script src="assets/plugins/jquery-blockui/jquery.blockui.js"></script>
        <script src="assets/js/alpha.min.js"></script>
        <script src="assets/js/pages/form_elements.js"></script>
        
    </body>
</html>
<?php } ?> 