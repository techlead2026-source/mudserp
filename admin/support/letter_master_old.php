<?php 
include_once('chklogin.php');
if ($val==1)
    {
visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/SLA Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                   
			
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
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Stage-2 Input Master</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Stage-2 Input Master</h1>
          <ul class="nav navbar-nav navbar-right">
            <!--Add Customer Modal box-->
            <li>
                <form class="form-inline" method='GET' action='letter_master.php?p=1' style="float:right; padding-right:30px;">
                 <div class="form-group">
                   <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;" placeholder="Search by Keyword">
                   <input type="hidden" name="p" value="1">
               </div>
               <div class="form-group">
                   <button class="btn blue" type="submit" name="c_search">Search</button>
               </div>
                                   </form>
           </li>
           <li class="cus-btn"><a  href="letter_stage2.php"><i class="fa fa-plus" data-toggle="tooltip" title="Stage 2"></i></a></li>
           <li class="cus-btn"><a  href="letter_stage3.php"><i class="fa fa-plus" data-toggle="tooltip" title="Stage 3"></i></a></li>
            <!--<li class="cus-btn"><a data-toggle="modal" data-toggle="modal" data-target="#myModal" href=""><i class="fa fa-plus"></i></a>-->
              <!-- Modal -->
             
            </li>
            <!---/ Add Customer Modal box-->
            <!--- bulk Modal box-->
            </li>
         
            <!---/ bulk Modal box-->
          </ul>
        </section>
		<div class="col-md-12">
          <section class="search">
          
            <form method="get" action="letter_master.php?p=1" name="seach-box" id="search-box">

                    <input type="hidden" name="p" value="1">
             
            
              
           

               
               
			   <div class="col-md-1 no-padding-left">
                <div class="form-group">
                  <select class="form-control select2" name="r_page">
                    <option value="15"> 15 Records Per Page</option>
                    <option value="30"> 30 Records Per Page</option>
                    <option value="50"> 50 Records Per Page</option>
                  </select>
                </div>
              </div>
            
              
              <div class="col-md-1 no-padding-left">
                <div class="form-group">
                  <input type="submit" name="search" value="Filter" class="btn blue">
                </form>
				
				</div>
				</div>
				</div>
				
				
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
          
				
        <section class="cus-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>Stage-2 Input Master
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
                            <th>1st Holder Name</th>
                            <th>Mobile No</th>
                            <th>Email ID</th>
                            <th>Company Name</th>
                            <th>Number Of Shares</th>
                            <!-- <th>Stage 3</th> -->
                            <th>Select Type</th>
                            <th style="    width: 130px;" >Select Status</th>
                            <th>Create Letter</th>
                            <th style="    min-width: 130px;">Edits</th>
                            <th style="    min-width: 130px;">Downloads</th>
                            <th style="    width: 50px;">Action</th>
                            
                          </tr>
                        </thead>
                        <tbody class="bg-same">
						<?php
          if (isset($_GET['c_search'])) {
              $erer='';
              $key_data=$_GET['keyword'];
                     $agg="where (ticket_id like '%".$_GET['keyword']."%' or sub_ticket like '%".$_GET['keyword']."%' or 1st_holder_name like '%". $_GET['keyword']."%' or mobile_no like '%".$_GET['keyword']."%' or email_id like '%".$_GET['keyword']."%' $erer) and company='".$_SESSION['company'];
                } 
                else{
                   $agg = "where company='".$_SESSION['company'];
                }
		          $qrytrans = "select * from letter_stage2 ".$agg."'";
              
							$result1=  mysql_query($qrytrans);   
							$total_cus=  mysql_num_rows($result1); // $result1->num_rows;mysql_num_rows
								 
							  $a = mysql_num_rows($result1);
							$max = ceil($a / 15);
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
                                                          $qrytrans = "select * from letter_stage2 ".$agg."' order by ticket_id ASC limit $s,$r_page";   
//							$qrytrans="select * from customer where company='".$_SESSION['company']."' order by sno limit $s,15";
								  $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
								 
							$i=1; /// intializing for row generation
							$o=0;
              $c = 1;

            
								  while ($rowtrans = mysql_fetch_array($rstrans))
							{

                if ($rowtrans['sub_ticket']) {
    # code...
    if ($rowtrans['sub_ticket'] == ' A') {
          $tkt_id = $rowtrans['ticket_id'].$rowtrans['sub_ticket'];
          // $tkt_id = $rowtrans['tkt_id'];
    }else{

     $tkt_id = $rowtrans['sub_ticket'];
     // $tkt_id = $rowtrans['tkt_id'];
    }
  }else{
     $tkt_id = $rowtrans['ticket_id'];
  }
							   
								$name = $rowtrans['name'];
                $cus_sno = base64_encode($rowtrans['sno']);
								//echo $name;
								$j = (($_REQUEST['p'] - 1) * 15) + $i;
								echo '<tr id="row'.$j.'">';
                  echo '<td>'.$i.'</td>';
                  echo '<td><input class="wd150" type="hidden" readonly="readonly" name="ticket_id'.$c.'" id="ticket_id'.$c.'" value ="'.$rowtrans['ticket_id'].'">';

                  echo '<input class="wd150" type="text" readonly="readonly"  value ="'.$tkt_id.'"></td>';
							
								echo '<td>'.$rowtrans['1st_holder_name'].'<span style="display:none;" id="cus_id'.$c.'">'.$rowtrans['sno'].' </span></td>';
								echo '<td><input class="wd100" type="text" readonly="readonly" name="userid'.$c.'" id="userid'.$c.'" value ="'.$rowtrans['mobile_no'].'"></td>';
								echo '<td><input class="wd50" type="text" readonly="readonly"  name="email_id'.$c.'" id="email_id'.$c.'" value ="'.$rowtrans['email_id'].'"></td>';
								echo '<td><input class="wd100" type="text" readonly="readonly" name="mobile'.$c.'" id="mobile'.$c.'" value ="'.$rowtrans['company_name'].'"></td>';

								echo '<td><input class="wd100" type="text" readonly="readonly"  name="email'.$c.'" id="email'.$c.'" value ="'.$rowtrans['number_of_shares'].'"></td>';

                // if ($rowtrans['CERTIFICATE_no1']) {
                //   # code...
                //   echo '<td class="wd200">Recived</td>';
                // }else{
                //   echo '<td class="wd200">Pending</td>';
                // }

                echo '<td><Select class="form-group" type="text"   name="latter'.$c.'" id="latter'.$c.'" >
                <option value="">Select Type</option>
                <option value="First">Normal</option>
                <option value="Second">Transmission</option>
                <option value="Third">Only ISR Form</option>
                <option value="Demat name deletion">Demat name deletion</option>
                <option value="Demat Transmission">Demat Transmission</option>
                <option value="Demat">Demat</option>
                <option value="Original certificate">Original certificate</option>
                <option value="Transmission certificate">Transmission certificate</option>
                <option value="Name deletion certificate">Name deletion certificate</option>
                <option value="Linkintime Normal">Linkintime Normal</option>
                <option value="Linkintime Transmission">Linkintime Transmission</option>
                <option value="Linkintime Name deletion">Linkintime Name deletion</option>
                <option value="TSR Normal">TSR Normal</option>
                <option value="TSR Transmission">TSR Transmission</option>
                <option value="TSR Name deletion">TSR Name deletion</option>
                </td>';
                  
     $sql_ticket = "select * from stage_master_status where cust_id = '".$rowtrans['ticket_id']."' ";

  $data = mysqli_query($conn, $sql_ticket);
  $row_stage_get = mysqli_fetch_array($data);

  $get_status = $row_stage_get['stage2'];


                    $qrycat="select * from stage_status where company_id='".$_SESSION['company_id']."' and stage = '2'  order by id DESC";
                        $rscat = mysql_query($qrycat) or die (mysql_error($db));
                        $row_cat = mysql_fetch_assoc($rscat);
                        $df =  json_decode($row_cat['text']);
                                              
                       echo '<td><Select onchange="chan('.$rowtrans['ticket_id'].','.$c.')" class="form-group" type="text"   name="stage_s'.$c.'" id="stage_s'.$c.'" >';




 
foreach($df as $re){
  if ($re == $get_status) {
  # code...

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
  
function chan(ticket_id,d){
  var conceptName = document.getElementById("stage_s"+d).value;
  // var conceptName = $("#stage_s :selected").val();
  console.log(conceptName);
      // d = document.getElementById("stage_s").value;

console.log("okkk")
    $.ajax({
      type: "POST",
      url: "update_stage_status.php",
      data: {"data":conceptName,"ticket_id":ticket_id},
      dataType: "json",
      encode: true,
    });
}

</script>


<?php






                echo '<td><input class="wd100" type="checkbox"  name="check'.$c.'" id="check'.$c.'" ></td>';


 echo '<td style="width:105px;">';
 echo '<a href="stage2_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=2&t=First" class="btn btn-default btn-xs" target="_blank" title="Normal"  ><i class="fa fa-pencil" ></i></a> ';
 echo '<a href="stage2_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=2&t=Second" class="btn btn-default btn-xs" target="_blank" title="Transmission"  ><i class="fa fa-pencil" ></i></a> ';
 echo '<a href="stage2_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=2&t=Third" class="btn btn-default btn-xs" target="_blank" title="Only ISR Form"  ><i class="fa fa-pencil" ></i></a> ';
 echo '<a href="stage2_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=2&t=Demat name deletion" class="btn btn-default btn-xs" target="_blank" title="Demat name deletion"  ><i class="fa fa-pencil" ></i></a> ';
 echo '<a href="stage2_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=2&t=Demat Transmission" class="btn btn-default btn-xs" target="_blank" title="Demat Transmission"  ><i class="fa fa-pencil" ></i></a> ';
 echo '<a href="stage2_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=2&t=Demat" class="btn btn-default btn-xs" target="_blank" title="Demat"  ><i class="fa fa-pencil" ></i></a> ';
 echo '<a href="stage2_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=2&t=Original certificate" class="btn btn-default btn-xs" target="_blank" title="Original certificate"  ><i class="fa fa-pencil" ></i></a> ';
 echo '<a href="stage2_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=2&t=Transmission certificate" class="btn btn-default btn-xs" target="_blank" title="Transmission certificate"  ><i class="fa fa-pencil" ></i></a> ';
 echo '<a href="stage2_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=2&t=Name deletion certificate" class="btn btn-default btn-xs" target="_blank" title="Name deletion certificate"  ><i class="fa fa-pencil" ></i></a> ';
 echo '<a href="stage2_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=2&t=Linkintime Normal" class="btn btn-default btn-xs" target="_blank" title="Linkintime Normal"  ><i class="fa fa-pencil" ></i></a> ';
 echo '<a href="stage2_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=2&t=Linkintime Normal" class="btn btn-default btn-xs" target="_blank" title="Linkintime Normal"  ><i class="fa fa-pencil" ></i></a> ';
 echo '<a href="stage2_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=2&t=Linkintime Transmission" class="btn btn-default btn-xs" target="_blank" title="Linkintime Transmission"  ><i class="fa fa-pencil" ></i></a> ';
 echo '<a href="stage2_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=2&t=Linkintime Name deletion" class="btn btn-default btn-xs" target="_blank" title="Linkintime Name deletion"  ><i class="fa fa-pencil" ></i></a> ';
 echo '<a href="stage2_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=2&t=TSR Normal" class="btn btn-default btn-xs" target="_blank" title="TSR Normal"  ><i class="fa fa-pencil" ></i></a> ';
 echo '<a href="stage2_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=2&t=TSR Transmission" class="btn btn-default btn-xs" target="_blank" title="TSR Transmission"  ><i class="fa fa-pencil" ></i></a> ';
 echo '<a href="stage2_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=2&t=TSR Name deletion" class="btn btn-default btn-xs" target="_blank" title="TSR Name deletion"  ><i class="fa fa-pencil" ></i></a> </td>';
 

 echo '<td style="width:105px;">';
 echo '<a href="stage2_pdf.php?id='.$rowtrans['ticket_id'].'&type=2&t=First" class="btn btn-default btn-xs" title="Normal" Download ><i class="fa fa-download"></i></a> ';
 echo '<a href="stage2_pdf.php?id='.$rowtrans['ticket_id'].'&type=2&t=Second" class="btn btn-default btn-xs" title="Transmission" Download ><i class="fa fa-download"></i></a> ';
 echo '<a href="stage2_pdf.php?id='.$rowtrans['ticket_id'].'&type=2&t=Third" class="btn btn-default btn-xs" title="Only ISR Form" Download ><i class="fa fa-download"></i></a> ';
 echo '<a href="stage2_pdf.php?id='.$rowtrans['ticket_id'].'&type=2&t=Demat name deletion" class="btn btn-default btn-xs" title="Demat name deletion" Download ><i class="fa fa-download"></i></a> ';
 echo '<a href="stage2_pdf.php?id='.$rowtrans['ticket_id'].'&type=2&t=Demat Transmission" class="btn btn-default btn-xs" title="Demat Transmission" Download ><i class="fa fa-download"></i></a> ';
 echo '<a href="stage2_pdf.php?id='.$rowtrans['ticket_id'].'&type=2&t=Demat" class="btn btn-default btn-xs" title="Demat" Download ><i class="fa fa-download"></i></a> ';
 echo '<a href="stage2_pdf.php?id='.$rowtrans['ticket_id'].'&type=2&t=Original certificate" class="btn btn-default btn-xs" title="Original certificate" Download ><i class="fa fa-download"></i></a> ';
 echo '<a href="stage2_pdf.php?id='.$rowtrans['ticket_id'].'&type=2&t=Transmission certificate" class="btn btn-default btn-xs" title="Transmission certificate" Download ><i class="fa fa-download"></i></a> ';
 echo '<a href="stage2_pdf.php?id='.$rowtrans['ticket_id'].'&type=2&t=Name deletion certificate" class="btn btn-default btn-xs" title="Name deletion certificate" Download ><i class="fa fa-download"></i></a> ';
 echo '<a href="stage2_pdf.php?id='.$rowtrans['ticket_id'].'&type=2&t=Linkintime Normal" class="btn btn-default btn-xs" title="Linkintime Normal" Download ><i class="fa fa-download"></i></a> ';
 echo '<a href="stage2_pdf.php?id='.$rowtrans['ticket_id'].'&type=2&t=Linkintime Normal" class="btn btn-default btn-xs" title="Linkintime Normal" Download ><i class="fa fa-download"></i></a> ';
 echo '<a href="stage2_pdf.php?id='.$rowtrans['ticket_id'].'&type=2&t=Linkintime Transmission" class="btn btn-default btn-xs" title="Linkintime Transmission" Download ><i class="fa fa-download"></i></a> ';
 echo '<a href="stage2_pdf.php?id='.$rowtrans['ticket_id'].'&type=2&t=Linkintime Name deletion" class="btn btn-default btn-xs" title="Linkintime Name deletion" Download ><i class="fa fa-download"></i></a> ';
 echo '<a href="stage2_pdf.php?id='.$rowtrans['ticket_id'].'&type=2&t=TSR Normal" class="btn btn-default btn-xs" title="TSR Normal" Download ><i class="fa fa-download"></i></a> ';
 echo '<a href="stage2_pdf.php?id='.$rowtrans['ticket_id'].'&type=2&t=TSR Transmission" class="btn btn-default btn-xs" title="TSR Transmission" Download ><i class="fa fa-download"></i></a> ';
 echo '<a href="stage2_pdf.php?id='.$rowtrans['ticket_id'].'&type=2&t=TSR Name deletion" class="btn btn-default btn-xs" title="TSR Name deletion" Download ><i class="fa fa-download"></i></a> </td>';

               
  echo '<td><a href="letter_master.php?del='.$rowtrans['sno'].'&p='.$_REQUEST['ticket_id'].'" class="btn btn-default btn-xs" title="Delete" ><i class="fa fa-trash"></i></a></td> ';
								echo '
									  </td>';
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
<!----------------------- End : Your page Content ----------------------->
<script src="js/customersScript.js"></script>  <!------------Customers Page Script ------------>
		<?php include_once("footer.php");
	}

 ?>
    