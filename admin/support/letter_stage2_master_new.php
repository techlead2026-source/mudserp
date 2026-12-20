<?php 
include_once('chklogin.php');
if ($val==1)
    {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/SLA Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);        
  
  
      $qrytra="select * from customer where company='".$_SESSION['company']."' and email!='' order by name";
      $rstr = mysqli_query($conn, $qrytra) or die (mysqli_error($conn));

      $cuss='';
      $id='';
      while($rst = mysqli_fetch_assoc($rstr))
      {
          $cuss.='<option value="'.$rst['email'].'">'.$rst['name'].'</option>';
      }




    $qrycat="select * from stage_status where company_id='".$_SESSION['company_id']."' and stage = '7'  order by id DESC";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    $row_cat = mysql_fetch_assoc($rscat);
    $df =  json_decode($row_cat['text']);

      $stage7='';
      foreach ($df as $key => $row_department) {
          $stage7.='<option value="'.$row_department.'">'.$row_department.'</option>';
      }    




          $qrycat="select * from stage_status where company_id='".$_SESSION['company_id']."' and stage = '1'  order by id DESC";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    $row_cat = mysql_fetch_assoc($rscat);
    $df =  json_decode($row_cat['text']);

      $stage1='';
      foreach ($df as $key => $row_department) {
          $stage1.='<option value="'.$row_department.'">'.$row_department.'</option>';
      }    




    $qrycat="select * from stage_status where company_id='".$_SESSION['company_id']."' and stage = '2'  order by id DESC";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    $row_cat = mysql_fetch_assoc($rscat);
    $df =  json_decode($row_cat['text']);

      $stage2='';
      foreach ($df as $key => $row_department) {
          $stage2.='<option value="'.$row_department.'">'.$row_department.'</option>';
      }    



    $qrycat="select * from stage_status where company_id='".$_SESSION['company_id']."' and stage = '3'  order by id DESC";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    $row_cat = mysql_fetch_assoc($rscat);
    $df =  json_decode($row_cat['text']);

      $stage3='';
      foreach ($df as $key => $row_department) {
          $stage3.='<option value="'.$row_department.'">'.$row_department.'</option>';
      }    



    $qrycat="select * from stage_status where company_id='".$_SESSION['company_id']."' and stage = '4'  order by id DESC";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    $row_cat = mysql_fetch_assoc($rscat);
    $df =  json_decode($row_cat['text']);

      $stage4='';
      foreach ($df as $key => $row_department) {
          $stage4.='<option value="'.$row_department.'">'.$row_department.'</option>';
      }    



    $qrycat="select * from stage_status where company_id='".$_SESSION['company_id']."' and stage = '5'  order by id DESC";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    $row_cat = mysql_fetch_assoc($rscat);
    $df =  json_decode($row_cat['text']);

      $stage5='';
      foreach ($df as $key => $row_department) {
          $stage5.='<option value="'.$row_department.'">'.$row_department.'</option>';
      }    



    $qrycat="select * from stage_status where company_id='".$_SESSION['company_id']."' and stage = '6'  order by id DESC";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    $row_cat = mysql_fetch_assoc($rscat);
    $df =  json_decode($row_cat['text']);

      $stage6='';
      foreach ($df as $key => $row_department) {
          $stage6.='<option value="'.$row_department.'">'.$row_department.'</option>';
      }    




      // print_r($stage1);


      // die;       
			
		$tday=date("Y-m-d");
		$yday=date("Y-m-d",strtotime("-1 days"));

     if (isset($_GET['del'])) {

    $protransv="delete from letter_stage2 where sno='".$_GET['del']."'";
      $proftransv = mysql_query($protransv, $db) or die (mysql_error($db));
    
      
      visited($_SERVER['REMOTE_ADDR'], 'Visited:Helpdesk Manager Page/Agreement /Deleted Successfully', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                 

 echo "<script language=javascript>window.location = 'letter_master.php?p=1'</script>"; 
         # code...
       }     


		//=================================================================================// 
		/*--------------  Start: code for register customer using excel/csv file ----------*/
		/*--------------        added by deepak jangir on 29/07/2015  ---------------------*/ 
		//=================================================================================// 


		//=================================================================================// 
		/*--------------  End: code for register customer using excel/csv file ----------*/
		/*--------------        added by deepak jangir on 29/07/2015  ---------------------*/ 
		//=================================================================================// 
		

		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar1.php"); 	/*----------*/
		//==============================================================// 
               
 ?>

<!----------------------- Start : Your page Content ----------------------->
   <!-- Content Wrapper. Contains page content -->
         <section class="content-header col-md-12">
<?php

if(isset($_GET['tkt_id'])){
    $tkt_id = $_GET['tkt_id'];
} else {
    $tkt_id='';
}

if(isset($_GET['userid'])){
    $userid = $_GET['userid'];
} else {
    $userid='';
}

if(isset($_GET['service'])){
    $service = $_GET['service'];
} else {
    $service='';
}

if(isset($_GET['s_date'])){
    $s_date = date('Y-m-d',strtotime($_GET['s_date']));
} else {
    $s_date='';
}

if(isset($_GET['e_date'])){
    $e_date = date('Y-m-d',strtotime($_GET['e_date']));
} else {
    $dateto=date('Y-m-d');
    $e_date = date('Y-m-d');
}
    
if(isset($_GET['search'])){
    if($s_date!='1970-01-01'){
        $b_b="date(date) between '".$s_date."' and '".$e_date."' and ";
    }
    $ad='';


      if ($_GET['stage1']) {
           $aaa="where stage1='".$_GET['stage1']."' and company_id='".$_SESSION['company_id']."'";

        # code...
      }


   //  if($_GET['level']){
   //    $ad="level='".$_GET['level']."' and ";  
   //  }
   //  if($_GET['status']){
   //       $ad="status='".$_GET['status']."' and "; 
   //  }
   //  $aaa_key="";
   //  if($_GET['keyword']){
   //      $aaa_key=" (tkt_id like '%".$_GET['keyword']."%' or service like '%". $_GET['keyword']."%' or subject like '%".$_GET['keyword']."%' ) and "; 
   // }
    // $aaa="where $b_b tkt_id like '%".$_GET['tkt_id']."%'  and $ad service like '%".  mysqli_real_escape_string($conn, $_GET['service'])."%' and $aaa_key company_id='".$_SESSION['company_id']."' and cust_id like '%".$_GET['userid']."%' and assign_to like '%".$_GET['assign_to']."%'";
} elseif (isset($_GET['c_search'])) {
    $aaa="where (tkt_id like '%".$_GET['keyword']."%' or service like '%". $_GET['keyword']."%' or subject like '%".$_GET['keyword']."%' or name like '%".$_GET['keyword']."%') and company_id='".$_SESSION['company_id']."'";
} else {
   $aaa="where company_id='".$_SESSION['company_id']."'";
            
}


?>
          
           
           
          
        </section>

        <!----- Pagination Start ---->

        <?php 
        if(!empty($_GET['r_page'])){
            $r_page = $_GET['r_page'];
        } else {
            $r_page = "15";
        }
        $qrytrans="select * from support_tktdetails $aaa";
        $result1=  mysqli_query($conn, $qrytrans);          
        $a = mysqli_num_rows($result1);
        $max= ceil($a/$r_page);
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

        $s=($p-1)*$r_page;
        $t=($r*$r_page);
        $start=$s+1; 
        if($a>$start+$r_page){
            $end=$start+($r_page-1); 
        } else{
            $end=$a;
        } 
        if($a=='0'){
            $start1 = '0';
        } else {
            $start1 = $start;
        }

        $change = "http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
        $pag='p='.$_REQUEST['p'];
        $lop=$_REQUEST['p']-1;
        $pop=$_REQUEST['p']+1;
        $amla='p='.$lop;
        $amlp='p='.$pop;
        $frt ='p=1';
        $lst='p='.$max;
        ?>

      
        <!--- Pagination #END --->
        <?php
        if(isset($_POST['search_field_update'])){
            if(!empty($_POST['menu'])){
                $menu = implode(",",$_POST['menu']);
            } else {
                $menu = "";
            }
            $searchList="SELECT search_field FROM tbl_search_fields WHERE company_id = ".$_SESSION['company_id']. " AND page_name = 'ticket'";
            $searchList = mysqli_query($conn, $searchList) or die (mysqli_error($conn));
            if( mysqli_num_rows($searchList) > 0){
                $qry_tkt = "UPDATE `tbl_search_fields` SET `search_field`='".$menu."' WHERE page_name = 'ticket' AND company_id = '".$_SESSION['company_id']."'";
                $exe_tkt=$conn->query($qry_tkt);
            } else {
                $qry_tkt = "insert into tbl_search_fields (search_field, page_name, company_id) values ('".$menu."','ticket', '".$_SESSION['company_id']."')";
                $exe_tkt=$conn->query($qry_tkt);
            }
            
            ?>
            <script type="text/javascript">
                alert ("Search Fields Updated Successfully");
                window.location.assign('list_ticket.php?p=1'); 
            </script>
            <?php
        }
        $searchFiels="";
        $searchList="SELECT search_field FROM tbl_search_fields WHERE company_id = ".$_SESSION['company_id']. " AND page_name = 'ticket'";
        $searchList = mysqli_query($conn, $searchList) or die (mysqli_error($conn));
        while($searchListR = mysqli_fetch_assoc($searchList)){
            $searchFiels = $searchListR['search_field'];
        }
        $searchFiels = explode(",",$searchFiels);
        ?>


        <div class="col-md-12">
          <section class="search">
          
            <form method="get" action="letter_stage2_master.php?p=1" name="seach-box" id="search-box">


                 <input type="hidden" name="p" value="1">
             
              <?php if( in_array('1', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
                <div class="form-group">
                   <input type="text" name="tkt_id" class="form-control" placeholder="Ticket ID">
                </div>
              </div>
              <?php } ?>
              
              <?php if( in_array('2', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">
               <div class="form-group">
               
                  <select name="userid" class="form-control js-example-diacritics">
                    <option value="">Select Customer Name</option><?php echo $cuss ?>
                  </select>
                </div> 
              </div>
              <?php } ?>
              
              <?php if( in_array('3', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="stage1" id="stage1" class="form-control" placeholder="Bank Details">
                    <option value="">Select Stage 1</option><?php echo $stage1; ?>
                  </select>
                </div>
              </div>
              <?php } ?>

                <?php if( in_array('3', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="stage2" id="stage2" class="form-control" placeholder="Bank Details">
                    <option value="">Select Stage 2</option><?php echo $stage2; ?>
                  </select>
                </div>
              </div>
              <?php } ?>
                <?php if( in_array('3', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="stage3" id="stage3" class="form-control" placeholder="Bank Details">
                    <option value="">Select Stage 3</option><?php echo $stage3; ?>
                  </select>
                </div>
              </div>
              <?php } ?>
                <?php if( in_array('3', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="stage4" id="stage4" class="form-control" placeholder="Bank Details">
                    <option value="">Select Stage 4</option><?php echo $stage4; ?>
                  </select>
                </div>
              </div>
              <?php } ?>
                <?php if( in_array('3', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="stage5" id="stage5" class="form-control" placeholder="Bank Details">
                    <option value="">Select Stage 5</option><?php echo $stage5; ?>
                  </select>
                </div>
              </div>
              <?php } ?>
                <?php if( in_array('3', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="stage6" id="stage6" class="form-control" placeholder="Bank Details">
                    <option value="">Select Stage 6</option><?php echo $stage6; ?>
                  </select>
                </div>
              </div>
              <?php } ?>
                <?php if( in_array('3', $searchFiels)){ ?>
              <div class="col-md-2 no-padding-left">  
                <div class="form-group">
                  <select name="stage7" id="stage7" class="form-control" placeholder="Bank Details">
                    <option value="">Select Stage 7</option><?php echo $stage7; ?>
                  </select>
                </div>
              </div>
              <?php } ?>
			  
			   
			 
            
              
              <div class="col-md-1 no-padding-left">
                <div class="form-group">
                  <input type="submit" name="search" value="Filter" class="btn blue">
                </form>
                <form method="post" action="" class="display-inline">
                  <div class="search_icon">
                    <span class="fa fa-info-circle fa-2x" onclick="searchDiv()"></span>
                    <div class="search_icon_div" id="search_icon_div">
                    <ul class="list-unstyled">
                      <li> <label> <input type="checkbox" name="menu[]" value="1" <?php if( in_array('1', $searchFiels)){ echo "checked"; }?>> Ticket ID</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="2" <?php if( in_array('2', $searchFiels)){ echo "checked"; }?>> Customer Name</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="3" <?php if( in_array('3', $searchFiels)){ echo "checked"; }?>> Product/Service</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="4" <?php if( in_array('4', $searchFiels)){ echo "checked"; }?>> Assignee Name</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="5" <?php if( in_array('5', $searchFiels)){ echo "checked"; }?>> Status</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="6" <?php if( in_array('6', $searchFiels)){ echo "checked"; }?>> Start Date</label></li>
                      <li> <label> <input type="checkbox" name="menu[]" value="7" <?php if( in_array('7', $searchFiels)){ echo "checked"; }?>> End Date</label></li>
                      <li>  <input type="submit" name="search_field_update" value="Update" class="btn btn-primary btn-xs"> </li>
                    </ul>
                    </div>
                  </div>
                </form>

                </div>
              </div>



              
          </section>
		  
		   <?php 
        if(!empty($_GET['r_page'])){
            $r_page = $_GET['r_page'];
        } else {
            $r_page = "15";
        }
        $qrytrans="select * from support_tktdetails $aaa";
        $result1=  mysqli_query($conn, $qrytrans);          
        $a = mysqli_num_rows($result1);
        $max= ceil($a/$r_page);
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

        $s=($p-1)*$r_page;
        $t=($r*$r_page);
        $start=$s+1; 
        if($a>$start+$r_page){
            $end=$start+($r_page-1); 
        } else{
            $end=$a;
        } 
        if($a=='0'){
            $start1 = '0';
        } else {
            $start1 = $start;
        }

        $change = "http://".$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI'];
        $pag='p='.$_REQUEST['p'];
        $lop=$_REQUEST['p']-1;
        $pop=$_REQUEST['p']+1;
        $amla='p='.$lop;
        $amlp='p='.$pop;
        $frt ='p=1';
        $lst='p='.$max;
        ?>   

          <form action="download_letter_stage2_master.php" method="get">
          <button type="submit" class="dow-btn"  value="Export Customer Details"><i class="fa fa-download"></i></button>
        </form>
        </div>

          
               
          
          
        <section class="cus-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>Stage 2 Master
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                       <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body" style="display: block;">
                    <div class="table-scrollable" >
                       <form action="generate_letter.php" method="POST">
                      <table class="table table-bordered table-hover">
                        <thead>
                          <tr>
                            <th>S.No</th>
                            <th>Ticket ID</th>
                            <th>Customer Name</th>
                           
                            <th>Script Name</th>
                            <th>No Of Shares</th>
                            <th>Claimant Name</th>
                            <!-- <th>Stage 3</th> -->
                            <th>RTA Name</th>
                            <th>RTA Email</th>
                            <th>RTA State</th>
                            <th>Folio Number</th>
                            <th>Stage 1</th>
                            <th style="    width: 130px;" >Stage 2</th>
                            <th style="    width: 130px;">Documents Received</th>
                            <th style="    width: 130px;">Documents Pending</th>
                            <th style="    width: 130px;">Date of Receiving</th>
                            <th style="    width: 130px;">Documents Enclosed in Courier</th>
                            <th style="    width: 130px;">Case Summary</th>
                            <th>Case Type</th>
                            <th>Courier Inward</th>
                            <th>Courier Agency</th>
                            <th>Handed_Over_Stage2 Over </th>
                            <th>Date of Dispatch </th>
							<th>Date of Dispatch NEW </th>
                            <th>Courier Outward RTA</th>
                            <th>POD</th>
                            <th>Status of POD</th>
                            <th>Date of Delivered</th>
                            <th>Date of Delivered NEW</th>
                             <th>Mobile No</th>
                            <th>Email ID</th>
                            <th>G suite link</th>
                          <th>Broker Name</th>
                          
                            
                          </tr>
                        </thead>
                        <tbody class="bg-same">
						
						<?php




         if (!empty($_GET['tkt_id'])) {


             $aaa="where (cust_id like '%".$_GET['tkt_id']."%' or sub_ticket like '%". $_GET['tkt_id']."%'  )   and company_id='".$_SESSION['company_id']."' ";


              // $aaa = "where tkt_id='".$_GET['tkt_id']."' or sub_ticket='".$_GET['tkt_id']."' and  service = 'Recovery Of shares' and company_id='".$_SESSION['company_id']."' ";


                }elseif (!empty($_GET['userid'])) {
                  # code...
                  $aaa = "where cust_email='".$_GET['userid']."'  and company_id='".$_SESSION['company_id']."' ";
                  
                }
                
                // else{
   // $aaa="where ros = 'Recovery Of Shares' and  company_id='".$_SESSION['company_id']."'";
                // }
				
				 else{
   $aaa="where company_id='".$_SESSION['company_id']."'";
                }


                   if (!empty($_GET['stage1'])) {
                  # code...
                  $aaa .= "and stage1='".$_GET['stage1']."' ";
                  
                }
                if (!empty($_GET['stage2'])) {
                  # code...
                  $aaa .= "and stage2='".$_GET['stage2']."' ";
                  
                }

                if (!empty($_GET['stage3'])) {
                  # code...
                  $aaa .= "and stage3='".$_GET['stage3']."' ";
                  
                }
                if (!empty($_GET['stage4'])) {
                  # code...
                  $aaa .= "and stage4='".$_GET['stage4']."' ";
                  
                }
                if (!empty($_GET['stage5'])) {
                  # code...
                  $aaa .= "and stage5='".$_GET['stage5']."' ";
                  
                }
                if (!empty($_GET['stage6'])) {
                  # code...
                  $aaa .= "and stage6='".$_GET['stage6']."' ";
                  
                }



                

                 if(!empty($_GET['r_page'])){
            $r_page = $_GET['r_page'];
        } else {
            $r_page = "15";
        }
        // print_r($aaa);
              echo $qrytrans="select * from stage_master_status $aaa AND stage2 = 'RTA PENDING' AND YEAR(Date_of_delivered_Stage_new2) = 2023";
              // print_r($qrytrans);
              // die;
						 $result1=  mysqli_query($conn, $qrytrans);          
        $a = mysqli_num_rows($result1);
        $max= ceil($a/$r_page);

                                                        if (isset($_GET['p'])) {
                                                            if ($_GET['p'] < 1) {
                                                                $p = 1;
                                                            } else {
                                                                $p = $_REQUEST['p'];
                                                            }
                                                        } else {
                                                            $p = 1;
                                                        }

                                                        if ($p >= $max) {
                                                            if ($p == 1) {
                                                                $q = $r = 1;
                                                            } else {
                                                                $q = $p - 1;
                                                                $r = $p;
                                                            }
                                                        } elseif ($p == "1") {
                                                            $q = $p;
                                                            $r = $p;
                                                        } else {
                                                            $q = $p - 1;
                                                            $r = $p;
                                                        }

                                                        $s = ($p - 1) * 15;
                                                        $t = ($r * 15);
                                                          // $qrytrans = "select * from support_tktdetails ".$agg."' order by tkt_id ASC limit $s,15";   
		$qrytrans="select * from stage_master_status $aaa AND stage2 = 'RTA PENDING'  AND YEAR(Date_of_delivered_Stage_new2) = 2023 order by id DESC limit $s,$r_page";
?>


<script>

  $(document).ready(function(){
    var p = 0;
    for(p=1; p<16; p++){

      console.log(p)
      dat(p)
      }
  })


  function dat(p){
    var script = $("#name_of_script"+p).val();
      $.ajax({
            type: "POST",
           url: "script_get.php",
           dataType: "json",
          encode: true,
        data: {
            'id' : script,
           
        },
        success: function (result) {
        console.log(p,"success", result);
            $("#RTA_Name_Stage2"+p).val(result.rta_name);
            $("#RTA_Email_Stage2"+p).val(result.rta_email);

      },
       })

  }

</script>

<?php

                  $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
                 
              $i=1; /// intializing for row generation
              $o=0;
              $c = 1;

            
                  while ($rowtrans = mysql_fetch_array($rstrans))
              {

              	$cus="where tkt_id='".$rowtrans['cust_id']."'  AND company_id = '".$_SESSION['company_id']."'";

                    $qry_name = "select * from support_tktdetails $cus ";

                      $rs_name = mysqli_query($conn, $qry_name);
              $row_name = mysqli_fetch_array($rs_name);


                 if ($row_name['sub_ticket']) {
    # code...
    if ($row_name['sub_ticket'] == ' A') {

          $tkt_id = $row_name['tkt_id'].$row_name['sub_ticket'];
          // $tkt_id = $row_name['tkt_id'];
    }else{

     $tkt_id = $row_name['sub_ticket'];
     // $tkt_id = $row_name['tkt_id'];
    }
  }else{
     $tkt_id = $row_name['tkt_id'];
  }

               
                     $cus1="where email='".$row_name['cust_id']."' AND company_id = '".$_SESSION['company_id']."'";

               

                  $qry_name1 = "select * from customer $cus1 ";

                  // print_r($qry_name1);
                  // die;
  // echo $qry_name;die();
  $rs_name1 = mysqli_query($conn, $qry_name1);
  $row_name1 = mysqli_fetch_array($rs_name1);


  $customer_name = $row_name1['name'];
  $email = $row_name1['email'];
  $contact = $row_name1['contact'];


								$name = $rowtrans['name'];
                $cus_sno = base64_encode($rowtrans['sno']);
								//echo $name;
								$j = (($_REQUEST['p'] - 1) * 15) + $i;
								echo '<tr id="row'.$j.'">';
                  echo '<td>'.$i.'</td>';
                  echo '<td><input style="width:80px;" type="text" readonly="readonly" name="ticket_id'.$c.'" id="ticket_id'.$c.'" value ="'.$rowtrans['id'].'"></td>';
							
								echo '<td><a href="stage_status_log2.php?id='.$row_name['tkt_id'].'" >'.$customer_name.'</a><span style="display:none;" id="cus_id'.$c.'">'.$rowtrans['sno'].' </span></td>';
								
								echo '<td><input class="wd100" type="text" readonly="readonly" name="name_of_script'.$c.'" id="name_of_script'.$c.'" value ="'.$row_name['name_of_script'].'"></td>';
                
                echo '<td><input class="wd100" type="text" readonly="readonly" name="mobile'.$c.'" id="mobile'.$c.'" value ="'.$row_name['no_of_shares'].'"></td>';

                echo '<td><input onkeyup="input_data('.$row_name['tkt_id'].','.$c.')"  class="wd100" type="text"  name="Claimant_name'.$c.'" id="Claimant_name'.$c.'" value ="'.$rowtrans['Claimant_name'].'"></td>'; 


               


								// echo '<td><input class="wd100" type="text" readonly="readonly"  name="email'.$c.'" id="email'.$c.'" value ="'.$rowtrans['number_of_shares'].'"></td>';

               
                  
     $sql_ticket = "select * from stage_master_status where cust_id = '".$row_name['tkt_id']."' ";

    $data = mysqli_query($conn, $sql_ticket);
    $row_stage_get = mysqli_fetch_array($data);

    $get_status = $row_stage_get['stage2'];
    $get_status3 = $row_stage_get['stage3'];
    $get_status4 = $row_stage_get['stage4'];
    $get_status5 = $row_stage_get['stage5'];
    $get_status6 = $row_stage_get['stage6'];
    $get_status7 = $row_stage_get['stage7'];
    $get_status1 = $row_stage_get['stage1'];
    $srn_number = $row_stage_get['srn_number'];
    $srn_date = $row_stage_get['srn_date'];
    $Case_Type_Stage2 = $row_stage_get['Case_Type_Stage2'];
    $document_recved = $row_stage_get['document_recved'];
    $case_summary = $row_stage_get['case_summary'];
    $Remarks = $row_stage_get['Remarks'];
    $Pending = $row_stage_get['Pending'];
    $Courier_Inward_Stage2 = $row_stage_get['Courier_Inward_Stage2'];
    $Courier_Agency_Stage2 = $row_stage_get['Courier_Agency_Stage2'];
    $Handed_Over_Stage2 = $row_stage_get['Handed_Over_Stage2'];
    $Date_of_Dispatch_Stage2 = $row_stage_get['Date_of_Dispatch_Stage2'];
	 $Date_of_Dispatch_Stage2_new = $row_stage_get['Date_of_Dispatch_Stage2_new'];
    $Courier_Outward_to_RTA_Stage2 = $row_stage_get['Courier_Outward_to_RTA_Stage2'];
    $POD_Stage2 = $row_stage_get['POD_Stage2'];
    $Status_of_POD_Stage2 = $row_stage_get['Status_of_POD_Stage2'];
    $Date_of_delivered_Stage2 = $row_stage_get['Date_of_delivered_Stage2'];
    $Folio_Number_Stage2 = $row_stage_get['Folio_Number_Stage2'];
    $RTA_Name_Stage2 = $row_stage_get['RTA_Name_Stage2'];
    $RTA_State_stage2 = $row_stage_get['RTA_State_stage2'];
    $RTA_Name_Stage2 = $row_stage_get['RTA_Name_Stage2'];
    $RTA_Email_Stage2 = $row_stage_get['RTA_Email_Stage2'];
    $Documents_Enclosed_in_Courier_Stage2 = $row_stage_get['Documents_Enclosed_in_Courier_Stage2'];
    $stage_2_pending = $row_stage_get['stage_2_pending'];
    $Date_of_Receiving_Stage2 = $row_stage_get['Date_of_Receiving_Stage2'];
    $Documents_Received_Stage2 = $row_stage_get['Documents_Received_Stage2'];
    $Date_of_delivered_Stage_new2 = date('d-m-y',$row_stage_get['Date_of_delivered_Stage_new2']);
    $Date_of_delivered_Stage_new2 = $row_stage_get['Date_of_delivered_Stage_new2'];




                    echo '<td><input onkeyup="input_data('.$row_name['tkt_id'].','.$c.')"  class="wd100" type="text"  name="RTA_Name_Stage2'.$c.'" id="RTA_Name_Stage2'.$c.'" value ="'.$RTA_Name_Stage2.'"></td>'; 
                    echo '<td><input onkeyup="input_data('.$row_name['tkt_id'].','.$c.')"  class="wd100" type="text"  name="RTA_Email_Stage2'.$c.'" id="RTA_Email_Stage2'.$c.'" value ="'.$RTA_Email_Stage2.'"></td>'; 
                    echo '<td><input onkeyup="input_data('.$row_name['tkt_id'].','.$c.')"  class="wd100" type="text"  name="RTA_State_stage2'.$c.'" id="RTA_State_stage2'.$c.'" value ="'.$RTA_State_stage2.'"></td>'; 
                    echo '<td><input onkeyup="input_data('.$row_name['tkt_id'].','.$c.')"  class="wd100" type="text"  name="Folio_Number_Stage2'.$c.'" id="Folio_Number_Stage2'.$c.'" value ="'.$Folio_Number_Stage2.'"></td>';

    $qrycat="select * from stage_status where company_id='".$_SESSION['company_id']."' and stage = '1'  order by id DESC";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    $row_cat = mysql_fetch_assoc($rscat);
    $df =  json_decode($row_cat['text']);
    $s = "stage1";
    echo '<td><Select  onchange="chan('.$rowtrans['cust_id'].','.$c.',1)" style="width:150px;" class="form-control" type="text"   name="stage_s'.$c.'" id="stage_s'.$c.'1" >';
  foreach($df as $re){
    if ($re == $get_status1) {
    ?>
  <option selected="" value="<?php echo $re; ?>" ><?php echo $re;?></option>
  <?php
  }else{
    ?>
  <option value="<?php echo $re; ?>" ><?php echo $re;?></option>
    <?php 
  }
   }

  ?></select>

</td>





<?php


    $qrycat="select * from stage_status where company_id='".$_SESSION['company_id']."' and stage = '2'  order by id DESC";
    $rscat = mysql_query($qrycat) or die (mysql_error($db));
    $row_cat = mysql_fetch_assoc($rscat);
    $df =  json_decode($row_cat['text']);
    echo '<td><Select onchange="chan('.$rowtrans['cust_id'].','.$c.',2)" style="width:150px;" class="form-control" class="form-group" type="text"   name="stage_s'.$c.'" id="stage_s'.$c.'2" >';
  foreach($df as $re){
    if ($re == $get_status) {
    ?>
  <option selected="" value="<?php echo $re; ?>" ><?php echo $re;?></option>
  <?php
  }else{
    ?>
  <option value="<?php echo $re; ?>" ><?php echo $re;?></option>
    <?php 
  }
   }

  ?></select>

</td>



<script>
function input_data(ticket_id,c) {
    var input = "";
    var srn_date = "";
    var drive_link = document.getElementById("drive_link"+c).value;
    var Documents_Received_Stage2 = document.getElementById("Documents_Received_Stage2"+c).value;
    var Date_of_Receiving_Stage2 = document.getElementById("Date_of_Receiving_Stage2"+c).value;
    var Date_of_Dispatch_Stage2 = document.getElementById("Date_of_Dispatch_Stage2"+c).value;
	  var Date_of_Dispatch_Stage2_new = document.getElementById("Date_of_Dispatch_Stage2_new"+c).value;
    var Documents_Enclosed_in_Courier_Stage2 = document.getElementById("Documents_Enclosed_in_Courier_Stage2"+c).value;
    // var Remarks = document.getElementById("Remarks"+c).value;
    var Courier_Inward_Stage2 = document.getElementById("Courier_Inward_Stage2"+c).value;
    var case_summary = document.getElementById("case_summary"+c).value;
    var Courier_Agency_Stage2 = document.getElementById("Courier_Agency_Stage2"+c).value;
    var Handed_Over_Stage2 = document.getElementById("Handed_Over_Stage2"+c).value;
    var Courier_Outward_to_RTA_Stage2 = document.getElementById("Courier_Outward_to_RTA_Stage2"+c).value;
    var POD_Stage2 = document.getElementById("POD_Stage2"+c).value;
    var Status_of_POD_Stage2 = document.getElementById("Status_of_POD_Stage2"+c).value;
    var Date_of_delivered_Stage2 = document.getElementById("Date_of_delivered_Stage2"+c).value;
    var Date_of_delivered_Stage_new2 = document.getElementById("Date_of_delivered_Stage_new2"+c).value;
	
    var Case_Type_Stage2 = document.getElementById("Case_Type_Stage2"+c).value;
    var Folio_Number_Stage2 = document.getElementById("Folio_Number_Stage2"+c).value;
    var RTA_State_stage2 = document.getElementById("RTA_State_stage2"+c).value;
    var RTA_Name_Stage2 = document.getElementById("RTA_Name_Stage2"+c).value;
    var Claimant_name = document.getElementById("Claimant_name"+c).value;
    var RTA_Email_Stage2 = document.getElementById("RTA_Email_Stage2"+c).value;
    var stage_2_pending = document.getElementById("stage_2_pending"+c).value;
    

// var input = $("#inp_list_generatedPassword").val();
console.log(input);
if (srn_date == "") {
  srn_date = "";
}else{
  srn_date = srn_date;
}
if(Date_of_delivered_Stage_new2==""){
	Date_of_delivered_Stage_new2="";
}
else{
	Date_of_delivered_Stage_new2=Date_of_delivered_Stage_new2;
}
// $('#output').val(input);
$.ajax({
        type: "POST",
       url: "update_stage_input_filed.php",
       dataType: "json",
      encode: true,
    data: {
        'keyValue' : input,
        'srn_date' : srn_date,
        'ticket_id' : ticket_id,
        'Documents_Received_Stage2' : Documents_Received_Stage2,
        'case_summary' : case_summary,
        'Courier_Inward_Stage2' : Courier_Inward_Stage2,
        'Courier_Agency_Stage2' : Courier_Agency_Stage2,
        'Handed_Over_Stage2' : Handed_Over_Stage2,
        'Courier_Outward_to_RTA_Stage2' : Courier_Outward_to_RTA_Stage2,
        'POD_Stage2' : POD_Stage2,
        'Status_of_POD_Stage2' : Status_of_POD_Stage2,
        'Case_Type_Stage2' : Case_Type_Stage2,
        'Date_of_delivered_Stage2' : Date_of_delivered_Stage2,
        'Folio_Number_Stage2' : Folio_Number_Stage2,
        'RTA_State_stage2' : RTA_State_stage2,
        'RTA_Name_Stage2' : RTA_Name_Stage2,
        'RTA_Email_Stage2' : RTA_Email_Stage2,
        'Claimant_name' : Claimant_name,
        'Date_of_Receiving_Stage2' : Date_of_Receiving_Stage2,
        'Date_of_Dispatch_Stage2' : Date_of_Dispatch_Stage2,
		 'Date_of_Dispatch_Stage2_new' : Date_of_Dispatch_Stage2_new,
        'Documents_Enclosed_in_Courier_Stage2' : Documents_Enclosed_in_Courier_Stage2,
        'stage_2_pending' : stage_2_pending,
        'Date_of_delivered_Stage_new2' : Date_of_delivered_Stage_new2,
    },
    dataType: 'json',
   });
};
</script>


<?php


 echo '<td><input onkeyup="input_data('.$row_name['tkt_id'].','.$c.')"  class="wd100" type="text"  name="Documents_Received_Stage2'.$c.'" id="Documents_Received_Stage2'.$c.'" value ="'.$Documents_Received_Stage2.'"></td>';
 echo '<td><input onkeyup="input_data('.$row_name['tkt_id'].','.$c.')"  class="wd100" type="text"  name="stage_2_pending'.$c.'" id="stage_2_pending'.$c.'" value ="'.$stage_2_pending.'"></td>';

 echo '<td><input onkeyup="input_data('.$row_name['tkt_id'].','.$c.')"  class="wd100" type="text"  name="Date_of_Receiving_Stage2'.$c.'" id="Date_of_Receiving_Stage2'.$c.'" value ="'.$Date_of_Receiving_Stage2.'"></td>';
  echo '<td><input onkeyup="input_data('.$row_name['tkt_id'].','.$c.')"  class="wd100" type="text"  name="Documents_Enclosed_in_Courier_Stage2'.$c.'" id="Documents_Enclosed_in_Courier_Stage2'.$c.'" value ="'.$Documents_Enclosed_in_Courier_Stage2.'"></td>';

echo '<td><input class="wd100" type="text"  onkeyup="input_data('.$row_name['tkt_id'].','.$c.')"   name="case_summary'.$c.'" id="case_summary'.$c.'" value ="'.$case_summary.'"></td>';
echo '<td><input class="wd100" type="text"  onkeyup="input_data('.$row_name['tkt_id'].','.$c.')"   name="Case_Type_Stage2'.$c.'" id="Case_Type_Stage2'.$c.'" value ="'.$Case_Type_Stage2.'"></td>';


  echo '<td><input class="wd100" type="text"  onkeyup="input_data('.$row_name['tkt_id'].','.$c.')"   name="Courier_Inward_Stage2'.$c.'" id="Courier_Inward_Stage2'.$c.'" value ="'.$Courier_Inward_Stage2.'"></td>'; 

  echo '<td><input class="wd100" type="text"  onkeyup="input_data('.$row_name['tkt_id'].','.$c.')"   name="Courier_Agency_Stage2'.$c.'" id="Courier_Agency_Stage2'.$c.'" value ="'.$Courier_Agency_Stage2.'"></td>';
  
  echo '<td><input class="wd100" type="text"  onkeyup="input_data('.$row_name['tkt_id'].','.$c.')"   name="Handed_Over_Stage2'.$c.'" id="Handed_Over_Stage2'.$c.'" value ="'.$Handed_Over_Stage2.'"></td>';
  echo '<td><input class="wd100" type="text"  onkeyup="input_data('.$row_name['tkt_id'].','.$c.')"   name="Date_of_Dispatch_Stage2'.$c.'" id="Date_of_Dispatch_Stage2'.$c.'" value ="'.$Date_of_Dispatch_Stage2.'"></td>';
   echo '<td><input class="wd100" type="date"  onchange="input_data('.$row_name['tkt_id'].','.$c.')"   name="Date_of_Dispatch_Stage2_new'.$c.'" id="Date_of_Dispatch_Stage2_new'.$c.'" value ="'.$Date_of_Dispatch_Stage2_new.'"></td>';
  
  echo '<td><input class="wd100" type="text"  onkeyup="input_data('.$row_name['tkt_id'].','.$c.')"   name="Courier_Outward_to_RTA_Stage2'.$c.'" id="Courier_Outward_to_RTA_Stage2'.$c.'" value ="'.$Courier_Outward_to_RTA_Stage2.'"></td>';


    echo '<td><input class="wd100" type="text"  onkeyup="input_data('.$row_name['tkt_id'].','.$c.')"   name="POD_Stage2'.$c.'" id="POD_Stage2'.$c.'" value ="'.$POD_Stage2.'"></td>';


  echo '<td><input class="wd100" type="text"  onkeyup="input_data('.$row_name['tkt_id'].','.$c.')"   name="Status_of_POD_Stage2'.$c.'" id="Status_of_POD_Stage2'.$c.'" value ="'.$Status_of_POD_Stage2.'"></td>';
  echo '<td><input class="wd100" type="text"  onkeyup="input_data('.$row_name['tkt_id'].','.$c.')"   name="Date_of_delivered_Stage2'.$c.'" id="Date_of_delivered_Stage2'.$c.'" value ="'.$Date_of_delivered_Stage2.'"></td>';
  
 echo '<td><input class="wd100" type="date" onchange="input_data('.$row_name['tkt_id'].','.$c.'); chan('.$rowtrans['cust_id'].','.$c.', 2);" name="Date_of_delivered_Stage_new2'.$c.'" id="Date_of_delivered_Stage_new2'.$c.'" value ="'.$Date_of_delivered_Stage_new2.'"></td>';

echo '<td><input class="wd100" type="text" readonly="readonly" name="userid'.$c.'" id="userid'.$c.'" value ="'.$contact.'"></td>';
                echo '<td><input class="wd150" type="text" readonly="readonly"  name="email_id'.$c.'" id="email_id'.$c.'" value ="'.$email.'"></td>';
                    echo '<td><input onkeyup="input_data('.$row_name['tkt_id'].','.$c.')" class="wd100" type="text" name="drive_link'.$c.'" id="drive_link'.$c.'" value ="'.$rowtrans['drive_link'].'"></td>';
                    echo '<td><input class="wd100" type="text"  onkeyup="name_of_scriptt('.$rowtrans['cust_id'].','.$c.',1)"  name="broker_name'.$c.'" id="broker_name'.$c.'" value ="'.$row_name['broker_name'].'"></td>';
 ?>

















<script>
  
function chan(ticket_id,d,stage){
	
  console.log("opkk");
  var conceptName = document.getElementById("stage_s"+d+stage).value;
  var Dates_of_delivered_Stage_new2 = document.getElementById("Date_of_delivered_Stage_new2"+d).value;
    var cor = document.getElementById("Courier_Outward_to_RTA_Stage2"+d).value;
	 var pod = document.getElementById("POD_Stage2"+d).value;
console.log("okkk")


    $.ajax({
      type: "POST",
      url: "update_stage_status.php",
      data: {"data":conceptName,"ticket_id":ticket_id,"stage":stage,"Date_of_del":Dates_of_delivered_Stage_new2,"cor":cor,"pod":pod},
      dataType: "json",
      encode: true,
      success: function (result) {
        console.log("success", result);
      },
      error: function (result, status, err) {
        console.log("error", result.responseText);
        console.log("error", status.responseText);
        console.log("error", err.Message);
      }
    });


    if(stage == 2 && conceptName == "RTA PENDING"){
      console.log("saurav")
       $.ajax({
      type: "POST",
      url: "email_stage_2_rta_pending.php",
      data: {"data":conceptName,"ticket_id":ticket_id,"stage":stage},
      dataType: "json",
      encode: true,
      success: function (result) {
        console.log("success", result);
      },
      error: function (result, status, err) {
        console.log("error", result.responseText);
        console.log("error", status.responseText);
        console.log("error", err.Message);
      }
    });
    }






console.log(conceptName,"okkk")
     if(stage == 2 && conceptName == "RTA CUSTOMER PENDING"){
      console.log("saurav")
       $.ajax({
      type: "POST",
      url: "rta_customer_pending_stage2.php",
      data: {"data":conceptName,"ticket_id":ticket_id,"stage":stage},
      dataType: "json",
      encode: true,
      success: function (result) {
        console.log("success", result);
      },
      error: function (result, status, err) {
        console.log("error", result.responseText);
        console.log("error", status.responseText);
        console.log("error", err.Message);
      }
    });
    }


}

</script>


<?php






           
								echo '</tr>';
								$i++;
                $c++;
							}

						?>

                        </tbody>
                      </table>
                      <input type="submit" class="btn btn-primary" name="" value="Generate">
              </form>
                    </div>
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
                  </div>
                </div>
                <!--END SAMPLE TABLE PORTLET-->
              </div>
            </div>
          </div>
        </section>
      </div>
       <div class="modal fade" id="viewmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
                                    <div class="modal-dialog" role="document" style="width: 900px;">
                                        <div class="modal-content">

                                        </div>
                                    </div>
                                </div>

                                <script>

  
function name_of_scriptt(ticket_id,c){

    var name_of_script = document.getElementById("name_of_script"+c).value;
    var no_of_shares = document.getElementById("no_of_shares"+c).value;
    var broker_name = document.getElementById("broker_name"+c).value;


    $.ajax({
            type: "POST",
           url: "update_script_name.php",
           dataType: "json",
          encode: true,
        data: {
            'name_of_script' : name_of_script,
            'no_of_shares' : no_of_shares,
            'ticket_id' : ticket_id,
            'broker_name' : broker_name,
        },
        dataType: 'json',
       });



};



</script>
<!----------------------- End : Your page Content ----------------------->
<script src="js/customersScript.js"></script>  <!------------Customers Page Script ------------>
		<?php include_once("footer.php");
	}

 ?>
    