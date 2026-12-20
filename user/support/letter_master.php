<?php 
include_once('chklogin.php');
if ($val==1){
	visited($_SERVER['REMOTE_ADDR'], 'Visited:Support Manager/SLA Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                   
			
	$tday=date("Y-m-d");
	$yday=date("Y-m-d",strtotime("-1 days"));

	//========== CODE FOR DELETE START========================//
	if (isset($_GET['del'])) {

		$protransv="delete from letter_stage2 where sno='".$_GET['del']."'";
		$proftransv = mysql_query($protransv, $db) or die (mysql_error($db));
    
		visited($_SERVER['REMOTE_ADDR'], 'Visited:Helpdesk Manager Page/Agreement /Deleted Successfully', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']);                 

		echo "<script language=javascript>window.location = 'letter_master.php?p=1'</script>"; 
	}     
	//========== CODE FOR DELETE END========================//

	//=========================CODE FOR SEARCH START=============================//
	if (isset($_GET['c_search'])) {
		$key_data=trim($_GET['keyword']);

			$agg="where (support_tktdetails.tkt_id like '%".$key_data."%' or support_tktdetails.sub_ticket like '%".$key_data."%' or letter_stage2.1st_holder_name like '%". $key_data."%' or letter_stage2.mobile_no like '%".$key_data."%' or letter_stage2.email_id like '%".$key_data."%' ) and letter_stage2.company='".$_SESSION['company']."'";
			
	}else{
		$agg = "where letter_stage2.created_by = '".$_SESSION['user']."' and letter_stage2.company='".$_SESSION['company']."'";
	}
	//=========================CODE FOR SEARCH END===============================//

		

		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar1.php"); 	/*----------*/
		//==============================================================// 
		
		
		
		$qry_template ="SELECT type FROM template_stage2 WHERE active_status = 'Active' AND status=1 AND stage = 2 AND company_id = ".$_SESSION['company_id']." ORDER BY order_no ASC";
		$rs_template = mysqli_query($conn, $qry_template) or die (mysqli_error($conn));
		$template = "";
		$templates_array = [];
		while($row_template = mysqli_fetch_assoc($rs_template)){
			$template .="<option value='".$row_template['type']."'>".$row_template['type']."</option>";
			$templates_array[] = $row_template['type'];
		}	 
               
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
            
          </ul>
        </section>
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
                            <th>Select Type</th>
                            <th style="width: 130px;" >Select Status</th>
                            <th>Create Letter</th>
                            <th style="min-width: 130px;">Edit</th>
                            <th style="min-width: 130px;">Downloads</th>
                            <th style="width: 50px;">Action</th>
                            
                          </tr>
                        </thead>
                        <tbody class="bg-same">
						
						<?php
         
		          $qrytrans = "SELECT 
						letter_stage2.*, 
						support_tktdetails.tkt_id as tkt_ids, 
						support_tktdetails.sub_ticket as sub_tickets
					FROM 
						letter_stage2
					LEFT JOIN 
						support_tktdetails 
							ON letter_stage2.ticket_id = support_tktdetails.tkt_id
							$agg";

                   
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
				  $qrytrans = "SELECT 
						letter_stage2.*, 
						support_tktdetails.tkt_id as tkt_ids, 
						support_tktdetails.sub_ticket as sub_tickets
					FROM 
						letter_stage2
					LEFT JOIN 
						support_tktdetails 
							ON letter_stage2.ticket_id = support_tktdetails.tkt_id
							$agg order by letter_stage2.ticket_id ASC limit $s,15";   

				  $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
								 
							$i=1; /// intializing for row generation
							$o=0;
							$c = 1; 

						while ($rowtrans = mysql_fetch_array($rstrans)){
							
							  if ($rowtrans['sub_tickets']) {
								if ($rowtrans['sub_tickets'] == ' A') {
									  $tkt_id = $rowtrans['tkt_ids'].$rowtrans['sub_tickets'];
								}else{

								 $tkt_id = $rowtrans['sub_tickets'];
								}
							  }else{
								 $tkt_id = $rowtrans['tkt_ids'];
							  }
							   
						$name = $rowtrans['name'];
						$cus_sno = base64_encode($rowtrans['sno']);
						//echo $name;
						$j = (($_REQUEST['p'] - 1) * 15) + $i;
					echo '<tr id="row'.$j.'">';
                  echo '<td>'.$i.'</td>';
                  echo '<td><input class="wd150" type="hidden" readonly="readonly" name="ticket_id'.$c.'" id="ticket_id'.$c.'" value ="'.$rowtrans['ticket_id'].'"> '.$tkt_id.'</td>';
							
				echo '<td>'.$rowtrans['1st_holder_name'].'<span style="display:none;" id="cus_id'.$c.'">'.$rowtrans['sno'].' </span></td>';
				echo '<td><input class="wd100" type="text" readonly="readonly" name="userid'.$c.'" id="userid'.$c.'" value ="'.$rowtrans['mobile_no'].'"></td>';
				echo '<td><input class="wd50" type="text" readonly="readonly"  name="email_id'.$c.'" id="email_id'.$c.'" value ="'.$rowtrans['email_id'].'"></td>';
				echo '<td><input class="wd100" type="text" readonly="readonly" name="mobile'.$c.'" id="mobile'.$c.'" value ="'.$rowtrans['company_name'].'"></td>';

				echo '<td><input class="wd100" type="text" readonly="readonly"  name="email'.$c.'" id="email'.$c.'" value ="'.$rowtrans['number_of_shares'].'"></td>';

               

                echo '<td><Select class="form-group" type="text"   name="latter'.$c.'" id="latter'.$c.'" >
                <option value="">Select Type</option>
                <option value="First">Normal</option>
                <option value="Second">Transmission</option>
                <option value="Third">Only ISR Form</option>';
                   echo $template; 
				echo '</select>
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






echo '<td >';
                                                               
//                                                                echo '<a href="view_customer.php?id='.$rowtrans['sno'].'&p='.$_REQUEST['p'].'" class="btn btn-default btn-xs" title="Edit"><i class="fa fa-eye"></i></a> ';
 echo '<a href="stage2_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=2&t=First" class="btn btn-default btn-xs" target="_blank" title="Normal"  ><i class="fa fa-pencil"></i></a> ';
 echo '<a href="stage2_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=2&t=Second" class="btn btn-default btn-xs" target="_blank" title="Transmission"  ><i class="fa fa-pencil"></i></a> ';
 echo '<a href="stage2_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=2&t=Third" class="btn btn-default btn-xs" target="_blank" title="Only ISR Form"  ><i class="fa fa-pencil"></i></a> ';
 
 
 foreach($templates_array as $temp){
	echo '<a href="stage2_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=2&t='.$temp.'" class="btn btn-default btn-xs" target="_blank" title="'.$temp.'" ><i class="fa fa-pencil" ></i></a> ';	
}
                                                                

                                                                 // echo '<a href="letter_master.php?id='.$rowtrans['ticket_id'].'&p='.$_REQUEST['ticket_id'].'" class="btn btn-default btn-xs" target="_blank" title="Edit" ><i class="fa fa-trash"></i></a> ';


                                                               
                                                               
//                                                                . '<button id="nwbtn'.$j.'" onclick=editable('.$j.',\'nwbtn'.$j.'\')  type="button" value="Edit" class="btn btn-default btn-xs" target="_blank"><i class="fa fa-pencil"></i></button>';
echo "</td>"; 







 


	echo '<td >';
                                                               
	//     echo '<a href="view_customer.php?id='.$rowtrans['sno'].'&p='.$_REQUEST['p'].'" class="btn btn-default btn-xs" title="Edit"><i class="fa fa-eye"></i></a> ';
	 echo '<a href="stage2_pdf.php?id='.$rowtrans['ticket_id'].'&type=2&t=First" class="btn btn-default btn-xs" title="Normal" Download ><i class="fa fa-download"></i></a> ';
	 echo '<a href="stage2_pdf.php?id='.$rowtrans['ticket_id'].'&type=2&t=Second" class="btn btn-default btn-xs" title="Transmission" Download ><i class="fa fa-download"></i></a> ';
	 echo '<a href="stage2_pdf.php?id='.$rowtrans['ticket_id'].'&type=2&t=Third" class="btn btn-default btn-xs" title="Only ISR Form" Download ><i class="fa fa-download"></i></a> ';
	 
	 foreach($templates_array as $temp){
		echo '<a href="stage2_pdf.php?id='.$rowtrans['ticket_id'].'&type=2&t='.$temp.'" class="btn btn-default btn-xs" target="_blank" title="'.$temp.'" Download><i class="fa fa-download" ></i></a> ';	
	}

     // echo '<a href="letter_master.php?id='.$rowtrans['ticket_id'].'&p='.$_REQUEST['ticket_id'].'" class="btn btn-default btn-xs" title="Edit" ><i class="fa fa-trash"></i></a> ';


                                                               
                                                               
//      . '<button id="nwbtn'.$j.'" onclick=editable('.$j.',\'nwbtn'.$j.'\')  type="button" value="Edit" class="btn btn-default btn-xs"><i class="fa fa-pencil"></i></button>';
echo "</td>"; 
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
    