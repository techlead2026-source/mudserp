<?php
include_once('chklogin.php');

$get_sno_decode = $_REQUEST['id'];

if(isset($_POST['content'])){
	$qrytransv1 = "UPDATE support_sla set sla = '".mysql_real_escape_string($_POST['content'])."' WHERE company_id='{$_SESSION['company_id']}' AND sno = '{$get_sno_decode}'";
	$rstransv1 = mysql_query($qrytransv1, $db) or die(mysql_error($db));
}


$qrytransv = "SELECT * FROM support_sla WHERE company_id='{$_SESSION['company_id']}' AND sno = '{$get_sno_decode}'";
$rstransv = mysql_query($qrytransv, $db) or die(mysql_error($db));
$rowtransv1 = mysql_fetch_array($rstransv);

$sla_content = $rowtransv1['sla'];


?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Agreement</title>

    <!-- Use free CKEditor 4.22.1 -->
    <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>

    <style>
        .editor-container {
            width: 794px; /* A4 width at 96 DPI */
            margin: auto;
        }
    </style>
</head>
<body>

<h2 style="text-align:center;">Edit Agreement</h2>

<div class="editor-container">
    <form method="post" action="agreement_pdf_n.php">
		<input type="hidden" name="id" value="<?= $get_sno_decode?>" />
        <textarea name="content" id="editor"><?php echo htmlspecialchars($sla_content); ?></textarea>
        <br>
        <input type="submit" value="Update">
    </form>
</div>

<script>
    CKEDITOR.replace('editor', {
        height: 1100, // A4 height approx.
        width: '100%' // Fills 794px container
    });
</script>

</body>
</html>
