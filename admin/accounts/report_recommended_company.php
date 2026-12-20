<!DOCTYPE html>
<?php
include_once('chklogin.php');
if ($val == 1) {

visited($_SERVER['REMOTE_ADDR'], 'Visited:Account Manager/Recommended Report/Company At A Glance Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	 	 
// BEGIN select reports type
  $qry_report="select id,type from acc_report_type";
  $rs_report = mysql_query($qry_report) or die (mysql_error($db));
  $report_type='<option value="">Select Report Type</option>';
   while($row_report = mysql_fetch_assoc($rs_report))
   {
	 $report_type.='<option value="'.$row_report['id'].'">'.$row_report['type'].'</option>';
   }
// END select reports type
	if(isset($_POST['submit']))
	{
	$yr = $_POST['e_year'];
	$pyr = $_POST['s_year'];
	}
	else
	{
     $yr1 = date("Y");
	 $month = date("m");
	 
	 if($month <= 3)
	 {
	 $pyr = $yr1 -1;
	 $yr = $pyr+1;
	 }
	elseif($month > 3)
	{
	$pyr = $yr1;
	$yr = $pyr +1;
	}
	}	
	
	if(isset($_POST['submit1']))
	{
	$yer = $_POST['year'];
	$moth = $_POST['month'];
		if($_POST['month']=='Jan')
		{
		$mth = '01';
		}
		elseif($_POST['month']=='Feb')
		{
		$mth = '02';
		}
		elseif($_POST['month']=='Mar')
		{
		$mth = '03';
		}
		elseif($_POST['month']=='Apr')
		{
		$mth = '04';
		}
		elseif($_POST['month']=='May')
		{
		$mth = '05';
		}
		elseif($_POST['month']=='Jun')
		{
		$mth = '06';
		}
		elseif($_POST['month']=='Jul')
		{
		$mth = '07';
		}
		elseif($_POST['month']=='Aug')
		{
		$mth = '08';
		}
		elseif($_POST['month']=='Sep')
		{
		$mth = '09';
		}
		elseif($_POST['month']=='Oct')
		{
		$mth = '10';
		}
		elseif($_POST['month']=='Nov')
		{
		$mth = '11';
		}
		elseif($_POST['month']=='Dec')
		{
		$mth = '12';
		}
	}
	else
	{
	$yer = date("Y");
	$mth = date("m");
	$moth = date("M");
	}
	
	//for funnel chart
	$rowwebt = 0;
	$cusweb = "select name from customer where source='Web Search' and company='".$_SESSION['company']."'";
	$custweb = mysql_query($cusweb, $db) or die (mysql_error($db));
	
	while ($custmweb = mysql_fetch_array($custweb))
	{
		$qryweb="select sum(total) as total from sales where year(p_date)='".$yer."' and month(p_date)='".$mth."' and customer='".$custmweb['name']."' and company='".$_SESSION['company']."'";
      $rstweb = mysql_query($qryweb, $db) or die (mysql_error($db));
      $rowweb = mysql_fetch_assoc($rstweb);
	  $rowwebt += $rowweb['total'];
	  
	}
	
	
	$rowchant = 0;
	$cuschan = "select name from customer where source='TV Media' and company='".$_SESSION['company']."'";
	$custchan = mysql_query($cuschan, $db) or die (mysql_error($db));
	
	while ($custmchan = mysql_fetch_array($custchan))
	{
	$qrychan="select sum(total) as total from sales where year(p_date)='".$yer."' and month(p_date)='".$mth."' and customer='".$custmchan['name']."' and company='".$_SESSION['company']."'";
      $rstchan = mysql_query($qrychan, $db) or die (mysql_error($db));
      $rowchan = mysql_fetch_assoc($rstchan);
	  $rowchant += $rowchan['total'];
	} 
	
	
	
	$rowreft = 0;
	$cusref = "select name from customer where source='Referral' and company='".$_SESSION['company']."'";
	$custref = mysql_query($cusref, $db) or die (mysql_error($db));
	
	while ($custmref = mysql_fetch_array($custref))
	{
	  $qryref="select sum(total) as total from sales where year(p_date)='".$yer."' and month(p_date)='".$mth."' and customer='".$custmref['name']."' and company='".$_SESSION['company']."'";
      $rstref = mysql_query($qryref, $db) or die (mysql_error($db));
      $rowref = mysql_fetch_assoc($rstref);
	  $rowreft += $rowref['total'];
	  
	} 
	//echo $rowreft; 
	  
	$rowcolt = 0;
	$cuscol = "select name from customer where source='Cold Calling' and company='".$_SESSION['company']."'";
	$custcol = mysql_query($cuscol, $db) or die (mysql_error($db));
	
	while ($custmcol = mysql_fetch_array($custcol))
	{
	  $qrycol="select sum(total) as total from sales where year(p_date)='".$yer."' and month(p_date)='".$mth."' and customer='".$custmcol['name']."' and company='".$_SESSION['company']."'";
      $rstcol = mysql_query($qrycol, $db) or die (mysql_error($db));
      $rowcol = mysql_fetch_assoc($rstcol);
	  $rowcolt += $rowcol['total'];
	  
	}
	//echo $rowcolt; 
	$rowchatt = 0;
	$cuschat = "select name from customer where source='Chat' and company='".$_SESSION['company']."'";
	$custchat = mysql_query($cuschat, $db) or die (mysql_error($db));
	
	while ($custmchat = mysql_fetch_array($custchat))
	{
	  $qrychat="select sum(total) as total from sales where year(p_date)='".$yer."' and month(p_date)='".$mth."' and customer='".$custmchat['name']."' and company='".$_SESSION['company']."'";
      $rstchat = mysql_query($qrychat, $db) or die (mysql_error($db));
      $rowchat = mysql_fetch_assoc($rstchat);
	  $rowchatt += $rowchat['total'];
	  
	}
	  
	$rowprint = 0;
	$cusprin = "select name from customer where source='Print Media' and company='".$_SESSION['company']."'";
	$custprin = mysql_query($cusprin, $db) or die (mysql_error($db));
	
	while ($custmprin = mysql_fetch_array($custprin))
	{
	  $qryprin="select sum(total) as total from sales where year(p_date)='".$yer."' and month(p_date)='".$mth."' and customer='".$custmprin['name']."' and company='".$_SESSION['company']."'";
      $rstprin = mysql_query($qryprin, $db) or die (mysql_error($db));
      $rowprin = mysql_fetch_assoc($rstprin);
	  $rowprint += $rowprin['total'];
	  
	}
	  
	  
	  $rowmobt = 0;
	$cusmob = "select name from customer where source='Mobile Messaging' and company='".$_SESSION['company']."'";
	$custmob = mysql_query($cusmob, $db) or die (mysql_error($db));
	
	while ($custmmob = mysql_fetch_array($custmob))
	{
	  $qrymob="select sum(total) as total from sales where year(p_date)='".$yer."' and month(p_date)='".$mth."' and customer='".$custmmob['name']."' and company='".$_SESSION['company']."'";
      $rstmob = mysql_query($qrymob, $db) or die (mysql_error($db));
      $rowmob = mysql_fetch_assoc($rstmob);
	  $rowmobt += $rowmob['total'];
	  
	}
	  
	  
	  $rowmasst = 0;
	$cusmass = "select name from customer where source='Mass Mailing' and company='".$_SESSION['company']."'";
	$custmass = mysql_query($cusmass, $db) or die (mysql_error($db));
	
	while ($custmmass = mysql_fetch_array($custmass))
	{
	  $qrymass="select sum(total) as total from sales where year(p_date)='".$yer."' and month(p_date)='".$mth."' and customer='".$custmmass['name']."' and company='".$_SESSION['company']."'";
      $rstmass = mysql_query($qrymass, $db) or die (mysql_error($db));
      $rowmass = mysql_fetch_assoc($rstmass);
	  $rowmasst += $rowmass['total'];
	  
	}
	  
	  
	  $rowotht = 0;
	$cusoth = "select name from customer where source='Other Source' and company='".$_SESSION['company']."'";
	$custoth = mysql_query($cusoth, $db) or die (mysql_error($db));
	
	while ($custmoth = mysql_fetch_array($custoth))
	{
	  $qryoth="select sum(total) as total from sales where year(p_date)='".$yer."' and month(p_date)='".$mth."' and customer='".$custmoth['name']."' and company='".$_SESSION['company']."'";
      $rstoth = mysql_query($qryoth, $db) or die (mysql_error($db));
      $rowoth = mysql_fetch_assoc($rstoth);
	  $rowotht += $rowoth['total'];
	  
	}
	 
	
	
	
	
	//for bar gragh
	  $qryjans="select sum(total) as jans, sum(paid) as jans1 from sales where year(p_date)='".$yr."' and month(p_date)='01' and company='".$_SESSION['company']."'";
      $rstjans = mysql_query($qryjans, $db) or die (mysql_error($db));
      $rowjans = mysql_fetch_assoc($rstjans);
	  
	  $qryjanp="select sum(total) as janp, sum(paid) as janp1 from purchase where year(p_date)='".$yr."' and month(p_date)='01' and company='".$_SESSION['company']."'";
      $rstjanp = mysql_query($qryjanp, $db) or die (mysql_error($db));
      $rowjanp = mysql_fetch_assoc($rstjanp);
	  
	  $qryjane="select sum(total) as jane from emp_expenses where year(date)='".$yr."' and month(date)='01' and company='".$_SESSION['company']."'";
      $rstjane = mysql_query($qryjane, $db) or die (mysql_error($db));
      $rowjane = mysql_fetch_assoc($rstjane);
	  
	  $qryjansl="select sum(payment) as jansl from salary where year(date)='".$yr."' and month(date)='01' and company='".$_SESSION['company']."'";
      $rstjansl = mysql_query($qryjansl, $db) or die (mysql_error($db));
      $rowjansl = mysql_fetch_assoc($rstjansl);
	  
	  $qryjanb="select sum(payment) as janb, sum(paid) as janbr from borrowing where year(date)='".$yr."' and month(date)='01' and company='".$_SESSION['company']."'";
      $rstjanb = mysql_query($qryjanb, $db) or die (mysql_error($db));
      $rowjanb = mysql_fetch_assoc($rstjanb);
	  $janpr = $rowjans['jans'] - $rowjanp['janp'] - $rowjane['jane'] - $rowjansl['jansl'];
	  //echo $janpr;
	  
	  
	  
	  $qryfebs="select sum(total) as febs, sum(paid) as febs1 from sales where year(p_date)='".$yr."' and month(p_date)='02' and company='".$_SESSION['company']."'";
      $rstfebs = mysql_query($qryfebs, $db) or die (mysql_error($db));
      $rowfebs = mysql_fetch_assoc($rstfebs);
	  
	  $qryfebp="select sum(total) as febp, sum(paid) as febp1 from purchase where year(p_date)='".$yr."' and month(p_date)='02' and company='".$_SESSION['company']."'";
      $rstfebp = mysql_query($qryfebp, $db) or die (mysql_error($db));
      $rowfebp = mysql_fetch_assoc($rstfebp);
	  
	  $qryfebe="select sum(total) as febe from emp_expenses where year(date)='".$yr."' and month(date)='02' and company='".$_SESSION['company']."'";
      $rstfebe = mysql_query($qryfebe, $db) or die (mysql_error($db));
      $rowfebe = mysql_fetch_assoc($rstfebe);
	  
	  $qryfebsl="select sum(payment) as febsl from salary where year(date)='".$yr."' and month(date)='02' and company='".$_SESSION['company']."'";
      $rstfebsl = mysql_query($qryfebsl, $db) or die (mysql_error($db));
      $rowfebsl = mysql_fetch_assoc($rstfebsl);
	  
	  $qryfebb="select sum(payment) as febb, sum(paid) as febbr from borrowing where year(date)='".$yr."' and month(date)='02' and company='".$_SESSION['company']."'";
      $rstfebb = mysql_query($qryfebb, $db) or die (mysql_error($db));
      $rowfebb = mysql_fetch_assoc($rstfebb);
	  $febpr = $rowfebs['febs'] - $rowfebp['febp'] - $rowfebe['febe'] - $rowfebsl['febsl'];
	  
	  
	  $qrymars="select sum(total) as mars, sum(paid) as mars1 from sales where year(p_date)='".$yr."' and month(p_date)='03' and company='".$_SESSION['company']."'";
      $rstmars = mysql_query($qrymars, $db) or die (mysql_error($db));
      $rowmars = mysql_fetch_assoc($rstmars);
	  
	  $qrymarp="select sum(total) as marp, sum(paid) as marp1 from purchase where year(p_date)='".$yr."' and month(p_date)='03' and company='".$_SESSION['company']."'";
      $rstmarp = mysql_query($qrymarp, $db) or die (mysql_error($db));
      $rowmarp = mysql_fetch_assoc($rstmarp);
	  
	  $qrymare="select sum(total) as mare from emp_expenses where year(date)='".$yr."' and month(date)='03' and company='".$_SESSION['company']."'";
      $rstmare = mysql_query($qrymare, $db) or die (mysql_error($db));
      $rowmare = mysql_fetch_assoc($rstmare);
	  
	   $qrymarsl="select sum(payment) as marsl from salary where year(date)='".$yr."' and month(date)='03' and company='".$_SESSION['company']."'";
      $rstmarsl = mysql_query($qrymarsl, $db) or die (mysql_error($db));
      $rowmarsl = mysql_fetch_assoc($rstmarsl);
	  
	  $qrymarb="select sum(payment) as marb, sum(paid) as marbr from borrowing where year(date)='".$yr."' and month(date)='03' and company='".$_SESSION['company']."'";
      $rstmarb = mysql_query($qrymarb, $db) or die (mysql_error($db));
      $rowmarb = mysql_fetch_assoc($rstmarb);
	  $marpr = $rowmars['mars'] - $rowmarp['marp'] - $rowmare['mare'] - $rowmarsl['marsl'];
	  
	  
	  
	  
	  
	  $qryaprs="select sum(total) as aprs, sum(paid) as aprs1 from sales where year(p_date)='".$pyr."' and month(p_date)='04' and company='".$_SESSION['company']."'";
      $rstaprs = mysql_query($qryaprs, $db) or die (mysql_error($db));
      $rowaprs = mysql_fetch_assoc($rstaprs);
	  
	  $qryaprp="select sum(total) as aprp, sum(paid) as aprp1 from purchase where year(p_date)='".$pyr."' and month(p_date)='04' and company='".$_SESSION['company']."'";
      $rstaprp = mysql_query($qryaprp, $db) or die (mysql_error($db));
      $rowaprp = mysql_fetch_assoc($rstaprp);
	  
	  $qryapre="select sum(total) as apre from emp_expenses where year(date)='".$pyr."' and month(date)='04' and company='".$_SESSION['company']."'";
      $rstapre = mysql_query($qryapre, $db) or die (mysql_error($db));
      $rowapre = mysql_fetch_assoc($rstapre);
	  
	   $qryaprsl="select sum(payment) as aprsl from salary where year(date)='". $pyr."' and month(date)='04' and company='".$_SESSION['company']."'";
      $rstaprsl = mysql_query($qryaprsl, $db) or die (mysql_error($db));
      $rowaprsl = mysql_fetch_assoc($rstaprsl);
	  
	  $qryaprb="select sum(payment) as aprb, sum(paid) as aprbr from borrowing where year(date)='". $pyr."' and month(date)='04' and company='".$_SESSION['company']."'";
      $rstaprb = mysql_query($qryaprb, $db) or die (mysql_error($db));
      $rowaprb = mysql_fetch_assoc($rstaprb);
	  $aprpr = $rowaprs['aprs'] - $rowaprp['aprp'] - $rowapre['apre'] - $rowaprsl['aprsl'];
	  
	  
	  
	  
	  
	  $qrymays="select sum(total) as mays, sum(paid) as mays1 from sales where year(p_date)='".$pyr."' and month(p_date)='05' and company='".$_SESSION['company']."'";
      $rstmays = mysql_query($qrymays, $db) or die (mysql_error($db));
      $rowmays = mysql_fetch_assoc($rstmays);
	  
	  $qrymayp="select sum(total) as mayp, sum(paid) as mayp1 from purchase where year(p_date)='".$pyr."' and month(p_date)='05' and company='".$_SESSION['company']."'";
      $rstmayp = mysql_query($qrymayp, $db) or die (mysql_error($db));
      $rowmayp = mysql_fetch_assoc($rstmayp);
	  
	  $qrymaye="select sum(total) as maye from emp_expenses where year(date)='".$pyr."' and month(date)='05' and company='".$_SESSION['company']."'";
      $rstmaye = mysql_query($qrymaye, $db) or die (mysql_error($db));
      $rowmaye = mysql_fetch_assoc($rstmaye);
	  
	  $qrymaysl="select sum(payment) as maysl from salary where year(date)='". $pyr."' and month(date)='05' and company='".$_SESSION['company']."'";
      $rstmaysl = mysql_query($qrymaysl, $db) or die (mysql_error($db));
      $rowmaysl = mysql_fetch_assoc($rstmaysl);
	  
	  $qrymayb="select sum(payment) as mayb, sum(paid) as maybr from borrowing where year(date)='". $pyr."' and month(date)='05' and company='".$_SESSION['company']."'";
      $rstmayb = mysql_query($qrymayb, $db) or die (mysql_error($db));
      $rowmayb = mysql_fetch_assoc($rstmayb);
	  $maypr = $rowmays['mays'] - $rowmayp['mayp'] - $rowmaye['maye'] - $rowmaysl['maysl'];
	  
	  
	  
	  
	  $qryjuns="select sum(total) as juns, sum(paid) as juns1 from sales where year(p_date)='".$pyr."' and month(p_date)='06' and company='".$_SESSION['company']."'";
      $rstjuns = mysql_query($qryjuns, $db) or die (mysql_error($db));
      $rowjuns = mysql_fetch_assoc($rstjuns);
	  
	  $qryjunp="select sum(total) as junp, sum(paid) as junp1 from purchase where year(p_date)='".$pyr."' and month(p_date)='06' and company='".$_SESSION['company']."'";
      $rstjunp = mysql_query($qryjunp, $db) or die (mysql_error($db));
      $rowjunp = mysql_fetch_assoc($rstjunp);
	  
	  $qryjune="select sum(total) as june from emp_expenses where year(date)='".$pyr."' and month(date)='06' and company='".$_SESSION['company']."'";
      $rstjune = mysql_query($qryjune, $db) or die (mysql_error($db));
      $rowjune = mysql_fetch_assoc($rstjune);
	  
	  $qryjunsl="select sum(payment) as junsl from salary where year(date)='". $pyr."' and month(date)='06' and company='".$_SESSION['company']."'";
      $rstjunsl = mysql_query($qryjunsl, $db) or die (mysql_error($db));
      $rowjunsl = mysql_fetch_assoc($rstjunsl);
	  
	  $qryjunb="select sum(payment) as junb, sum(paid) as junbr from borrowing where year(date)='". $pyr."' and month(date)='06' and company='".$_SESSION['company']."'";
      $rstjunb = mysql_query($qryjunb, $db) or die (mysql_error($db));
      $rowjunb = mysql_fetch_assoc($rstjunb);
	  $junpr = $rowjuns['juns'] - $rowjunp['junp'] - $rowjune['june'] - $rowjunsl['junsl'];
	  
	  
	  
	  
	  $qryjuls="select sum(total) as juls, sum(paid) as juls1 from sales where year(p_date)='".$pyr."' and month(p_date)='07' and company='".$_SESSION['company']."'";
      $rstjuls = mysql_query($qryjuls, $db) or die (mysql_error($db));
      $rowjuls = mysql_fetch_assoc($rstjuls);
	  
	  $qryjulp="select sum(total) as julp, sum(paid) as julp1 from purchase where year(p_date)='".$pyr."' and month(p_date)='07' and company='".$_SESSION['company']."'";
      $rstjulp = mysql_query($qryjulp, $db) or die (mysql_error($db));
      $rowjulp = mysql_fetch_assoc($rstjulp);
	  
	  $qryjule="select sum(total) as jule from emp_expenses where year(date)='".$pyr."' and month(date)='07' and company='".$_SESSION['company']."'";
      $rstjule = mysql_query($qryjule, $db) or die (mysql_error($db));
      $rowjule = mysql_fetch_assoc($rstjule);
	  
	  $qryjulsl="select sum(payment) as julsl from salary where year(date)='". $pyr."' and month(date)='07' and company='".$_SESSION['company']."'";
      $rstjulsl = mysql_query($qryjulsl, $db) or die (mysql_error($db));
      $rowjulsl = mysql_fetch_assoc($rstjulsl);
	  
	  $qryjulb="select sum(payment) as julb, sum(paid) as julbr from borrowing where year(date)='". $pyr."' and month(date)='07' and company='".$_SESSION['company']."'";
      $rstjulb = mysql_query($qryjulb, $db) or die (mysql_error($db));
      $rowjulb = mysql_fetch_assoc($rstjulb);
	  $julpr = $rowjuls['juls'] - $rowjulp['julp'] - $rowjule['jule'] - $rowjulsl['julsl'];
	  
	  
	  
	  $qryaugs="select sum(total) as augs, sum(paid) as augs1 from sales where year(p_date)='".$pyr."' and month(p_date)='08' and company='".$_SESSION['company']."'";
      $rstaugs = mysql_query($qryaugs, $db) or die (mysql_error($db));
      $rowaugs = mysql_fetch_assoc($rstaugs);
	  
	  $qryaugp="select sum(total) as augp, sum(paid) as augp1 from purchase where year(p_date)='".$pyr."' and month(p_date)='08' and company='".$_SESSION['company']."'";
      $rstaugp = mysql_query($qryaugp, $db) or die (mysql_error($db));
      $rowaugp = mysql_fetch_assoc($rstaugp);
	  
	  $qryauge="select sum(total) as auge from emp_expenses where year(date)='".$pyr."' and month(date)='08' and company='".$_SESSION['company']."'";
      $rstauge = mysql_query($qryauge, $db) or die (mysql_error($db));
      $rowauge = mysql_fetch_assoc($rstauge);
	  
	  $qryaugsl="select sum(payment) as augsl from salary where year(date)='". $pyr."' and month(date)='08' and company='".$_SESSION['company']."'";
      $rstaugsl = mysql_query($qryaugsl, $db) or die (mysql_error($db));
      $rowaugsl = mysql_fetch_assoc($rstaugsl);
	  
	  $qryaugb="select sum(payment) as augb, sum(paid) as augbr from borrowing where year(date)='". $pyr."' and month(date)='08' and company='".$_SESSION['company']."'";
      $rstaugb = mysql_query($qryaugb, $db) or die (mysql_error($db));
      $rowaugb = mysql_fetch_assoc($rstaugb);
	  $augpr = $rowaugs['augs'] - $rowaugp['augp'] - $rowauge['auge'] - $rowaugsl['augsl'];
	  
	  
	 	 
	  $qryseps="select sum(total) as seps, sum(paid) as seps1 from sales where year(p_date)='".$pyr."' and month(p_date)='09' and company='".$_SESSION['company']."'";
      $rstseps = mysql_query($qryseps, $db) or die (mysql_error($db));
      $rowseps = mysql_fetch_assoc($rstseps);
	  
	  $qrysepp="select sum(total) as sepp, sum(paid) as sepp1 from purchase where year(p_date)='".$pyr."' and month(p_date)='09' and company='".$_SESSION['company']."'";
      $rstsepp = mysql_query($qrysepp, $db) or die (mysql_error($db));
      $rowsepp = mysql_fetch_assoc($rstsepp);
	  
	  $qrysepe="select sum(total) as sepe from emp_expenses where year(date)='".$pyr."' and month(date)='09' and company='".$_SESSION['company']."'";
      $rstsepe = mysql_query($qrysepe, $db) or die (mysql_error($db));
      $rowsepe = mysql_fetch_assoc($rstsepe); 
	  
	  $qrysepsl="select sum(payment) as sepsl from salary where year(date)='". $pyr."' and month(date)='09' and company='".$_SESSION['company']."'";
      $rstsepsl = mysql_query($qrysepsl, $db) or die (mysql_error($db));
      $rowsepsl = mysql_fetch_assoc($rstsepsl);
	  
	  $qrysepb="select sum(payment) as sepb, sum(paid) as sepbr from borrowing where year(date)='". $pyr."' and month(date)='09' and company='".$_SESSION['company']."'";
      $rstsepb = mysql_query($qrysepb, $db) or die (mysql_error($db));
      $rowsepb = mysql_fetch_assoc($rstsepb);
	  $seppr = $rowseps['seps'] - $rowsepp['sepp'] - $rowsepe['sepe'] - $rowsepsl['sepsl'];
	  
	  
	  
	  
	  $qryocts="select sum(total) as octs, sum(paid) as octs1 from sales where year(p_date)='".$pyr."' and month(p_date)='10' and company='".$_SESSION['company']."'";
      $rstocts = mysql_query($qryocts, $db) or die (mysql_error($db));
      $rowocts = mysql_fetch_assoc($rstocts);
	  
	  $qryoctp="select sum(total) as octp, sum(paid) as octp1 from purchase where year(p_date)='".$pyr."' and month(p_date)='10' and company='".$_SESSION['company']."'";
      $rstoctp = mysql_query($qryoctp, $db) or die (mysql_error($db));
      $rowoctp = mysql_fetch_assoc($rstoctp);
	  
	  $qryocte="select sum(total) as octe from emp_expenses where year(date)='".$pyr."' and month(date)='10' and company='".$_SESSION['company']."'";
      $rstocte = mysql_query($qryocte, $db) or die (mysql_error($db));
      $rowocte = mysql_fetch_assoc($rstocte); 
	  
	  $qryoctsl="select sum(payment) as octsl from salary where year(date)='". $pyr."' and month(date)='10' and company='".$_SESSION['company']."'";
      $rstoctsl = mysql_query($qryoctsl, $db) or die (mysql_error($db));
      $rowoctsl = mysql_fetch_assoc($rstoctsl);
	  
	  $qryoctb="select sum(payment) as octb, sum(paid) as octbr from borrowing where year(date)='". $pyr."' and month(date)='10' and company='".$_SESSION['company']."'";
      $rstoctb = mysql_query($qryoctb, $db) or die (mysql_error($db));
      $rowoctb = mysql_fetch_assoc($rstoctb);
	  $octpr = $rowocts['octs'] - $rowoctp['octp'] - $rowocte['octe'] - $rowoctsl['octsl'];
	  
	  
	  $qrynovs="select sum(total) as novs, sum(paid) as novs1 from sales where year(p_date)='".$pyr."' and month(p_date)='11' and company='".$_SESSION['company']."'";
      $rstnovs = mysql_query($qrynovs, $db) or die (mysql_error($db));
      $rownovs = mysql_fetch_assoc($rstnovs);
	  
	  $qrynovp="select sum(total) as novp, sum(paid) as novp1 from purchase where year(p_date)='".$pyr."' and month(p_date)='11' and company='".$_SESSION['company']."'";
      $rstnovp = mysql_query($qrynovp, $db) or die (mysql_error($db));
      $rownovp = mysql_fetch_assoc($rstnovp);
	  
	  $qrynove="select sum(total) as nove from emp_expenses where year(date)='".$pyr."' and month(date)='11' and company='".$_SESSION['company']."'";
      $rstnove = mysql_query($qrynove, $db) or die (mysql_error($db));
      $rownove = mysql_fetch_assoc($rstnove); 
	  
	  $qrynovsl="select sum(payment) as novsl from salary where year(date)='". $pyr."' and month(date)='11' and company='".$_SESSION['company']."'";
      $rstnovsl = mysql_query($qrynovsl, $db) or die (mysql_error($db));
      $rownovsl = mysql_fetch_assoc($rstnovsl);
	  
	  $qrynovb="select sum(payment) as novb, sum(paid) as novbr from borrowing where year(date)='". $pyr."' and month(date)='11' and company='".$_SESSION['company']."'";
      $rstnovb = mysql_query($qrynovb, $db) or die (mysql_error($db));
      $rownovb = mysql_fetch_assoc($rstnovb);
	  $novpr = $rownovs['novs'] - $rownovp['novp'] - $rownove['nove'] - $rownovsl['novsl'];
	  
	  
	  
	  
	  $qrydecs="select sum(total) as decs, sum(paid) as decs1 from sales where year(p_date)='".$pyr."' and month(p_date)='12' and company='".$_SESSION['company']."'";
      $rstdecs = mysql_query($qrydecs, $db) or die (mysql_error($db));
      $rowdecs = mysql_fetch_assoc($rstdecs);
	  
	  $qrydecp="select sum(total) as decp, sum(paid) as decp1 from purchase where year(p_date)='".$pyr."' and month(p_date)='12' and company='".$_SESSION['company']."'";
      $rstdecp = mysql_query($qrydecp, $db) or die (mysql_error($db));
      $rowdecp = mysql_fetch_assoc($rstdecp);
	  
	  $qrydece="select sum(total) as dece from emp_expenses where year(date)='".$pyr."' and month(date)='12' and company='".$_SESSION['company']."'";
      $rstdece = mysql_query($qrydece, $db) or die (mysql_error($db));
      $rowdece = mysql_fetch_assoc($rstdece); 
	  
	   $qrydecsl="select sum(payment) as decsl from salary where year(date)='". $pyr."' and month(date)='12' and company='".$_SESSION['company']."'";
      $rstdecsl = mysql_query($qrydecsl, $db) or die (mysql_error($db));
      $rowdecsl = mysql_fetch_assoc($rstdecsl);
	  
	  $qrydecb="select sum(payment) as decb, sum(paid) as decbr from borrowing where year(date)='". $pyr."' and month(date)='12' and company='".$_SESSION['company']."'";
      $rstdecb = mysql_query($qrydecb, $db) or die (mysql_error($db));
      $rowdecb = mysql_fetch_assoc($rstdecb);
	  $decpr = $rowdecs['decs'] - $rowdecp['decp'] - $rowdece['dece'] - $rowdecsl['decsl'];
	  
	  
    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /* ------------- */ include_once("head.php");  /* ---------- */
    /* ------------- */ include_once("header.php");  /* ---------- */
    /* ------------- */ include_once("sidebar.php");  /* ---------- */
    //==============================================================// 

   ?>
    <!----------------------- Start : Your page Content ----------------------->
<script type="text/javascript" src="http://www.amcharts.com/lib/3/amcharts.js"></script>
<script type="text/javascript" src="http://www.amcharts.com/lib/3/funnel.js"></script>
<script type="text/javascript" src="http://www.amcharts.com/lib/3/themes/none.js"></script>
	<script type="../text/javascript" src="https://www.google.com/jsapi"></script>
	
	<script type="text/javascript" src="https://www.google.com/jsapi"></script>
	 <script type="text/javascript">
      google.load("visualization", "1.1", {packages:["corechart"]});
      google.setOnLoadCallback(drawChart);
      function drawChart() {
		  var apr_b=<?php echo $aprpr ?>+0;
		  var may_b=<?php echo $maypr ?>+0;
		  var jun_b=<?php echo $junpr ?>+0;
		  var jul_b=<?php echo $julpr ?>+0;
		  var aug_b=<?php echo $augpr ?>+0;
		  var sep_b=<?php echo $seppr ?>+0;
		  var oct_b=<?php echo $octpr ?>+0;
		  var nov_b=<?php echo $novpr ?>+0;
		  var dec_b=<?php echo $decpr ?>+0;
		  var jan_b=<?php echo $janpr ?>+0;
		  var feb_b=<?php echo $febpr ?>+0;
		  var mar_b=<?php echo $marpr ?>+0;
		   
		 var data1 = google.visualization.arrayToDataTable([
          ['Months', 'Profit/Loss'],
          ['Apr', apr_b],
          ['May', may_b],
          ['Jun', jun_b],
          ['Jul', jul_b],
		  ['Aug', aug_b],
          ['Sep', sep_b],
          ['Oct', oct_b],
          ['Nov', nov_b],
		  ['Dec', dec_b],
          ['Jan', jan_b],
          ['Feb', feb_b],
          ['Mar', mar_b]
        ]);

        var options1 = {
          chart: {
            title: 'Profit/Loss of <?php echo $pyr; ?> - <?php echo $yr; ?> Year',
            subtitle: '',
          }
        };

        var chart1 = new google.visualization.ColumnChart(document.getElementById('columnchart_material1'));

        chart1.draw(data1, options1);
      }
    </script>
	
	
    <script type="text/javascript">
      google.load("visualization", "1.1", {packages:["bar"]});
      google.setOnLoadCallback(drawChart);
      function drawChart() {
		  
		  var apr_s=<?php echo $rowaprs['aprs'] ?>+0;var apr_p=<?php echo $rowaprp['aprp'] ?>+0;var apr_e=<?php echo $rowapre['apre']+$rowaprsl['aprsl'] ?>+0;
		  var may_s=<?php echo $rowmays['mays'] ?>+0;var may_p=<?php echo $rowmayp['mayp'] ?>+0;var may_e=<?php echo $rowmaye['maye']+$rowmaysl['maysl'] ?>+0;
		  var jun_s=<?php echo $rowjuns['juns'] ?>+0;var jun_p=<?php echo $rowjunp['junp'] ?>+0;var jun_e=<?php echo $rowjune['june']+$rowjunsl['junsl'] ?>+0;
		  var jul_s=<?php echo $rowjuls['juls'] ?>+0;var jul_p=<?php echo $rowjulp['julp'] ?>+0;var jul_e=<?php echo $rowjule['jule']+$rowjulsl['julsl'] ?>+0;
		  var aug_s=<?php echo $rowaugs['augs'] ?>+0;var aug_p=<?php echo $rowaugp['augp'] ?>+0;var aug_e=<?php echo $rowauge['auge']+$rowaugsl['augsl'] ?>+0;
		  var sep_s=<?php echo $rowseps['seps'] ?>+0;var sep_p=<?php echo $rowsepp['sepp'] ?>+0;var sep_e=<?php echo $rowsepe['sepe']+$rowsepsl['sepsl'] ?>+0;
		  var oct_s=<?php echo $rowocts['octs'] ?>+0;var oct_p=<?php echo $rowoctp['octp'] ?>+0;var oct_e=<?php echo $rowocte['octe']+$rowoctsl['octsl'] ?>+0;
		  var nov_s=<?php echo $rownovs['novs'] ?>+0;var nov_p=<?php echo $rownovp['novp'] ?>+0;var nov_e=<?php echo $rownove['nove']+$rownovsl['novsl'] ?>+0;
		  var dec_s=<?php echo $rowdecs['decs'] ?>+0;var dec_p=<?php echo $rowdecp['decp'] ?>+0;var dec_e=<?php echo $rowdece['dece']+$rowdecsl['decsl'] ?>+0;
		  var jan_s=<?php echo $rowjans['jans'] ?>+0;var jan_p=<?php echo $rowjanp['janp'] ?>+0;var jan_e=<?php echo $rowjane['jane']+$rowjansl['jansl'] ?>+0;
		  var feb_s=<?php echo $rowfebs['febs'] ?>+0;var feb_p=<?php echo $rowfebp['febp'] ?>+0;var feb_e=<?php echo $rowfebe['febe']+$rowfebsl['febsl'] ?>+0;
		  var mar_s=<?php echo $rowmars['mars'] ?>+0;var mar_p=<?php echo $rowmarp['marp'] ?>+0;var mar_e=<?php echo $rowmare['mare']+$rowmarsl['marsl'] ?>+0;
		    
        var data = google.visualization.arrayToDataTable([
          ['Months', 'Sales', 'Purchase', 'Expenses'],
          ['April', apr_s, apr_p, apr_e],
          ['May', may_s, may_p, may_e],
          ['June', jun_s, jun_p, jun_e],
          ['July', jul_s, jul_p, jul_e],
		  ['August', aug_s, aug_p, aug_e],
          ['Sept.', sep_s, sep_p, sep_e],
          ['Oct.', oct_s, oct_p, oct_e],
          ['Nov.', nov_s, nov_p, nov_e],
		  ['Dec.', dec_s, dec_p, dec_e],
          ['Jan', jan_s, jan_p, jan_e],
          ['Feb.', feb_s, feb_p, feb_e],
          ['March', mar_s, mar_p, mar_e]
        ]);

        var options = {
          chart: {
            title: 'Sales, Purchase and Expenses of <?php echo $pyr; ?> - <?php echo $yr; ?> Year',
            
            subtitle: '',
          }
        };

        var chart = new google.visualization.ColumnChart(document.getElementById('columnchart_material'));

        chart.draw(data, options);
      }
    </script>
	
	
	<script type="text/javascript">
	
	var web=<?php echo $rowwebt ?>+0;
	var chan=<?php echo $rowchant ?>+0;
	var ref=<?php echo $rowreft ?>+0;
	var col=<?php echo $rowcolt ?>+0;
	var chat=<?php echo $rowchatt ?>+0;
	var prin=<?php echo $rowprint ?>+0;
	var mob=<?php echo $rowmobt ?>+0;
	var mass=<?php echo $rowmasst ?>+0;
	var oth=<?php echo $rowotht ?>+0;
	
	var chart = AmCharts.makeChart("chartdiv", {
    "type": "funnel",
    "theme": "none",
    "dataProvider": [{
        "title": "Web Search",
        "value": web
    }, 
	{
        "title": "TV Media",
        "value": chan
    }, 
	{
        "title": "Referral",
        "value": ref
    }, 
	{
        "title": "Cold Calling",
        "value": col
    }, 
	{
        "title": "Chat",
        "value": chat
    }, 
	{
        "title": "Print Media",
        "value": prin
    },
	{
        "title": "Mobile Messaging",
        "value": mob
    }, 
	{
        "title": "Mass Mailing",
        "value": mass
    },
	{
        "title": "Other Source",
        "value": oth
    }
	
	],
    "balloon": {
        "fixedPosition": true
    },
    "valueField": "value",
    "titleField": "title",
    "marginRight": 140,
    "marginLeft": 200,
    "startX": -500,
    "depth3D":100,
    "angle":40,
    "outlineAlpha":1,
    "outlineColor":"#FFFFFF",
    "outlineThickness":2,
    "labelPosition": "right",
    "balloonText": "[[title]]: [[value]]n[[description]]",
	"exportConfig":{
	  "menuItems": [{
      "icon": '/lib/3/images/export.png',
      "format": 'png'	  
      }]  
	}
});
jQuery('.chart-input').off().on('input change',function() {
	var property	= jQuery(this).data('property');
	var target		= chart;
	var value		= Number(this.value);
	chart.startDuration = 0;

	if ( property == 'innerRadius') {
		value += "%";
	}

	target[property] = value;
	chart.validateNow();
});
</script>

<script>
function sum() {
            var txtFirstNumberValue = document.getElementById('s_year').value;
            
            var result = parseFloat(txtFirstNumberValue) + 1;
            if (!isNaN(result)) {
                document.getElementById('e_year').value = result;
            }
        }
</script>


    <!-- Content Wrapper. Contains page content -->
    <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
            <ol class="breadcrumb">
                <li><a href="../index.php"><i class="fa fa-home"></i>Dashboard</a></li>
                <li><a href="index.php">Accounting & Finance</a></li>
                <li>Recommended Reports</li>
                <li class="active">Company At A Glance</li>
            </ol>
        </section>
        <section class="content-header">
         <div class="row">
         <div class="col-md-4 col-sm-4 col-xs-4">   
			<h1>Company At A Glance</h1>
         </div>
		 <div class="col-md-8 col-sm-8 col-xs-8">   
			<form class="mart15" method="post" action="report_select.php" style="float:right; width:90%">
					<div class="col-md-5">
						<div class="form-group">
							<select class="form-control" onchange="selectReport(this.value)" required>
							<?php echo $report_type; ?>
							</select>
						</div>
					</div>
					<div class="col-md-7">
						<div class="form-group">
							<select name="select_report" id="select_report" class="form-control" onchange="this.form.submit()" required>
							</select>
						</div>
					</div>
		</form>
		

			 </div>
		</div>
        </section>
        <!-- BEGIN TAB SECTION-->
        <!--
		<section class="tab-sec">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                       <ul class="nav nav-tabs">
						  <li class="active">
							<a href="report_recommended.php">Recommended Reports</a>
						  </li>
						  <li>
							<a href="report_management.php?p=1">Analytical Reports</a>
						  </li>
						  <li>
							<a href="report_receivable.php?p=1">Manage Receivable Account</a>
						  </li>
											<li>
							<a href="report_payable.php?p=1">Manage Payable Account</a>
						  </li>
						  <li>
							<a href="report_payee.php?p=1">Payroll Reports</a>
						  </li>
						</ul>
                    </div>
                </div>
            </div>
        </section>
		-->
        <!--END TAB SECTION-->


        <!-- BEGIN TAB INFO-->
        <section class="tab-info">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <form class="mart15" method="post" action="report_recommended_company.php?p=1">
                            <div class="col-md-2 no-padding">
                                <div class="form-group">
                                    <select name="s_year" id="s_year" class="form-control" onchange="sum();" placeholder="Select Year">
										<option>Select Year</option>
										<option>2011</option>
										<option>2012</option>
										<option>2013</option>
										<option>2014</option>
										<option>2015</option>
										<option>2016</option>
										<option>2017</option>
										</select>
                                </div>
                            </div>
                            <div class="col-md-2 no-padding">
                                <div class="form-group">
                                    <input type="text" name="e_year" id="e_year" class="form-control" readonly="true" placeholder="Select Year">
                                </div>
                            </div>
                           <div class="col-md-2">
                                <div class="form-group">
                                    <input type="submit" name="submit" value="Submit" class="btn blue">
                                </div>
                            </div>
						</form>
                    </div>
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <!--BEGIN SAMPLE TABLE PORTLET-->
                        <div class="portlet box yellow">
                            <div class="portlet-title">
                                <div class="caption pull-left">
                                    <i class="fa fa-cogs"></i>Company At A Glance
                                </div>
                                <div class="tools pull-right">
                                    <a title="" data-original-title="" href="javascript:;" class="reload">
                                        <i class="fa fa-refresh"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="portlet-body">
                               
   <div id="columnchart_material" style="width: 98%; height: 400px; border:1px solid #E6E6E6; margin:1%; padding:1%;">

</div>
	
	
	
	<div id="columnchart_material1" style="float:left; height:400px; width:98%; border:1px solid #E6E6E6; margin:1%; padding:1%;">
	
	</div>
	
	<div style="border:1px solid #E6E6E6; width:98%; display:inline-block;margin:1%; ">
	<div style="float:left; height:400px; width:65%; margin:1%; padding-top:1%; text-align:right; overflow:hidden;">
	<p style="text-align:left; margin-left:2%; color:#848484; float:left; font-size:16px;">Business by Source of Lead</p>
	<div style="float:right; margin-right:0px;">
<form role="form" method="post" action="report_recommended_company.php?p=1">
			
									<div class="form-group col-xs-4 col-sm-4 col-md-4">
			    						<select name="month" id="month" class="form-control input-sm" placeholder="Select Month" required>
										<option value="">Month</option>
										<option>Apr</option>
										<option>May</option>
										<option>Jun</option>
										<option>Jul</option>
										<option>Aug</option>
										<option>Sep</option>
										<option>Oct</option>
										<option>Nov</option>
										<option>Dec</option>
										<option>Jan</option>
										<option>Feb</option>
										<option>Mar</option>
										</select>
			    					</div>

									
									<div class="form-group col-xs-4 col-sm-4 col-md-4">
			    						<select name="year" id="year" class="form-control input-sm" placeholder="Select Year" required>
										<option value="">Year</option>
										<option>2011</option>
										<option>2012</option>
										<option>2013</option>
										<option>2014</option>
										<option>2015</option>
										<option>2016</option>
										<option>2017</option>
										</select>
			    					</div> 
									
									
									
								<div class="form-group col-xs-4 col-sm-4 col-md-4">
			    			<input type="submit" name="submit1" value="Submit" class="btn btn-block btn-primary">
							</div>
			    		</form>    		
</div>
	<div id="chartdiv" style="margin-right:130px; float:right;"></div>
	<h4 style="text-align:center; margin-left:2%; color:#848484; float:left; font-size:16px;"><?php echo $moth."-".$yer; ?></h4>
	</div>
	</div>             

                              <!--
							  <div class="row">
                                    <div class="col-md-5 col-sm-12">
                                        <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
                                            <?php $start = $s + 1;
                                            if ($a > $start + 15) {
                                                $end = $start + 14;
                                            } else {
                                                $end = $a;
                                            } echo "Showing $start to $end of $a entries"; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-7 col-sm-12">
                                        <div id="sample_1_paginate" class="dataTables_paginate paging_bootstrap_full_number">
                                            <ul style="visibility: visible;" class="pagination">
    <?php
    $change = "http://" . $_SERVER['SERVER_NAME'] . $_SERVER['REQUEST_URI'];
    $pag = 'p=' . $_REQUEST['p'];
    $lop = $_REQUEST['p'] - 1;
    $pop = $_REQUEST['p'] + 1;
    $amla = 'p=' . $lop;
    $amlp = 'p=' . $pop;
    $frt = 'p=1';
    $lst = 'p=' . $max;

    echo "<li class='prev'><a href='" . str_replace($pag, $frt, $change) . "' title='First'><i class='fa fa-angle-double-left'></i></a></li>";
    if ($_REQUEST['p'] > 1) {

        echo"<li class='prev'><a href='" . str_replace($pag, $amla, $change) . "' title='Prev'><i class='fa fa-angle-left'></i></a></li>";
    }
    for ($i = 1; $i <= $max; $i++) {
        if ($i >= ($_REQUEST['p'] - 4) && $i <= ($_REQUEST['p'] + 4)) {
            $pag = 'p=' . $_REQUEST['p'];
            $aml = 'p=' . $i;
            if ($i == $_REQUEST['p']) {
                $active = 'active';
            } else {
                $active = '';
            }
            echo"<li class=$active><a href='" . str_replace($pag, $aml, $change) . "'>";
            echo $i;

            echo "</a></li>";
        }
    }

    if ($_REQUEST['p'] < $max) {
        echo "<li class='next'><a href='" . str_replace($pag, $amlp, $change) . "' title='Next'><i class='fa fa-angle-right'></i></a></li>";
    }

    echo "<li class='next'><a href='" . str_replace($pag, $lst, $change) . "' title='Last'><i class='fa fa-angle-double-right'></i></a></li>";
    ?>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
								-->
                            </div>
                        </div>
                        <!--END SAMPLE TABLE PORTLET-->
                    </div>


                </div>
            </div>
        </section>
        <!--END TAB INFO-->
    </div>
    <!-- End : Your page Content -->
<?php include_once("footer.php"); ?>
<script>
function selectReport(str) {
    if (str == "") {
        document.getElementById("txtHint").innerHTML = "";
        return;
    } else { 
        if (window.XMLHttpRequest) {
            // code for IE7+, Firefox, Chrome, Opera, Safari
            xmlhttp = new XMLHttpRequest();
        } else {
            // code for IE6, IE5
            xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
        }
        xmlhttp.onreadystatechange = function() {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                document.getElementById("select_report").innerHTML = xmlhttp.responseText;
            }
        }
        xmlhttp.open("GET","selectReport.php?q="+str,true);
        xmlhttp.send();
    }
}
</script>
    <?php
} //end of check login if condition
?>