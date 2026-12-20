<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {
	  

 
 if(isset($_POST['submit']))
	  {
		 
      $qryupdt1="insert into debtor_logs_trans (id,name,user_name,comment,company) values ('".$_POST['id']."','".$_POST['name']."','".$_SESSION['user_id']."','".mysql_real_escape_string($_POST['n_logs'])."','".$_SESSION['company']."')";
      $rsupdt1 = mysql_query($qryupdt1) or die (mysql_error($db));  
      
        visited($_SERVER['REMOTE_ADDR'], 'Visited:View AMC Page/User/Insert Trade Receivable Debtor Logs', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

//	 header('Location: contract_log.php?id='.$_POST['id']);  
         $id=$_POST['id'];
         $name=$_POST['name'];
	 header('Location: debtor_log.php?id='.$id.'&name='.$name.'&p=1');      
	  }
	  
//          =====================
          $aaa_c='';
          if($_REQUEST['keyword']){
//            $aaa_c=" and (a.user_id like '%" . $_GET['keyword'] . "%' or b.distributor like '%" . $_GET['keyword'] . "%' or b.service like '%" . mysql_real_escape_string($_GET['keyword']) . "%' or u.name like '" . mysql_real_escape_string($_GET['keyword']) . "%' or a.date like '%" . mysql_real_escape_string($_GET['keyword']) . "%' or a.comment like '%" . mysql_real_escape_string($_GET['keyword']) . "%')";
          } 
         $qrylead="select * from debtor_logs_trans where id='".$_REQUEST['id']."' and company='".$_SESSION['company']."' $aaa_c order by sno desc";
         
        $rslead = mysql_query($qrylead) or die (mysql_error($db));
        $chat_logs2='';
        while($info = mysql_fetch_assoc( $rslead )) 	
            {

                $date = date('h:i:sa d-m-Y', strtotime($info['date']));
                $chat_logs2 .="<b>Customer ID: ".$info['id'].", Customer Name: ".$info['name'].", "
                        . "User Name: ".$info['user_name'].", For: Trade Receivable (Debtor), Time: ".$date."</b><br><b>Comment:</b> ".$info['comment']."<br><br>";
	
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
			<li><a href="index.php">Accounting & Finance </a></li>
            <li class="active">Trade Receivable Debtor Logs</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Trade Receivable Debtor Logs</h1>
        </section>
    
    
    <!--============-->
<section class="tab-info">
    <div class="container-fluid">
        <div class="row">
             <div class="col-md-12 col-sm-12 col-xs-12">
                        <!-- common search -->
						<form class="form-inline" method='get' action='debtor_log.php?p=1' style="float:right;">
                              <div class="form-group">
                                <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;" placeholder="Search by Keyword">
                                <input type="hidden" name="p" value="1">
                                 <input type="hidden" name="name" value="<?php echo $_REQUEST['name']; ?>">
                                <input type="hidden" name="id" value="<?php echo $_REQUEST['id'];?>">
                            </div>
                            <div class="form-group">
                                <button class="btn blue" type="submit" name="c_search">Search</button>
                            </div>
						</form>
                   
                    </div>

            <div id="home" class="tab-pane fade in active">
                <div class="col-md-12 col-sm-12 col-xs-12">
                   <div class="portlet box yellow">
                        <div class="portlet-title">
                            <div class="caption">
                              <i class="fa fa-gift"></i>Previous Tracking Logs
                            </div>
                            <div class="caption pull-right">
                             <?php echo ucwords($_REQUEST['name']); ?>
                            </div>
                                                      
                            
                        </div>
                        <div class="portlet-body form">
                             <div class="modal-body ">
                <div class="row centered-form" >
		<div class="form-group col-xs-12 col-sm-12 col-md-12">
                    
		<div id="p_log" style="height:200px; width:100%;border-radius: 5px; border:1px solid #BDBDBD; padding:20px; overflow-y:scroll; padding:0px;"><pre style="margin:0px; height:100%;"><?php echo $chat_logs2; ?></pre></div>
		</div>
		<form role="form" method="post" action="debtor_log.php?p=1">
		<div class="form-group col-xs-12 col-sm-12 col-md-12">
		<label>Enter New Tracking logs</label>
		<textarea name="n_logs" class="form-control input-sm" placeholder="Enter New Log"></textarea>
		<input type="hidden" name="id" value="<?php echo $_REQUEST['id']; ?>">
                <input type="hidden" name="p" value="<?php echo $_REQUEST['p']; ?>">
                <input type="hidden" name="name" value="<?php echo $_REQUEST['name']; ?>">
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
         
        </div>
    </div>
</section>
    </div>
    <!--============-->
      <?php include_once("footer.php"); ?>
  
<script>
$(function() {
$('#s_date').datepick({dateFormat: 'dd-mm-yyyy',minDate: 0});
$('#p_date').datepick({dateFormat: 'dd-mm-yyyy',minDate: 0});
	$('#s_date').datepick();
	$('#p_date').datepick();
});
</script>
<?php
 visited($_SERVER['REMOTE_ADDR'], 'Visited:View Lead Page/Trade Receivable Debtor Logs', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);

}

	 ?>