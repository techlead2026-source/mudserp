<meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Borg Software Suite, Partner Control Panel</title>
	<!-- Bootstrap -->
        <?php $page_url = "https://".$_SERVER['HTTP_HOST']."/admin"; ?>
   
        <!--//      --------------------------code--------->
       <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Theme style -->
     <?php $page_url = "https://".$_SERVER['HTTP_HOST']."/admin"; ?>
    <link rel="stylesheet" href="<?php echo $page_url; ?>/dist/css/AdminLTE.min.css"> 
    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,300,600' rel='stylesheet' type='text/css'>
     
    <link rel="stylesheet" href="<?php echo $page_url; ?>/bootstrap/css/bootstrap.min.css">   
    <link rel="stylesheet" href="<?php echo $page_url; ?>/dist/css/skins/_all-skins.min.css"> 
     <link rel="stylesheet" type="text/css" href="<?php echo $page_url; ?>/css/style.css">
   
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.2/jquery.min.js"></script>
	  <!--<script src="//code.jquery.com/jquery-1.10.2.js"></script>-->
          <link rel="stylesheet" href="//code.jquery.com/ui/1.11.3/themes/smoothness/jquery-ui.css">

  <script src="//code.jquery.com/ui/1.11.3/jquery-ui.js"></script>

	<link href="<?php echo $page_url; ?>/datepicker/jquery.datepick.css" rel="stylesheet">
  <link rel="stylesheet" type="text/css" href="<?php echo $page_url; ?>/support/css/service_style.css">
<!--//      ---------------------------->
 
	<script>

$(document).ready(function(){
$("#div2").show(); 
$("#div1").hide();
$(":radio").on('change',function() 
    {
	if ( this.value == 'add' && this.checked)
	{
	$("#div1").show();
	
	$("#div2").hide();
	}
	else{
	$("#div2").show();   

	$("#div1").hide();
	}
     });  

         
  });    

</script>