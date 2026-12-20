<?php
// include("chklogin.php");

// $data = json_decode(file_get_contents("php://input"), true);

// if (!isset($data['image']) || empty($data['image'])) {
    // exit("No Image Found");
// }

// $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;
// $page_url = isset($data['page']) ? mysqli_real_escape_string($conn, $data['page']) : '';

// $image = $data['image'];

// $image = preg_replace('#^data:image/\w+;base64,#i', '', $image);
// $image = str_replace(' ', '+', $image);

// $folder = "../admin/screenshots/" . date('Y-m-d') . "/";

// if (!is_dir($folder)) {
    // mkdir($folder, 0777, true);
// }

// $file_name = "ss_" . date('Ymd_His') . "_" . rand(1000,9999) . ".jpg";
// $file_path = $folder . $file_name;


// if (file_put_contents($file_path, base64_decode($image))) {

    // $file_path_db = mysqli_real_escape_string($conn, $file_path);

    // $sql = "INSERT INTO screenshot_logs
            // (user_id, page_url, image_path,company_id)
            // VALUES
            // ('$user_id', '$page_url', '$file_path_db','".$_SESSION['company_id']."')"; 

    // if (mysqli_query($conn, $sql)) {
        // echo "Success";
    // } else {
        // echo "DB Error : " . mysqli_error($conn);
    // }

// } else {
    // echo "Image Save Failed";
// }
?>   