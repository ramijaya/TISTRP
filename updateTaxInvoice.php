<?php

include 'config.php';
include 'connect.php';

$csql="select * from b_ap_dinvoice d inner join b_ap_minvoice m on d.cid_voucher=m.cid_voucher
        where m.ctransaction='Tax Invoice'";
$query=mysql_query($csql);
while ($row = mysql_fetch_object($query)) {
    echo $row->cid_voucher." -> ".$row->ccode_item."<br />";
    $csql="update b_ap_minvoice set cid_voucher_tax='".$row->cid_voucher."' 
            where cid_voucher='".$row->ccode_item."'";
    echo $csql."<br />";
    mysql_query($csql);
}

?>
