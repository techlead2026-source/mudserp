<?php 
include_once('chklogin.php');

$get_sno_decode = $_GET['id'];
$type = $_GET['type'];
$t = $_GET['t'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['content'])) {
    $content = mysql_real_escape_string($_POST['content']); // use mysqli_real_escape_string if using mysqli
    $update_qry = "UPDATE template_stage2 SET text = '$content' 
                   WHERE company_id='{$_SESSION['company_id']}' 
                     AND ticket_id = '$get_sno_decode' 
                     AND download_type = '$t' 
                     AND stage = '$type' 
                   ORDER BY id DESC LIMIT 1";
    mysql_query($update_qry, $db);
	   echo "<script>alert('Document saved successfully'); window.location.href=window.location.href;</script>";
    exit;
}

// Always fetch the latest data to show in editor
$qry = "SELECT * FROM template_stage2 
        WHERE company_id='{$_SESSION['company_id']}' 
          AND ticket_id = '$get_sno_decode' 
          AND download_type = '$t' 
          AND stage = '$type' 
        ORDER BY id DESC LIMIT 1";
$res = mysql_query($qry, $db);
$data = mysql_fetch_assoc($res);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Document</title>
    <meta charset="utf-8">
    
    <!-- CKEditor 4 CDN -->
    <script src="https://cdn.ckeditor.com/4.22.1/full/ckeditor.js"></script>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            padding: 30px;
        }

        .editor-container {
            width: 794px;
            margin: 0 auto;
            background: #fff;
            padding: 25px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            border-radius: 10px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        button[type="submit"] {
            padding: 10px 25px;
            font-size: 16px;
            background-color: #28a745;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button[type="submit"]:hover {
            background-color: #218838;
        }

        .cke_notification_warning {
            display: none !important;
        }
    </style>
</head> 
<body> 

<div class="editor-container">
    <h2>Edit Document</h2>

    <form method="post" action="">
        <input type="hidden" name="id" value="<?php echo $get_sno_decode; ?>">
        <input type="hidden" name="type" value="<?php echo $type; ?>">
        <input type="hidden" name="t" value="<?php echo $t; ?>">

        <textarea id="content" name="content"><?php echo htmlspecialchars($data['text']); ?></textarea>

        <br><br>
        <div style="text-align:center;">
            <button type="submit">Save</button>
        </div>
    </form>
</div>

<!-- Initialize CKEditor -->
<script>
    CKEDITOR.replace('content', {
        height: 800,
        extraPlugins: 'pagebreak,colorbutton,justify,font',
        removeButtons: '',
        toolbarGroups: [
            { name: 'document', groups: [ 'mode', 'document', 'doctools' ] },
            { name: 'clipboard', groups: [ 'clipboard', 'undo' ] },
            { name: 'editing', groups: [ 'find', 'selection', 'spellchecker' ] },
            { name: 'forms' },
            '/',
            { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
            { name: 'paragraph', groups: [ 'list', 'indent', 'blocks', 'align', 'bidi' ] },
            { name: 'links' },
            { name: 'insert' },
            '/',
            { name: 'styles' },
            { name: 'colors' },
            { name: 'tools' },
            { name: 'others' }
        ]
    });
</script>
</body>
</html>
