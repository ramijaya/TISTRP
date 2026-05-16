<?php

include 'config.php';
include 'connect.php';
include 'lib.php';

// UPDATE QTY PR ITEM PROCESSED
// $csql="select * from b_procure_pr_item where nid_poitem is not null or nid_rfqitem >0 or nid_process_item<>'0' or advreqno<>''";
// $query=mysql_query($csql);
// while($row=mysql_fetch_object($query)){
// 	$csql="update b_procure_pr_item set nqty_processed=nqty where nid='".$row->nid."'";
// 	mysql_query($csql);
// }

// // UPDATE QTY PR PROCESS
// $csql="select * from b_procure_pr_process_item";
// $query=mysql_query($csql);
// while ($row = mysql_fetch_object($query)) {
//     $nqty=b_fetch("select nqty from b_procure_pr_item where nid='".$row->nid_pritem."'");
//     $csql="update b_procure_pr_process_item set nqty_process='".$nqty."' 
//             where nid='".$row->nid."'";
//     echo $csql."<br />";
//     mysql_query($csql);

//     $csql="update b_procure_pr_item set nqty_processed='".$nqty."' where nid='".$row->nid_pritem."'";
//     echo $csql."<br/>";
// 	mysql_query($csql);
// }

// //UPDATE NID POITEM PR PROCESS
// $csql="select nid,nid_pritem from b_procure_pr_process_item";
// echo $csql."<br/>";
// $query=mysql_query($csql);
// while($row=mysql_fetch_object($query)){
//     $nid_poitem=b_fetch("select nid from b_procure_po_item where nid_pritem='".$row->nid_pritem."'");
//     if($nid_poitem>0){
//         $csql="update b_procure_pr_process_item set nid_poitem='".$nid_poitem."' where nid='".$row->nid."'";
//         echo $csql."<br/>";
//         mysql_query($csql);
//     }    
// }


//UPDATE qty_processed PR.E
// $csql="select pri.nid, pri.cid_purchaserequest, pri.ccode_item, pri.nqty, pri.nqty_processed, sum(poi.nqty) as nqty_po  
//         from b_procure_pr_item pri inner join b_procure_po_item poi on poi.nid_pritem=pri.nid 
//         inner join b_procure_po po on poi.cid_po=po.cid_po 
//         where pri.cid_purchaserequest like 'PR.E%' and po.cstatus<>'Void' and po.cid_po like 'PO.E%'
//         group by pri.nid";
// $query=mysql_query($csql);
// while($row=mysql_fetch_object($query)){
//     if($row->nqty_processed>$row->nqty_po){
//         echo $row->nid." || ".$row->ccode_item." || ".$row->nqty." || ".$row->nqty_processed." || ".$row->nqty_po."<br/>";

//         $csql="update b_procure_pr_item set nqty_processed='".$row->nqty_po."' where nid='".$row->nid."'";
//         echo $csql."<br/>";
//         mysql_query($csql);
//     }
// }

?>

