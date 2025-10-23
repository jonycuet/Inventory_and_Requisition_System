     <aside id="slide-out" class="side-nav white fixed">
                <div class="side-nav-wrapper">
                    <div class="sidebar-profile">
                        
                        <div class="sidebar-profile-info">
                    <?php
$eid=$_SESSION['eid'];
$sql = "SELECT name,Sapid from  faculty where Sapid=:eid";
$query = $dbh -> prepare($sql);
$query->bindParam(':eid',$eid,PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $result)
{               ?>
                                <p><?php echo htmlentities($result->name);?></p>
                                <span><?php echo htmlentities($result->Sapid)?></span>
                         <?php }} ?>
                        </div>
                    </div>

                <ul class="sidebar-menu collapsible collapsible-accordion" data-collapsible="accordion">

  <li class="no-padding"><a class="waves-effect waves-grey" href="myprofile.php">My Profiles</a></li>
  <li class="no-padding"><a class="waves-effect waves-grey" href="emp-changepassword.php">Change Password</a></li>
                    <li class="no-padding">
                        <a class="collapsible-header waves-effect waves-grey">Requisition</a>
                        <div class="collapsible-body">
                            <ul>
                                <li><a href="addrequisition.php">Add Requisition</a></li>
                                <li><a href="requisitionhistory.php">Requisition History</a></li>
                                 
                            </ul>
                        </div>
                    </li>


<li class="no-padding">
                        <a class="collapsible-header waves-effect waves-grey">Return Product</a>
                        <div class="collapsible-body">
                            <ul>
                                <li><a href="returnproduct.php">Return Product</a></li>
                                <li><a href="returnhistory.php">Return History</a></li>
                                 
                            </ul>
                        </div>
                    </li>




                  <li class="no-padding">
                                <a class="waves-effect waves-grey" href="logout.php">Sign Out</a>
                            </li>


                </ul>
                <div class="footer">
                    <p class="copyright">@<a href="http://www.bb.org.bd/">BUP</a></p>

                </div>
                </div>
            </aside>
