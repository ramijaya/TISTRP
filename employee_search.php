<?  include('./../../../config.php');
    include('./../../../connect.php');
    include('./../../../lib.php');

?>  <table width="100%">
        <tr>
            <th>Select</th>
            <th>Code</th>
            <th>Name</th>
            <th>Position</th>
            <th>NPWP</th>
        </tr>
<?      if(!empty($_POST['ccode']))
        {

            $csql=  "select Emp_Id, Name, Position, NPWP from hr.vw_employee";
            if($_POST['cmethod']=="code") $csql.=" where Emp_Id like \"".$_POST['ccode']."%\"";else
            if($_POST['cmethod']=="name") $csql.=" where Name like \"".$_POST['ccode']."%\"";
            $csql.=" and (Position like 'Dir%' or Position like 'Man%') order by Name";
            $result=b_sql_query($csql);
            if(mysql_num_rows($result)>0)
            {
                while($row=mysql_fetch_object($result))
                {
?>                  <tr class="<?=($nindex % 2==0)?"genap":"ganjil"?>">
                        <td align="center"><input type="radio" name="ccode_employee_select" id="radio_employee_<?=$nindex?>" value="<?=$row->Emp_Id?>" style="cursor:pointer"></td>
                        <td><label for="radio_employee_<?=$nindex?>" style="cursor:pointer"><?=$row->Emp_Id?></label></td>
                        <td><label for="radio_employee_<?=$nindex?>" style="cursor:pointer"><?=$row->Name?></label></td>
                        <td><label for="radio_employee_<?=$nindex?>" style="cursor:pointer"><?=$row->Position?></label></td>
                        <td><label for="radio_employee_<?=$nindex?>" style="cursor:pointer"><?=$row->NPWP?></label></td>
                    </tr>
<?                  $nindex++;
                }
            }
            else
            {
?>              <tr class="genap">
                    <td colspan="5" align="center">Search not found</td>
                </tr>
<?          }
        }
        else
        {
?>          <tr class="genap">
                <td colspan="5" align="center">Use search to find employee</td>
            </tr>
<?      }
?>  </table>
