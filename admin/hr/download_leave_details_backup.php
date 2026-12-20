<?php
include_once('chklogin.php');
     if ($val==1)
     {

$Use_Title = 1;
//define date for title: EDIT this to create the time-format you need
$now_date = DATE('m-d-Y H:i');
//define title for .doc or .xls file: EDIT this if you want
    $title = "Leave Calendar Details";
//if this parameter is included ($w=1), file returned will be in word format ('.doc')
//if parameter is not included, file returned will be in excel format ('.xls')

   $file_type = "vnd.ms-excel";
   $file_ending = "xls";
//header info for browser: determines file type ('.doc' or '.xls')
   HEADER("Content-Type: application/$file_type");
   HEADER("Content-Disposition: attachment; filename=Leave_Details .$file_ending");
   HEADER("Pragma: no-cache");
   HEADER("Expires: 0");
//$date_c = date('Y-m');
//        $date_c2 = date('Y-m-d');
$aaa = "eid like '%" . $_GET['empcode'] . "%' and company='" . $_SESSION['company'] . "'";
    $date_c = $_GET['year']."-".$_GET['month']; //date('Y-m');
     $a_date = $_GET['year']."-".$_GET['month']."-".date('d');
    $date_c2 =date("Y-m-t", strtotime($a_date));
    
    echo ' <table class="table table-border"  >
                         <tr>
                             <th rowspan="2">sno</th>
                            <th rowspan="2">Emp.Id</th>
                            <th rowspan="2">Employee Name</th>
                            <th colspan="6">Opening Balance</th>
                            <th colspan="6">Leave Availed</th>
                            <th colspan="6">Closing Balance</th> 
                        </tr>
                        <tr class="te"> 
                            <th>cl</th><th>pl</th><th>sl</th><th>lwp</th><th>pal</th><th>mal</th> 
                            <th>cl</th><th>pl</th><th>sl</th><th>lwp</th><th>pal</th><th>mal</th> 
                            <th>cl</th><th>pl</th><th>sl</th><th>lwp</th><th>pal</th><th>mal</th> 
                        </tr>';
  $qrytrans="select * from `employee` where ".$aaa." order by sno desc ";
						 $rstrans = $conn->query($qrytrans);
                                                    $i=1;  
							$o=0;
                                                    while ($rowtrans = $rstrans->fetch_assoc())
							{ 
                                                                $re_days=0; 
                                                                $emp_id = $rowtrans['sno'];
                                                                $cl = $pl = $sl = $lwp = $pal = $mal =0;
                                                                $cl_dr = $pl_dr = $sl_dr = $lwp_dr = $pal_dr = $mal_dr =0;
                                                                
                                                                $qrytran_2="select * from `leave_details` where emp_id ='$emp_id' and date(leave_months)<='$date_c2'";
                                                                 $rstran_s2 = $conn->query($qrytran_2);
                                                                 while ($row2 = $rstran_s2->fetch_assoc()) { 
                                                                     $cl +=$row2['cl_cr']; 
                                                                     $pl +=$row2['pl_cr']; 
                                                                     $sl +=$row2['sl_cr']; 
                                                                     $lwp +=$row2['lwp_cr']; 
                                                                     $pal +=$row2['pal_cr']; 
                                                                     $mal +=$row2['mal_cr']; 
                                                                    } 
                                                                   $qrytran_1="select * from `leave_details` where emp_id ='$emp_id' and leave_months like '%$date_c%'";
                                                                 $rstran_s1 = $conn->query($qrytran_1);
                                                                 while ($row1 = $rstran_s1->fetch_assoc()) { 
                                                                     $cl_dr +=$row1['cl_dr']; 
                                                                     $pl_dr +=$row1['pl_dr']; 
                                                                     $sl_dr +=$row1['sl_dr']; 
                                                                     $lwp_dr +=$row1['lwp_dr']; 
                                                                     $pal_dr +=$row1['pal_dr']; 
                                                                     $mal_dr +=$row1['mal_dr']; 
                                                                    } 
                                                                //echo $total_dr = current_leave($rowtrans['eid'],$date_c,'pl_dr');
								//echo $name;
								$j++;
								echo '<tr id="row'.$j.'">';
								echo '<td>'.$i.'</td>';								
							    echo '<td>'.$rowtrans['eid'].'</td>';
							    echo '<td>'.$rowtrans['name'].'</td>'; 
							    echo '<td>'.$cl.'</td>'; 
							    echo '<td>'.$pl.'</td>'; 
							    echo '<td>'.$sl.'</td>'; 
							    echo '<td>'.$lwp.'</td>'; 
							    echo '<td>'.$pal.'</td>'; 
							    echo '<td>'.$mal.'</td>';  
							    echo '<td>'.$cl_dr.'</td>'; 
							    echo '<td>'.$pl_dr.'</td>'; 
							    echo '<td>'.$sl_dr.'</td>'; 
							    echo '<td>'.$lwp_dr.'</td>'; 
							    echo '<td>'.$pal_dr.'</td>'; 
							    echo '<td>'.$mal_dr.'</td>';
                                                            $cl_p =$cl-$cl_dr;
                                                            $pl_p=$pl-$pl_dr;
                                                            $sl_p= $sl-$sl_dr;
                                                            $lwp_p= $lwp-$lwp_dr;
                                                            $pal_p= $pal-$pal_dr;
                                                            $mal_p=  $mal-$mal_dr ;                                                            
                                                             echo '<td>'.$cl_p.'</td>'; 
							    echo '<td>'.$pl_p.'</td>'; 
							    echo '<td>'.$sl_p.'</td>'; 
							    echo '<td>'.$lwp_p.'</td>'; 
							    echo '<td>'.$pal_p.'</td>'; 
							    echo '<td>'.$mal_p.'</td>';  
                                                            
							   
                                                            echo '</tr>';
								$i++;
							}
                                                        echo "</table>";
     }
                                                        