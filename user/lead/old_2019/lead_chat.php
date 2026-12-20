<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	  $qryuser="select name from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
      $rsuser1 = mysql_query($qryuser) or die (mysql_error($db));
      $rsuser = mysql_fetch_assoc($rsuser1);
	  //echo $rsuser['name'].'<br>';
	  
	  $userid = "'".$rsuser['name']."'";
	  $qryuser="select name from user where manager='".$rsuser['name']."' and company='".$_SESSION['company']."'";
      $rsuser = mysql_query($qryuser) or die (mysql_error($db));
      while($rowuser = mysql_fetch_array($rsuser))
	  {
	  $userid .= ','."'".$rowuser['name']."'";
	 
	  }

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
	  
 if(isset($_POST['submit']))
	  {
		  $qrytra="select * from lead_info where sno='".$_POST['id']."' and company='".$_SESSION['company']."'";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
     $row_log = mysql_fetch_assoc($rstr);
	 
	 $qry_user="select name from user where userid='".$_SESSION['user_id']."'";
	 $rs_user=mysql_query($qry_user);
	 $row_user=mysql_fetch_assoc($rs_user);
	 $user_name=$row_user['name'];
	 
	 $n_log = mysql_real_escape_string($row_log['logs']."<b>Lead ID: ".$_POST['id'].", User Name: ".$user_name.", Time: ".date('h:i:sa d-m-Y')."</b><br>".$_POST['n_logs']."<br>");
		  
		  $qryupdt="update lead_info set last_update='".date('Y-m-d h:i:s')."', logs='".mysql_real_escape_string($n_log)."' where sno='".$_POST['id']."' and company='".$_SESSION['company']."'";
      $rsupdt = mysql_query($qryupdt) or die (mysql_error($db));
	  
      $qryupdt1="insert into lead_logs_trans (lead_id,user_id,comment,company) values ('".$_POST['id']."','".$_SESSION['user_id']."','".mysql_real_escape_string($_POST['n_logs'])."','".$_SESSION['company']."')";
      $rsupdt1 = mysql_query($qryupdt1) or die (mysql_error($db));  
      
        visited($_SERVER['REMOTE_ADDR'], 'Visited:View Lead Page/Insert Lead Tracking Logs', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

	 header('Location: lead_chat.php?id='.$_POST['id']);      
	  }
	  
	//$qrytra="select * from lead_info where sno='".$_REQUEST['id']."' and company='".$_SESSION['company']."'";
      //$rstr = mysql_query($qrytra) or die (mysql_error($db));
     //$row_log = mysql_fetch_assoc($rstr);

	$qrytra="select * from lead_logs_trans where lead_id='".$_REQUEST['id']."' and company='".$_SESSION['company']."' order by sno DESC";
      $rstr = mysql_query($qrytra) or die (mysql_error($db));
	   $chat_logs = '';
	  while($row_log = mysql_fetch_assoc($rstr))
	  {
			$qry_user="select name from user where userid='".$row_log['user_id']."'";
			$rs_user=mysql_query($qry_user);
			$row_user=mysql_fetch_assoc($rs_user);
			$user_name=$row_user['name'];
                        
    $qry_lead="select * from lead_info where sno='".$row_log['lead_id']."' and company='".$_SESSION['company']."'";
    $rs_lead = mysql_query($qry_lead) or die (mysql_error($db));
    $row_lead = mysql_fetch_assoc($rs_lead);
		  
		  $date = date('h:i:sa d-m-Y', strtotime($row_log['date']));
		  $sno=$row_log['lead_id'];
		  $cno=$clead_id[$sno];
		  $chat_logs .="<b>Lead ID: ".$cno.", Tracking ID: ".$row_log['lead_id'].", Sales Person: ".$user_name.", Customer: ".$row_lead['person_name'].", For: ".$row_lead['product'].", Time: ".$date."</b><br>".$row_log['comment']."<br>";
	  }
	   //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 

	 ?>
<script>
$(document).ready(function(){
$('#p_log').scrollTop($('#p_log')[0].scrollHeight);
});
		</script>
<div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Home</a></li>
			<li><a href="index.php">Marketing & Sales</a></li>
            <!--<li><a href="lead.php?p=1">View All Lead</a></li>-->
            <li class="active">Lead Tracking Logs</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Lead Tracking Logs</h1>
        </section>
     <section class="tab-info">
          <div class="container-fluid">
              <div class="row">
                  
<!--<div class="modal-header buk-bg">
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="javascript:window.location.reload(true)"><span aria-hidden="true">&times;</span></button>
                      <h4 class="modal-title" id="myModalLabel">Lead Tracking Logs</h4>
                    </div>-->
                    <div class="modal-body mart15">
                <div class="row centered-form" style="margin-top:15px;">
		<div class="form-group col-xs-12 col-sm-12 col-md-12">	
		<label>Previous Tracking Logs</label>
		<div id="p_log" style="height:200px; width:100%;border-radius: 5px; border:1px solid #BDBDBD; padding:20px; overflow-y:scroll; padding:0px;"><pre style="margin:0px; height:100%;"><?php echo $chat_logs; ?></pre></div>
		</div>
		<form role="form" method="post" action="lead_chat.php?p=1">
		<div class="form-group col-xs-12 col-sm-12 col-md-12">
		<label>Enter New Tracking logs</label>
		<textarea name="n_logs" class="form-control input-sm" placeholder="Enter New Log"></textarea>
		<input type="hidden" name="id" value="<?php echo $_REQUEST['id']; ?>">
                <input type="hidden" name="p" value="<?php echo $_REQUEST['p']; ?>">
		</div>
		
		<div class="form-group col-xs-2 col-sm-2 col-md-2">
		<input type="submit" name="submit" value="Submit" class="btn btn-primary btn-block">
		</div>
		
		</form>

		</div>
 

	</div>
              </div>
              </div>
              </div>
</div>
<?php include_once("footer.php"); ?>
<?php
 visited($_SERVER['REMOTE_ADDR'], 'Visited:View Lead Page/Lead Tracking Logs', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

}

	 ?>