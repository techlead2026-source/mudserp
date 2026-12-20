<?php 
include_once('chklogin.php');
if ($val==1)
    {
		visited($_SERVER['REMOTE_ADDR'], 'Visited Main Dashboard Page', $_SERVER['REQUEST_URI'], $_SERVER['HTTP_REFERER']); 	
			
		$tday=date("Y-m-d");
		$yday=date("Y-m-d",strtotime("-1 days"));
		//-------------------------------------------------------//
		//************** Service Category List ******************//  
		//-------------------------------------------------------// 
		$qrycat="select * from pr_category where company_id='".$_SESSION['company_id']."';";
		$rscat = mysql_query($qrycat) or die (mysql_error($db));
		$cat='<option value="" > Select any category</option>';
		while($rowcat = mysql_fetch_assoc($rscat))
		{
          $cat.='<option value="'.$rowcat['name'].'">'.$rowcat['name'].'</option>';
		}
		//===========================Close===============================//
		
		
		//-------------------------------------------------------//
		//************** Service UOM List ******************//  
		//-------------------------------------------------------// 
		$qryuom="select * from pr_uom where company_id='".$_SESSION['company_id']."';";
		$rsuom = mysql_query($qryuom) or die (mysql_error($db));
		$uom='<option value="" > Select any uom</option>';
		while($rowuom = mysql_fetch_assoc($rsuom))
		{
          $uom.='<option value="'.$rowuom['name'].'">'.$rowuom['name'].'</option>';
		}
		//===========================Close===============================// 
		
		
		/*
|--------------------------------------------------------------------------
| Export RTA Pending Report To Excel
|--------------------------------------------------------------------------
*/

if (isset($_GET['export'])) {

    $stage = isset($_GET['stage']) ? $_GET['stage'] : '';
    $status = isset($_GET['status']) ? $_GET['status'] : '';
    $y = !empty($_GET['year']) ? $_GET['year'] : date('Y');

    /*
    |--------------------------------------------------------------------------
    | Dynamic columns according to selected stage
    |--------------------------------------------------------------------------
    */

    if ($stage == 'stage5') {

        $rta_column   = 'rta_name_stage5';
        $date_column  = 'Date_of_delivered_Stage5';
        $stage_column = 'stage5';

    } else {

        $rta_column   = 'RTA_Name_Stage2';
        $date_column  = 'Date_of_delivered_Stage_new2';
        $stage_column = 'stage2';
    }


    /*
    |--------------------------------------------------------------------------
    | Status condition
    |--------------------------------------------------------------------------
    */

    $aaa = '';

    if ($stage != '' && $status != '') {

        $aaa .= " AND ".$stage_column." = '".mysql_real_escape_string($status)."'";

    } else {

        $aaa .= " AND stage2 = 'RTA PENDING'";
    }


    /*
    |--------------------------------------------------------------------------
    | Excel Headers
    |--------------------------------------------------------------------------
    */

    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=RTA_Pending_Report_".$y.".xls");
    header("Pragma: no-cache");
    header("Expires: 0");


    /*
    |--------------------------------------------------------------------------
    | Excel Table Start
    |--------------------------------------------------------------------------
    */

    echo '<table border="1">';

    echo '<tr>';
    echo '<th>Company Name</th>';
    echo '<th>Jan ('.$y.')</th>';
    echo '<th>Feb ('.$y.')</th>';
    echo '<th>Mar ('.$y.')</th>';
    echo '<th>Apr ('.$y.')</th>';
    echo '<th>May ('.$y.')</th>';
    echo '<th>Jun ('.$y.')</th>';
    echo '<th>Jul ('.$y.')</th>';
    echo '<th>Aug ('.$y.')</th>';
    echo '<th>Sep ('.$y.')</th>';
    echo '<th>Oct ('.$y.')</th>';
    echo '<th>Nov ('.$y.')</th>';
    echo '<th>Dec ('.$y.')</th>';
    echo '</tr>';


    /*
    |--------------------------------------------------------------------------
    | Get RTA Names
    |--------------------------------------------------------------------------
    */

    echo $qrytrans = "
        SELECT ".$rta_column." AS rta_name
        FROM stage_master_status
        WHERE company_id = '".$_SESSION['company_id']."'
        ".$aaa."
        AND ".$rta_column." IS NOT NULL
        AND TRIM(".$rta_column.") != ''
        GROUP BY ".$rta_column."
        ORDER BY ".$rta_column." ASC
    ";

    $result1 = mysql_query($qrytrans, $db)
        or die(mysql_error($db));


    /*
    |--------------------------------------------------------------------------
    | RTA Wise Monthly Count
    |--------------------------------------------------------------------------
    */

    while ($rowtrans = mysql_fetch_array($result1)) {

        $rta_name = $rowtrans['rta_name'];

        echo '<tr>';

        echo '<td>'.htmlspecialchars($rta_name).'</td>';


        for ($month = 1; $month <= 12; $month++) {

            $month_value = str_pad(
                $month,
                2,
                '0',
                STR_PAD_LEFT
            );

            $yvalue = $y . $month_value;


            /*
            |--------------------------------------------------------------------------
            | Stage 5
            |--------------------------------------------------------------------------
            */

            if ($stage == 'stage5') {

                $qrytrans1 = "
                    SELECT COUNT(*) AS c
                    FROM stage_master_status
                    WHERE ".$rta_column." = '".mysql_real_escape_string($rta_name)."'
                    AND DATE_FORMAT(
                        STR_TO_DATE(
                            ".$date_column.",
                            '%d/%m/%Y'
                        ),
                        '%Y%m'
                    ) = '".$yvalue."'
                    AND ".$stage_column." = 'RTA PENDING'
                    AND company_id = '".$_SESSION['company_id']."'
                ";

            }

            /*
            |--------------------------------------------------------------------------
            | Stage 2
            |--------------------------------------------------------------------------
            */

            else {

                $qrytrans1 = "
                    SELECT COUNT(*) AS c
                    FROM stage_master_status
                    WHERE ".$rta_column." = '".mysql_real_escape_string($rta_name)."'
                    AND DATE_FORMAT(
                        ".$date_column.",
                        '%Y%m'
                    ) = '".$yvalue."'
                    AND ".$stage_column." = 'RTA PENDING'
                    AND company_id = '".$_SESSION['company_id']."'
                ";
            }


            $result11 = mysql_query(
                $qrytrans1,
                $db
            ) or die(mysql_error($db));

            $rowtrans11 = mysql_fetch_array(
                $result11
            );

            echo '<td>'.$rowtrans11['c'].'</td>';
        }

        echo '</tr>';
    }


    /*
    |--------------------------------------------------------------------------
    | Total Count Row
    |--------------------------------------------------------------------------
    */

    echo '<tr>';

    echo '<td><strong>Total Count</strong></td>';


    for ($month = 1; $month <= 12; $month++) {

        $month_value = str_pad(
            $month,
            2,
            '0',
            STR_PAD_LEFT
        );

        $yvalue = $y . $month_value;


        if ($stage == 'stage5') {

            $qryTotal = "
                SELECT COUNT(*) AS c
                FROM stage_master_status
                WHERE ".$stage_column." = 'RTA PENDING'
                AND DATE_FORMAT(
                    STR_TO_DATE(
                        ".$date_column.",
                        '%d/%m/%Y'
                    ),
                    '%Y%m'
                ) = '".$yvalue."'
                AND company_id = '".$_SESSION['company_id']."'
            ";

        } else {

            $qryTotal = "
                SELECT COUNT(*) AS c
                FROM stage_master_status
                WHERE ".$stage_column." = 'RTA PENDING'
                AND DATE_FORMAT(
                    ".$date_column.",
                    '%Y%m'
                ) = '".$yvalue."'
                AND company_id = '".$_SESSION['company_id']."'
            ";
        }


        $rsTotal = mysql_query(
            $qryTotal,
            $db
        ) or die(mysql_error($db));

        $rowTotal = mysql_fetch_array(
            $rsTotal
        );

        echo '<td><strong>'.$rowTotal['c'].'</strong></td>';
    }


    echo '</tr>';

    echo '</table>';

    exit;
}
		//-------------------------------------------------------//
		//************** Service Category List ******************//  
		//-------------------------------------------------------// 
		
		//===========================Close===============================// 
		
		//--------- HEAD , HEADER , & SIDEBAR PAGE INCLUDE --------------//  
		//---------------------------------------------------------------// 
		/*-------------*/   include_once("head.php");		/*----------*/
		/*-------------*/   include_once("header.php"); 	/*----------*/
		/*-------------*/   include_once("sidebar.php"); 	/*----------*/
		//============================Close===============================// 
 ?>

<!----------------------- Start : Your page Content ----------------------->

      <!-- Content Wrapper. Contains page content -->
      <div style="" class="">
        
        <section class="content-bar">
          <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-home"></i>Dashboard</a></li>
            <li class="active">RTA Pending Report</li>
          </ol>
        </section>
        
        <!--CONTENT HEADER BEGINS-->
        <section class="content-header">
          <h1>RTA Pending Report Date of delivered wise</h1>
          <ul class="nav navbar-nav navbar-right">
            <li>
                <form class="form-inline" method='get' action='' style="float:right; padding-right:30px;">
					<div class="form-group">
						
						
						
						<select class="form-control select2" name="status" style="width:260px;">
							<option value="">Select Stage</option>
							<option <?= ($_GET['status'] == 'RTA PENDING') ? 'selected' : ''  ?> value="RTA PENDING">RTA PENDING</option>
							<option <?= ($_GET['status'] == 'STAGE 3 RTA PENDING') ? 'selected' : ''  ?> value="STAGE 3 RTA PENDING">STAGE 3 RTA PENDING</option>
						</select>
						
						<select class="form-control select2" name="stage" style="width:260px;">
							<option value="">Select Stage number</option>
							<option <?= ($_GET['stage'] == 'stage2') ? 'selected' : ''  ?> value="stage2">Stage 2</option>
							<option <?= ($_GET['stage'] == 'stage5') ? 'selected' : ''  ?> value="stage5">Stage 5</option>
						</select>
						
						
						<select class="form-control select2" name="year" style="width:260px;">
							<option value="">Select year</option>

							<?php
							$currentYear = date('Y');

							for ($year = $currentYear; $year >= 2015; $year--) {
								$selected  = ($year == $currentYear) ? 'selected' : '';
							?>
							
								<option <?= $selected?> value="<?php echo $year; ?>">
									<?php echo $year; ?>
								</option>
							<?php
							}
							?>
						</select>
						
						
						<input type="hidden" name="p" value="1">
					</div>
					<div class="form-group">
						<button class="btn blue" type="submit" name="c_search">Search</button>
						
					</div>
					<div class="form-group">
						<!-- <button type="submit" name="export" class="dow-btn" value="Export CDR"><i class="fa fa-download"></i></button>-->
					</div>
				</form>
			</li>   
           
            <!---/ bulk Modal box-->
          </ul>
        </section>
        <!--CONTENT HEADER ENDS-->

        <!--BEGINS SERVICES LISTS-->
        <section class="cust-list">
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-12 col-sm-12 col-xs-12">
                 <!--BEGIN SAMPLE TABLE PORTLET-->
                <div class="portlet box yellow">
                  <div class="portlet-title">
                    <div class="caption pull-left">
                      <i class="fa fa-cogs"></i>RTA Pending Report
                    </div>
                    <div class="tools pull-right">
                      <a title="" data-original-title="" href="javascript:;" class="reload">
                        <i class="fa fa-refresh"></i>
                      </a>
                    </div>
                  </div>
                  <div class="portlet-body" style="display: block;">
                    <div class="table-scrollable">

                      <?php

                        if (!empty($_GET['year'])) {
							# code...
							$y = $_GET['year'];
						}else{
							$y =date('Y');
						}


            ?>

                      <div class="col-md-12">
                        
                      <table class="table table-bordered table-hover" style="white-space:nowrap">
                        <thead>
                          <tr>
                            <th >RTA Name</th>
                            <th style="width: 1200px;">Jan (  <?php echo $y ?> )</th>
                            <th style="width: 1200px;">Feb (  <?php echo $y ?> )</th>
                            <th style="width: 1200px;">Mar  (  <?php echo $y ?> )</th>
                            <th style="width: 1200px;">Apr (  <?php echo $y ?> )</th>
                            <th style="width: 1200px;">May (  <?php echo $y ?> )</th>
                            <th style="width: 1200px;">Jun(  <?php echo $y ?> )</th>
                            <th style="width: 1200px;">Jul (  <?php echo $y ?> )</th>
                            <th style="width: 1200px;">Aug (  <?php echo $y ?> )</th>
                            <th style="width: 1200px;">Sep (  <?php echo $y ?> )</th>
                            <th style="width: 1200px;">Oct (  <?php echo $y ?> )</th>
                            <th style="width: 1200px;">Nov (  <?php echo $y ?> )</th>
                            <th style="width: 1200px;">Dec (  <?php echo $y ?> )</th>
                         
                        
                          </tr>   
                        </thead>
                        <tbody class="bg-same">
                         

          <?php
// updated for count issue.
$aaa = '';

$stage  = isset($_GET['stage']) ? $_GET['stage'] : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';

/*
|--------------------------------------------------------------------------
| Dynamic columns according to selected stage
|--------------------------------------------------------------------------
*/

if ($stage == 'stage5') {

    $rta_column   = 'rta_name_stage5';
    $date_column  = 'Date_of_delivered_Stage5';
    $stage_column = 'stage5';

} else {

    $rta_column   = 'RTA_Name_Stage2';
    $date_column  = 'Date_of_delivered_Stage_new2';
    $stage_column = 'stage2';
}


/*
|--------------------------------------------------------------------------
| Status condition
|--------------------------------------------------------------------------
*/

if ($stage != '' && $status != '') {

    $aaa .= " AND ".$stage_column." = '".mysql_real_escape_string($status)."'";

} else {

    $aaa .= " AND stage2 = 'RTA PENDING'";
}


/*
|--------------------------------------------------------------------------
| Get RTA Names
|--------------------------------------------------------------------------
*/

$qrytrans = "
    SELECT ".$rta_column." AS rta_name
    FROM stage_master_status
    WHERE company_id = '".$_SESSION['company_id']."'
    ".$aaa."
    AND ".$rta_column." IS NOT NULL
    AND TRIM(".$rta_column.") != ''
    GROUP BY ".$rta_column."
    ORDER BY ".$rta_column." ASC
";

$result1 = mysql_query($qrytrans, $db)
    or die(mysql_error($db));


/*
|--------------------------------------------------------------------------
| RTA Wise Monthly Count
|--------------------------------------------------------------------------
*/

while ($rowtrans = mysql_fetch_array($result1)) {

    $rta_name = $rowtrans['rta_name'];

    echo '<tr>';
    echo '<td>'.substr($rta_name, 0, 35).'</td>';

    $variable = array(
        1,2,3,4,5,6,7,8,9,10,11,12
    );

    foreach ($variable as $key => $value) {

        $values = str_pad(
            $value,
            2,
            '0',
            STR_PAD_LEFT
        );

        $yvalue = $y . $values;


        /*
        |--------------------------------------------------------------------------
        | Stage 5
        | Date_of_delivered_Stage5 is in DD/MM/YYYY format
        |--------------------------------------------------------------------------
        */

        if ($stage == 'stage5') {

            $qrytrans1 = "
                SELECT COUNT(*) AS c
                FROM stage_master_status
                WHERE ".$rta_column." = '".mysql_real_escape_string($rta_name)."'
                  AND DATE_FORMAT(
                        STR_TO_DATE(
                            ".$date_column.",
                            '%d/%m/%Y'
                        ),
                        '%Y%m'
                      ) = '".$yvalue."'
                  AND ".$stage_column." = 'RTA PENDING'
                  AND company_id = '".$_SESSION['company_id']."'
            ";

        }

        /*
        |--------------------------------------------------------------------------
        | Stage 2
        |--------------------------------------------------------------------------
        */

        else {

            $qrytrans1 = "
                SELECT COUNT(*) AS c
                FROM stage_master_status
                WHERE ".$rta_column." = '".mysql_real_escape_string($rta_name)."'
                  AND DATE_FORMAT(
                        ".$date_column.",
                        '%Y%m'
                      ) = '".$yvalue."'
                  AND ".$stage_column." = 'RTA PENDING'
                  AND company_id = '".$_SESSION['company_id']."'
            ";
        }


        $result11 = mysql_query(
            $qrytrans1,
            $db
        ) or die(mysql_error($db));

        $rowtrans11 = mysql_fetch_array(
            $result11
        );

        echo '<td>'.$rowtrans11['c'].'</td>';
    }

    echo '</tr>';
}


/*
|--------------------------------------------------------------------------
| Total Count
|--------------------------------------------------------------------------
*/

echo '<tr>';
echo '<td>Total Count</td>';

$variable = array(
    1,2,3,4,5,6,7,8,9,10,11,12
);

foreach ($variable as $key => $value) {

    $values = str_pad(
        $value,
        2,
        '0',
        STR_PAD_LEFT
    );

    $yvalue = $y . $values;


    /*
    |--------------------------------------------------------------------------
    | Stage 5 Total
    |--------------------------------------------------------------------------
    */

    if ($stage == 'stage5') {

        $qrytrans1 = "
            SELECT COUNT(*) AS c
            FROM stage_master_status
            WHERE ".$stage_column." = 'RTA PENDING'
              AND DATE_FORMAT(
                    STR_TO_DATE(
                        ".$date_column.",
                        '%d/%m/%Y'
                    ),
                    '%Y%m'
                  ) = '".$yvalue."'
              AND company_id = '".$_SESSION['company_id']."'
        ";

    }

    /*
    |--------------------------------------------------------------------------
    | Stage 2 Total
    |--------------------------------------------------------------------------
    */

    else {

        $qrytrans1 = "
            SELECT COUNT(*) AS c
            FROM stage_master_status
            WHERE ".$stage_column." = 'RTA PENDING'
              AND DATE_FORMAT(
                    ".$date_column.",
                    '%Y%m'
                  ) = '".$yvalue."'
              AND company_id = '".$_SESSION['company_id']."'
        ";
    }


    $result11 = mysql_query(
        $qrytrans1,
        $db
    ) or die(mysql_error($db));

    $rowtrans11 = mysql_fetch_array(
        $result11
    );

    echo '<td>'.$rowtrans11['c'].'</td>';
}

echo '</tr>';
// updated for count issue.
?>
         
                        </tbody>
                      </table>


                    </div>

                    </div>
                      <div class="row">
                      <div class="col-md-5 col-sm-6">
                        <div aria-live="polite" role="status" id="sample_1_info" class="dataTables_info">
                         <?php $start=$s+1; if($a>$start+15){$end=$start+14; } else{$end=$a;} echo "Showing $start to $end of $a entries"; ?>
                        </div>
                      </div>
                      <div class="col-md-7 col-sm-6">
                        <div id="sample_1_paginate" class="dataTables_paginate paging_bootstrap_full_number">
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

							echo "<li class='prev'><a href='".str_replace($pag, $frt, $change)."' title='First'><i class='fa fa-angle-double-left'></i></a></li>";
							if ($_REQUEST['p']>1)
							{ 

							echo"<li class='prev'><a href='".str_replace($pag, $amla, $change)."' title='Prev'><i class='fa fa-angle-left'></i></a></li>"; 
							}
							for($i=1; $i<=$max; $i++)
							{ 
								 if($i>=($_REQUEST['p']-4) && $i<=($_REQUEST['p']+4) )
								  {
								$pag='p='.$_REQUEST['p'];
								  $aml='p='.$i;
								  if($i==$_REQUEST['p'])
								  {
								  $active='active';
								  }
								  else{$active='';}
								 echo"<li class=$active><a href='".str_replace($pag, $aml, $change)."'>";
								  echo $i;
								  
								  echo "</a></li>";
								}
								}

							if ($_REQUEST['p']<$max)
							{ 
							echo "<li class='next'><a href='".str_replace($pag, $amlp, $change)."' title='Next'><i class='fa fa-angle-right'></i></a></li>"; 
							}

							 echo "<li class='next'><a href='".str_replace($pag, $lst, $change)."' title='Last'><i class='fa fa-angle-double-right'></i></a></li>"; 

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
        <!--ENDS SERVICES LISTS-->
		
		
      </div>
      
	<!----------------------- End : Your page Content ----------------------->
	<?php include_once("footer.php");
}

 ?>