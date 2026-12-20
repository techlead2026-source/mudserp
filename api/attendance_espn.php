<?PHP require_once __DIR__.'/../mysql_compat.php'; /* PHP8 mysql_* compat */  
    date_default_timezone_set('Asia/Calcutta');
    error_reporting(E_ALL);
    session_start();
    ob_start();
    ignore_user_abort(true);
    $ht=$_SERVER['HTTP_HOST'];
    $iplp = gethostbyname($ht);
    $HOST = 'localhost';
    $USER = 'gsumer';
    $PASS = 'Kp_Sumer@09876';


    $db = mysql_connect($HOST, $USER, $PASS) or die (mysql_error($db));
    mysql_select_db('mudsborg', $db) or die (mysql_error($db));

    $servername = "localhost";

    $username = "gsumer";
    $password = "Kp_Sumer@09876";
    $dbname = "mudsborg";



    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    } 

    //echo $today_date = date('Y-m-d', strtotime('-2 days'));
	$today_date = date('Y-m-d', strtotime('-2 days'));
    $today_date = $_GET['date'];


	// For Weekly Off / Company Holidays
    $qrytrans="select attance_setting, weekly_off from public_settings where company='E-Spin Nanotech Pvt. Ltd.'";  
    $rstrans = mysql_query($qrytrans, $db) or die (mysql_error($db));
    while ($rowtrans = mysql_fetch_array($rstrans)){
        $attance_setting = $rowtrans['attance_setting'];
        $weekly_off = $rowtrans['weekly_off'];
    }
    $attance_setting = explode(",",$attance_setting);
    $weekly_off = explode(",",$weekly_off);

    $dayNo = date('w', strtotime($today_date));
    if($dayNo == '0'){
        $dayNo = '7';
    }

    $sat_year = date('Y', strtotime($today_date));
    $sat_month = date('F', strtotime($today_date));
    $first_sat=date('Y-m-d', strtotime("first sat of $sat_month $sat_year"));
    $second_sat=date('Y-m-d', strtotime("second sat of $sat_month $sat_year"));
    $third_sat=date('Y-m-d', strtotime("third sat of $sat_month $sat_year"));
    $fourth_sat=date('Y-m-d', strtotime("fourth sat of $sat_month $sat_year"));

    if( in_array("2", $attance_setting)){ 
        $addAttendance = "2";
    } else {
        if( in_array($dayNo, $weekly_off)){ 
            $addAttendance = "1";
        } else {
            $addAttendance = "2";
        }

        if( in_array('8', $weekly_off)){
            if($second_sat == date('Y-m-d', strtotime($_POST['date']))){
                $addAttendance = "1";
            }
            if($fourth_sat == date('Y-m-d', strtotime($_POST['date']))){
                $addAttendance = "1";
            }
        }
        if( in_array('9', $weekly_off)){
            if($first_sat == date('Y-m-d', strtotime($_POST['date']))){
                $addAttendance = "1";
            }
            if($third_sat == date('Y-m-d', strtotime($_POST['date']))){
                $addAttendance = "1";
            }
        }
    }
    // For Weekly Off #END

    // Company Holidays-
    if( in_array("1", $attance_setting)){ 
        $addAttendanceHolidays = "1";
    } else {
        $addAttendanceHolidays = "2";
    }

    $url = "http://120.138.8.186:8121/api/v2/WebAPI/GetDeviceLogs?APIKey=280411042215&FromDate=".$today_date."&ToDate=".$today_date;
    $curl = curl_init($url);
    curl_setopt($curl, CURLOPT_URL, $url);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    //for debug only!
    curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);

    $resp = curl_exec($curl);
    curl_close($curl);
    //var_dump($resp);

    $response = json_decode($resp);
    $totalNo = php8_count($response);
    
    for($i = 0; $i < $totalNo; $i++){
        $response[$i]->EmployeeCode;
        $response[$i]->LogDate;
        $response[$i]->PunchDirection;

        $query_name="SELECT eid, name, company FROM employee WHERE emp_bio_id='".$response[$i]->EmployeeCode."' AND company = 'E-Spin Nanotech Pvt. Ltd.'";
        $rs_name=$conn->query($query_name);
        $row_name=$rs_name->fetch_assoc();
        $name=$row_name['name'];
        $eid = $row_name['eid'];
        $company = $row_name['company'];

        // Company ID
        $query_cname="SELECT company_id  FROM company_info WHERE company_name='".$company."'";
        $c_name=$conn->query($query_cname);
        $row_cname=$c_name->fetch_assoc();
        $company_id=$row_cname['company_id'];

        $attCheck = "select id, name, punch_in, punch_out from attendance where empid = '".$eid."' and date = '".date('Y-m-d',strtotime($today_date))."' and company_id='". $company_id . "'";
        $a_name=$conn->query($attCheck);
        $row_aname=$a_name->fetch_assoc();
        $punch_in=$row_aname['punch_in'];
        $punch_in_old=$row_aname['punch_in'];
        $punch_out_old=$row_aname['punch_out'];
        $att_id=$row_aname['id'];
        $attCheckRun = mysql_query($attCheck) or die(mysql_error($db));
        if( mysql_num_rows($attCheckRun) > 0){
            // Update Attendance

            $out_time1 = date("H:i", strtotime($response[$i]->LogDate));
            $in_time1 = $punch_in;

            if($punch_in_old > $out_time1){
                $in_time = $response[$i]->LogDate;
                $out_time = date("Y-m-d", strtotime($response[$i]->LogDate))." ". $punch_in;
                $to_time = strtotime($out_time);
            
                $from_time = strtotime($in_time);
                $work_min = round(abs($to_time - $from_time) / 60,2);
                $work_minute = ceil($work_min);
                $work_hour = $work_min / 60;
                $work_min = $work_min % 60;
                $work_hour = (int)$work_hour;
                $work_min = (int)$work_min;
                $work_hour = $work_hour.':'.$work_min;
            } else {
                $out_time = $response[$i]->LogDate;
                $in_time = date("Y-m-d", strtotime($response[$i]->LogDate))." ". $punch_in;
                $to_time = strtotime($out_time);
            
                $from_time = strtotime($in_time);
                $work_min = round(abs($to_time - $from_time) / 60,2);
                $work_minute = ceil($work_min);
                $work_hour = $work_min / 60;
                $work_min = $work_min % 60;
                $work_hour = (int)$work_hour;
                $work_min = (int)$work_min;
                $work_hour = $work_hour.':'.$work_min;
            }

            
            
            if($punch_out_old > $out_time1){
                $query1 = "";
            } else {
                $query1 = "UPDATE `attendance` SET `empid`='".$eid."',`name`='".$name."',`date`='".date('Y-m-d',strtotime($response[$i]->LogDate))."',`punch_in`='".$punch_in."',`punch_out`='".$out_time1."',`work_hour`='".$work_hour."', `work_minute` = '".$work_minute."' WHERE id = '".$att_id."'";
            }

            if($punch_in_old > $out_time1){
                $query1 = "UPDATE `attendance` SET `empid`='".$eid."',`name`='".$name."',`date`='".date('Y-m-d',strtotime($response[$i]->LogDate))."',`punch_in`='".$out_time1."',`punch_out`='".$punch_in."',`work_hour`='".$work_hour."', `work_minute` = '".$work_minute."' WHERE id = '".$att_id."'";
            }
            
			// Holidays Leave
			if($addAttendanceHolidays == "1"){
				//Weekly Off
				if($addAttendance == '2'){
					$rstrans = $conn->query($query1);
				}
			} else {
				$sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($response[$i]->LogDate))."' AND `e_date` >= '".date('Y-m-d',strtotime($response[$i]->LogDate))."' AND company_id = '".$company_id."'";
				$sqlLeave = mysql_query($sqlLeave);
				if( mysql_num_rows($sqlLeave) > 0){
					 
				} else {
					//Weekly Off
					if($addAttendance == '2'){
						$rstrans = $conn->query($query1);
					}
				}
			}
            
        } else {
            // Insert Attendance
            $out_time = $response[$i]->LogDate;
            $in_time = $response[$i]->LogDate;
            $to_time = strtotime($out_time);
        
            $from_time = strtotime($in_time);
            $work_min = round(abs($to_time - $from_time) / 60,2);
            $work_minute = ceil($work_min);
            $work_hour = $work_min / 60;
            $work_min = $work_min % 60;
            $work_hour = (int)$work_hour;
            $work_min = (int)$work_min;
            $work_hour = $work_hour.':'.$work_min;

            $out_time1 = date("H:i:s", strtotime($response[$i]->LogDate));
            $in_time1 = date("H:i:s", strtotime($response[$i]->LogDate));

            if(!empty($eid)){
                $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`, `work_minute`,`company_id`)VALUES('".$eid."','".$name."','".date('Y-m-d',strtotime($response[$i]->LogDate))."','".$in_time1."','".$out_time1."','".$work_hour."', '".$work_minute."', '".$company_id."')";
				// Holidays Leave
				if($addAttendanceHolidays == "1"){
					//Weekly Off
					if($addAttendance == '2'){
						$rstrans = $conn->query($query1);
					}
				} else {
					$sqlLeave = "SELECT id FROM `leave` WHERE `s_date` <= '".date('Y-m-d',strtotime($response[$i]->LogDate))."' AND `e_date` >= '".date('Y-m-d',strtotime($response[$i]->LogDate))."' AND company_id = '".$company_id."'";
					$sqlLeave = mysql_query($sqlLeave);
					if( mysql_num_rows($sqlLeave) > 0){
						
					} else {
						//Weekly Off
						if($addAttendance == '2'){
							$rstrans = $conn->query($query1);
						}
					}
				}
                
            }
        }
    }
 ?>

        