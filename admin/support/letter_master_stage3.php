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
         

		if (isset($_GET['c_search'])) {
			$erer='';
			$key_data=$_GET['keyword'];
			$agg="where (support_tktdetails.tkt_id like '%".$_GET['keyword']."%' or support_tktdetails.sub_ticket like '%".$_GET['keyword']."%' or letter_stage2.1st_holder_name like '%". $_GET['keyword']."%' or letter_stage2.mobile_no like '%".$_GET['keyword']."%' or letter_stage2.email_id like '%".$_GET['keyword']."%') and letter_stage2.company='".$_SESSION['company']."' AND letter_stage2.CERTIFICATE_no1 != ''";
		}else{
		   $agg = "where letter_stage2.CERTIFICATE_no1 != '' and letter_stage2.company='".$_SESSION['company']."'";
		}
		
		
		
		
 ?>

<!----------------------- Start : Your page Content ----------------------->
   <!-- Content Wrapper. Contains page content -->
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">Stage-3 Input Master</li>
          </ol>
        </section>
        <section class="content-header">
          <h1>Stage-3 Input Master</h1>
          <ul class="nav navbar-nav navbar-right">
            <!--Add Customer Modal box-->
            <li>
                <form class="form-inline" method='GET' action='letter_master_stage3.php?p=1' style="float:right; padding-right:30px;">
                 <div class="form-group">
                   <input class="form-control" type="text" name="keyword" id="keyword" style="width:260px;" placeholder="Search by Keyword">
                   <input type="hidden" name="p" value="1">
               </div>
               <div class="form-group">
                   <button class="btn blue" type="submit" name="c_search">Search</button>
               </div>
                                   </form>
           </li>
          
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
          
            <form method="get" action="letter_master_stage3.php?p=1" name="seach-box" id="search-box">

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
                      <i class="fa fa-cogs"></i>Stage- 3 Input Master 
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                       <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body" style="display: block;">
                    <div class="table-scrollable" >
                       <form action="generate_letter3.php" method="POST">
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
<!--                             <th>Stage 3</th>
 -->                            <th>Select Type</th>

                            <th>Create Letter</th>
                            <th style="    width: 150px;">Edit</th>
                            <th style="    width: 150px;">Downloads</th>
                            <th style="    width: 150px;">Word Downloads</th>
                             <th style="    width: 150px;">Select Status</th>
                            <th style="    width: 50px;">Action</th>
                            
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
      
      // print_r($qrytrans);

      // die;
//							$qrytrans="select * from customer where company='".$_SESSION['company']."'";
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
							$agg order by letter_stage2.ticket_id ASC limit $s,$r_page";   

							$rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
								 
							$i=1; /// intializing for row generation
							$o=0;
              $c = 1;

            
								  while ($rowtrans = mysql_fetch_array($rstrans))
							{
/*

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
  */
  
  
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
                echo '<input class="wd150" type="hidden" readonly="readonly" name="ticket_id'.$c.'" id="ticket_id'.$c.'" value ="'.$rowtrans['ticket_id'].'">';
								$j = (($_REQUEST['p'] - 1) * 15) + $i;
								echo '<tr id="row'.$j.'">';
                echo '<td>'.$i.'</td>';
                echo '<td><input class="wd150" type="text" readonly="readonly"  id="ticket_id'.$c.'" value ="'.$tkt_id.'"></td>';
								echo '<td>'.$rowtrans['1st_holder_name'].'<span style="display:none;" id="cus_id'.$c.'">'.$rowtrans['sno'].' </span></td>';
								echo '<td><input class="wd100" type="text" readonly="readonly" name="userid'.$c.'" id="userid'.$c.'" value ="'.maskPhone($rowtrans['mobile_no']).'"></td>';
								echo '<td><input class="wd50" type="text" readonly="readonly"  name="email_id'.$c.'" id="email_id'.$c.'" value ="'.maskEmail($rowtrans['email_id']).'"></td>';
								echo '<td><input class="wd100" type="text" readonly="readonly" name="mobile'.$c.'" id="mobile'.$c.'" value ="'.$rowtrans['company_name'].'"></td>';
								echo '<td><input class="wd100" type="text" readonly="readonly"  name="email'.$c.'" id="email'.$c.'" value ="'.$rowtrans['number_of_shares'].'"></td>';

                // if ($rowtrans['CERTIFICATE_no1']) {
                //   # code...
                //   echo '<td class="wd200">Recived</td>';
                // }else{
                //   echo '<td class="wd200">Pending</td>';
                // }

                echo '<td><Select  class="form-control wd100" type="text"   name="latter'.$c.'" id="latter'.$c.'" >
                <option value="">Select Type</option>
                <option value="Only Duplicate _RIL">Only Duplicate _RIL</option>
                <option value="ONLY DUPLICATE SEBI">ONLY DUPLICATE SEBI</option>
                <option value="Only Dup_Kfin">Only Dup_Kfin</option>
                <option value="ONLY DUPLICATE LINKIN">ONLY DUPLICATE LINKIN</option>
                <option value="ONLY DUPLICATE TSR">ONLY DUPLICATE TSR</option>
                <option value="Only Dup_L&T">Only Dup_L&T</option>
                <option value="Affidavt for Name Mismatch">Affidavt for Name Mismatch</option>
                <option value="Affidavt for Address Change">Affidavt for Address Change</option>
                <option value="Copy of ONLY TRANSMISSION">Copy of ONLY TRANSMISSION</option>
                <option value="Copy of ONLY TRANSMISSION SEBI">Copy of ONLY TRANSMISSION SEBI</option>
                <option value="Copy of ONLY TRANSMISSION KFIN">Copy of ONLY TRANSMISSION KFIN</option>
                <option value="Only Transmission_Linkin Time">Only Transmission_Linkin Time</option>
                <option value="Only Transmission_TSR Darashaw">Only Transmission_TSR Darashaw</option>
                <option value="Only Transmission_L&T">Only Transmission_L&T</option>
                <option value="Only IEPF_IEPF">Only IEPF_IEPF</option>
                <option value="Duplicate cum IEPF _RIL">Duplicate cum IEPF _RIL</option>
                <option value="DUPLICATE cum IEPF_ SEBI">DUPLICATE cum IEPF_ SEBI</option>
                <option value="Dup cum IEPF_Kfin">Dup cum IEPF_Kfin</option>
                <option value="DUPLICATE cum IEPF_LINKIN">DUPLICATE cum IEPF_LINKIN</option>
                <option value="DUPLICATE cum IEPF_TSR">DUPLICATE cum IEPF_TSR</option>
                <option value="Dup cum IEPF_L&T">Dup cum IEPF_L&T</option>
                <option value="Transmission cum IEPF RIL">Transmission cum IEPF RIL</option>
                <option value="Transmission cum IEPF SEBI">Transmission cum IEPF SEBI</option>
                <option value="Transmission cum IEFP KFIN">Transmission cum IEFP KFIN</option>
                <option value="Name Deletion cum Iepf kfin">Name Deletion cum Iepf kfin</option>
                <option value="Name deletion cum IEPF_Linkin Time">Name deletion cum IEPF_Linkin Time</option>
                <option value="Name deletion cum IEPF_RIL">Name deletion cum IEPF_RIL</option>
                <option value="Dup. Cum Name Deletion KFIN">Dup. Cum Name Deletion KFIN</option>
                <option value="Name Deletion cum Duplicate _RIL">Name Deletion cum Duplicate _RIL</option>
                <option value="Redispatch of Share certificates">Redispatch of Share certificates</option>
                <option value="Exchange of share certificates">Exchange of share certificates</option>
                <option value="Only Suspense">Only Suspense</option>
                <option value="Dup. cum Transmission kfin">Dup. cum Transmission kfin</option>
                <option value="Duplicate cum Transmission_Linkin Time">Duplicate cum Transmission_Linkin Time</option>
                <option value="Duplicate cum Transmission_TSR Darashaw">Duplicate cum Transmission_TSR Darashaw</option>
                <option value="Duplicate cum Transmission_L&T">Duplicate cum Transmission_L&T</option>
                <option value="Dup. cum Transmission RIL">Dup. cum Transmission RIL</option>
                <option value="Dup. cum Transmission SEBI">Dup. cum Transmission SEBI</option>
                <option value="Only Demat">Only Demat</option>
                <option value="ONLY NAME DELETION">ONLY NAME DELETION</option>
                <option value="Transmission cum Duplicate Cum IEPF RIL">Transmission cum Duplicate Cum IEPF RIL</option>
                <option value="Transmission cum Duplicate Cum IEPF Kfin">Transmission cum Duplicate Cum IEPF Kfin</option>
                <option value="Transmission cum Duplicate Cum IEPF SEBI">Transmission cum Duplicate Cum IEPF SEBI</option>
                <option value="Duplicate cum name deletion SEBI">Duplicate cum name deletion SEBI</option>
                <option value="Name deletion cum IEPF SEBI">Name deletion cum IEPF SEBI</option>
                <option value="Transmission Cum Duplicate Cum IEPF KFIN">Transmission Cum Duplicate Cum IEPF KFIN</option>
                <option value="TSR Duplicate Cum IEPF">TSR Duplicate Cum IEPF</option>
                <option value="TSR Transmission Cum IEPF">TSR Transmission Cum IEPF</option>
                <option value="TSR Transmission Cum Duplicate Cum IEPF">TSR Transmission Cum Duplicate Cum IEPF</option>
				
                <option value="New_Transmission_Draft">New_Transmission_Draft</option>
              
                </td>';
                

                echo '<td><input class="wd100" type="checkbox"  name="check'.$c.'" id="check'.$c.'" ></td>';
 

?>


<td>

<Select class="form-control" type="text"   name="latter'.$c.'" id="latter'.$c." onchange="window.location.href=this.value;" >
                <option value="">Select Type</option>
                
        
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Only Duplicate _RIL' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Only Duplicate _RIL</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=ONLY DUPLICATE SEBI' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">ONLY DUPLICATE SEBI</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Only Dup_Kfin' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Only Dup_Kfin</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=ONLY DUPLICATE LINKIN' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">ONLY DUPLICATE LINKIN</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=ONLY DUPLICATE TSR' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">ONLY DUPLICATE TSR</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Only Dup_L&T' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Only Dup_L&T</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Affidavt for Name Mismatch' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Affidavt for Name Mismatch</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Affidavt for Address Change' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Affidavt for Address Change</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Copy of ONLY TRANSMISSION' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Copy of ONLY TRANSMISSION</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Copy of ONLY TRANSMISSION SEBI' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Copy of ONLY TRANSMISSION SEBI</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Copy of ONLY TRANSMISSION KFIN' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Copy of ONLY TRANSMISSION KFIN</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Only Transmission_Linkin Time' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Only Transmission_Linkin Time</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Only Transmission_TSR Darashaw' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Only Transmission_TSR Darashaw</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Only Transmission_L&T' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Only Transmission_L&T</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Only IEPF_IEPF' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Only IEPF_IEPF</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Duplicate cum IEPF _RIL' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Duplicate cum IEPF _RIL</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=DUPLICATE cum IEPF_ SEBI' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">DUPLICATE cum IEPF_ SEBI</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Dup cum IEPF_Kfin' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Dup cum IEPF_Kfin</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=DUPLICATE cum IEPF_LINKIN' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">DUPLICATE cum IEPF_LINKIN</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=DUPLICATE cum IEPF_TSR' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">DUPLICATE cum IEPF_TSR</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Dup cum IEPF_L&T' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Dup cum IEPF_L&T</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Transmission cum IEPF RIL' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Transmission cum IEPF RIL</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Transmission cum IEPF SEBI' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Transmission cum IEPF SEBI</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Transmission cum IEFP KFIN' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Transmission cum IEFP KFIN</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Transmission cum Duplicate Cum IEPF Kfin' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Transmission cum Duplicate Cum IEPF Kfin</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Trasmission cum Duplicate Cum IEPF SEBI' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Trasmission cum Duplicate Cum IEPF SEBI</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Transmission cum Duplicate Cum IEPF RIL' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Transmission cum Duplicate Cum IEPF RIL</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Name Deletion cum Iepf kfin' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Name Deletion cum Iepf kfin</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Name deletion cum IEPF_Linkin Time' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Name deletion cum IEPF_Linkin Time</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Name deletion cum IEPF_RIL' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Name deletion cum IEPF_RIL</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Dup. Cum Name Deletion KFIN' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Dup. Cum Name Deletion KFIN</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Name Deletion cum Duplicate _RIL' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Name Deletion cum Duplicate _RIL</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Redispatch of Share certificates' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Redispatch of Share certificates</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Exchange of share certificates' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Exchange of share certificates</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Only Suspense' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Only Suspense</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Dup. cum Transmission kfin' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Dup. cum Transmission kfin</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Duplicate cum Transmission_Linkin Time' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Duplicate cum Transmission_Linkin Time</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Duplicate cum Transmission_TSR Darashaw' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Duplicate cum Transmission_TSR Darashaw</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Duplicate cum Transmission_L&T' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Duplicate cum Transmission_L&T</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Dup. cum Transmission RIL' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Dup. cum Transmission RIL</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Dup. cum Transmission SEBI' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Dup. cum Transmission SEBI</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Only Demat' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Only Demat</a></option>
                <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=ONLY NAME DELETION' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">ONLY NAME DELETION</a></option>

                 <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=ONLY NAME DELETION _KFIN' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">ONLY NAME DELETION _KFIN</a></option>


                  <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=ONLY NAME DELETION _LINKIN' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">ONLY NAME DELETION _LINKIN</a></option>


                   <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=DUP. CUM NAME DELETION_LINKIN' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">DUP. CUM NAME DELETION_LINKIN</a></option>
                   <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Transmission cum Duplicate Cum IEPF SEBI' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Transmission cum Duplicate Cum IEPF SEBI</a></option>
                   <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Duplicate cum name deletion SEBI' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Duplicate cum name deletion SEBI</a></option>
                   <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Name deletion cum IEPF SEBI' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Name deletion cum IEPF SEBI</a></option>
                   <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=Transmission Cum Duplicate Cum IEPF KFIN' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Transmission Cum Duplicate Cum IEPF KFIN</a></option>
                   <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=TSR Duplicate Cum IEPF' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">TSR Duplicate Cum IEPF</a></option>
                   <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=TSR Transmission Cum IEPF' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">TSR Transmission Cum IEPF</a></option>
                   <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=TSR Transmission Cum Duplicate Cum IEPF' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">TSR Transmission Cum Duplicate Cum IEPF</a></option>
                   <option value="<?php echo 'stage3_pdf_edit.php?id='.$rowtrans['ticket_id'].'&type=3&t=New_Transmission_Draft' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">New_Transmission_Draft</a></option>
               
                </Select>

    </td>



<td>

<Select class="form-control" type="text"   name="latter'.$c.'" id="latter'.$c." onchange="window.location.href=this.value;" >
                <option value="">Select Type</option>
                
        
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Only Duplicate _RIL' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Only Duplicate _RIL</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=ONLY DUPLICATE SEBI' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">ONLY DUPLICATE SEBI</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Only Dup_Kfin' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Only Dup_Kfin</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=ONLY DUPLICATE LINKIN' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">ONLY DUPLICATE LINKIN</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=ONLY DUPLICATE TSR' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">ONLY DUPLICATE TSR</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Only Dup_L&T' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Only Dup_L&T</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Affidavt for Name Mismatch' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Affidavt for Name Mismatch</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Affidavt for Address Change' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Affidavt for Address Change</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Copy of ONLY TRANSMISSION' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Copy of ONLY TRANSMISSION</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Copy of ONLY TRANSMISSION SEBI' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Copy of ONLY TRANSMISSION SEBI</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Copy of ONLY TRANSMISSION KFIN' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Copy of ONLY TRANSMISSION KFIN</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Only Transmission_Linkin Time' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Only Transmission_Linkin Time</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Only Transmission_TSR Darashaw' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Only Transmission_TSR Darashaw</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Only Transmission_L&T' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Only Transmission_L&T</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Only IEPF_IEPF' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Only IEPF_IEPF</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Duplicate cum IEPF _RIL' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Duplicate cum IEPF _RIL</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=DUPLICATE cum IEPF_ SEBI' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">DUPLICATE cum IEPF_ SEBI</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Dup cum IEPF_Kfin' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Dup cum IEPF_Kfin</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=DUPLICATE cum IEPF_LINKIN' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">DUPLICATE cum IEPF_LINKIN</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=DUPLICATE cum IEPF_TSR' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">DUPLICATE cum IEPF_TSR</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Dup cum IEPF_L&T' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Dup cum IEPF_L&T</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Transmission cum IEPF RIL' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Transmission cum IEPF RIL</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Transmission cum IEPF SEBI' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Transmission cum IEPF SEBI</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Transmission cum IEFP KFIN' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Transmission cum IEFP KFIN</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Transmission cum Duplicate Cum IEPF Kfin' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Transmission cum Duplicate Cum IEPF Kfin</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Trasmission cum Duplicate Cum IEPF SEBI' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Trasmission cum Duplicate Cum IEPF SEBI</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Transmission cum Duplicate Cum IEPF RIL' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Transmission cum Duplicate Cum IEPF RIL</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Name Deletion cum Iepf kfin' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Name Deletion cum Iepf kfin</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Name deletion cum IEPF_Linkin Time' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Name deletion cum IEPF_Linkin Time</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Name deletion cum IEPF_RIL' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Name deletion cum IEPF_RIL</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Dup. Cum Name Deletion KFIN' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Dup. Cum Name Deletion KFIN</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Name Deletion cum Duplicate _RIL' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Name Deletion cum Duplicate _RIL</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Redispatch of Share certificates' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Redispatch of Share certificates</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Exchange of share certificates' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Exchange of share certificates</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Only Suspense' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Only Suspense</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Dup. cum Transmission kfin' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Dup. cum Transmission kfin</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Duplicate cum Transmission_Linkin Time' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Duplicate cum Transmission_Linkin Time</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Duplicate cum Transmission_TSR Darashaw' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Duplicate cum Transmission_TSR Darashaw</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Duplicate cum Transmission_L&T' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Duplicate cum Transmission_L&T</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Dup. cum Transmission RIL' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Dup. cum Transmission RIL</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Dup. cum Transmission SEBI' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Dup. cum Transmission SEBI</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Only Demat' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Only Demat</a></option>
                <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=ONLY NAME DELETION' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">ONLY NAME DELETION</a></option>

                 <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=ONLY NAME DELETION _KFIN' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">ONLY NAME DELETION _KFIN</a></option>


                  <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=ONLY NAME DELETION _LINKIN' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">ONLY NAME DELETION _LINKIN</a></option>


                   <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=DUP. CUM NAME DELETION_LINKIN' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">DUP. CUM NAME DELETION_LINKIN</a></option>
                   <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Transmission cum Duplicate Cum IEPF SEBI' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Transmission cum Duplicate Cum IEPF SEBI</a></option>
                   <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Duplicate cum name deletion SEBI' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Duplicate cum name deletion SEBI</a></option>
                   <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Name deletion cum IEPF SEBI' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Name deletion cum IEPF SEBI</a></option>
                   <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=Transmission Cum Duplicate Cum IEPF KFIN' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Transmission Cum Duplicate Cum IEPF KFIN</a></option>
                   <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=TSR Duplicate Cum IEPF' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">TSR Duplicate Cum IEPF</a></option>
                   <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=TSR Transmission Cum IEPF' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">TSR Transmission Cum IEPF</a></option>
                   <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=TSR Transmission Cum Duplicate Cum IEPF' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">TSR Transmission Cum Duplicate Cum IEPF</a></option>
                   <option value="<?php echo 'stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=3&t=New_Transmission_Draft' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">New_Transmission_Draft</a></option>
               
                </Select>

    </td>
	
	
	
<td>

<Select class="form-control" type="text"   name="latter'.$c.'" id="latter'.$c." onchange="window.location.href=this.value;" >
                <option value="">Select Type</option>
                
        
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Only Duplicate _RIL' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Only Duplicate _RIL</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=ONLY DUPLICATE SEBI' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">ONLY DUPLICATE SEBI</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Only Dup_Kfin' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Only Dup_Kfin</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=ONLY DUPLICATE LINKIN' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">ONLY DUPLICATE LINKIN</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=ONLY DUPLICATE TSR' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">ONLY DUPLICATE TSR</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Only Dup_L&T' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Only Dup_L&T</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Affidavt for Name Mismatch' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Affidavt for Name Mismatch</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Affidavt for Address Change' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Affidavt for Address Change</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Copy of ONLY TRANSMISSION' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Copy of ONLY TRANSMISSION</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Copy of ONLY TRANSMISSION SEBI' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Copy of ONLY TRANSMISSION SEBI</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Copy of ONLY TRANSMISSION KFIN' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Copy of ONLY TRANSMISSION KFIN</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Only Transmission_Linkin Time' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Only Transmission_Linkin Time</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Only Transmission_TSR Darashaw' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Only Transmission_TSR Darashaw</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Only Transmission_L&T' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Only Transmission_L&T</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Only IEPF_IEPF' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Only IEPF_IEPF</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Duplicate cum IEPF _RIL' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Duplicate cum IEPF _RIL</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=DUPLICATE cum IEPF_ SEBI' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">DUPLICATE cum IEPF_ SEBI</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Dup cum IEPF_Kfin' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Dup cum IEPF_Kfin</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=DUPLICATE cum IEPF_LINKIN' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">DUPLICATE cum IEPF_LINKIN</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=DUPLICATE cum IEPF_TSR' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">DUPLICATE cum IEPF_TSR</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Dup cum IEPF_L&T' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Dup cum IEPF_L&T</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Transmission cum IEPF RIL' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Transmission cum IEPF RIL</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Transmission cum IEPF SEBI' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Transmission cum IEPF SEBI</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Transmission cum IEFP KFIN' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Transmission cum IEFP KFIN</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Transmission cum Duplicate Cum IEPF Kfin' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Transmission cum Duplicate Cum IEPF Kfin</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Trasmission cum Duplicate Cum IEPF SEBI' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Trasmission cum Duplicate Cum IEPF SEBI</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Transmission cum Duplicate Cum IEPF RIL' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Transmission cum Duplicate Cum IEPF RIL</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Name Deletion cum Iepf kfin' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Name Deletion cum Iepf kfin</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Name deletion cum IEPF_Linkin Time' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Name deletion cum IEPF_Linkin Time</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Name deletion cum IEPF_RIL' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Name deletion cum IEPF_RIL</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Dup. Cum Name Deletion KFIN' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Dup. Cum Name Deletion KFIN</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Name Deletion cum Duplicate _RIL' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Name Deletion cum Duplicate _RIL</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Redispatch of Share certificates' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Redispatch of Share certificates</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Exchange of share certificates' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Exchange of share certificates</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Only Suspense' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Only Suspense</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Dup. cum Transmission kfin' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Dup. cum Transmission kfin</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Duplicate cum Transmission_Linkin Time' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Duplicate cum Transmission_Linkin Time</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Duplicate cum Transmission_TSR Darashaw' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Duplicate cum Transmission_TSR Darashaw</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Duplicate cum Transmission_L&T' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Duplicate cum Transmission_L&T</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Dup. cum Transmission RIL' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Dup. cum Transmission RIL</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Dup. cum Transmission SEBI' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Dup. cum Transmission SEBI</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Only Demat' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Only Demat</a></option>
                <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=ONLY NAME DELETION' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">ONLY NAME DELETION</a></option>

                 <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=ONLY NAME DELETION _KFIN' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">ONLY NAME DELETION _KFIN</a></option>


                  <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=ONLY NAME DELETION _LINKIN' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">ONLY NAME DELETION _LINKIN</a></option>


                   <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=DUP. CUM NAME DELETION_LINKIN' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">DUP. CUM NAME DELETION_LINKIN</a></option>
                   <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Transmission cum Duplicate Cum IEPF SEBI' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Transmission cum Duplicate Cum IEPF SEBI</a></option>
                   <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Duplicate cum name deletion SEBI' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Duplicate cum name deletion SEBI</a></option>
                   <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Name deletion cum IEPF SEBI' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Name deletion cum IEPF SEBI</a></option>
                   <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=Transmission Cum Duplicate Cum IEPF KFIN' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">Transmission Cum Duplicate Cum IEPF KFIN</a></option>
                   <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=TSR Duplicate Cum IEPF' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">TSR Duplicate Cum IEPF</a></option>
                   <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=TSR Transmission Cum IEPF' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">TSR Transmission Cum IEPF</a></option>
                   <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=TSR Transmission Cum Duplicate Cum IEPF' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">TSR Transmission Cum Duplicate Cum IEPF</a></option>
                   <option value="<?php echo 'stage3_pdf_edit_n.php?id='.$rowtrans['ticket_id'].'&type=3&t=New_Transmission_Draft' ?>"><a download href="" class="btn btn-default btn-xs" title="Download">New_Transmission_Draft</a></option>
               
                </Select>

    </td>
	
    <?php

 $sql_ticket = "select * from stage_master_status where cust_id = '".$rowtrans['ticket_id']."' ";

  $data = mysqli_query($conn, $sql_ticket);
  $row_stage_get = mysqli_fetch_array($data);

  $get_status = $row_stage_get['stage3'];


                    $qrycat="select * from stage_status where company_id='".$_SESSION['company_id']."' and stage = '3'  order by id DESC";
                        $rscat = mysql_query($qrycat) or die (mysql_error($db));
                        $row_cat = mysql_fetch_assoc($rscat);
                        $df =  json_decode($row_cat['text']);
                                              
                       echo '<td><Select onchange="chan('.$rowtrans['ticket_id'].','.$c.')" class="form-control" type="text"   name="stage_s'.$c.'" id="stage_s'.$c.'" >';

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

function chan(ticket_id,d){
  var conceptName = document.getElementById("stage_s"+d).value;
  // var conceptName = $("#stage_s :selected").val();
  console.log(conceptName);
      // d = document.getElementById("stage_s").value;

// console.log("okkk")
    $.ajax({
      type: "POST",
      url: "update_stage_status.php",
      data: {"data":conceptName,"ticket_id":ticket_id,"stage":3},
      dataType: "json",
      encode: true,
    });
}

</script>

<?php 

								echo '<td style="width:105px;">';
                                                               
//                                                                echo '<a href="view_customer.php?id='.$rowtrans['sno'].'&p='.$_REQUEST['p'].'" class="btn btn-default btn-xs" title="Edit"><i class="fa fa-eye"></i></a> ';
// echo '<a href="stage3_pdf.php?id='.$rowtrans['ticket_id'].'&type=2&t=3" class="btn btn-default btn-xs" title="Download" download><i class="fa fa-download"></i></a> ';


                                                                 echo '<a href="letter_master.php?del='.$rowtrans['sno'].'&p='.$_REQUEST['ticket_id'].'" class="btn btn-default btn-xs" title="Delete" ><i class="fa fa-trash"></i></a> ';

                                                                 // echo '<a href="letter_master.php?id='.$rowtrans['ticket_id'].'&p='.$_REQUEST['ticket_id'].'" class="btn btn-default btn-xs" title="Edit" ><i class="fa fa-trash"></i></a> ';
//                                                                . '<button id="nwbtn'.$j.'" onclick=editable('.$j.',\'nwbtn'.$j.'\')  type="button" value="Edit" class="btn btn-default btn-xs"><i class="fa fa-pencil"></i></button>';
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

<script type="text/javascript">
  function displaySubMenu(){
    var x = document.getElementById("actn_btn_menu");
    if (x.style.display === "block") {
      $("#actn_btn_menu").slideUp("slow");
    } else {
      $("#actn_btn_menu").slideDown("slow");
    }
  }

  function displaySubMenu1(ids){
    var x = document.getElementById("tbl_actn_btn_menu"+ids);
    if (x.style.display === "block") {
      $("#tbl_actn_btn_menu"+ids).slideUp("slow");
    } else {
      $(".tbl_actn_btn_menu").slideUp("slow");
      $("#tbl_actn_btn_menu"+ids).slideDown("slow");
    }
  }

  function searchDiv(){
    var x = document.getElementById("search_icon_div");
    if (x.style.display === "block") {
      $("#search_icon_div").slideUp("slow");
    } else {
      $("#search_icon_div").slideDown("slow");
    }
  }

  
</script>
		<?php include_once("footer.php");
	}

 ?>
    