<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
		$myqry = "select * from user where level='admin'";
		$rs = mysql_query($myqry,$db);
		$company = '';
		while($row = mysql_fetch_array($rs))
		{
		$company .= '<option>'.$row['company'].'</option>';
		}
		
		if(isset($_POST['submit']))
		{
                   $myqry1 = "select * from user where company='".$_POST['company_name']."'";  
                  $rs1 = mysql_query($myqry1,$db);
                  $active_user=0;
                  $inactive_user=0;
                  $disabled_user=0;
                    while($row1 = mysql_fetch_array($rs1))
                    {
                        if($row1['user_status'] == 'Active')
                        {
                            $active_user++;
                        }
                        if($row1['user_status'] == 'Inactive')
                        {
                            $inactive_user++;
                        } 
                        if($row1['user_status'] == 'Disabled')
                        {
                            $disabled_user++;
                        }
                    }
                }  
                 $myqry11 = "select * from licence_info where company='".$_POST['company_name']."'";  
                $rs11 = mysql_query($myqry11,$db);
                    while($row11 = mysql_fetch_array($rs11))
                    {
                       $from_cre_ata =  $row11['acc_cre'];
                       $from_exp_ata =  $row11['acc_exp'];
                    }
		if(isset($_POST['submit1']))
		{
                    $user_no = $_POST['user_no'];
                    $new_cre = $_POST['from_date'];
                    $new_exp = $_POST['to_date'];
                     $qry1 = "update user set account='yes',lead='yes',support='yes',work='yes',user_no='".$user_no."'  where company='".$_POST['company']."' and level='admin'";
                    $rsqry1 = mysql_query($qry1,$db) or die(mysql_error($db));
			
                   $qry = "update licence_info set acc_cre='".$new_cre."', acc_exp='".$new_exp."',lead_cre='".$new_cre."', lead_exp='".$new_exp."',support_cre='".$new_cre."', support_exp='".$new_exp."',hr_cre='".$new_cre."', hr_exp='".$new_exp."',task_cre='".$new_cre."', task_exp='".$new_exp."' where company='".$_POST['company']."'";
                    $rsqry = mysql_query($qry,$db) or die(mysql_error($db)); 			
                    echo  '<script>alert("Licence assigned successfully");</script>';
                    echo "<script language=javascript>window.location = 'view_lic.php'</script>";
                    
                   
                } 
		 
	 ?>
<html lang="en">
  <head>
    <?php include_once('head.php'); ?>
  </head>
  <body>
  <div id="main">
    <?php include_once('header.php'); ?>
	<?php include_once('menu.php'); ?>
	<?php include_once('submenu.php'); ?>
	
	<div id="page-content-wrapper">
	
	

        <div class="container">
		
	 	
             <div class="col-md-12">
                <div class="panel panel-default">
                    <div class="panel-heading">Company Details :- <?php echo $_POST['company_name'] ?>&nbsp; &nbsp; Create Date <?php echo $from_cre_ata; ?> &nbsp; &nbsp; Expire date <?php echo $from_exp_ata ?></div>
                    <div class="panel-body">
                        <div class="col-md-4">Active User :- <strong><?php echo $active_user; ?></strong></div>
                        <div class="col-md-4">Inactive User :- <strong><?php echo $inactive_user; ?></strong></div>
                        <div class="col-md-4">Disabled User :- <strong><?php echo $disabled_user; ?></strong></div>
                    </div>
                  </div>
            </div>
            <div class="col-md-12">
                <form method="post" action="renew_licence.php" >
		 
                    <input type="hidden" name="p" value="1" />
                    <input type="hidden" name="company" value="<?php echo $_POST['company_name'] ?>" />
                    <div class="form-group col-md-3">
                        <label>User Licence No.</label>
                        <input type="number" name="user_no" value="<?php echo $active_user+$inactive_user; ?>" class="form-control input-sm">
                    </div> 
                     
		
		<div class="form-group col-md-3">
                    <label>Validate From</label>
                    <div class='date' id='datetimepicker8'  data-date-format="YYYY-MM-DD" >
                        <input type='text' class="form-control1" name="from_date" value="<?php echo $from_cre_ata; ?>"/>
                    </div>
		</div>
		<div class="form-group col-md-3">
                    <label>Validate To</label>
                    <div class='date' id='datetimepicker9'  data-date-format="YYYY-MM-DD" >
                        <input type='text' class="form-control1" name="to_date" value="<?php $yr = date('Y'); $yr2 = $yr+1; echo $yr2 ; echo date('-m-d'); ?>"/>
                    </div>
		</div>
		<div class="form-group col-md-2">
                    <label>&nbsp;<br></label>
                    <input type="submit" name="submit1" value="Assign Licence" class="btn-xs btn-primary btn-block">
		</div>
		</div>
		</form>
            </div>
        </div>
      </div>
    <?php include_once('footer.php'); ?>
	</div>
  </body>
</html>
<link rel="stylesheet" type="text/css" href="css/bootstrap-datetimepicker.css"> 
<script type="text/javascript" src="js/moment.js"></script>
<script type="text/javascript" src="js/bootstrap-datetimepicker.js"></script> 
<script type="text/javascript">
        $(function () {
            $('#datetimepicker8').datetimepicker({
                    pickTime: false
                });
            });
        $(function () {
            $('#datetimepicker9').datetimepicker({
                    pickTime: false
                });
            });
 </script>

<?php
}
	 ?>


