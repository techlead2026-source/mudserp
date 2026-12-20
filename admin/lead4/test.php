<html>
    
    <head>
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.0/jquery.min.js"></script>  
      <script>
       $(document).ready(function(){
      $('input.example').on('change', function() {
    $('input.example').not(this).prop('checked', false);  
});
       });
</script>

    </head>
    <body>
<input type='checkbox' class="example" name='check_list[]' value="1">
<input type='checkbox' class="example" name='check_list[]' value="2">
<input type='checkbox' class="example" name='check_list[]' value="13">
<input type='checkbox' class="example" name='check_list[]' value="41">
<input type="checkbox" class="example" />
<input type="checkbox" class="example" />
<input type="checkbox" class="example" />
        
    </body>
</html>