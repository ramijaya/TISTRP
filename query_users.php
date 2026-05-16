<?php
$conn = mysql_connect('localhost','root','golive2026') or die(mysql_error());
mysql_select_db('dbtisbbp',$conn);
$res=mysql_query('select nid,cuser,cname,cpass from b_users limit 10');
while($r=mysql_fetch_assoc($res)){
    echo $r['nid'].'|'.$r['cuser'].'|'.$r['cname'].'|'.$r['cpass'].'\n';
}
