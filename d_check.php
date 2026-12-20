<?php
$week_start = strtotime('last Sunday', time());
$week_end = strtotime('next Sunday', time());

$month_start = strtotime('first day of this month', time());
$month_end = strtotime('last day of this month', time());

$year_start = strtotime('first day of January', time());
$year_end = strtotime('last day of December', time());

echo date('D, M jS Y', $week_start).'<br/>';
echo date('D, M jS Y', $week_end).'<br/>';

echo date('D, M jS Y', $month_start).'<br/>';
echo date('D, M jS Y', $month_end).'<br/>';

echo date('D, M jS Y', $year_start).'<br/>';
echo date('D, M jS Y', $year_end).'<br/>';
/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
echo "=====================<br>";
echo $a_date = "2018-4-01";
echo date("Y-m-t", strtotime($a_date));
echo "<br>";
echo "<br>ff";
echo date("t", strtotime($a_date));
echo "<br>ff";
echo "<br>";
echo "<br>";
$partner_url='KKTest';
                        $message_acc='Dear Customer, Kindly renew your '.$partner_url.' Account to enjoy managed business with better growth & accomplish expected business results.Team-'.$partner_url.'. Thanks';
                        
                        echo "<br>";
                        echo "<br>";
                        echo "<br>";
//                        echo $message_acc;
                        $text="88261174, 8826117404, 882611740405, 8826117404666669";
$ppp= "/[0-9]{7,17}/";
if (!empty($text)) {
  $res = preg_match_all(
   $ppp,
    $text,
    $matches
  );
  }
  echo "<pre>";
  print_r($matches);
  echo "</pre>";
$i=0;
foreach(array_unique($matches[0]) as $num) 
{
echo $num = substr($num, -13)."<br>";
  if ($i==0)
       {
           $numc.=$num;
       }
       else
       {
           $numc.=','.$num;
       }
       $i++;
}
echo  $numc;

echo "KRRRRRRRR<br>";
$month_n=9;
echo date('F', mktime(0, 0, 0, $month_n, 10));
echo "KRRRRRRRR<br>";
$months = 10;  
$years=2018;                                      
//echo $monthName = date("F", mktime(0, 0, 0, $months));
echo $monthName = date("F", mktime(0, 0, 0, $months));
echo $fromdt=date('Y-m-01 ',strtotime("First Day Of  $monthName $years")) ;
$todt=date('Y-m-d ',strtotime("Last Day of $monthName $years"));
$a_date = "2009-11-23";
$todt= date("Y-m-t", strtotime($fromdt));

$num_sundays=0;                
for ($i = 0; $i < ((strtotime($todt) - strtotime($fromdt)) / 86400); $i++)
{
    if(date('l',strtotime($fromdt) + ($i * 86400)) == 'Sunday')
    {
            $num_sundays++;
    }    
}
echo "Total Count is: ".$num_sundays;
?>
 
<form action="array_check_post.php" method="post">
    <select  name="chk[]" id="ads_ans" onchange="get_data(this)" multiple="" >
                <?php echo "<option data-amt='' value='' >Please Select</option>"; ?>
                <?php echo "<option data-amt='' value='sdfsdf' >Please Select</option>"; ?>
                <?php echo "<option data-amt='' value='sdfsdf2' >Please Select</option>"; ?>
                <?php echo "<option data-amt='' value='sdfsdf23' >Please Select</option>"; ?>
                <?php echo "<option data-amt='' value='sdfsdf235' >Please Select</option>"; ?>
                
            </select>
    <input type="submit" name="submit" value="submit" />
</form>