<?php
include_once('chklogin.php');
if ($val==1)
{
// task_timer_history


if (isset($_POST['imageData'])) {
    $base64Data = $_POST['imageData'];
    
    // Remove data:image/png;base64, from the base64 string
    $base64Data = str_replace('data:image/png;base64,', '', $base64Data);
    
    // Decode base64 data
    $imageData = base64_decode($base64Data);
    
    // Generate a unique filename
    $filename = 'screenshot_' . uniqid() . '.png';
    
    // Save the image to a folder (make sure the folder has write permissions)
    file_put_contents('screenshots/' . $filename, $imageData);

    echo 'Screenshot saved successfully!';
} else {
    echo 'No screenshot data received.';
}


}  

?>