<!DOCTYPE html>

<?php
include_once('chklogin.php');
if ($val == 1) {

 
  


$qrytra="select * from customer where company='".$_SESSION['company']."' order by name";
  $rstr = mysql_query($qrytra) or die (mysql_error($db));
  $cus='';
  while($rst = mysql_fetch_assoc($rstr))
  {
      $cus.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
  
  }

$qrytra="select * from vendor where company='".$_SESSION['company']."' order by name";
  $rstr = mysql_query($qrytra) or die (mysql_error($db));
  while($rst = mysql_fetch_assoc($rstr))
  {
      $cus.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
  
  }

$qrytra="select * from employee where company='".$_SESSION['company']."' order by name";
  $rstr = mysql_query($qrytra) or die (mysql_error($db));
  while($rst = mysql_fetch_assoc($rstr))
  {
      $cus.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';
  
  }

$qrytra="select * from expenses where company='".$_SESSION['company']."' order by expense";
  $rstr = mysql_query($qrytra) or die (mysql_error($db));
  while($rst = mysql_fetch_assoc($rstr))
  {
      $cus.='<option value="'.$rst['expense'].'">'.$rst['expense'].'</option>';
  
  }

$qrytra="select * from bank where company='".$_SESSION['company']."' order by name";
  $rstr = mysql_query($qrytra) or die (mysql_error($db));
  $bank_list='';
while($rst = mysql_fetch_assoc($rstr))
  {
      $bank_list.='<option value="'.$rst['name'].'">'.$rst['name'].'</option>';	
  
  }

$qrytra="select distinct t_type from bank_trans where company='".$_SESSION['company']."' order by t_type";
  $rstr = mysql_query($qrytra) or die (mysql_error($db));
  $trans_type='';
  while($rst = mysql_fetch_assoc($rstr))
  {
      $trans_type.='<option value="'.$rst['t_type'].'">'.$rst['t_type'].'</option>';
  }
	
    //--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
    //---------------------------------------------------------------// 
    /* ------------- */ include_once("head.php");  /* ---------- */
    /* ------------- */ include_once("header.php");  /* ---------- */
    /* ------------- */ include_once("sidebar.php");  /* ---------- */
    //==============================================================// 

    /*******************************
     * Begin Search Condition Code 
     ********************************/
    if(isset($_GET['submit'])){
      $t_id = $_GET['t_id'];
      $type = $_GET['type'];
      $userid = $_GET['userid'];
      $bank = $_GET['bank'];
      $s_date = $_GET['s_date'];
      $e_date = $_GET['e_date'];
      $submit = $_GET['submit'];
    } else {
      $t_id = "";
      $type = "";
      $userid = "";
      $bank = "";
      $s_date = "";
      $e_date = "";
      $submit = "";
    }

      /*
				$sdate=date('Y-m-d',strtotime($_GET['s_date'])); 
        $edate=date('Y-m-d',strtotime($_GET['e_date']));
						 
        $aaa="and date between '".$sdate."' and '".$edate."' and name like '%".$_GET['userid']."%' and bank like '%". mysql_real_escape_string($_GET['bank'])."%' and t_type like '". mysql_real_escape_string($_GET['type'])."%' and c_id like '%".$_GET['t_id']."%' and company='".$_SESSION['company']."'";
                  
        $userid=$_GET['userid'];
        $bank=$_GET['bank'];
        $type=$_GET['type'];
        $tid=$_GET['t_id'];
                
        $aaa_1="p_date between '".$sdate."' and '".$edate."' and customer like '%".$_GET['userid']."%' and company='".$_SESSION['company']."'";
        $bbb="p_date between '".$sdate."' and '".$edate."' and vendor like '%".$_GET['userid']."%' and company='".$_SESSION['company']."'";
        $ccc="date between '".$sdate."' and '".$edate."' and emp_name like '%".$_GET['userid']."%' and company='".$_SESSION['company']."'";
        $ddd="date between '".$sdate."' and '".$edate."' and name like '%".$_GET['userid']."%' and company='".$_SESSION['company']."'";
        $eee="name like '%".$_GET['customer']."%'";
               
                
      } else {
          $aaa="and date between '".$date."' and '".$cdate."' and company='".$_SESSION['company']."'";
          $sdate=$date;  
          $edate=$cdate;
          $userid='%%';
          $bank='%%';
          $type='%%';
          $tid='%%';
          $yr1 = date("Y");
	        $month = date("m");
	 
          if (date('m') <= 3) {//Upto June 2014-2015
              $start_date = (date('Y')-1)."-04-01";
              $end_date = date('Y')."-03-31";
          } else {
              $start_date = date('Y')."-04-01";
              $end_date = (date('Y')+1)."-03-31";
          } 
            
          $customer='%%';         
		      $aaa_1="company='".$_SESSION['company']."' and p_date between '".$start_date."' and '".$end_date."'";
		      $bbb="company='".$_SESSION['company']."' and p_date between '".$start_date."' and '".$end_date."'";
		      $ccc="company='".$_SESSION['company']."' and date between '".$start_date."' and '".$end_date."'";
		      $ddd="company='".$_SESSION['company']."' and date between '".$start_date."' and '".$end_date."'";
		      $eee="name like '%%'";
      }
      */
 

    ?>
    <!----------------------- Start : Your page Content ----------------------->
<script>
$(function() {
$('#s_date_id').datepick({dateFormat: 'dd-mm-yyyy'});
$('#e_date_id').datepick({dateFormat: 'dd-mm-yyyy'});
$('#s_date_id').datepick();
$('#e_date_id').datepick();
});
</script>
   
    <div style="min-height: 680px;" class="content-wrapper">
  <section class="content-bar">
    <ol class="breadcrumb">
      <li>
        <a href="../index.php">
          <i class="fa fa-home"></i>Dashboard </a>
      </li>
      <li>
        <a href="index.php">
          <i class="fa fa-pencil"></i>Accounting &amp; Finance </a>
      </li>
      <li>
        <a href="borrowing_add.php">Add Bank Transactions</a>
      </li>
      <li class="active">Banking Transactions</li>
    </ol>
  </section>
  <section class="content-header">
            <h1>Banking Transactions</h1>
            <ul class="nav navbar-nav navbar-right">
                <li class="cus-btn"><a href="borrowing_add.php"><i class="fa fa-plus"></i></a> </li>
                <!--Add Customer Modal box-->
                <li class="">
                    <!---------------------PRINT STATEMENT : START --------------------------------------->
                    <!------------------------------------------------------------>
                    <form role="form" method="get" action="banking_print.php" target="_blank" style="margin-right:10px;float:right;">
                    <input type='hidden' name='ps_date' value="<?php echo $sdate; ?>">
                    <input type='hidden' name='pe_date' value="<?php echo $edate; ?>">
                    <input type='hidden' name='userid' value="<?php echo $userid; ?>">
                    <input type='hidden' name='bank' value="<?php echo $bank; ?>">
                    <input type='hidden' name='type' value="<?php echo $type; ?>">
                    <input type='hidden' name='tid' value="<?php echo $tid; ?>">
                    <button type="submit" name="submit"  class="dow-btn" style="background-color: #26A69A;" value="Print Lead List"><i class="fa fa-print"></i></button>
                    </form>
                </li>
                
                <li class=""><!--<a href=""><i class="fa fa-download"></i></a></li>-->
                    <form role="form" method="get" action="banking_download.php" style="float:right; margin-right:10px;">
                        <input type="hidden" name="userid" value="<?php echo $_GET['userid']; ?>">
                        <input type="hidden" name="bank" value="<?php echo $_GET['bank']; ?>">
                        <input type="hidden" name="type" value="<?php echo $_GET['type']; ?>">
                        <input type="hidden" name="t_id" value="<?php echo $_GET['t_id']; ?>">
                        <input type="hidden" name="s_date" value="<?php echo $sdate; ?>">
                        <input type="hidden" name="e_date" value="<?php echo $edate; ?>">
                        <button type="submit" name="export" class="dow-btn"  value="Export CDR"><i class="fa fa-download"></i></button>
                    </form>
                </li>
                <!---/ bulk Modal box-->
            </ul>
        </section>
  <!-- BEGIN TAB SECTION-->
  <!---  <section class="tab-sec"><div class="container-fluid"><div class="row"><div class="col-md-12 col-sm-12 col-xs-12"><ul class="nav nav-tabs"><li class=""><a href="borrowing_add.php?p=1">Add Bank Transactions</a></li>
													<!--                         <li class=""><a href="borrowing_list.php?p=1">List Bank Transactions</a></li>-->
  <!--       <li class="active"><a href="banking1.php?p=1">List Bank Transactions</a></li><li class=""><a href="banking_ob.php?p=1">Add Opening Balance</a></li></ul></div></div></div></section>  --->
  <!--END TAB SECTION-->
  <!-- BEGIN TAB INFO-->
  <section class="tab-info">
    <div class="container-fluid">
      <div class="row">

        <div class="col-md-12 col-sm-12 col-xs-12">
          <form class="mart15" method="get" action="banking1.php?p=1"">
          <input type="hidden" name="p" value="1">
              <div class="col-md-1 no-padding-left">
                  <div class="form-group">
                      <input type="text" name="t_id" id="t_id" class="form-control" placeholder="Tra. ID">
                  </div>
              </div>
              <div class="col-md-2 no-padding-left">
                  <div class="form-group">
                      <select name="type" id="type" class="form-control" required><option value="%%">Select Trans-Type</option><?php echo $trans_type; ?></select>
                  </div>
              </div>
              <div class="col-md-2 no-padding-left">
                  <div class="form-group">
                      
                      <select name="userid" id="userid" class="form-control" placeholder="Customer Name">
                        <option value="%%">Debited To/Credited From</option>
                        <?php echo $cus ?>
                      </select>
                  </div>
              </div>
              <div class="col-md-2 no-padding-left">
                  <div class="form-group">
                      <select name="bank" id="bank" class="form-control" placeholder="Bank Details"><option value="%%">Select Bank</option><?php echo $bank_list ?></select>
                  </div>
              </div>
              <div class="col-md-2 no-padding-left">
                  <div class="form-group">
                      <input type="text" name="s_date" id="s_date_id" class="form-control" autocomplete="off" placeholder="Select Start Date">
                  </div>
              </div>
              <div class="col-md-2 no-padding-left">
                  <div class="form-group">
                      <input type="text" name="e_date" id="e_date_id" class="form-control" autocomplete="off" value="<?php echo date("d-m-Y"); ?>" placeholder="Select End Date">
                  </div>
              </div>
              
              <div class="col-md-1 no-padding-left">
                  <div class="form-group">
                      <input type="submit" name="submit" value="Search" class="btn blue">
                  </div>
              </div>
          </form>
      </div>

      <div class="col-md-12 col-sm-12 col-xs-12">
          <div class="col-md-3 no-padd-rht">   
          <div class="form-group">
                  <button class="btn btn-success">Total Payable Amount: <?=$currency;?> <span class="loader" id="total_payable_b"></span> </button>
              </div>
              </div>
          <div class="col-md-3 no-padd-rht"> 
              <div class="form-group">
                  <button class="btn blue">Total Receivable Amount: <?=$currency;?> <span class="loader" id="total_received_b"></span> </button>
              </div>
              </div>
          <div class="col-md-3 no-padd-rht">   
          <div class="form-group">
                  <button class="btn btn-success">Total Credit(Cr): <?=$currency;?> <span class="loader" id="total_credit_b"></span> </button>
              </div>
              </div>
              <div class="col-md-3 no-padd-rht">
              <div class="form-group">
                  <button class="btn blue">Total Debit(Dr): <?=$currency;?> <span class="loader" id="total_debit_b"></span> </button>
              </div>
              </div>
              

      </div>
        
      
      <div class="col-md-12 col-sm-12 col-xs-12">
        <!--BEGIN SAMPLE TABLE PORTLET-->
        <div class="portlet box yellow">
          <div class="portlet-title">
            <div class="caption pull-left">
              <i class="fa fa-cogs"></i>Banking Logs
            </div>
            <div class="tools pull-right">
              <a title="" data-original-title="" href="javascript:;" class="reload">
                <i class="fa fa-refresh"></i>
              </a>
            </div>
          </div>
          <div class="portlet-body">
            <div class="table-scrollable" style="overflow-x:scroll;">
              <table class="table table-hover " id="bank_trasections">
                <thead>
                  <tr>
                    <th>T-Type</th>
                    <th>T-id</th>
                    <th>Bank Name</th>
                    <th>Date</th>
                    <th>Mode</th>
                    <th>Ref No</th>
                    <th>Credit(Cr)</th>
                    <th>Debit(Dr)</th>
                    <th>Closing</th>
                    <th>Account For</th>
                    <th>Creditor/Debitor</th>
                    <th>Action</th>
                  </tr>
                </thead>
              </table>
            </div>
            <!-- Model for tacking log entry -->
            <!-- Download Modal -->
            
            <!-- /Model for tracking log entry -->
            
          </div>
        </div>
        <!--END SAMPLE TABLE PORTLET-->
      </div>
    </div>
</div>
</section>
<!--END TAB INFO-->
</div>


<?php
  $abc = "hii";
?>

    <!-- End : Your page Content -->
<?php include_once("footer.php"); ?>
<link rel="stylesheet" href="ajax/css/dataTables.bootstrap.min.css" />

<script src="ajax/js/jquery.dataTables.min.js"></script>
<script src="ajax/js/dataTables.bootstrap.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>	
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>	
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>	
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>	
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>	
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>	
<script src="ajax/custom.js"></script>	
<script type="text/javascript">

  setTimeout(function(){
		total_payable_b('<?=$t_id;?>','<?=$type;?>','<?=$userid;?>','<?=$bank;?>','<?=$s_date;?>','<?=$e_date;?>','<?=$submit;?>');
	}, 100);
  setTimeout(function(){
		total_received_b('<?=$t_id;?>','<?=$type;?>','<?=$userid;?>','<?=$bank;?>','<?=$s_date;?>','<?=$e_date;?>','<?=$submit;?>');
	}, 200);
	
	setTimeout(function(){
		total_credit_b('<?=$t_id;?>','<?=$type;?>','<?=$userid;?>','<?=$bank;?>','<?=$s_date;?>','<?=$e_date;?>','<?=$submit;?>');
	}, 300);
	
	setTimeout(function(){
		total_debit_b('<?=$t_id;?>','<?=$type;?>','<?=$userid;?>','<?=$bank;?>','<?=$s_date;?>','<?=$e_date;?>','<?=$submit;?>');
	}, 400);

  setTimeout(function(){
		banking_list('<?=$t_id;?>','<?=$type;?>','<?=$userid;?>','<?=$bank;?>','<?=$s_date;?>','<?=$e_date;?>','<?=$submit;?>');
	}, 100);
</script>

    <?php
} //end of check login if condition
?>

