<?php
include_once ('chklogin.php');
if ($val == 1){

  if (isset($_POST['submit'])){
			 
    if(!empty($_POST['account'])){
      foreach($_POST['account'] as $account){
      //echo $selected."</br>";
      }
    }

    if(!empty($_POST['lead'])){
      foreach($_POST['lead'] as $lead){
      //echo $selected."</br>";
      }
    }

    if(!empty($_POST['support'])){
      foreach($_POST['support'] as $support){
      //echo $selected."</br>";
      }
    }

    if(!empty($_POST['work'])){
      foreach($_POST['work'] as $work){
      //echo $selected."</br>";
      }
    }

    if(!empty($_POST['hr'])){
      foreach($_POST['hr'] as $hr){
      //echo $selected."</br>";
      }
    }
    if(!empty($_POST['task_m'])){
      foreach($_POST['task_m'] as $task_m){
      //echo $selected."</br>";
      }
    }
	 
    $query="update user set task_m='".$task_m."',account='".$account."',lead='".$lead."',support='".$support."',work='".$work."',hr='".$hr."' where sno='".$_POST['cid']."'";
    $rstran = mysql_query($query, $db) or die (mysql_error($db));
    //echo $_POST['cid'];
    if($rstran){
        print'<script>alert ("Successfully Updated");</script>';
    } else {
        print'<script>
            alert ("Please try again");
      </script>';   
    }
}


    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------
    include_once ("inc/head.php");
    include_once ("inc/header.php");
    include_once ("inc/sidebar.php");
    //==============================================================
    
?>
 
      <!-- Content Wrapper. Contains page content -->
      <div style="min-height: 903px;" class="content-wrapper">
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Access Level Management</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Access Level Management</h1>
        </section>
    
        <div class="container-fluid">
            <div class="row">
             <div class="col-md-12 col-sm-12 col-xs-12">
                    <div class="portlet box yellow no-border-radius">
                      <div class="portlet-title">
                        <div class="caption">
                        <i class="fa fa-gift"></i>
                        Access Level Management
                      </div>
                    </div>
                      <div class="portlet-body ">
                        <div class="row">
                          <div class="col-md-12">
                      <!------ Main Content Here------>
                      <form method="get" action="">
                        <input type="hidden" name="p" value="1">
                        <div class="row">
                          <div class="col-md-4">
                          <input type="text" class="form-control" name="key" placeholder="Company Name" value="<?=$_GET['key'];?>">
                          </div>
                          <div class="col-md-4">
                          <input type="submit" class="btn btn-primary" value="Search">
                          </div>
                        </div>
                        
                        
                      </form>
<?php
$qrytrans="select * from user  where level='admin' AND company like '%".$_GET['key']."%'";
$result1=  mysql_query($qrytrans);   

echo '<div class=" table-scrollable" style="overflow-x:scroll;">';      
$a = mysql_num_rows($result1);
$max= ceil($a/15);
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

$s=($p-1)*15;
$t=($r*15);
$qrytrans="select * from user  where level='admin' AND company like '%".$_GET['key']."%' order by sno limit $s,15";
      $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
      ?><table class="table table-bordered table-hover"> <?php
      echo "<tr><b><th style='text-align:center'>Sno</th><th style='text-align:left'>Company Name</th><th style='text-align:center'>Accounts</th><th style='text-align:center'>Lead</th><th style='text-align:center'>Support</th><th style='text-align:center'>Inv & SCM</th><th  style='text-align:center'>HR</th><th style='text-align:center'>Task</th><th style='text-align:center'>Update</th></b></tr>";
$i=1;
$o=0;
      while ($rowtrans = mysql_fetch_array($rstrans))
{
    echo "<form role='form' action='access.php?p=1' method='post'><tr";
      if ($o==0)
    {
        echo' style="background-color:#cfeafc; "';
    
        $o=1;
    }
    else{
        $o=0;
    }
	
	if($rowtrans['account']=='yes')
	{
		$status1='checked';
	}
	else
	{
		$status1='';
	}
	
	if($rowtrans['lead']=='yes')
	{
		$status2='checked';
	}
	else
	{
		$status2='';
	}
	
	if($rowtrans['support']=='yes')
	{
		$status3='checked';
	}
	else
	{
		$status3='';
	}
	
	if($rowtrans['work']=='yes')
	{
		$status4='checked';
	}
	else
	{
		$status4='';
	}
	
	if($rowtrans['hr']=='yes')
	{
		$status5='checked';
	}
	else
	{
		$status5='';
	}
	if($rowtrans['task_m']=='yes')
	{
		$status6='checked';
	}
	else
	{
		$status6='';
	}
    
    echo"><td style='text-align:center;'>".$i."</td><td style='text-align:left;'><input type='hidden' name='cid' value=".$rowtrans['sno'].">
	".$rowtrans['company']."</td><td><input type='checkbox' name='account[]' value='yes' ".$status1."></td><td><input type='checkbox' name='lead[]' value='yes' ".$status2."></td><td><input type='checkbox' name='support[]' value='yes' ".$status3."></td><td><input type='checkbox' name='work[]' value='yes' ".$status4."></td><td><input type='checkbox' name='hr[]' value='yes' ".$status5."></td><td><input type='checkbox' name='task_m[]' value='yes' ".$status6."></td><td style='text-align:center;'><input type='submit' name='submit' value='Update'></a></td></tr></form>";


    $i++;
}
echo '</table></div>';

?>


<div class="row">
<div id="sample_1_paginate" class="dataTables_paginate paging_bootstrap_full_number col-md-12">
  <ul style="visibility: visible;" class="pagination">
<?php
    $change = "http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
$pag='p='.$_REQUEST['p'];
$lop=$_REQUEST['p']-1;
$pop=$_REQUEST['p']+1;
$amla='p='.$lop;
$amlp='p='.$pop;
$frt ='p=1';
$lst='p='.$max;
echo "<li class='prev'><a href='".str_replace($pag, $frt, $change)."'>First</a></li> ";
//if ($_REQUEST['p']>1)
//{ 
 echo "<li class='prev'><a href='".str_replace($pag, $amla, $change)."'>Previous</a></li> "; 
//}
for($i=1; $i<=$max; $i++)
{ 
	 if($i>=($_REQUEST['p']-3) && $i<=($_REQUEST['p']+8) )
	  {
	$pag='p='.$_REQUEST['p'];
	  $aml='p='.$i; ?>
	  <li class='<?php if($_REQUEST['p'] == $i){ echo "active";} else { echo "prev"; } ?>'><a href='<?=str_replace($pag, $aml, $change);?>'>
	 
	 <?php echo $i;
	  
	  echo "</a></li> ";
	}}

//if ($_REQUEST['p']<$max)
//{ 
 echo "<li class='prev'><a href='".str_replace($pag, $amlp, $change)."'>Next</a></li>  <li class='prev'><a href='".str_replace($pag, $lst, $change)."'>Last</a></li>"; 
//}
    ?></ul>
  </div>
</div>


                      <!------ Main Content Here #END------>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
          </div>
       
      </div>
<!-- --------------------- End : Your page Content ---------------------- -->
 <?php include_once ("inc/footer.php"); ?>
    <?php
} //end of check login if condition

?>
