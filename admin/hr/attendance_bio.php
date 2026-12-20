<?PHP require_once __DIR__.'/../../mysql_compat.php'; /* PHP8 mysql_* compat */  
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
    mysql_select_db('goodpickborg', $db) or die (mysql_error($db));

    $servername = "localhost";

    $username = "gsumer";
    $password = "Kp_Sumer@09876";
    $dbname = "goodpickborg";



    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    } 



    $today_date = date('Y-m-d', strtotime('-3 days'));    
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

        $query_name="SELECT eid, name, company FROM employee WHERE emp_bio_id='".$response[$i]->EmployeeCode."'";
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

        $attCheck = "select id, name, punch_in from attendance where empid = '".$eid."' and date = '".date('Y-m-d',strtotime($today_date))."' and company_id='". $company_id . "'";
        $a_name=$conn->query($attCheck);
        $row_aname=$a_name->fetch_assoc();
        $punch_in=$row_aname['punch_in'];
        $att_id=$row_aname['id'];
        $attCheckRun = mysql_query($attCheck) or die(mysql_error($db));
        if( mysql_num_rows($attCheckRun) > 0){
            // Update Attendance
            $out_time = $response[$i]->LogDate;
            $in_time = date("Y-m-d", strtotime($response[$i]->LogDate))." ". $punch_in;
            $to_time = strtotime($out_time);
        
            $from_time = strtotime($in_time);
            $work_min = round(abs($to_time - $from_time) / 60,2);
            $work_hour = $work_min / 60;
            $work_min = $work_min % 60;
            $work_hour = (int)$work_hour;
            $work_min = (int)$work_min;
            $work_hour = $work_hour.':'.$work_min;

            $out_time1 = date("H:i", strtotime($response[$i]->LogDate));
            $in_time1 = $punch_in;

            echo $query1 = "UPDATE `attendance` SET `empid`='".$eid."',`name`='".$name."',`date`='".date('Y-m-d',strtotime($response[$i]->LogDate))."',`punch_in`='".$punch_in."',`punch_out`='".$out_time1."',`work_hour`='".$work_hour."' WHERE id = '".$att_id."'";
            $rstrans = $conn->query($query1);
            echo "<br><br>";
        } else {
            // Insert Attendance
            $out_time = $response[$i]->LogDate;
            $in_time = $response[$i]->LogDate;
            $to_time = strtotime($out_time);
        
            $from_time = strtotime($in_time);
            $work_min = round(abs($to_time - $from_time) / 60,2);
            $work_hour = $work_min / 60;
            $work_min = $work_min % 60;
            $work_hour = (int)$work_hour;
            $work_min = (int)$work_min;
            $work_hour = $work_hour.':'.$work_min;

            $out_time1 = date("H:i:s", strtotime($response[$i]->LogDate));
            $in_time1 = date("H:i:s", strtotime($response[$i]->LogDate));

            if(!empty($eid)){
                echo $query1="insert into `attendance`(`empid`,`name`,`date`,`punch_in`,`punch_out`,`work_hour`,`company_id`)VALUES('".$eid."','".$name."','".date('Y-m-d',strtotime($response[$i]->LogDate))."','".$in_time1."','".$out_time1."','".$work_hour."','".$company_id."')";
                $rstrans = $conn->query($query1);
            }
            echo "<br><br>";
        }
    }
 ?>

        