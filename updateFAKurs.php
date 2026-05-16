<?php

include 'config.php';
include 'connect.php';

$csql="select * from b_fa where ccode in ('A-200-11-00001','A-299-11-00001','A-209-11-00001')";
$query=mysql_query($csql);
while ($row = mysql_fetch_object($query)) {
    $csql="select cgj_reff,ndep_expense_usd from b_fadep where ccode_fa='".$row->ccode."' and cgj_reff like 'FA.2012%' order by ddep";
    $xquery=mysql_query($csql);
    while ($xrow = mysql_fetch_object($xquery)) {
        echo $row->ccode." ==> ".$xrow->cgj_reff." ==> ".$xrow->ndep_expense_usd."<br />";
        $csql="update b_gl_dgj set ndebit_usd='".$xrow->ndep_expense_usd."' where cid_journal='".$xrow->cgj_reff."' and ndebit_usd>0";
        mysql_query($csql);
        echo $csql."<br />";
        $csql="update b_gl_dgj set ncredit_usd='".$xrow->ndep_expense_usd."' where cid_journal='".$xrow->cgj_reff."' and ncredit_usd>0";
        mysql_query($csql);
        echo $csql."<br />";
        
    }
}

?>
