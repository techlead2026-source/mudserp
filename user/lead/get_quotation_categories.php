<?php

include_once('chklogin.php');

header('Content-Type: application/json');


$response = array(
    'status' => false,
    'data'   => array()
);


if ($val == 1)
{

    $service_id = isset($_POST['service_id'])
        ? mysql_real_escape_string($_POST['service_id'])
        : '';


    $company_id = mysql_real_escape_string(
        $_SESSION['company_id']
    );


    if ($service_id != '')
    {

        $qry = "
            SELECT
                id,
                category_name
            FROM quotation_service_category
            WHERE service = '".$service_id."'
            AND company_id = '".$company_id."'
            AND status = 'Active'
            ORDER BY
                sort_order ASC,
                category_name ASC
        ";


        $rs = mysql_query($qry, $db)
            or die(mysql_error($db));


        while ($row = mysql_fetch_assoc($rs))
        {

            $response['data'][] = array(

                'id' => $row['id'],

                'category_name' => $row['category_name']

            );

        }


        $response['status'] = true;

    }

}


echo json_encode($response);

?>