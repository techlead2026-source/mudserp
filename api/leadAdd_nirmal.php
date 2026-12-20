<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

require_once('../config.php');

if (!($conn instanceof mysqli)) {
    die("Database connection not found or not using mysqli.");
}

// Escape incoming parameters
$userid       = isset($_REQUEST['userid']) ? $_REQUEST['userid'] : '';
$apikey       = isset($_REQUEST['apikey']) ? $_REQUEST['apikey'] : '';
$mobile       = isset($_REQUEST['mobile']) ? $_REQUEST['mobile'] : '';
$mobile1      = $mobile;
$mobile_10    = substr($mobile, -10);
$company      = isset($_REQUEST['company_name']) ? $_REQUEST['company_name'] : '';
$lead_source  = isset($_REQUEST['lead_source']) ? $_REQUEST['lead_source'] : '';
$person_name  = isset($_REQUEST['person_name']) ? $_REQUEST['person_name'] : '';
$email        = isset($_REQUEST['email']) ? $_REQUEST['email'] : '';
$state        = isset($_REQUEST['state']) ? $_REQUEST['state'] : '';
$city         = isset($_REQUEST['city']) ? $_REQUEST['city'] : '';
$address      = isset($_REQUEST['address']) ? $_REQUEST['address'] : '';
$remark       = isset($_REQUEST['remark']) ? $_REQUEST['remark'] : '';
$product_s    = isset($_REQUEST['product_s']) ? $_REQUEST['product_s'] : '';
$product      = isset($_REQUEST['product']) ? $_REQUEST['product'] : '';
$utm_source   = isset($_REQUEST['utm_source']) ? $_REQUEST['utm_source'] : '';
$utm_medium   = isset($_REQUEST['utm_medium']) ? $_REQUEST['utm_medium'] : '';
$utm_campaign = isset($_REQUEST['utm_campaign']) ? $_REQUEST['utm_campaign'] : '';
$succ_url     = isset($_GET['succ_url']) ? $_GET['succ_url'] : '';

print_r($_REQUEST);
die;

$date = date('Y-m-d');
$dateTime = date('Y-m-d H:i:s');
$countryCode = '';

// Validate user
$stmt = $conn->prepare("SELECT * FROM user WHERE userid=? AND apikey=? LIMIT 1");
$stmt->bind_param("ss", $userid, $apikey);
$stmt->execute();
$res = $stmt->get_result();
if (!$res || $res->num_rows == 0) {
    echo "Invalid Authentication!!";
    exit;
}
$info = $res->fetch_assoc();

// Start transaction
$conn->autocommit(false);

try {
    $product_s_final = "";
    if (!empty($product_s)) {
        $stmt2 = $conn->prepare("SELECT * FROM pr_category WHERE company=? AND name=?");
        $stmt2->bind_param("ss", $company, $product_s);
        $stmt2->execute();
        $res2 = $stmt2->get_result();
        if (!$res2 || $res2->num_rows == 0) {
            echo "<script>alert('Invalid Category Name!!'); window.location='$succ_url';</script>";
            $conn->rollback();
            exit;
        } else {
            $product_s_final = $product_s;
        }
    }

    $product_final = "";
    if (!empty($product)) {
        $stmt3 = $conn->prepare("SELECT * FROM services WHERE category=? AND company=? AND service=?");
        $stmt3->bind_param("sss", $product_s_final, $company, $product);
        $stmt3->execute();
        $res3 = $stmt3->get_result();

        $stmt4 = $conn->prepare("SELECT * FROM products WHERE category=? AND company=? AND product=?");
        $stmt4->bind_param("sss", $product_s_final, $company, $product);
        $stmt4->execute();
        $res4 = $stmt4->get_result();

        if ((!$res3 || $res3->num_rows == 0) && (!$res4 || $res4->num_rows == 0)) {
            echo "<script>alert('Invalid Product Name!!'); window.location='$succ_url';</script>";
            $conn->rollback();
            exit;
        } else {
            $product_final = $product;
        }
    }

    $stmt5 = $conn->prepare("SELECT * FROM sales_setup WHERE company_id=?");
    $stmt5->bind_param("s", $info['company_id']);
    $stmt5->execute();
    $salesRes = $stmt5->get_result();
    $salesSetup = $salesRes->fetch_assoc();

    $numEmail = $numPhone = $numCompany = 0;

    if ($salesSetup['email_duplicate'] != '2') {
        $stmt6 = $conn->prepare("SELECT sno FROM lead_info WHERE email=? AND company=?");
        $stmt6->bind_param("ss", $email, $info['company']);
        $stmt6->execute();
        $stmt6->store_result();
        $numEmail = $stmt6->num_rows;
    }

    if ($salesSetup['phone_no_duplicate'] != '2') {
        $likeMobile = "%$mobile_10%";
        $stmt7 = $conn->prepare("SELECT sno FROM lead_info WHERE contact LIKE ? AND company=?");
        $stmt7->bind_param("ss", $likeMobile, $info['company']);
        $stmt7->execute();
        $stmt7->store_result();
        $numPhone = $stmt7->num_rows;
    }

    if ($salesSetup['company_duplicate'] != '2') {
        $stmt8 = $conn->prepare("SELECT sno FROM lead_info WHERE lead_company=? AND company=?");
        $stmt8->bind_param("ss", $company, $info['company']);
        $stmt8->execute();
        $stmt8->store_result();
        $numCompany = $stmt8->num_rows;
    }

    if ($numCompany == 0 && $numPhone == 0 && $numEmail == 0) {
        $assign_name = 'MUDSEX003';
        $stmt9 = $conn->prepare("INSERT INTO lead_info (country_code, lead_company, person_name, lead_adder, assign_to, contact, email, date, last_update, source, status, state, city, address, remark, company, product_s, product, utm_source, utm_medium, utm_campaign) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'New Lead', ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt9->bind_param("ssssssssssssssssssss",
            $countryCode, $company, $person_name, $info['name'], $assign_name,
            $mobile, $email, $date, $dateTime, $lead_source,
            $state, $city, $address, $remark, $info['company'],
            $product_s_final, $product_final, $utm_source, $utm_medium, $utm_campaign
        );
        $stmt9->execute();

        // SMS + email alert logic stays same
    } else {
        $stmtDup = $conn->prepare("UPDATE lead_info SET status='Repeat New Lead', last_update=? WHERE (contact=? OR email=?) AND company=?");
        $stmtDup->bind_param("ssss", $dateTime, $mobile, $email, $info['company']);
        $stmtDup->execute();
    }

    $conn->commit();

    if (!empty($succ_url)) {
        echo "<script>window.location.assign('$succ_url');</script>";
    }
} catch (Exception $e) {
    $conn->rollback();
    echo "Error: " . $e->getMessage();
}
?>
