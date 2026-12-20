<?php 
include_once('chklogin.php');
function sync_employee_to_ns9($source_employee_id)
{
    global $conn;

    $source_employee_id = (int)$source_employee_id;

    if ($source_employee_id <= 0)
    {
        return false;
    }


    /*
    |--------------------------------------------------------------------------
    | GET USER FROM NS3
    |--------------------------------------------------------------------------
    */

    $qry = "
        SELECT
        sno,
        p_type,
        name,
        full_name,
        dob,
        gender,
        join_date,
        designation,
        department,
        status,
        contact,
        email,
        eid
    FROM employee
        WHERE sno = '".$source_employee_id."'
        LIMIT 1
    ";

    $rs = mysqli_query($conn, $qry);

    if (!$rs || mysqli_num_rows($rs) == 0)
    {
        return false;
    }

    $row = mysqli_fetch_assoc($rs);
	


    /*
    |--------------------------------------------------------------------------
    | DATA SEND TO NS9
    |--------------------------------------------------------------------------
    */

    $payload = array(
        'source_employee_id'   => (int)$row['sno'],

        'p_type'             => $row['p_type'],

        'name'           => $row['name'],

        'full_name' => $row['full_name'],

        'dob'            => $row['dob'],

        'gender'          => $row['gender'],

        'join_date'       => $row['join_date'],

        'designation'           => $row['designation'],

        'department'            => $row['department'],
		
		'status'             => $row['status'],
        'contact'            => $row['contact'],
        'email'              => $row['email'],
        'eid'              => $row['eid']
    );


    /*
    |--------------------------------------------------------------------------
    | NS9 USER SYNC API
    |--------------------------------------------------------------------------
    */

    $api_url = 'https://v1app.borgerp.com/api/ns3api/employee_sync.php';

     $api_key = 's3_ns9_2026_8Kx4pQ9mV2rT7wL5nH3cY6aF1zD0sJDevanshnirmal';


    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, $api_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);

    curl_setopt(
        $ch,
        CURLOPT_POSTFIELDS,
        json_encode($payload)
    );

    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'Content-Type: application/json',
        'Accept: application/json',
        'X-API-KEY: '.$api_key
    ));

    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);

    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);


    $response = curl_exec($ch);


    if ($response === false)
    {
        curl_close($ch);

        return false;
    }


    $http_code = curl_getinfo(
        $ch,
        CURLINFO_HTTP_CODE
    );

    curl_close($ch);


    if ($http_code != 200)
    {
        return false;
    }


    $result = json_decode($response, true);


    if (
        !is_array($result) ||
        !isset($result['status']) ||
        $result['status'] !== true
    )
    {
        return false;
    }


    return true;
}
?>