<?php
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['alogin'])==0)
    {   
header('location:index.php');
}
else{

// code for update the read notification status
$isread=1;
$did=intval($_GET['leaveid']);  
date_default_timezone_set('Asia/Dhaka');
$admremarkdate=date('Y-m-d G:i:s ', strtotime("now"));
$sql="update inventory_admin set IsRead=:isread where id=:did";
$query = $dbh->prepare($sql);
$query->bindParam(':isread',$isread,PDO::PARAM_STR);
$query->bindParam(':did',$did,PDO::PARAM_STR);
$query->execute();

// code for action taken on leave
if(isset($_POST['update']))
{ 
$did=intval($_GET['leaveid']);
$description=$_POST['description'];
$status=$_POST['status'];   



$sql = "SELECT product,requisition_by,requisitiondesig,requisitionsapid,qty,PostingDate from inventory_admin where id='$did'";
$query = $dbh->prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$product=0;
$requisition_by=0;
$requisitiondesig=0;
$requisitionsapid= 0; 
$PostingDate=0;  
$qty=0; 
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{              
                                   
$product=$result->product;    
$requisition_by=$result->requisition_by;
$requisitiondesig=$result->requisitiondesig;
$requisitionsapid=$result->requisitionsapid; 
$PostingDate=$result->PostingDate; 
  $qty= $result->qty;              
$cnt++;
} 
}




if ($status==1)
{

$sql = "SELECT balance from tbldepartments where product_name='$product'";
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
}// end of if($query5->rowCount() > 0)



$balance=$balance+$qty;

//$sql="update newproduct set requisition_by=:requisition_by,requisitiondesig=:requisitiondesig,requisitionsapid=:requisitionsapid,requisitiondate=:requisitiondate,product_balance=:product_balance where product_name='$product'";
$sql="INSERT INTO newproduct(product_name,requisition_by,requisitiondesig,requisitionsapid,product_balance,product_incoming_quantity,product_incoming_date,requisitiondate) VALUES (:product_name,:requisition_by,:requisitiondesig,:requisitionsapid,:product_balance,:product_incoming_quantity,:product_incoming_date,:requisitiondate)";

$query = $dbh->prepare($sql);
$query->bindParam(':product_name',$product,PDO::PARAM_STR);

$query->bindParam(':requisition_by',$requisition_by,PDO::PARAM_STR);
$query->bindParam(':requisitiondesig',$requisitiondesig,PDO::PARAM_STR);
$query->bindParam(':requisitionsapid',$requisitionsapid,PDO::PARAM_STR);

$query->bindParam(':product_balance',$balance,PDO::PARAM_STR);
$query->bindParam(':product_incoming_quantity',$qty,PDO::PARAM_STR);
$query->bindParam(':product_incoming_date',$admremarkdate,PDO::PARAM_STR);
$query->bindParam(':requisitiondate',$PostingDate,PDO::PARAM_STR);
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

 
$sql="update tbldepartments set balance=:balance where product_name='$product'";
$query = $dbh->prepare($sql);
$query->bindParam(':balance',$balance,PDO::PARAM_STR);

$query->execute();




}// end of if ($status==1)




date_default_timezone_set('Asia/Dhaka');
$admremarkdate=date('Y-m-d G:i:s ', strtotime("now"));
$sql="update inventory_admin set AdminRemark=:description,status=:status,AdminRemarkDate=:admremarkdate where id=:did";
$query = $dbh->prepare($sql);
$query->bindParam(':description',$description,PDO::PARAM_STR);
$query->bindParam(':status',$status,PDO::PARAM_STR);
$query->bindParam(':admremarkdate',$admremarkdate,PDO::PARAM_STR);
$query->bindParam(':did',$did,PDO::PARAM_STR);
$query->execute();
$msg="Return updated Successfully";
}



 ?>
<!DOCTYPE html>
<html lang="en">
    <head>
        
        <!-- Title -->
        <title>Admin | Return Details </title>
        
        <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no"/>
        <meta charset="UTF-8">
        <meta name="description" content="Responsive Admin Dashboard Template" />
        <meta name="keywords" content="admin,dashboard" />
        <meta name="author" content="Steelcoders" />
        
        <!-- Styles -->
        <link type="text/css" rel="stylesheet" href="../assets/plugins/materialize/css/materialize.min.css"/>
        <link href="http://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
        <link href="../assets/plugins/material-preloader/css/materialPreloader.min.css" rel="stylesheet">
        <link href="../assets/plugins/datatables/css/jquery.dataTables.min.css" rel="stylesheet">

                <link href="../assets/plugins/google-code-prettify/prettify.css" rel="stylesheet" type="text/css"/>  
        <!-- Theme Styles -->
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
                        <div class="page-title" style="font-size:24px;">Return Details</div>
                    </div>
                   
                    <div class="col s12 m12 l12">
                        <div class="card">
                            <div class="card-content">
                                <span class="card-title">Return Details</span>
                                <?php if($msg){?><div class="succWrap"><strong>SUCCESS</strong> : <?php echo htmlentities($msg); ?> </div><?php }?>
                                <table id="example" class="display responsive-table ">
                               
                                 
                                    <tbody>
<?php 
$lid=intval($_GET['leaveid']);
$sql = "SELECT inventory_admin.id as lid,faculty.name,faculty.Sapid,faculty.Designation,faculty.Department,faculty.Mobileno,inventory_admin.product,inventory_admin.qty,inventory_admin.backreason,inventory_admin.PostingDate,inventory_admin.status,inventory_admin.AdminRemark,inventory_admin.AdminRemarkDate from inventory_admin join faculty on inventory_admin.requisitionsapid=faculty.Sapid where inventory_admin.id=:lid";
$query = $dbh -> prepare($sql);
$query->bindParam(':lid',$lid,PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{         
      ?>  

                                        <tr>
                                            <td style="font-size:16px;"> <b>Employe Name :</b></td>
                                              <td><a href="editemployee.php?empid=<?php echo htmlentities($result->id);?>" target="_blank">
                                                <?php echo htmlentities($result->name);?></a></td>
                                              <td style="font-size:16px;"><b>Sap Id :</b></td>
                                              <td><?php echo htmlentities($result->Sapid);?></td>
                                              <td style="font-size:16px;"><b>Designation :</b></td>
                                              <td><?php echo htmlentities($result->Designation);?></td>
                                          </tr>

                                          <tr>
                                             <td style="font-size:16px;"><b>Emp Department :</b></td>
                                            <td><?php echo htmlentities($result->Department);?></td>
                                             <td style="font-size:16px;"><b>Contact No. :</b></td>
                                            <td><?php echo htmlentities($result->Mobileno);?></td>
                                            <td>&nbsp;</td>
                                             <td>&nbsp;</td>
                                        </tr>

  <tr>
                                             <td style="font-size:16px;"><b>Product :</b></td>
                                            <td><?php echo htmlentities($result->product);?></td>

                                             <td style="font-size:16px;"><b>Return Quantity</b></td>
                                           <td><?php echo htmlentities($result->qty);?></td>


                                            <td style="font-size:16px;"><b>Posting Date</b></td>
                                           <td><?php echo htmlentities($result->PostingDate);?></td>
                                        </tr>

<tr>
                                             <td style="font-size:16px;"><b>Return Reason: </b></td>
                                            <td colspan="5"><?php echo htmlentities($result->backreason);?></td>
                                          
                                        </tr>

<tr>
<td style="font-size:16px;"><b>Status :</b></td>
<td colspan="5"><?php $stats=$result->status;
if($stats==1){
?>
<span style="color: green">Approved</span>
 <?php } if($stats==2)  { ?>
<span style="color: red">Not Approved</span>
<?php } if($stats==0)  { ?>
 <span style="color: blue">waiting for approval</span>
 <?php } ?>
</td>
</tr>

<tr>
<td style="font-size:16px;"><b>Admin Remark: </b></td>
<td colspan="5"><?php
if($result->AdminRemark==""){
  echo "waiting for Approval";  
}
else{
echo htmlentities($result->AdminRemark);
}
?></td>
 </tr>

 <tr>
<td style="font-size:16px;"><b>Admin Action taken date : </b></td>
<td colspan="5"><?php
if($result->AdminRemarkDate==""){
  echo "NA";  
}
else{
echo htmlentities($result->AdminRemarkDate);
}
?></td>
 </tr>
<?php 
if($stats==0)
{

?>
<tr>
 <td colspan="5">
  <a class="modal-trigger waves-effect waves-light btn" href="#modal1">Take&nbsp;Action</a>
<form name="adminaction" method="post">
<div id="modal1" class="modal modal-fixed-footer" style="height: 60%">
    <div class="modal-content" style="width:90%">
        <h4>Return action</h4>
          <select class="browser-default" name="status" required="">
                                            <option value="">Choose option</option>
                                            <option value="1">Approved</option>
                                            <option value="2">Not Approved</option>
                                        </select></p>
                                        <p><textarea id="textarea1" name="description" class="materialize-textarea" name="description" placeholder="Remarks" length="500" maxlength="500" required></textarea></p>
    </div>
    <div class="modal-footer" style="width:90%">
       <input type="submit" class="waves-effect waves-light btn blue m-b-xs" name="update" value="Submit">
    </div>

</div>   

 </td>
</tr>
<?php } ?>
   </form>                                     </tr>
                                         <?php $cnt++;} }?>
                                    </tbody>
                                </table>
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
        <script src="../assets/plugins/datatables/js/jquery.dataTables.min.js"></script>
        <script src="../assets/js/alpha.min.js"></script>
        <script src="../assets/js/pages/table-data.js"></script>
         <script src="assets/js/pages/ui-modals.js"></script>
        <script src="assets/plugins/google-code-prettify/prettify.js"></script>
        
    </body>
</html>
<?php } ?>