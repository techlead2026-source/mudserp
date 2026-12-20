<meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Borg Software Suite, Partner Control Panel</title>

    <!-- Bootstrap -->
    <link href="../css/bootstrap.min.css" rel="stylesheet">
	<link href="../css/bootstrap-theme.min.css" rel="stylesheet">
	<link href="../style.css" rel="stylesheet">
	<!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
    <!-- Include all compiled plugins (below), or include individual files as needed -->
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/js/bootstrap.min.js"></script>
	<script src="../jscript.js"></script>
	<link href="http://netdna.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <link rel="stylesheet" href="//code.jquery.com/ui/1.11.3/themes/smoothness/jquery-ui.css">
  <script src="//code.jquery.com/jquery-1.10.2.js"></script>
  <script src="//code.jquery.com/ui/1.11.3/jquery-ui.js"></script>
  <link rel="stylesheet" href="/resources/demos/style.css">
  <script>
  $(function() {
    $( "#p_date" ).datepicker({ dateFormat: 'yy-mm-dd' });
	$( "#s_date" ).datepicker({ dateFormat: 'yy-mm-dd' });
	$( "#e_date" ).datepicker({ dateFormat: 'yy-mm-dd' });
  });
  </script>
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