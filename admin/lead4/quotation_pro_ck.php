<!DOCTYPE html>
<?php
include_once('chklogin.php');
     if ($val==1)
     {

if(isset($_POST['select'])){//to run PHP script on submit
if(!empty($_POST['check_list'])){
// Loop to store and display values of individual checked checkbox.
$i=0;
foreach($_POST['check_list'] as $selected){
	$i++;
	 	
//echo $selected."</br>";
}
if($i==1)
{
	if($_POST['q_type']=="1")
	{
	print"<script>window.location='quotation_pro_get.php?p=1&id=".$selected."';</script>";
	}
	elseif($_POST['q_type']=="2")
	{
	print"<script>window.location='quotation_ser_get.php?p=1&id=".$selected."';</script>";
	}
	elseif($_POST['q_type']=="3")
	{
		print"<script>window.location='quotation_cus_get.php?p=1&id=".$selected."';</script>";
	} else {
		print"<script>window.location='quotation_temp_get.php?p=1&id=".$selected."&temp_id=".$_POST['q_type']."';</script>";
	}

}
else{
print'<script>alert ("Please Click only one Check Box of lead for you want to generate quotation");
history.back();</script>';
}
}
else{
print'<script>alert ("Please Click the Check Box of lead for you want to generate quotation");
history.back();</script>';  
}
}

	 ?>

<?php
}
else{
print'<script>
        alert ("Please Login to continue");
window.location="../index.php";
</script>
';   
}

	 ?>


