<?php 
include_once('chklogin.php');
if ($val==1)
    {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/SLA Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);        
  
 


      // print_r($stage1);


      // die;       
			
		

	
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
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
      <li class="active">Ticket Stage Status Bar</li>
          </ol>
        </section> <section class="content-header">
          <h1>Ticket Stage Status Bar</h1>
        </section>
      
    
    <!--============-->
<section class="tab-info">
    <div class="container-fluid">
        <div class="row">
          <section class="search">
          
    
          


              
          </section>
		  
		   <?php 
        if(!empty($_GET['r_page'])){
            $r_page = $_GET['r_page'];
        } else {
            $r_page = "15";
        }
        $qrytrans="select * from support_tktdetails $aaa";
        $result1=  mysqli_query($conn, $qrytrans);          
        $a = mysqli_num_rows($result1);
        $max= ceil($a/$r_page);
        if (isset($_GET['p']))
        { 
            if ($_GET['p']<1)
                { $p=1; }
                else{
            $p= $_REQUEST['p']; }}
        else
        { $p=1; }

        if ($p>=$max)
        { if ($p==1)
                { $q=$r=1; }
            else
                { $q= $p-1;
                $r= $p;
            }
        }
        elseif ($p=="1") 
            { $q= $p;
                $r= $p;
            } 
        else 
        { $q= $p-1;
            $r= $p;
        }

        $s=($p-1)*$r_page;
        $t=($r*$r_page);
        $start=$s+1; 
        if($a>$start+$r_page){
            $end=$start+($r_page-1); 
        } else{
            $end=$a;
        } 
        if($a=='0'){
            $start1 = '0';
        } else {
            $start1 = $start;
        }

        $change = "http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
        $pag='p='.$_REQUEST['p'];
        $lop=$_REQUEST['p']-1;
        $pop=$_REQUEST['p']+1;
        $amla='p='.$lop;
        $amlp='p='.$pop;
        $frt ='p=1';
        $lst='p='.$max;
        ?>

        <!-- stage_timer_master -->
          
        <section class="cus-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>Ticket Stage Status Bar
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                       <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <!-- stage_timer_master -->
                  <div class="portlet-body" style="display: block;">
                    <div class="table-scrollable" >
                       <form action="generate_letter.php" method="POST">
                     <?php
                    $qrytra="select * from stage_timer_master ";
                    $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));
                    $total_days = 0;
                    while($rst = mysqli_fetch_assoc($rstr)){
                      $total_days += $rst['day'];
                     }

                    $qrytra="select * from stage_timer_master where stage_to ='1' ";
                    $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));
                    $stage1 = 0;
                    $rst = mysqli_fetch_assoc($rstr);
                      $stage1 = $rst['day'] * 100 / $total_days;
                      $stage1 = ceil($stage1);
                      $stage1_day = $rst['day'];


                    $qrytra="select * from stage_timer_master where stage_to ='2' ";
                    $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));
                    $stage2 = 0;
                    $rst = mysqli_fetch_assoc($rstr);
                      $stage2 = $rst['day'] * 100 / $total_days;
                      $stage2 = floor($stage2);
                      $stage2_day = $rst['day'];


                    $qrytra="select * from stage_timer_master where stage_to ='3' ";
                    $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));
                    $stage3 = 0;
                    $rst = mysqli_fetch_assoc($rstr);
                      $stage3 = $rst['day'] * 100 / $total_days;
                      $stage3 = floor($stage3);
                      $stage3_day = $rst['day'];

                    $qrytra="select * from stage_timer_master where stage_to ='4' ";
                    $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));
                    $stage4 = 0;
                    $rst = mysqli_fetch_assoc($rstr);
                      $stage4 = $rst['day'] * 100 / $total_days;
                      $stage4 = floor($stage4);
                      $stage4_day = $rst['day'];


                    $qrytra="select * from stage_timer_master where stage_to ='5' ";
                    $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));
                    $stage5 = 0;
                    $rst = mysqli_fetch_assoc($rstr);
                      $stage5 = $rst['day'] * 100 / $total_days;
                      $stage5 = floor($stage5);
                      $stage5_day = $rst['day'];

                    $qrytra="select * from stage_timer_master where stage_to ='6' ";
                    $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));
                    $stage6 = 0;
                    $rst = mysqli_fetch_assoc($rstr);
                      $stage6 = $rst['day'] * 100 / $total_days;
                      $stage6 = floor($stage6);
                      $stage6_day = $rst['day'];


                    $qrytra="select * from stage_timer_master where stage_to ='7' ";
                    $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));
                    $stage7 = 0;
                    $rst = mysqli_fetch_assoc($rstr);
                    $stage7 = $rst['day'] * 100 / $total_days;
                    $stage7 = floor($stage7);
                    $stage7_day = $rst['day'];


                  $aaa="where  cust_email  = '".$_SESSION['user_id']."' ";
      $qrytra="select * from stage_master_status $aaa ";
      $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));
      $assign='';
      $id='';
      while($rst = mysqli_fetch_assoc($rstr))
      {
        if ($rst['sub_ticket'] == " A" or $rst['sub_ticket'] == "" ) {
          $t = $rst['cust_id'].$rst['sub_ticket'];
        }else{
          $t = $rst['sub_ticket'];
        }

        echo "Ticket ID: ".$t;
        
        ?>
        <style>
          .progress-bar {
    border-right: solid 3px #332D2D;
}
.progress-bar:last-child {
    border: none; 
}

#f{
  margin-top: 100px;
  font-size: 15px;
}
        </style>
    <div class="progress" style="height: 45px;">


    <div class="progress-bar progress-bar-<?php if($rst['stage1'] == "DONE"){
      ?>success <?php } else{ ?>primary <?php }?>" role="progressbar" aria-valuenow="<?php echo $stage1 ?>" 
        aria-valuemin="0" data-toggle="tooltip" title="Stage 1 ESC <?php echo  $stage1_day ?> Day" aria-valuemax="100"  onclick="get_chart(1,<?php echo $rst['cust_id']; ?>)" style="width: <?php echo $stage1 ?>%;">
        <span id='f'>
        S1 ESC <?php echo  $stage1_day ?> Day </span>
    </div>
        <div class="progress-bar progress-bar-<?php if($rst['stage2'] == "DONE"){
      ?>success <?php } elseif($rst['stage1'] == "DONE"){ ?>primary <?php }else{ ?>warning <?php }?>"  role="progressbar" aria-valuenow="<?php echo $stage2 ?>" 
        aria-valuemin="0" aria-valuemax="100" title="Stage 2 ESC <?php echo  $stage2_day ?> Day" data-toggle="tooltip" onclick="get_chart(2,<?php echo $rst['cust_id']; ?>)" style="width: <?php echo $stage2 ?>%;">
         <span style="margin-top: " id='f'>
        S2 ESC <?php echo  $stage2_day ?> Day </span>
    </div>                  
        <div class="progress-bar progress-bar-<?php if($rst['stage3'] == "DONE"){
      ?>success <?php } elseif($rst['stage2'] == "DONE"){ ?>primary <?php }else{ ?>warning <?php }?>" role="progressbar" aria-valuenow="<?php echo $stage3 ?>" 
        aria-valuemin="0" aria-valuemax="100" title="Stage 3 ESC <?php echo  $stage3_day ?> Day" data-toggle="tooltip"  onclick="get_chart(3,<?php echo $rst['cust_id']; ?>)" style="width: <?php echo $stage3 ?>%;">
         <span id='f'>
        S3 ESC <?php echo  $stage3_day ?> Day </span>
    </div>

        <div class="progress-bar progress-bar-<?php if($rst['stage4'] == "DONE"){
      ?>success <?php }elseif($rst['stage4'] == "NON IEPF CASE"){ ?>success <?php }elseif($rst['stage3'] == "DONE"){ ?>primary <?php }else{ ?>warning <?php }?>" role="progressbar" aria-valuenow="<?php echo $stage4 ?>" 
        aria-valuemin="0" aria-valuemax="100" title="Stage 4 ESC <?php echo  $stage4_day ?> Day" data-toggle="tooltip" onclick="get_chart(4,<?php echo $rst['cust_id']; ?>)" style="width: <?php echo $stage4 ?>%;">
         <span id='f'>
        S4 ESC <?php echo  $stage4_day ?> Day </span>
    </div>
        <div class="progress-bar progress-bar-<?php if($rst['stage5'] == "DONE"){
      ?>success <?php }elseif($rst['stage4'] == "DONE"){ ?>primary <?php }else{ ?>warning <?php }?>" role="progressbar" aria-valuenow="<?php echo $stage5 ?>" 
        aria-valuemin="0" aria-valuemax="100" title="Stage 5 ESC <?php echo  $stage5_day ?> Day" data-toggle="tooltip" onclick="get_chart(5,<?php echo $rst['cust_id']; ?>)" style="width: <?php echo $stage5 ?>%;">
         <span id='f'>
        S5 ESC <?php echo  $stage5_day ?> Day </span>
    </div>
        <div class="progress-bar progress-bar-<?php if($rst['stage6'] == "VR SUBMITTED"){
      ?>success <?php }elseif($rst['stage6'] == "NON IEPF DONE"){ ?>success <?php } elseif($rst['stage5'] == "DONE"){ ?>primary <?php }else{ ?>warning <?php }?>" role="progressbar" aria-valuenow="<?php echo $stage6 ?>" 
        aria-valuemin="0" aria-valuemax="100" title="Stage 6 ESC <?php echo  $stage6_day ?> Day" data-toggle="tooltip" onclick="get_chart(6,<?php echo $rst['cust_id']; ?>)" style="width: <?php echo $stage6 ?>%;">
         <span id='f'>
        S6 ESC <?php echo  $stage6_day ?> Day </span>
    </div>
        <div class="progress-bar progress-bar-<?php if($rst['stage7'] == "PAYMENT RECEIVED"){
      ?>success <?php } elseif($rst['stage6'] == "VR SUBMITTED"){ ?>primary <?php }else{ ?>warning <?php }?>" 
        aria-valuemin="0" aria-valuemax="100" title="Stage 7 ESC <?php echo  $stage7_day ?> Day" data-toggle="tooltip" onclick="get_chart(6,<?php echo $rst['cust_id']; ?>)" style="width: <?php echo $stage7 ?>%;">
        <span id="f">
        S7 ESC <?php echo  $stage7_day ?> Day </span>
    </div>
    
</div>
<?php } ?>
                    </div>
                    
                    </form>
                  </div>

                </div>
                    
                  </div>
                </div>
                <!--END SAMPLE TABLE PORTLET-->
              </div>
            </div>
          </div>
        </section>
      </div>

      <script src="https://www.gstatic.com/charts/loader.js"></script>
      <div
id="myChart" style="width:100%; max-width:100%; height:500px;">
</div>
<script>

$(document).ready(function(){
  $("#myChart").hide();

})


function get_chart(stage,ticket){
  console.log("okok",ticket,stage)
  $.ajax({
  url: "stage_status_bar_calculation.php",
  cache: false,
  data: {ticket_id:ticket,stage,stage},
  success: function(data){
  $("#myChart").show();

    markers=JSON.parse(data);
    drawChart(markers);

//     google.charts.load('current', {'packages':['corechart']});
// google.charts.setOnLoadCallback(drawChart(markers));
  },error: function (error) {
  $("#myChart").hide();

    alert('error; ' + eval(error));
}
});
}
google.charts.load('current', {'packages':['corechart']});
google.charts.setOnLoadCallback(drawChart);

function drawChart(value) {

  console.log("okk",value);
  // stage_status_bar_calculation
// var sr1 = JSON.stringify(value);
// console.log(sr1);
var sr1 = value;

// var sr1 = [
//   ['Contry', 'Mhl'],
//   ['Italy',54.8],
//   ['France',48.6],
//   ['Spain',44.4],
//   ['USA',23.9],
//   ['Argentina',14.5]
// ];

const data = google.visualization.arrayToDataTable(sr1);

// Set Options
const options = {
  title:'Stage Status Process'
};

// Draw
const chart = new google.visualization.PieChart(document.getElementById('myChart'));
chart.draw(data, options);

}
</script>



       <div class="modal fade" id="viewmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                                    <div class="modal-dialog" role="document" style="width: 900px;">
                                        <div class="modal-content">

                                        </div>
                                    </div>
                                </div>
<!----------------------- End : Your page Content ----------------------->
<script src="js/customersScript.js"></script>  <!------------Customers Page Script ------------>
		<?php include_once("footer.php");
	}

 ?>
    