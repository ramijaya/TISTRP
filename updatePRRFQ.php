<?php

include 'config.php';
include 'connect.php';

$csql="select cid_rfq,cid_purchaserequest from b_procure_rfq order by cid_purchaserequest";
$query=mysql_query($csql);
while ($row = mysql_fetch_object($query)) {
    echo $row->cid_purchaserequest." -> ".$row->cid_rfq."<br />";
    $csql="update b_procure_pr set cid_rfq='".$row->cid_rfq."' 
            where cid_purchaserequest='".$row->cid_purchaserequest."'";
    echo $csql."<br />";
    mysql_query($csql);
}

?>
