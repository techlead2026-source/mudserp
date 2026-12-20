
<html>
    <head>
        <title>
            Chat :: Login
        </title>
        
    </head>
    <body>
        <div style="position: relative; padding-top: 20px;width: 300px; height: 120px; background-color: yellowgreen;margin-left: auto;margin-right: auto;margin-top: 150px;">
            <form action="login.php" method="post">
            <table>
                <tr>
                    <td style="font-size: 25px;font-family: sans-serif;">
                        <strong>Roll No</strong>
                    </td>
                    <td>
                        <input type="text" required="" maxlength="10" name="rollno">
                    </td>
                </tr>
                <tr>
                    <td  style="font-size: 25px;font-family: sans-serif;">
                        <strong>Password</strong>
                    </td>
                    <td>
                        <input type="password" required="" maxlength="20" name="pass">
                    </td>
                </tr>
                <tr>
                    <td  style="font-size: 15px;font-family: sans-serif;color: red;">
                        <b><?php isset($_GET['msg'])?print($_GET['msg']):""; ?></b>   
                    </td>
                    <td>
                        <input type="submit" value="Login"><input type="reset" value="Reset">
                    </td>
                </tr>
            </table></form>
        </div>
        
    </body>
      
</html>
