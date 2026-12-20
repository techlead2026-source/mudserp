


<!DOCTYPE html>
<?php 
include_once('../chklogin.php');
     if ($val==1)
     {



  if (!empty($_GET['search'])) {

    $aaa = " category like '%" . $_GET['category'] . "%' and sub_category like '%" . $_GET['sub_category'] . "%' and product like '%" . $_GET['product'] . "%' AND company='".$_SESSION['company']."'";
  } else {
    $aaa = " company='".$_SESSION['company']."'";
  }
  


 
?>
<html>
<head>
<?php include_once('../head.php'); ?>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<style type="text/css" media="screen">

body {
		margin:0px ;
		padding:0px;

       	}
	
#page {

margin:15px auto;
	height: 800px;
	width:768px;
}
p {
	text-align:justify;
	
}

.style2 {font-family: Arial, Helvetica, sans-serif; font-size: 12px; font-weight: bold; text-decoration:none; }

#tabulate{

	margin:0px auto;
	height: 800px;
	width:768px;
}

</style>



</head>
<body >

<div id="page" >
    <b>M/S <?php echo $_SESSION['company']; ?></b><br /> <hr /> <br />
	
	<div id="tabulate" >
	<?php
	$qrytrans="select * from products where $aaa order by sno DESC";
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
      echo "<table width='100%' border='0' cellpadding='3px' cellspacing='0' >";
	  echo '<tr><td colspan="8" align="center"><h4><b>Products</b></h4></td></tr>';
	  echo "<tr style='height:30px;'><b>
	  <th style='text-align:left; width:5%;'>&nbsp;P-ID</th>
	  <th style='text-align:left; width:5%;'>Category</th>
	  <th style='text-align:left;width:15%;'>Sub-Category</th>
	  <th style='text-align:left; width:18%;'>Product Name/Grade</th>
	  <th style='text-align:left; width:16%;'>HSN</th>
	  <th style='text-align:left; width:14%;'>MSQ</th>
	  <th style='text-align:left; width:14%;'>MOQ</th>
	  <th style='text-align:left; width:20%;'>Last Update Date</th>
	  </b></tr>";
	  
      while ($rowtrans = mysql_fetch_array($rstrans))
	{
		   
		echo "<tr>";
		echo "<td style='text-align:left;'>".$rowtrans['sno']."</td>";
		echo "<td style='text-align:left;'> ".$rowtrans['category']."</td>";
		echo "<td style='text-align:left;'>".$rowtrans['sub_category']."</td>";
		echo "<td style='text-align:left;'>".$rowtrans['product']."</td>";
		echo "<td style='text-align:left;'>".$rowtrans['hsn']."</td>";
		echo "<td style='text-align:left;'>".$rowtrans['msq']."</td>";
		echo "<td style='text-align:left;'>".$rowtrans['moq']."</td>";
		echo "<td>". date('Y-m-d', strtotime($rowtrans['add_date']))."</td>";
		echo "</tr>";
    
    

	}
	
	echo '<tr><td colspan="7" align="center"><a href="#" onclick="window.print();return false;"><br /><br />Print This Document</a></td></tr>';
	echo '</table>';

?>
</div>
</div>
</body>
</html>
<?php
}
	 ?>