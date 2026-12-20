<?php
include_once('chklogin.php');
     if ($val==1)
     {
         $company_id =$_SESSION['company_id'];
$aaa =  "company='".$_SESSION['company']."'";  
//$aaa =  "company=''";  
$Use_Title = 1;
$now_date = DATE('m-d-Y H:i');
    $title = "Employee Attendance List";
   $file_type = "vnd.ms-excel";
   $file_ending = "xls";
   HEADER("Content-Type: application/$file_type");
   HEADER("Content-Disposition: attachment; filename=Employee_Attendance.$file_ending");
   HEADER("Pragma: no-cache");
   HEADER("Expires: 0"); 
    $data_array =array();
            $ho_day = array();
        $s_months = $_REQUEST['s_months'];  
        $s_year = $_REQUEST['s_year'];  
        $att_date = $s_year."-".$s_months."-01";  
   $a_date =$att_date; //DATE('Y-m-d');
   $a_date1 =$att_date; //DATE('Y-m')."-01";
   $att_date =$a_date1;
    $month_date=date('Y-m-01',strtotime("$att_date")) ;
    $month=date('Y-m',strtotime("$att_date")) ;
    $total_day =date("t", strtotime($month_date));
     for($pp=0;$pp<$total_day;$pp++){
        $t_date = date('Y-m-d', strtotime('+'.$pp.' day', strtotime($month_date)));
             if(date('l',strtotime($t_date)) == 'Sunday')
             { 
//                        echo $t_date.">>Sunday==";
                   $data_array[] = "Sunday";
             }else{
                 $data_array[] = date('d', strtotime($t_date));
             }
     }
     $aaa22="company='".$_SESSION['company']."'";
     $Punch_in="10:00";
     $Punch_out="18:00";
    $qrytrans="select * from public_settings where ".$aaa22;  //	
        $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
        while ($rowtrans = mysql_fetch_array($rstrans)){
            $Punch_in=$rowtrans['Punch_in'];
            $Punch_out=$rowtrans['Punch_out'];
        }
      $aaa1="s_date like '%" . $month . "%'";
       $qrytrans="select * from `leave` where company_id='".$company_id."' and $aaa1 order by id DESC";              
         $rstr = mysql_query($qrytrans) or die (mysql_error($db));
         while($rowtrans = mysql_fetch_assoc($rstr))
           {
             $ho_day[]=date('d',strtotime($rowtrans['s_date'])); 
           }
           
             $people = array_diff($data_array, $ho_day);
//             print_r($ho_day);
//             echo "<br>";
//             print_r($data_array);  echo "<br>";  echo "<br>";
        $qrytrans="select * from employee where ".$aaa;
        $result1=  mysql_query($qrytrans);  
         $a = mysql_num_rows($result1);	  
         $result1 = mysql_query($qrytrans, $db) or die (mysql_error($db));
        echo " \t \t \t";
        $total_day =date("t", strtotime($a_date));
        for($pp=0;$pp<$total_day;$pp++){
           $t_date = date('d M Y', strtotime('+'.$pp.' day', strtotime($a_date1)));
           echo "$t_date \t $t_date \t";
        }
        echo "  \n";
        echo "S.No" ."\t". "Employee Code/ID" ."\t". "Name \t PUNCH-IN \t PUNCH-Out \t PUNCH-IN \t PUNCH-Out \t PUNCH-IN \t PUNCH-Out \t PUNCH-IN \t PUNCH-Out \t PUNCH-IN \t PUNCH-Out \t PUNCH-IN \t PUNCH-Out \t PUNCH-IN \t PUNCH-Out \t PUNCH-IN \t PUNCH-Out \t PUNCH-IN \t PUNCH-Out \t PUNCH-IN \t PUNCH-Out \t PUNCH-IN \t PUNCH-Out \t PUNCH-IN \t PUNCH-Out \t PUNCH-IN \t PUNCH-Out \t PUNCH-IN \t PUNCH-Out \t PUNCH-IN \t PUNCH-Out \t PUNCH-IN \t PUNCH-Out \t PUNCH-IN \t PUNCH-Out \t PUNCH-IN \t PUNCH-Out \t PUNCH-IN \t PUNCH-Out \t PUNCH-IN \t PUNCH-Out \t PUNCH-IN \t PUNCH-Out \t PUNCH-IN \t PUNCH-Out \t PUNCH-IN \t PUNCH-Out \t PUNCH-IN \t PUNCH-Out \t PUNCH-IN \t PUNCH-Out \t PUNCH-IN \t PUNCH-Out \t PUNCH-IN \t PUNCH-Out \t PUNCH-IN \t PUNCH-Out \t PUNCH-IN \t PUNCH-Out \t PUNCH-IN \t PUNCH-Out \t PUNCH-IN \t PUNCH-Out  \n";
      while ($rowtrans = mysql_fetch_array($result1))
        {  
          echo $rowtrans['sno']."\t".$rowtrans['eid']."\t".$rowtrans['name'];
           for($pp2=0;$pp2<$total_day;$pp2++){
               
                
                $d_cnt =$pp2+1;
               
              if (in_array($d_cnt, $ho_day))
                {
                  echo "\tH\tH";
                }else{
                    if($data_array[$pp2] =='Sunday'){
                        echo "\tSUN\tSUN";
                    }else{
                         echo "\t$Punch_in\t$Punch_out";
                    }
                }
	
           }echo "\n";
        }
 
   }
   ?>