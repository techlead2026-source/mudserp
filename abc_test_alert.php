<?php
require_once('config.php');
echo $time = date('H:i:s');
$evening_login1 = "00:00:00";
$evening_login2 = "00:30:00";
function send_login_sms($api,$username,$password,$sender,$number,$msg){
    $number = urlencode($number);
    $msg = urlencode($msg);
    $api = str_replace("[@username]",$username,$api);
    $api = str_replace("[@password]",$password,$api);
    $api = str_replace("[@sender]",$sender,$api);
    $api = str_replace("[@number]",$number,$api);
    $api = str_replace("[@msg]",$msg,$api);
   echo $url=$api;
//    $aa=file_get_contents($url);
}
function get_exp($company_id,$partner_id,$e_date,$db){
    $qrydist21="select * from licence_info where company_id='$company_id' and partner_id='$partner_id' and date(acc_exp)<='$e_date'";
    $rsdist21 = mysql_query($qrydist21) or die (mysql_error($db)); 
    $mail_d="Yes";
    while($row_l1 = mysql_fetch_assoc($rsdist21))
    {
         $mail_d="No";
    }
    return $mail_d;
} 
if(($time >= $evening_login1) && ($time < $evening_login2)) 
{
  $brand_array='';
    $company_array='';
    $qrytra="select brand_name,partner_id from partners";
    $rstr = mysql_query($qrytra) or die (mysql_error($db));
    while($rst = mysql_fetch_assoc($rstr))
    {
        $rst1 =$rst['partner_id'];
        $rst2 =$rst['brand_name'];
        $brand_array[$rst1]=$rst2;
    } 
    $qrytra="select r_type,company_id from user where level='admin'";
    $rstr = mysql_query($qrytra) or die (mysql_error($db));
    while($rst = mysql_fetch_assoc($rstr))
    {
        $rst1 =$rst['company_id'];
        $rst2 =$rst['r_type'];
        $company_array[$rst1]=$rst2;
    } 
    $date =date("Y-m-d",strtotime("-1 days"));
    $qrydist2="select * from user where level not in ('superadmin','partner') and user_status='Active' and last_login_time !='0000-00-00 00:00:0' and  date(last_login_time)<='$date'";
   $rsdist2 = mysql_query($qrydist2) or die (mysql_error($db)); 
   while($row_l = mysql_fetch_assoc($rsdist2))
   {
       $mail_send='No';
       if($row_l['level']  =='admin'){
            $company_id =$row_l['company_id'];  
           $partner_id =$row_l['r_type']; 
   //        $mail_send='Yes';
          $mail_send = get_exp($company_id,$partner_id,$date,$db);

            $brand_name_= $brand_array[$partner_id] ; 
       }else if($row_l['level'] == 'partner'){
           $mail_send='Yes';
            $partner_id =$row_l['userid']; 
           $brand_name_= $brand_array[$partner_id] ; 
       }
       else{
           $mail_send='Yes';
           $company_id =$row_l['company_id'];  
           $partner_id= $company_array[$company_id] ;
           $brand_name_= $brand_array[$partner_id] ; 
       }
   //    echo "Mail Type :".$mail_send;
       if($mail_send='Yes'){
            if(!$brand_name_){
               $brand_name_='BORG SUITE';  
             }


             $mobile =$row_l['mobile'];
             $emp_email =$row_l['email'];
             $l_company1 =$row_l['company'];
             $l_name =$row_l['name'];
             $l_data =date("Y-m-d",strtotime($row_l['last_login_time']));
             if($l_data ==$date){
                 $d_cnt = "Today";
             }else{
                 $now = time(); 
                 $your_date = strtotime($l_data);
                 $datediff = $now - $your_date;
                 $day_cnt= round($datediff / (60 * 60 * 24)); 
                 $day_cnt =$day_cnt-1;
                $d_cnt ="From last ".$day_cnt." Days"; 
             }
              $abc_style_td="style='border-top: 1px solid #ddd;'";
                         $subject = "$l_name - $brand_name_ Login Notice";

                         $message = '<br><p class="MsoNormal"><span style="font-size:12.0pt;line-height:115%;font-family:
         &quot;Arial&quot;,&quot;sans-serif&quot;">Dear Patron,<o:p></o:p></span></p><p class="MsoNormal"><span style="font-size:12.0pt;line-height:115%;font-family:
         &quot;Arial&quot;,&quot;sans-serif&quot;"><o:p>&nbsp;</o:p></span></p><p class="MsoNormal"><b><span style="font-size:12.0pt;line-height:115%;
         font-family:&quot;Arial&quot;,&quot;sans-serif&quot;">We Noticed That You have not logged in your
         account '.$d_cnt.'.<o:p></o:p></span></b></p><p class="MsoNormal"><span style="font-size:12.0pt;line-height:115%;font-family:
         &quot;Arial&quot;,&quot;sans-serif&quot;">We appreciate your queries if any. Do reach out to us. We
         are here to help you.<o:p></o:p></span></p><p class="MsoNormal"><span style="font-size:12.0pt;line-height:115%;font-family:
         &quot;Arial&quot;,&quot;sans-serif&quot;"><o:p>&nbsp;</o:p></span></p><p class="MsoNormal"><span style="font-size:12.0pt;line-height:115%;font-family:
         &quot;Arial&quot;,&quot;sans-serif&quot;">Warm Regards<o:p></o:p></span></p><p>
         </p><p class="MsoNormal"><span style="font-size:12.0pt;line-height:115%;font-family:
         &quot;Arial&quot;,&quot;sans-serif&quot;">Team – Product Management<o:p></o:p></span></p><br>';
         if($brand_name_ =='BORG SUITE'){
             $message = str_replace("#mail_data", $message, $a_temp_message);
         } 
         else{
             $message = str_replace("#mail_data", $message, $a_temp_message1); 
             $message = str_replace("#Company_name", $brand_name_, $message);   
         }
          $from_email="no-reply@borgsoftware.com"; 
          $l_company1 =$brand_name_;
   //       echo $subject;
          if($emp_email){
               echo $message;
               echo $emp_email;
//                         curl_mail($message,$subject,$emp_email,$from_email,$l_company1);
   //                      usleep(100);
          }
           $qry_partner="SELECT * from partners where partner_id='".$partner_id."'";
             $rs_partner=mysql_query($qry_partner, $db);
             $row_partner=mysql_fetch_array($rs_partner);
             $username=$row_partner['sms_userid'];
             $password=$row_partner['sms_password'];
             $sender=$row_partner['sms_senderid'];
           $api=$row_partner['sms_api'];
       $message1="Dear Patron, We Noticed That You have not logged in your account  $d_cnt. We appreciate your queries if any. Do reach out to us. We are here to help you. Team – $brand_name_";
   //                   
                       if($mobile){
                            echo $mobile;
                           echo $message1;
                           send_login_sms($api,$username,$password,$sender,$mobile,$message1);

                       }
                       usleep(100);
                       $api=$username=$password=$sender=$mobile=$message1=$message=$subject=$emp_email='';
       }

   }
}