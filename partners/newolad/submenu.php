 <?php 
$qry_currency = "select * from user where company_id='".$_SESSION['company_id']."'";
$rs_currency = mysql_query($qry_currency) or die (mysql_error($db));
$row_currency = mysql_fetch_assoc($rs_currency);
//$comp_logo1 = $row_currency['logo'];   
//$comp_logo = str_replace('../', '', $comp_logo1);
$comp_logo = $row_currency['company_logo']; 

?>
      <!-- Left side column. contains the logo and sidebar -->
      <aside class="main-sidebar">
        <!-- sidebar: style can be found in sidebar.less -->
        <section style="height: auto;" class="sidebar">
          <!-- Sidebar user panel -->
          <div class="user-panel">
            <div class="pull-left image">
              <img src="<?php echo $comp_logo; ?>" style="min-height:30px; max-height:45px; min-width:30px; max-width:45px;" class="img-circle" alt="User Image">
            </div>
            <div class="pull-left info">
             
              <p title="<?php echo $_SESSION['company']; ?>"><?php echo substr($_SESSION['company'],0,19); ?></p>
              <a href="#"><i class="fa fa-circle text-success"></i> <?php echo $_SESSION['user_id']; ?></a>
            </div>
          </div>
          <!-- search form -->
          
          <!-- /.search form -->
          <!-- sidebar menu: : style can be found in sidebar.less -->
          <ul class="sidebar-menu">
            <li class="header"><b style="color:white; font-size:16px;">Manage Setup</b></li>
            <li class="treeview">
              <a href="list_company.php">
                <i class="fa fa-dashboard"></i> <span> Manage Company</span> 
              </a>
            </li> 
        <li class="treeview">
            <a href="add_company.php?p=1">  <i class="fa fa-hand-o-up"></i> <span>Add Company </span>  </a>
        </li>
        <li class="treeview">
            <a href="view_lic.php?p=1">  <i class="fa fa-hand-o-up"></i> <span>Company License </span>  </a>
        </li>
        <li class="treeview">
            <a href="view_users.php?p=1">  <i class="fa fa-hand-o-up"></i> <span>User License </span>  </a>
        </li>
        <li class="treeview">
            <a href="in_trans_1.php?p=1">  <i class="fa fa-hand-o-up"></i> <span>Company Lic. In Trans</span>  </a>
        </li>
        <li class="treeview">
            <a href="out_trans_1.php?p=1">  <i class="fa fa-hand-o-up"></i> <span>  Company Lic. Out Trans</span>  </a>
        </li>
        <li class="treeview">
            <a href="in_trans.php?p=1">  <i class="fa fa-hand-o-up"></i> <span> User License In Trans </span>  </a>
        </li>
        <li class="treeview">
            <a href="out_trans.php?p=1">  <i class="fa fa-hand-o-up"></i> <span>User License Out Trans  </span>  </a>
        </li>
        <li class="treeview">
            <a href="logout.php">  <i class="fa fa-lock"></i> <span> Log Out </span>  </a>
        </li> 
          
           
            
            
			 
        </ul></section>
        <!-- /.sidebar -->
      </aside>
       <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-home"></i>Home</a></li>
            <li class="active"> Dashboard</li>
          </ol>
          
        </section>
    <div class="container-fluid">
        	<?php
	//require_once('./config.php');
	
	$myqry = "select * from partners where partner_id='".$_COOKIE['user_id']."'";
	$rs = mysql_query($myqry,$db);
	while($row = mysql_fetch_array($rs))
	{
	$avail_lic=$row['licence_no'];
	$used_lic=$row['used_lic'];
	
	$avail_user=$row['user_no'];
	$used_user=$row['used_user'];
	}
	?>
	
	<div style="margin-top:55px; margin-left:800px;">
	<table>
	<tr>
	<td>Available Company Licenses:</td><td><?php if(isset($avail_lic)){echo $avail_lic;} ?></td><td style="width:20px;"></td><td>Used Company Licenses:</td><td><?php if(isset($used_lic)){echo $used_lic;} ?></td>
	</tr>
	<tr>
	<td>Available User License:</td><td><?php if(isset($avail_user)){echo $avail_user;} ?></td><td></td><td>User Licenses Credited:</td><td><?php if(isset($used_user)){echo $used_user;}  ?></td>
	</tr>
	</table>
		
	</div>
    
  

