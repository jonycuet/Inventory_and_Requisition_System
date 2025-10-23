<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{
if(isset($_POST['update']))
{


$did=intval($_GET['deptid']);    
$product_name=$_POST['product_name'];
$product_incoming_date=$_POST['product_incoming_date'];
$product_incoming_quantity=$_POST['product_incoming_quantity'];   
$description=$_POST['description']; 
$sql="update newproduct set product_name=:product_name,product_incoming_date=:product_incoming_date,product_incoming_quantity=:product_incoming_quantity,description=:description where id=:did";
$query = $dbh->prepare($sql);
$query->bindParam(':product_name',$product_name,PDO::PARAM_STR);
$query->bindParam(':product_incoming_date',$product_incoming_date,PDO::PARAM_STR);
$query->bindParam(':product_incoming_quantity',$product_incoming_quantity,PDO::PARAM_STR);
$query->bindParam(':description',$description,PDO::PARAM_STR);
$query->bindParam(':did',$did,PDO::PARAM_STR);
$query->execute();
$msg="Product updated Successfully";
}

    ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        
        <!-- Title -->
        <title>Admin | Update Product Entry</title>
        
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no"/>
        <meta charset="UTF-8">
        <meta name="description" content="Responsive Admin Dashboard Template" />
        <meta name="keywords" content="admin,dashboard" />
        <meta name="author" content="Steelcoders" />
        
        <!-- Styles -->
        <link type="text/css" rel="stylesheet" href="../assets/plugins/materialize/css/materialize.min.css"/>
        <link href="http://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
        <link href="../assets/plugins/material-preloader/css/materialPreloader.min.css" rel="stylesheet"> 
        <link href="../assets/css/alpha.min.css" rel="stylesheet" type="text/css"/>
        <link href="../assets/css/custom.css" rel="stylesheet" type="text/css"/>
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
                        <div class="page-title">Update Product Entry</div>
                    </div>
                    <div class="col s12 m12 l6">
                        <div class="card">
                            <div class="card-content">
                              
                                <div class="row">
                                    <form class="col s12" name="chngpwd" method="post">
                                          <?php if($error){?><div class="errorWrap"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                else if($msg){?><div class="succWrap"><strong>SUCCESS</strong> : <?php echo htmlentities($msg); ?> </div><?php }?>
<?php 

$did=intval($_GET['deptid']);
$sql1 = "SELECT * from newproduct WHERE id=:did";
$query = $dbh -> prepare($sql1);
$query->bindParam(':did',$did,PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{               ?>  


<div class="input-field col m6 s12">
<label for="birthdate">Date</label>
<input id="product_incoming_date" name="product_incoming_date" type="date" class="datepicker" autocomplete="off" value="<?php echo htmlentities($result->product_incoming_date);?>" >
</div>



<div class="input-field col m6 s12">
<select  name="product_name" autocomplete="off">
<option value="">Select Product</option>
<?php $sql2 = "SELECT product_name from  tbldepartments";
$query1 = $dbh -> prepare($sql2);
$query1->execute();
$results2=$query1->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query1->rowCount() > 0)
{
foreach($results2 as $result2)
{   ?>                                            
<option value="<?php echo htmlentities($result2->product_name);?>"><?php echo htmlentities($result2->product_name);?></option>
<?php }} ?>
</select>
</div>




                                        <div class="row">
                                            <div class="input-field col s12">
<input id="product_incoming_quantity" type="text"  class="validate" autocomplete="off" name="product_incoming_quantity" value="<?php echo htmlentities($result->product_incoming_quantity);?>"  required>
                                                <label for="product_incoming_quantity">Quantity</label>
                                            </div>


 <div class="input-field col s12">
<textarea id="description" name="description" class="materialize-textarea" name="description" length="500"><?php echo htmlentities($result->description);?></textarea>
                                                <label for="description">Description</label>
                                            </div>





<?php }} ?>


<div class="input-field col s12">
<button type="submit" name="update" class="waves-effect waves-light btn indigo m-b-xs">UPDATE</button>

</div>




                                        </div>
                                       
                                    </form>
                                </div>
                            </div>
                        </div>
                     
             
                   
                    </div>
                
                </div>
            </main>

        </div>
        <div class="left-sidebar-hover"></div>
        
        <!-- Javascripts -->
        <script src="../assets/plugins/jquery/jquery-2.2.0.min.js"></script>
        <script src="../assets/plugins/materialize/js/materialize.min.js"></script>
        <script src="../assets/plugins/material-preloader/js/materialPreloader.min.js"></script>
        <script src="../assets/plugins/jquery-blockui/jquery.blockui.js"></script>
        <script src="../assets/js/alpha.min.js"></script>
        <script src="../assets/js/pages/form_elements.js"></script>
        
    </body>
</html>
<?php } ?> 