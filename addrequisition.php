<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['emplogin'])==0)
    {   
header('location:index.php');
}
else{
if(isset($_POST['apply']))
{
//$Sapid=$_SESSION['eid'];
    $product=$_POST['product'];
       $qty=$_POST['qty'];   
    $purposes=$_POST['purposes'];  
    //$PostingDate=$_POST['PostingDate']; 
    $IsRead=0;
        $requisition_by=$_POST['requisition_by']; 
       $requisitiondesig=$_POST['requisitiondesig']; 
        $requisitionsapid=$_POST['requisitionsapid']; 
        
 //$leavetype=$_POST['leavetype'];
//$fromdate=$_POST['fromdate'];  
//$todate=$_POST['todate'];


$sql1 = "SELECT * from tbldepartments where product_name='$product'";
$query1 = $dbh -> prepare($sql1);
$query1->execute();
$results1=$query1->fetchAll(PDO::FETCH_OBJ);



$cnt1=1;
if($query1->rowCount() > 0)
{
foreach($results1 as $result1)
{               
              
              if($result1->balance>=$qty){

                                         



//$description=$_POST['description'];  
//$status=0;
//$isread=0;
//if($fromdate > $todate){
                //$error=" ToDate should be greater than FromDate ";
           //}
$sql="INSERT INTO inventory_admin(product,qty,purposes,IsRead,requisition_by,requisitiondesig,requisitionsapid) VALUES(:product,:qty,:purposes,:IsRead,:requisition_by,:requisitiondesig,:requisitionsapid)";
$query = $dbh->prepare($sql);
$query->bindParam(':product',$product,PDO::PARAM_STR);
$query->bindParam(':qty',$qty,PDO::PARAM_STR);
$query->bindParam(':purposes',$purposes,PDO::PARAM_STR);
//$query->bindParam(':PostingDate',$PostingDate,PDO::PARAM_STR);
$query->bindParam(':IsRead',$IsRead,PDO::PARAM_STR);
$query->bindParam(':requisition_by',$requisition_by,PDO::PARAM_STR);
$query->bindParam(':requisitiondesig',$requisitiondesig,PDO::PARAM_STR);
$query->bindParam(':requisitionsapid',$requisitionsapid,PDO::PARAM_STR);

$query->execute();
$lastInsertId = $dbh->lastInsertId();
if($lastInsertId)
{
$msg="Thank You for Requisition";
}
else 
{
$error="Something went wrong. Please try again";
}
}
else{
    $error="Your desired quantity is greater than Stock's Balance.The Stock's Balance of ".$result1->product_name. " is : ".$result1->balance;
}
$cnt1++;} }
}

    ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        
        <!-- Title -->
        <title>Employee | Requisition</title>
        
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
                        <div class="page-title"><h4>Requisition</h4></div>
                    </div>
                    <div class="col s12 m12 l8">
                        <div class="card">
                            <div class="card-content">
                                <form id="example-form" method="post" name="addemp">
                                    <div>
                                       
                                        <section>
                                            <div class="wizard-content">
                                                <div class="row">
                                                    <div class="col m12">
                                                        <div class="row">
     <?php if($error){?><div class="errorWrap"><strong>ERROR </strong>:<?php echo htmlentities($error); ?> </div><?php } 
                else if($msg){?><div class="succWrap"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>



<?php
$eid=$_SESSION['eid'];
$sql = "SELECT name,Sapid,Designation from faculty where Sapid=:eid";
$query = $dbh -> prepare($sql);
$query->bindParam(':eid',$eid,PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{               ?>
                               
                       
<div class="input-field col m6 s12">
<input id="requisition_by" name="requisition_by" value="<?php echo htmlentities($result->name);?>" type="text" autocomplete="off" readonly>
</div>

<div class="input-field col m6 s12">
<input id="requisitiondesig" name="requisitiondesig" value="<?php echo htmlentities($result->Designation);?>" type="text" autocomplete="off" readonly>
</div>

<div class="input-field col m6 s12"> 
<input id="requisitionsapid" name="requisitionsapid" value="<?php echo htmlentities($result->Sapid);?>" type="text" autocomplete="off" readonly>
</div>

<?php }} ?>  


 <div class="input-field col m6 s12">
<select  name="product" autocomplete="off">
<option value="">Select Product</option>
<?php $sql = "SELECT product_name from  tbldepartments";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{   ?>                                            
<option value="<?php echo htmlentities($result->product_name);?>"><?php echo htmlentities($result->product_name);?></option>
<?php }} ?>
</select>
</div>


<div class="input-field col m6 s12">
<label for="qty">Quantity</label>
<input id="qty" name="qty" type="text" autocomplete="off" required>
</div>



<div class="input-field col m6 s12">
<label for="purposes">Purposes</label>
<input id="purposes" name="purposes" type="text" autocomplete="off" required>
</div>







  
      <button type="submit" name="apply" id="apply" class="waves-effect waves-light btn indigo m-b-xs">Apply</button>     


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
          <script src="assets/js/pages/form-input-mask.js"></script>
                <script src="assets/plugins/jquery-inputmask/jquery.inputmask.bundle.js"></script>
    </body>
</html>
<?php } ?> 