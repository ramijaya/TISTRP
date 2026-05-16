<?  if(basename( __FILE__ )==basename( $_SERVER['PHP_SELF'])) die();
?>  <h1>Change Password</h1>
    <form action="<? echo $_SERVER['PHP_SELF']?>" method="POST">
        <table>
            <tr>
                <th colspan="2">Change Password</th>
            </tr>
            <tr>
                <td>Old Password</td>
                <td><input type="password" name="coldpass" id="coldpass" autocomplete="off"></td>
            </tr>
            <tr>
                <td>New Password</td>
                <td><input type="password" name="cnewpass1" autocomplete="off"></td>
            </tr>
            <tr>
                <td>Confirm New Password</td>
                <td><input type="password" name="cnewpass2" autocomplete="off"></td>
            </tr>
        </table>    
        <br>
        <input type="submit" name="psubmit" value="Change Password">
        <input type="submit" name="psubmit" value="Cancel">
    </form>
    <script>
        document.getElementById('coldpass').focus();
    </script>