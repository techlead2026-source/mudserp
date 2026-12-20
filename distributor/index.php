<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
       visited($_SERVER['REMOTE_ADDR'], 'Visited:Human Resource Dashboard Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
         
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
                $pyr=date('Y-m');
                $e_date=$pyr.'-01';
                $s_date=date('Y-m-d');
                $total_Shipped =0;
//                $aaa = "user_id ='".$_SESSION['user_id']."' and date between '".$e_date."' and '".$s_date."'";
                $aaa = "user_id ='".$_SESSION['user_id']."' ";
//                print'<script>alert ("'.$aaa.'");</script>';
		#... 1 - Employee on Roll / Trainee / Contract
     	$traineez  = $contractieez = $permanenteez = $othereez = 0;
		 $qry1  = "select count(sno) as total_val from track_order where company='".$_SESSION['company']."' and $aaa and status='Shipped'";  
                $rs1   = mysql_query($qry1, $db) or die (mysql_error($db));
		while($row1 = mysql_fetch_array($rs1)){
        	$total_Shipped  = $row1['total_val'];
                }
		$qry2  = "select count(sno) as total_val from track_order where company='".$_SESSION['company']."' and $aaa and status='Delivered'";  
                $rs2   = mysql_query($qry2, $db) or die (mysql_error($db));
		while($row2 = mysql_fetch_array($rs2)){
        	$total_Delivered = $row2['total_val'];
                }
		$qry3  = "select count(sno) as total_val from track_order where company='".$_SESSION['company']."' and $aaa and status='Invoiced'";  
                $rs3   = mysql_query($qry3, $db) or die (mysql_error($db));
		while($row3 = mysql_fetch_array($rs3)){
        	$total_Invoiced  = $row3['total_val'];
                }
		 $qry4  = "select count(sno) as total_val from track_order where company='".$_SESSION['company']."' and $aaa and status='New'";  
                $rs4   = mysql_query($qry4, $db) or die (mysql_error($db));
		while($row4 = mysql_fetch_array($rs4)){
        	$total_Received = $row4['total_val'];
                }
		$qrytrans  = "select * from employee where company='".$_SESSION['company']."' and p_type='Trainee' or p_type='Permanent' or p_type='Contract' ";  
     	$rstrans   = mysql_query($qrytrans, $db) or die (mysql_error($db));
		while($row = mysql_fetch_array($rstrans)){
        	$ptxt  = $row['p_type'];
        	$ptxt != 'Trainee' ? ($ptxt != 'Contract' ? ($ptxt != 'Permanent' ? $othereez++ : $permanenteez++ ) : $contractieez++ ) : $traineez++ ;
        }
      
	?>


<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Inventory & SCM</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Dashboard</h1>
        </section>
        
      <div class="container-fluid">
          <div class="row">
           
          <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
              <div class="dashboard-stat blue-madison">
                <div class="visual">
                  <i class="fa fa-cube"></i>
                </div>
                <div class="details">
                  <div class="number">
                     <?php echo $total_Shipped; ?> <!--- Total number of leads count -->
                  </div>
                  <div class="desc">
                     Total Shipped Order
                  </div>
                </div>
                <a class="more" href="trackorder.php?p=1 && od_status=Shipped">
                View more <i class="m-icon-swapright m-icon-white"></i>
                </a>
              </div>
            </div>
          
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
              <div class="dashboard-stat red-intense">
                <div class="visual">
                  <i class="fa fa-comment"></i>
                </div>
                <div class="details">
                  <div class="number">
                    <?php echo $total_Delivered; ?> <!--- Follow up leads count -->
                  </div>
                  <div class="desc">
                      Total Delivered Order
                  </div>
                </div>
                <a class="more" href="trackorder.php?p=1&&od_status=Delivered">
                View more <i class="m-icon-swapright m-icon-white"></i>
                </a>
              </div>
            </div>   
          
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
              <div class="dashboard-stat green-haze">
                <div class="visual">
                  <i class="fa fa-thumbs-up"></i>
                </div>
                <div class="details">
                  <div class="number">
                     <?php echo $total_Invoiced; ?> <!--- New leads count -->
                  </div>
                  <div class="desc">
                      Total Invoiced Order 
                  </div>
                </div>
                <a class="more" href="trackorder.php?p=1&&od_status=Invoiced">
                View more <i class="m-icon-swapright m-icon-white"></i>
                </a>
              </div>
            </div>
          
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
              <div class="dashboard-stat blue-madison">
                <div class="visual">
                  <i class="fa fa-retweet"></i>
                </div>
                <div class="details">
                  <div class="number">
                     <?php echo $total_Received; ?> <!-- converted leads count -->
                  </div>
                  <div class="desc">
                      Total New Order
                  </div>
                </div>
                <a class="more" href="trackorder.php?p=1&&od_status=Received">
                View more <i class="m-icon-swapright m-icon-white"></i>
                </a>
              </div>
            </div>
      </div>   <!--  End Content Wrapper. Contains page content -->
     
      <!-- Starts Employees Today on Leave   -->
      <div class="row">
            <div class="col-md-6">
              <div class="box box-primary no-border-radius">
                <div style="cursor: move;" class="box-header ui-sortable-handle">
                  <i class="ion ion-clipboard"></i>
                  <h3 class="box-title">Stock Summary</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                  <ul class="todo-list ui-sortable">
                  
                  <!-- PHP Code to be written here to show Employees on Leave  -->
                <?php
              $qrytrans="select distinct(product_id),category from dis_products_trans where company='".$_SESSION['company']."' and dis_id = '".$_SESSION['user_id']."'  order by sno desc limit 5";
                $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
                while ($rowtrans = mysql_fetch_array($rstrans))
                {
                    $por_id = $rowtrans['product_id']; 
                
           $qry_leave = "select sum(quantity) as total_qty,product from dis_products_trans where product_id='".$por_id."' and company='".$_SESSION['company']."' and dis_id = '".$_SESSION['user_id']."'";
                $rs_leave  = mysql_query($qry_leave);
     			$no_leave = mysql_num_rows($rs_leave);
     			if($no_leave > 0){
                	while($rleave=mysql_fetch_assoc($rs_leave))
                        { 
                         echo "<li title='Product ID - ".$por_id."'>";
                            echo '<span class="handle ui-sortable-handle">';
                            echo '<i class="fa fa-ellipsis-v"></i>';
                            echo '<i class="fa fa-ellipsis-v"></i>';
                            echo '</span>';
                            echo "<a href='inventory_list.php?p=1' style='text-decoration:none;' ><b>Product Name- </b>".$rleave['product'].", <b>Quantity -</b> ".$rleave['total_qty']."</a>";
                        }
                     } 
                }
                 
                
                ?>    
                  
                </ul>
                  </div>
               <div class="box-footer clearfix no-border">
                  <a href="inventory_list.php" class="btn btn-default pull-right"><i class="fa fa-eye"></i> View Stock Summary</a>
                </div>
              
              </div>
            
            
            </div>
      <!-------- End Employees Today on Leave   --->
      
       <!--------Start  Latest Issued Asset  --->
      <div class="col-md-6">
              <div class="box box-success no-border-radius">
                <div style="cursor: move;" class="box-header ui-sortable-handle">
                  <i class="ion ion-clipboard"></i>
                  <h3 class="box-title">Latest New Orders</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                  <ul class="todo-list ui-sortable">
                    
                <?php
                   $qry_news = "select * from track_order where $aaa and company='".$_SESSION['company']."' order by sno desc limit 5";  
//                $qry_news="select * from lead_quotepro where company='".$_SESSION['company']."' order by sno desc limit 5";
                $rs_news=mysql_query($qry_news);
                while($row_news=mysql_fetch_assoc($rs_news))
                {
                echo "<li>";
				echo '<span class="handle ui-sortable-handle">';
                echo '<i class="fa fa-ellipsis-v"></i>';
                echo '<i class="fa fa-ellipsis-v"></i>';
                echo '</span>';
                        echo "<a href='trackorder.php?p=1' style='text-decoration:none;'><b>order No.</b>".$row_news['sno'].", <b>Product Name </b>".$row_news['product'].", <b>Quantity </b>".$row_news['quantity']."</li> </a>";
                }
                ?>
                  </ul>
                </div><!-- /.box-body -->
                <div class="box-footer clearfix no-border">
                  <a href="trackorder.php?p=1" class="btn btn-default pull-right"><i class="fa fa-plus"></i> Go to Order Details</a>
                </div>
              </div>
            </div>
          </div>
		   <!--------Start  Latest Issued Asset  --->
      
      
          
          
    
          
          <!------    Top Div---->            
          </div>      
      </div>      
   
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>

<?php
}

	 ?>