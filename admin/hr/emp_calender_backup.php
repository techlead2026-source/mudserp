<!DOCTYPE html>
<?php
		 
// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// error_reporting(E_ALL);   
include_once('chklogin.php');
     if ($val==1)
     {
       visited($_SERVER['REMOTE_ADDR'], 'Visited:Leave Calender Page | Human Resource Manager', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);  
        
		
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//==============================================================// 
         
	?>

 <style> 
.al-table-4 tr td{
	padding:13px 15px;
	color:#333;
	border:1px solid #fff;
	text-align:center;
	width:14.28% !important;
}

.al-table-4 tr td a{
	color:#333;
	font-size:22px;
	font-weight:bold;
}


            .cal_ps{
                    display: grid;    
					width: auto;
            }
			.ac_date{
				padding:5px;
				background:#f8c75e;
				color:#fff !important;		
				font-size:22px !important;
			}
                        .day_0{
                            background: #f0ad4e;
							color:#fff !important;
                        }
						.day_1{
                            background: #f0ad4e;
							color:#fff !important;
                        }
						.day_2{
                            background: #f0ad4e;
							color:#fff !important;
                        }
						.day_3{
                            background: #f0ad4e;
							color:#fff !important;
                        }
						.day_4{
                            background: #f0ad4e;
							color:#fff !important;
                        }
						.day_5{
                            background: #f0ad4e;
							color:#fff !important;
                        }
						.day_6{
                            background: #f0ad4e;
							color:#fff !important;
                        }
                        .color_gray{
                                padding: 14px;
    background: gray;
    color: #fff !important;
    font-size: 22px !important;
                        }
                        .color_red{
                                padding: 14px;
    background: #337ab7;
    color: #fff !important;
    font-size: 22px !important;
                        }
                        .color_orange{
                            background: #f8c75e;
                            padding: 14px;color: #fff !important;
    font-size: 22px !important;
                        }
                        .color_green{
                            background: #4ea36f;
                            padding: 14px;color: #fff !important;
    font-size: 22px !important;
                        }
                        .color_sun{
                            background: #dd4b39;
                            padding: 14px;color: #fff !important;
    font-size: 22px !important;
                        }
                        .color_gray1{
                                
    background: gray;
   padding: 33px;
    padding-top: 0px;
    padding-bottom: 0px;
                        }
                        .color_red1{
                                
    background: #337ab7;
  padding: 33px;
    padding-top: 0px;
    padding-bottom: 0px;
                        }
                        .color_orange1{
                            background: #f8c75e;
                            padding: 33px;
    padding-top: 0px;
    padding-bottom: 0px;
                        }
                        .color_green1{
                            background: #4ea36f;
                            padding: 33px;
    padding-top: 0px;
    padding-bottom: 0px;
                        }
                        .color_sun1{
                            background: #dd4b39;
                            padding: 33px;
    padding-top: 0px;
    padding-bottom: 0px;
                        }
						
                        .ac_calss{ background: #333;}
.ac_calss a { color:#fff;  text-decoration: none;}
			
        </style>
<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="../index.php"><i class="fa fa-home"></i>Home</a></li>
            <li><a href="attendance.php?p=1">Manage Attendance</a></li>
            <li class="active">Monthly Attendance</li>
          </ol>
        </section>
        <section class="content-header">
            <h1>Monthly Attendance </h1>
            

            
        </section>
          
          <?php
        $resultA['2014-11-02']=''; 
        $a_date = $_REQUEST['s_date'];
        $emp_sno = $_REQUEST['emp'];
        $emp_code = $_REQUEST['emp_code'];
        $name='';
          $qry4ddc ="select * from employee where sno ='".$emp_sno."' ";	
			$rs4ddc = mysql_query($qry4ddc, $db) or die (mysql_error($db));
			while ($row_data = mysql_fetch_array($rs4ddc)) {
				$name 		 = $row_data['name'];
                        }
          
          ?>
        <section class="leave-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i> Employee Name:- <?php echo $name;?>
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                       <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body" style="display: block;">
                    <div class="al-table-4">
                    	<?php
                        
                        
                    $ad1 =explode('-', $a_date);
                    $a_to = date('d');
                    $next_month1 = date("Y-m-d", strtotime("$a_date +1 month")); 
                    $prev_month1 = date("Y-m-d", strtotime("$a_date -1 month")); 
                    $prev_month_1 = date("d-M-Y", strtotime("$prev_month1")); 
                    $next_month_1 = date("d-M-Y", strtotime("$next_month1")); 
                    $a_date_33 = date("d-M-Y", strtotime("$a_date")); 
                    $da = date("Y-m-t", strtotime($a_date));
                    $ad =explode('-', $da);
                    $cal_last_date = $ad['2'];
                    //echo ceil($cal_last_date/7);
                    echo "<table style='width:100%;'>";
                    echo "<tr><td colspan='2' style='background:#4ea36f;color:#fff;'><a href='emp_calendar.php?s_date=$prev_month1&emp=$emp_sno&emp_code=$emp_code' style='color:#fff; font-weight:bold;'>".$prev_month_1."</a></td><td style='background:#f8c75e; color:#fff; font-weight:bold; font-size:22px;' colspan='3'>".$a_date_33."</td><td colspan='2' style='background:#eb5850;color:#fff;'><a href='emp_calendar.php?s_date=$next_month1&emp=$emp_sno&emp_code=$emp_code' style='color:#fff; font-weight:bold;'>".$next_month_1."</a></td></tr>";

function draw_calendar($month,$year,$resultA,$a_date,$emp_sno,$emp_code)
{ 
//    $a_date="2018-06-01";
 $ad1 =explode('-', $a_date);
$to_day = date('d');
  /* draw table */
  $calendar = '';
//  $calendar = '<table cellpadding="0" cellspacing="0" class="calendar">';

  /* table headings */
  $headings = array('Sun','Mon','Tue','Wed','Thu','Fri','Sat');
  $calendar.= '<tr class="calendar-row"><td class="calendar-day-head">'.implode('</td><td class="calendar-day-head">',$headings).'</td></tr>';

  /* days and weeks vars now ... */
  $running_day = date('w',mktime(0,0,0,$month,1,$year));
  $days_in_month = date('t',mktime(0,0,0,$month,1,$year));
  $days_in_this_week = 1;
  $day_counter = 0;
     $total_day =date("t", strtotime($a_date));
    for($pp=0;$pp<$total_day;$pp++){
       $t_date = date('Y-m-d', strtotime('+'.$pp.' day', strtotime($a_date)));
            if(date('l',strtotime($t_date)) == 'Sunday')
            { 
                $sun_day[] = date('d', strtotime($t_date));
            } 
    }
//    print_r($sun_day);
//--------------------SQL Query-----------------
		$company_id =$_SESSION['company_id'];
		$month=date('Y-m',strtotime("$a_date")) ;
		$aaa="(s_date like '%" . $month . "%')";
		
 global $conn;
	$qrytrans="select * from `leave` where company_id='".$company_id."' and $aaa order by id DESC";              
	$rstr = mysqli_query($conn ,$qrytrans) or die (mysqli_error($conn));
	while($rowtrans = mysqli_fetch_assoc($rstr)){
		$start = strtotime($rowtrans['s_date']);
		$end = strtotime($rowtrans['e_date']);
		// Loop through each day between start and end
		for ($date = $start; $date <= $end; $date = strtotime("+1 day", $date)) {
			$ho_day[] = date('d', $date); // store day (e.g., 01, 02, ..., 31)
		}
     }
	 
// $qrytrans="select * from `leave` where company_id='".$company_id."' and $aaa order by id DESC";              
   // $rstr = mysql_query($qrytrans) or die (mysql_error($db));
   // while($rowtrans = mysql_fetch_assoc($rstr))
     // {
       // $ho_day[]=date('d',strtotime($rowtrans['s_date'])); 
     // }
	 
	 
	 
	 
//     print_r($ho_day);
     $qrytrans="select * from `request_leave_data` where emp_id='".$emp_sno."' and $aaa order by sno DESC";              
    $rstr = mysql_query($qrytrans) or die (mysql_error($db));
    while($rowtrans = mysql_fetch_assoc($rstr))
      {
        $leav_day[]=date('d',strtotime($rowtrans['s_date'])); 
      }
     $qrytrans="select * from `attendance` where empid='".$emp_code."' and date like '%" . $month . "%' order by id DESC";              
    $rstr = mysql_query($qrytrans) or die (mysql_error($db));
    while($rowtrans = mysql_fetch_assoc($rstr))
      {
        $pre_day[]=date('d',strtotime($rowtrans['date'])); 
      }
//       print_r($pre_day);
//--------------------SQL Query-----------------

  /* row for week one */
  $calendar.= '<tr class="calendar-row">';

  /* print "blank" days until the first of the current week */
  for($x = 0; $x < $running_day; $x++):
    $calendar.= '<td class="calendar-day-np">&nbsp;</td>';
    $days_in_this_week++;
  endfor;

  /* keep going with days.... */
  for($list_day = 1; $list_day <= $days_in_month; $list_day++):
    $calendar.= '<td class="calendar-day">';
      /* add in the day number */
  $aa='';
      if($list_day == $to_day) { $aa ='ac_date';  }
        $date_r = $ad1['0']."-".$ad1['1']."-".sprintf("%02d", $list_day);;
//      $page_day_url = "dsf".$date_r;
      $page_day_url = "#";
      if (in_array($list_day,$ho_day)){
          $aa_11 ="color_gray";
      }
      elseif (in_array($list_day,$leav_day)){
                 $aa_11="color_orange";
            }
      elseif (in_array($list_day,$pre_day)){
                 $aa_11="color_green";
            }
      elseif (in_array($list_day,$sun_day)){
                 $aa_11="color_sun";
            }
            else{
          $aa_11="color_red";
      } 
      $calendar.= '<div class="day-number '.$aa_11.'"><a href="'.$page_day_url.'">'.$list_day.'</a></div>';

        $date=date('Y-m-d',mktime(0,0,0,$month,$list_day,$year));

        $tdHTML='';        
        if(isset($resultA[$date])) $tdHTML=$resultA[$date];

      $calendar.=$tdHTML;      

    $calendar.= '</td>';

    if($running_day == 6):
      $calendar.= '</tr>';
      if(($day_counter+1) != $days_in_month):
        $calendar.= '<tr class="calendar-row">';
      endif;
      $running_day = -1;
      $days_in_this_week = 0;
    endif;
    $days_in_this_week++; $running_day++; $day_counter++;
  endfor;

  /* finish the rest of the days in the week */
  if($days_in_this_week < 8):
    for($x = 1; $x <= (8 - $days_in_this_week); $x++):
      $calendar.= '<td class="calendar-day-np">&nbsp;</td>';
    endfor;
  endif;

  /* final row */
  $calendar.= '</tr>';

  /* end the table */
  $calendar.= '';
//  $calendar.= '</table>';

  /* all done, return result */
  return $calendar;
}
//$a_date ='2018-10-01';
 $ad1 =explode('-', $a_date);
// print_r($ad1);
// echo "KKR";
// echo $ad1[1];
// echo $ad1[0];
// print_r($resultA);
// echo $a_date;
     echo draw_calendar($ad1[1],$ad1[0],$resultA,$a_date,$emp_sno,$emp_code);    
     echo "</table>";
 
                        ?> 
                        <table class="pull-right">
                            <tr>
                                <th><span class="color_gray1"></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th> 
                                <th>Holiday</th> 
                            </tr>
                            <tr>
                                <th><span class="color_orange1"></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th> 
                                <th>Leave</th> 
                            </tr>
                            <tr>
                                <th><span class="color_green1"></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th> 
                                <th>Present</th>  
                            </tr>
                            <tr>
                                <th><span class="color_sun1"></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th> 
                                <th>Sunday</th> 
                            </tr>
                            <tr>
                                <th><span class="color_red1"></span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th> 
                                <th>Absent</th> 
                            </tr>                             
                        </table>
                        <div class="clearfix"></div>
                    </div>			 
                  </div>
                </div>
                <!--END SAMPLE TABLE PORTLET-->
              </div>
            </div>
          </div>
        </section>
      </div> 
<?php include_once("footer.php"); ?>
 
</body>
</html>

<?php } ?>