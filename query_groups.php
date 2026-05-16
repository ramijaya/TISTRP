<?php
$conn = mysql_connect('localhost','root','golive2026') or die(mysql_error());
mysql_select_db('dbtisbbp',$conn);
$res=mysql_query('select nid,cgroup from b_groupfrontmenus order by nurut limit 10');
while($r=mysql_fetch_assoc($res)){
    echo $r['nid'].'|'.$r['cgroup'].'\n';
}
