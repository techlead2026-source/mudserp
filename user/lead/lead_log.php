<!DOCTYPE html>
<?php 
include_once('chklogin.php');
     if ($val==1)
     {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Tracking Logs Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 					  

/*********************************
 * BEGIN Company wise leadId
 *********************************/
$qry_clead_id="SELECT * FROM lead_info where company='".$_SESSION['company']."' order by sno";
$rs_clead_id=  mysql_query($qry_clead_id);
$ci=1;
$clead='';
while ($row_clead_id = mysql_fetch_array($rs_clead_id))
{
     $sn= $row_clead_id['sno'];
    if($ci==1)
    {
      
       $clead_id =array($row_clead_id['sno']=>$ci); 
       //echo $clead_id[$sn];
        $clead.='<option value="'.$row_clead_id['sno'].'">'.$ci.'</option>';  
    }
    else{
    $clead_id += array($row_clead_id['sno']=>$ci);
    //echo $clead_id[$sn];
    $clead.='<option value="'.$row_clead_id['sno'].'">'.$ci.'</option>';
    }
     
     $ci++;
}
//print_r($clead_id);
/*********************************
 * END Company wise leadId
 *********************************/
		  $qryuser="select name from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
      $rsuser1 = mysql_query($qryuser) or die (mysql_error($db));
      $rsuser = mysql_fetch_assoc($rsuser1);
	  //echo $rsuser['name'].'<br>';
	  
	  $userid = "'".$_SESSION['user_id']."'";
	  $qryuser="select userid,name from user where manager='".$rsuser['name']."' and company='".$_SESSION['company']."'";
      $rsuser = mysql_query($qryuser) or die (mysql_error($db));
      while($rowuser = mysql_fetch_array($rsuser))
	  {
	  $i=1;
	  $userid .= ','."'".$rowuser['userid']."'";
	  if($i=1)
	  {
	  $manager2 = "'".$rowuser['name']."'";
	  }
	  else{
	  $manager2 .= ','."'".$rowuser['name']."'";
	  }
	  $i++;
	  }

	 if(isset($manager2))
	  {
	  $qryuser1="select userid from user where manager IN (".$manager2.") and company='".$_SESSION['company']."'";
      //echo $qryuser1;
	  $rsuser1 = mysql_query($qryuser1) or die (mysql_error($db));
      while($rowuser1 = mysql_fetch_array($rsuser1))
	  {
	  $userid .= ','."'".$rowuser1['userid']."'";
	  //$userid1 .='<option value="'.$rowuser1['name'].'">'.$rowuser1['name'].'</option>';
	  }
	  }
		
		  
	  $qrytra="select * from lead_logs_trans where user_id IN (".$userid.") and company='".$_SESSION['company']."' order by sno DESC";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
	   $chat_logs = '';
	  while($row_log = mysql_fetch_assoc($rstr))
	  {
			$qry_user="select name,display_username from user where userid='".$row_log['user_id']."'";
			$rs_user=mysql_query($qry_user);
			$row_user=mysql_fetch_assoc($rs_user);
			$user_name=$row_user['display_username']; 
	$qry_lead="select * from lead_info where sno='".$row_log['lead_id']."' and company='".$_SESSION['company']."'";
    $rs_lead = mysql_query($qry_lead) or die (mysql_error($db));
    $row_lead = mysql_fetch_assoc($rs_lead);	  
		  $date = date('h:i:sa d-m-Y', strtotime($row_log['date']));
		  $sno=$row_log['lead_id'];
		  $cno=$clead_id[$sno];
		  $chat_logs .="<b>Lead ID: ".$cno.", Tracking ID: ".$row_log['lead_id'].", Sales Person: ".$user_name.", Customer: ".$row_lead['person_name'].", For: ".$row_lead['product'].", Time: ".$date."</b><br>".$row_log['comment']."<br><br>";
	  }
	 
	 
	  
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 

 ?>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
			<li><a href="index.php">Marketing & Sales</a></li>
			<li class="active">Tracking Logs</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Tracking Logs</h1>
          <div class="call-action pull-right">
            <form method="get" action="export_log.php">
		<button type="submit" name="export" class="btn blue">Export All Logs</button>
		</form>
          </div>
        </section>
        <section class="wrap_logs">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                <div class="log-file">
                  <pre style="margin:0px; height:100%;"><?php echo $chat_logs; ?></pre>
                </div>
              </div>
            </div>
          </div>
        </section>
       <!-- Important Note about page -->
        <div class="col-md-12" style="margin-top:10px;">
		<div class="box box-default no-border-radius">
		<div style="cursor: move;" class="box-header ui-sortable-handle">
		<h3 class="box-title">User Guidelines:</h3>
		</div>
		<div class="box-body" >
		1.	Tacking logs are follow-up logs by all team members as a whole. If individual lead tracking log is required, Go to View all Lead &amp; use middle action icon in the right most of every lead.
		</div>
		</div>
		</div>
		<!-- /Important Note about page -->
	  </div>
<!----------------------- End : Your page Content ----------------------->
 <?php include_once("footer.php"); ?>
 <?php
}

	 ?>