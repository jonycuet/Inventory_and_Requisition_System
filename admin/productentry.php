<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{
if(isset($_POST['add']))
{


   
//$category=$_POST['category']; 
$product_name=$_POST['product_name'];
//$deptshortname=$_POST['departmentshortname'];
$product_incoming_date=$_POST['product_incoming_date'];   
$product_incoming_quantity=$_POST['product_incoming_quantity']; 
$description=$_POST['description'];




 $sql = "SELECT balance from tbldepartments where product_name='$product_name'";
$query = $dbh->prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$balance=0;
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{              
                                   
$balance=$result->balance;                         
$cnt++;
} 
}



 //$sql3=mysqli_query($dbh,"SELECT balance from tbldepartments where product_name='$product_name'");

//$row1=mysqli_fetch_array($sql3);

//$balance=$row1['balance'];
                                             



 //$sql3 = "SELECT balance from  tbldepartments where product_name=$product_name";
//$query3 = $dbh -> prepare($sql3);
//$query3->execute();
//$results3=$query3->fetchAll(PDO::FETCH_OBJ);
//$cnt=1;
//if($query3->rowCount() > 0)
//{
//foreach($results3 as $result3)
//{   
                                          
//$balance=$result3->balance;
 //}
//} 

$balance=$balance+$product_incoming_quantity;

$sql="INSERT INTO newproduct(product_name,product_incoming_date,product_incoming_quantity,description,product_balance) VALUES(:product_name,:product_incoming_date,:product_incoming_quantity,:description,:product_balance)";



$query = $dbh->prepare($sql);
$query->bindParam(':product_name',$product_name,PDO::PARAM_STR);
$query->bindParam(':product_incoming_date',$product_incoming_date,PDO::PARAM_STR);
$query->bindParam(':product_incoming_quantity',$product_incoming_quantity,PDO::PARAM_STR);
$query->bindParam(':description',$description,PDO::PARAM_STR);
$query->bindParam(':product_balance',$balance,PDO::PARAM_STR);
$query->execute();
$lastInsertId = $dbh->lastInsertId();

//if($lastInsertId)
//{
//$msg="Product Entry Successfully";
//}
//else 
//{
//$error="Something went wrong. Please try again";
//}

 
$sql="update tbldepartments set balance=:balance where product_name='$product_name'";
$query = $dbh->prepare($sql);
$query->bindParam(':balance',$balance,PDO::PARAM_STR);

$query->execute();
$msg="Product updated Successfully";

//$sql4=mysqli_query($dbh,"update tbldepartments set balance=:balance where product_name=$product_name");

//$msg="Product updated Successfully";


}

    ?>

<!DOCTYPE html>
<html lang="en">
    <head>
        
        <!-- Title -->
        <title>Admin | New Stock Entry</title>
        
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
                        <div class="page-title">New Stock Entry</div>
                    </div>
                    <div class="col s12 m12 l12">
                        <div class="card">
                            <div class="card-content">
                                <form id="example-form" method="post" name="addemp">
                                    <div>
                                        <h3>New Stock Entry</h3>
                                        <section>
                                            <div class="wizard-content">
                                                <div class="row">
                                                    <div class="col m6">
                                                        <div class="row">
     <?php if($error){?><div class="errorWrap"><strong>ERROR</strong>:<?php echo htmlentities($error); ?> </div><?php } 
                else if($msg){?><div class="succWrap"><strong>SUCCESS</strong>:<?php echo htmlentities($msg); ?> </div><?php }?>



<div class="input-field col m6 s12">
<label for="birthdate">Date</label>
<input id="birthdate" name="product_incoming_date" type="date" class="datepicker" autocomplete="off" >
</div>

                                                    

<div class="input-field col m6 s12">
<select  name="product_name" autocomplete="off">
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
<label for="product_incoming_quantity">Quantity</label>
<input id="product_incoming_quantity" name="product_incoming_quantity" type="text" autocomplete="off" required>
</div>

   <div class="input-field col m6 s12">
<textarea id="textarea1" name="description" class="materialize-textarea" length="500"></textarea>
                                                <label for="deptshortname">Description(if any)</label>
                                            </div>
   


                                                        
<div class="input-field col s12">
<button type="submit" name="add" onclick="return valid();" id="add" class="waves-effect waves-light btn indigo m-b-xs">ADD</button>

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
        <script src="../assets/plugins/jquery/jquery-2.2.0.min.js"></script>
        <script src="../assets/plugins/materialize/js/materialize.min.js"></script>
        <script src="../assets/plugins/material-preloader/js/materialPreloader.min.js"></script>
        <script src="../assets/plugins/jquery-blockui/jquery.blockui.js"></script>
        <script src="../assets/js/alpha.min.js"></script>
        <script src="../assets/js/pages/form_elements.js"></script>
        
    </body>
</html>
<?php } ?> 