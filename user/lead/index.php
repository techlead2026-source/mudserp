<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1){

      $qualified_data="";
      $qrycat="select qualified_data from custom_lead_status where company_id='".$_SESSION['company_id']."'";
      $rscat = mysql_query($qrycat) or die (mysql_error($db));
      while($row_cat = mysql_fetch_assoc($rscat)){
        $qualified_data = $row_cat['qualified_data'];
      }
      $qualified_data = str_replace("[", "(",$qualified_data);
      $qualified_data = str_replace("]", ")",$qualified_data);
      if(!empty($qualified_data)){
        $sqlQlfed = " AND status IN ".$qualified_data."";
      } else {
        $sqlQlfed = "";
      }


       visited($_SERVER['REMOTE_ADDR'], 'Visited:Dashboard', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
      
       $qryuser="select name from user where userid='".$_SESSION['user_id']."' and company='".$_SESSION['company']."'";
      $rsuser1 = mysql_query($qryuser) or die (mysql_error($db));
      $rsuser = mysql_fetch_assoc($rsuser1);
	  //echo $rsuser['name'].'<br>';
	  
	  $userid = "'".$rsuser['name']."'";
	  $userid1 ='<option value="'.$rsuser['name'].'">'.$rsuser['name'].'</option>';
	  $qryuser="select name from user where manager='".$rsuser['name']."' and company='".$_SESSION['company']."'";
      $rsuser = mysql_query($qryuser) or die (mysql_error($db));
      while($rowuser = mysql_fetch_array($rsuser))
	  {
	  $i=1;
	  $userid .= ','."'".$rowuser['name']."'";
	  if($i=1)
	  {
	  $manager2 = "'".$rowuser['name']."'";
	  }
	  else{
	  $manager2 .= ','."'".$rowuser['name']."'";
	  }
	  $userid1 .='<option value="'.$rowuser['name'].'">'.$rowuser['name'].'</option>';
	  
	  $i++;
	  }
	  
	  if(isset($manager2))
	  {
	  $qryuser1="select name from user where manager IN (".$manager2.") and company='".$_SESSION['company']."'";
      //echo $qryuser1;
	  $rsuser1 = mysql_query($qryuser1) or die (mysql_error($db));
      while($rowuser1 = mysql_fetch_array($rsuser1))
	  {
	  $userid .= ','."'".$rowuser1['name']."'";
	  $userid1 .='<option value="'.$rowuser1['name'].'">'.$rowuser1['name'].'</option>';
	  }
	  }
	  //echo $userid;
          
          $qryuser = "select name from user where userid='" . $_SESSION['user_id'] . "' and company='" . $_SESSION['company'] . "'";
    $rsuser1 = mysql_query($qryuser) or die(mysql_error($db));
    $rsuser = mysql_fetch_assoc($rsuser1);
          
       $qry_total="select * from lead_info where assign_to IN (".$userid.")  and company='".$_SESSION['company']."'";
         $rs_total=mysql_query($qry_total);
         $total=mysql_num_rows($rs_total);
         
         $qry_new="select * from lead_info where assign_to IN (".$userid.")  and status='New Lead' and company='".$_SESSION['company']."'";
         $rs_new=mysql_query($qry_new);
         $new=mysql_num_rows($rs_new);
         
         $qry_converted="select * from lead_info where assign_to IN (".$userid.")  and status='Converted' and company='".$_SESSION['company']."'";
         $rs_converted=mysql_query($qry_converted);
         $converted=mysql_num_rows($rs_converted);
         
         $qry_not_int="select * from lead_info where assign_to IN (".$userid.") and lead_adder = '".$_SESSION['user_id']."' and status='Not interested' and company='".$_SESSION['company']."'";
         $rs_not_int=mysql_query($qry_not_int);
         $not_int=mysql_num_rows($rs_not_int);
         
         $qry_quo_snt="select * from lead_info where assign_to IN (".$userid." and lead_adder = '".$_SESSION['user_id']."') and  status='Quotation Sent' and company='".$_SESSION['company']."'";
         $rs_quo_snt=mysql_query($qry_quo_snt);
         $quo_snt=mysql_num_rows($rs_quo_snt);
         
         $today=date('Y-m-d');
//         $qry_followup="select * from lead_info where assign_to IN (".$userid.") and lead_adder = '".$rsuser['name']."' and next_call='".$today."' and company='".$_SESSION['company']."'";
           $aaa = "next_c" . "all<='".date('Y-m-d')."' and next_call<>'1970-01-01' and next_call<>'0000-00-00' and status<>'Converted' and status<>'Junk Lead' and status<>'Not interested' and status<>'Lost Lead' and company='" . $_SESSION['company'] . "'";
          $qry_followup = "select * from lead_info where assign_to IN (".$userid.") and $aaa $sqlQlfed order by next_call DESC";
         $rs_followup=mysql_query($qry_followup);
         $followup=mysql_num_rows($rs_followup);
         
         //lead by source
         $qry_web="select * from lead_info where assign_to IN (".$userid.") and lead_adder = '".$_SESSION['user_id']."' and source='Web Search' and company='".$_SESSION['company']."'";
         $rs_web=mysql_query($qry_web);
         $web=mysql_num_rows($rs_web);
         
         $qry_tv="select * from lead_info where assign_to IN (".$userid.") and lead_adder = '".$_SESSION['user_id']."' and source='TV Media' and company='".$_SESSION['company']."'";
         $rs_tv=mysql_query($qry_tv);
         $tv=mysql_num_rows($rs_tv);
         
         $qry_ref="select * from lead_info where assign_to IN (".$userid.") and lead_adder = '".$_SESSION['user_id']."' and source='Referral' and company='".$_SESSION['company']."'";
         $rs_ref=mysql_query($qry_ref);
         $ref=mysql_num_rows($rs_ref);
         
         $qry_call="select * from lead_info where assign_to IN (".$userid.") and lead_adder = '".$_SESSION['user_id']."' and source='Cold Calling' and company='".$_SESSION['company']."'";
         $rs_call=mysql_query($qry_call);
         $call=mysql_num_rows($rs_call);
         
         $qry_chat="select * from lead_info where assign_to IN (".$userid.") and lead_adder = '".$_SESSION['user_id']."' and source='Chat' and company='".$_SESSION['company']."'";
         $rs_chat=mysql_query($qry_chat);
         $chat=mysql_num_rows($rs_chat);
         
         $qry_print="select * from lead_info where assign_to IN (".$userid.") and source='Print Media' and company='".$_SESSION['company']."'";
         $rs_print=mysql_query($qry_print);
         $print=mysql_num_rows($rs_print);
         
         $qry_mobile="select * from lead_info where assign_to IN (".$userid.") and lead_adder = '".$_SESSION['user_id']."' and source='Mobile Messaging' and company='".$_SESSION['company']."'";
         $rs_mobile=mysql_query($qry_mobile);
         $mobile=mysql_num_rows($rs_mobile);
         
         $qry_mail="select * from lead_info where assign_to IN (".$userid.") and lead_adder = '".$_SESSION['user_id']."' and source='Mass Mailing' and company='".$_SESSION['company']."'";
         $rs_mail=mysql_query($qry_mail);
         $mail=mysql_num_rows($rs_mail);
         
         $qry_other="select * from lead_info where assign_to IN (".$userid.") and lead_adder = '".$_SESSION['user_id']."' and source='Other Source' and company='".$_SESSION['company']."'";
         $rs_other=mysql_query($qry_other);
         $other=mysql_num_rows($rs_other);
		
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
         
	?>


<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashbord</a></li>
            <li class="active">Marketing & Sales</li>
			
          </ol>
        </section>
        <section class="content-header">
          <h1>Dashbord</h1>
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
                     <?php echo $total; ?> <!--- Total number of leads count -->
                  </div>
                  <div class="desc">
                     Total Leads
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
              <div class="dashboard-stat red-intense">
                <div class="visual">
                  <i class="fa fa-comment"></i>
                </div>
                <div class="details">
                  <div class="number">
                    <?php echo $followup; ?> <!--- Follow up leads count -->
                  </div>
                  <div class="desc">
                     Total Follow Up
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
              <div class="dashboard-stat green-haze">
                <div class="visual">
                  <i class="fa fa-thumbs-up"></i>
                </div>
                <div class="details">
                  <div class="number">
                     <?php echo $new; ?> <!--- New leads count -->
                  </div>
                  <div class="desc">
                     New Lead
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
              <div class="dashboard-stat blue-madison">
                <div class="visual">
                  <i class="fa fa-retweet"></i>
                </div>
                <div class="details">
                  <div class="number">
                     <?php echo $converted; ?> <!-- converted leads count -->
                  </div>
                  <div class="desc">
                     Converted Leads
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="box box-primary no-border-radius">
                <div style="cursor: move;" class="box-header ui-sortable-handle">
                  <i class="ion ion-clipboard"></i>
                  <h3 class="box-title">Recently Added Leads</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                  <ul class="todo-list ui-sortable">
                    <?php
                $qry_tkt="select * from lead_info where assign_to IN (".$userid.") and lead_adder = '".$rsuser['name']."' and company='".$_SESSION['company']."' order by sno desc limit 5";
                $rs_tkt=mysql_query($qry_tkt);
                while($row_tkt=mysql_fetch_assoc($rs_tkt))
                {
                echo "<li>";
				echo '<span class="handle ui-sortable-handle">';
                echo '<i class="fa fa-ellipsis-v"></i>';
                echo '<i class="fa fa-ellipsis-v"></i>';
                echo '</span>';
				echo "<a href='lead.php?p=1' style='text-decoration:none;'><b>Tracking Id-</b>".$row_tkt['sno'].", <b>Company-</b> ".$row_tkt['lead_company'].", <b>Contact Person-</b> ".$row_tkt['person_name']." </b><small class='label label-danger'><i class='fa fa-status'></i>".$row_tkt['status']."</small></a>";
                }
                ?>
                  </ul>
                </div><!-- /.box-body -->
                <div class="box-footer clearfix no-border">
                  <a href="lead_add.php" class="btn btn-default pull-right"><i class="fa fa-plus"></i> Add New Lead</a>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="box box-success no-border-radius">
                <div style="cursor: move;" class="box-header ui-sortable-handle">
                  <i class="ion ion-clipboard"></i>
                  <h3 class="box-title">Recent Quotation</h3>
                </div><!-- /.box-header -->
                <div class="box-body">
                  <ul class="todo-list ui-sortable">
                    
                <?php
                $qry_news="select * from lead_quotepro where q_adder IN (".$userid.") and company='".$_SESSION['company']."' order by sno desc limit 5";
                $rs_news=mysql_query($qry_news);
                while($row_news=mysql_fetch_assoc($rs_news))
                {
                echo "<li>";
				echo '<span class="handle ui-sortable-handle">';
                echo '<i class="fa fa-ellipsis-v"></i>';
                echo '<i class="fa fa-ellipsis-v"></i>';
                echo '</span>';
				echo "<a href='quotation_list.php?p=1' style='text-decoration:none;'><b>Quotation No.</b>".$row_news['q_no'].", <b>Quotation for-</b>".$row_news['category']."<small class='label label-danger pull-right'><i class='fa fa-edit'></i>".$row_news['q_adder']."</small></li> </a>";
                }
                ?>
                  </ul>
                </div><!-- /.box-body -->
                <div class="box-footer clearfix no-border">
                  <a href="quotation_list.php?p=1" class="btn btn-default pull-right"><i class="fa fa-plus"></i> Create New</a>
                </div>
              </div>
            </div>
          </div>
        <!-- Important Note about page -->
        <!--
		<div class="row">
		<div class="col-md-12">
		<div class="box box-default no-border-radius">
		<div style="cursor: move;" class="box-header ui-sortable-handle">
		<h3 class="box-title">Welcome to Goodpick BORG !!!</h3>
		</div>
		<div class="box-body" >
		1.	Leadofy dashboard facilitates overview of recent added leads & quotations followed by lead statistics.
		
		</div>
		</div>
		</div>
		</div>
		-->
		<!-- /Important Note about page -->       
	   </div>
      </div>
<!-- End : Your page Content -->
 <?php include_once("footer.php"); ?>
 <script src="https://www.amcharts.com/lib/3/amcharts.js"></script>
<script src="https://www.amcharts.com/lib/3/pie.js"></script>
<script src="https://www.amcharts.com/lib/3/themes/light.js"></script>
<script type="text/javascript" src="libs/jquery.slimscroll.min.js"></script>
<script type="text/javascript">

		  var rpt_web=<?php echo $web ?>+0;
		  var rpt_tv=<?php echo $tv ?>+0;
		  var rpt_ref=<?php echo $ref ?>+0;
		  var rpt_cold=<?php echo $call ?>+0;
		  var rpt_chat=<?php echo $chat ?>+0;
		  var rpt_print=<?php echo $print ?>+0;
		  var rpt_mob=<?php echo $mobile ?>+0;
		  var rpt_mass=<?php echo $mail ?>+0;
		  var rpt_oth=<?php echo $other ?>+0;
		  
var chart = AmCharts.makeChart("chartdiv", {
    "type": "pie",
    "theme": "light",
    "innerRadius": "40%",
    "gradientRatio": [-0.4, -0.4, -0.4, -0.4, -0.4, -0.4, 0, 0.1, 0.2, 0.1, 0, -0.2, -0.5],
    "dataProvider": [ {
    "country": "Web Search",
    "litres": rpt_web
  }, {
    "country": "Other Source",
    "litres": rpt_oth
  }, {
    "country": "Referal",
    "litres": rpt_ref
  }, {
    "country": "Print Media",
    "litres": rpt_print
  }, {
    "country": "Mass Calling",
    "litres": rpt_mass
  }, {
    "country": "Mobile Messaging",
    "litres": rpt_mob
  }, {
    "country": "Cold Calling",
    "litres": rpt_cold
  }, {
    "country": "TV Media",
    "litres": rpt_tv
  }, {
    "country": "Chat",
    "litres": rpt_chat
  } ],
  "balloonText": "[[value]]",
    "valueField": "litres",
    "titleField": "country",
    "balloon": {
        "drop": true,
        "adjustBorderColor": false,
        "color": "#FFFFFF",
        "fontSize": 16
    },
    "export": {
        "enabled": true
    }
});
</script>
<?php
}

	 ?>