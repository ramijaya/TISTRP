<? /* lib fis banajar */
// parm grafik & chart
$carii = explode("-",$_POST["carigraf"]);

$pyear  = "".$carii[0]."";
if(!empty($carii[1])) $pmonth = "".$carii[1].""; else $pmonth = "".date("m")."";

$nmonth = array('','J', 'F', 'M', 'A', 'M', 'J', 'J', 'A', 'S', 'O', 'N', 'D');

if(($carii[2] == 1) or ($carii[2] == 9)){

$name_ = ""; $jum_ = ""; $pembagi_ = 1000000; 
for($i=1; $i<=$pmonth; $i++){
	$ii = $i;
	if($ii<10) $ii = "0".$i; 
	
	$njum = (b_fetch("select sum(ncredit) from `b_gl_dgj` a join b_gl_mgj b on ( a.cid_journal = b.cid_journal) where b.dentry like '".$pyear."-".$ii."%' and a.ccoa like '44%' and a.ccoa<>'4401198'")/$pembagi_);
	
	if($i <> $pmonth) { 
	$name_ .="'".$nmonth[$i]."',"; 
	$jum_ .= $njum.",";
	}
	else { 
	$name_ .="'".$nmonth[$i]."'"; 
	$jum_ .= $njum;
	}
	
}

$name__ = ""; $jum__ = ""; $pembagi__ = 1000000; 
for($i=1; $i<=$pmonth; $i++){
	$ii = $i;
	if($ii<10) $ii = "0".$i; 
	
	$njum = (b_fetch("select sum(ndebit) from `b_gl_dgj` a join b_gl_mgj b on ( a.cid_journal = b.cid_journal) where b.dentry like '".$pyear."-".$ii."%' and a.ccoa like '62%' and a.ccoa<>'6210199'")/$pembagi__);
	
	if($i <> $pmonth) { 
	$name__ .="'".$nmonth[$i]."',"; 
	$jum__ .= $njum.",";
	}
	else { 
	$name__ .="'".$nmonth[$i]."'"; 
	$jum__ .= $njum;
	}
	
}

$name = ""; $jum = ""; $vtkontainer = 0; $tkon = 0;
for($i=1; $i<=$pmonth; $i++){
	$ii = $i;
	if($ii<10) $ii = "0".$i; 
	
	$njum = b_fetch("select count(id_trans_container) from `b_ap_transaction_container` a join b_ap_transaction b on ( a.cid_trans = b.cid_trans) where b.trans_date like '".$pyear."-".$ii."%'");
	
	if($i <> $pmonth) { 
	$name .="'".$nmonth[$i]."',"; 
	$jum .= $njum.",";
	$vtkontainer = $vtkontainer + $njum;
	}
	else { 
	$name .="'".$nmonth[$i]."'"; 
	$jum .= $njum;
	$vtkontainer = $vtkontainer + $njum;
	$tkon = $njum;
	}
	
}

////////////////////////////////////////////////////////////// end 1
}

if(($carii[2] == 2) or ($carii[2] == 9)){
$name6 = ""; $jumd6 = ""; $jumc6 = ""; $jums6 = ""; $pembagi6 = 1000000; $vpendapatan = 0; $tpen = 0;
for($i=1; $i<=$pmonth; $i++){
	$ii = $i;
	if($ii<10) $ii = "0".$i; 
	
	$sqlx6 = b_sql_query("select sum(a.price_dooring_) totdooring, sum(a.ft_price_) totasuransi from `b_ap_transaction_container` a join b_ap_transaction b on (a.cid_trans=b.cid_trans) where b.trans_date like '".$pyear."-".$ii."%'");
	$rowx6 = mysql_fetch_object($sqlx6);
	$total1 = b_fetch("select sum(a.price_other) from b_ap_transaction_cother a join b_ap_transaction_container b on (a.id_trans_container=b.id_trans_container) join b_ap_transaction c on (b.cid_trans=c.cid_trans) where c.trans_date like '".$pyear."-".$ii."%'");
	$total2 = b_fetch("select sum(a.price_other) from b_ap_transaction_other a join b_ap_transaction_invoice i on (a.id_trans_inv=i.id_trans_inv) join b_ap_transaction_container b on (i.id_trans_container=b.id_trans_container) join b_ap_transaction c on (b.cid_trans=c.cid_trans) where c.trans_date like '".$pyear."-".$ii."%'");
	$total3 = b_fetch("select sum(a.price_vendor) from b_ap_transaction_vendor a join b_ap_transaction_invoice i on (a.id_trans_inv=i.id_trans_inv) join b_ap_transaction_container b on (i.id_trans_container=b.id_trans_container) join b_ap_transaction c on (b.cid_trans=c.cid_trans) where c.trans_date like '".$pyear."-".$ii."%'");
	
	$pendapatan  = $rowx6->totdooring;
	$pengurangan = $rowx6->totasuransi+$total1+$total2+$total3;
	
	if($i <> $pmonth) { 
	$name6 .="'".$nmonth[$i]."',"; 
	
	$jumd6 .= round($pendapatan/$pembagi6).",";
	$vpendapatan = $vpendapatan + $pendapatan;
	
	$jumc6 .= round($pengurangan/$pembagi6).",";
	
	$jums6 .= round(($pendapatan-$pengurangan)/$pembagi6).",";
	
	}
	else { 
	$name6 .="'".$nmonth[$i]."'"; 
	
	$jumd6 .= round($pendapatan/$pembagi6);
	$vpendapatan = $vpendapatan + $pendapatan;
	$tpen = $pendapatan;
	
	$jumc6 .= round($pengurangan/$pembagi6);
	
	$jums6 .= round(($pendapatan-$pengurangan)/$pembagi6);
	
	}
}

$i = 1; $name7 = ""; $jum7 = ""; $pembagi7 = 1000000; $ctotalq = 0;


$sqla7 	= b_sql_query("select c.ccode ccity, c.cname, count(a.id_trans_container) total from b_ap_transaction_container a join b_ap_transaction b on (a.cid_trans=b.cid_trans) join b_ap_vendor c on (b.ccode_rekanan=c.ccode) group by c.ccode, c.cname order by count(a.id_trans_container) desc limit 0,7");
$ja7	= mysql_num_rows($sqla7);
while($rowz7 = mysql_fetch_object($sqla7)){
	
	$casenameq[$i]  = $rowz7->ccity;
	$casenamez[$i]  = $rowz7->cname;
	$casetotalq[$i] = $rowz7->total;
	
	$ctotalq = $ctotalq + $rowz7->total;
	$i++;
}

for($j=1; $j<=$ja7; $j++){
	
	$persen7[$j] = $casetotalq[$j]/$ctotalq*100;
	if($i <> $ja7) { 
	$name7 .="'".eregi_replace("R0","",$casenameq[$j])."',"; 
	$jum7 .= $persen7[$j].",";
	}
	else { 
	$name7 .="'".eregi_replace("R0","",$casenameq[$j])."'"; 
	$jum7 .= $persen7[$j];
	}
	
}

//////////////////////////////////////////////////////////// end 2
}

if(($carii[2] == 3) or ($carii[2] == 9)){
$name4 = ""; $jumd4 = ""; $jumc4 = ""; $jums4 = ""; $pembagi4 = 1000000; $vpendapatan_ = 0; $tpen_ = 0;
for($i=1; $i<=$pmonth; $i++){
	$ii = $i;
	if($ii<10) $ii = "0".$i; 
	
	$sqlx4 = b_sql_query("select sum(ndebit) nndebit, sum(ncredit) nncredit, sum(ndebit-ncredit) nnselisih from `b_gl_dgj` a join b_gl_mgj b on ( a.cid_journal = b.cid_journal) where b.dentry like '".$pyear."-".$ii."%' and ccoa like '101%' and b.cdescription not like '%OPENING BALANCE%'");
	$rowx4 = mysql_fetch_object($sqlx4);
	
	$totpengurang = b_fetch("select sum(ncredit) from `b_gl_dgj` a join b_gl_mgj b on ( a.cid_journal = b.cid_journal) where b.dentry like '".$pyear."-".$ii."%' and ccoa='4401198'");
	
	if($i <> $pmonth) { 
	$name4 .="'".$nmonth[$i]."',"; 
	
	$jumd4 .= round(($rowx4->nndebit-$totpengurang)/$pembagi4).",";
	$vpendapatan_ = $vpendapatan_ + ($rowx4->nndebit-$totpengurang);
	
	$jumc4 .= round($rowx4->nncredit/$pembagi4).",";
	
	$jums4 .= round(($rowx4->nnselisih-$totpengurang)/$pembagi4).",";
	}
	else { 
	$name4 .="'".$nmonth[$i]."'"; 
	
	$jumd4 .= round(($rowx4->nndebit-$totpengurang)/$pembagi4);
	$vpendapatan_ = $vpendapatan_ + ($rowx4->nndebit-$totpengurang);
	$tpen_ = ($rowx4->nndebit-$totpengurang);
	
	$jumc4 .= round($rowx4->nncredit/$pembagi4);
	
	$jums4 .= round(($rowx4->nnselisih-$totpengurang)/$pembagi4);
	}
}


//echo $jumd4;

$i = 1; $name5 = ""; $jum5 = ""; $pembagi5 = 1000000; $ctotal = 0;
$sqla5 	= b_sql_query("select b.ccity, count(a.id_trans_inv) total from b_ap_transaction_invoice a join b_ap_vendor b on (a.ccode_consignee=b.ccode) group by b.ccity having count(a.id_trans_inv)>='200' order by count(a.id_trans_inv) desc limit 0,7");
$ja5	= mysql_num_rows($sqla5);
while($rowz5 = mysql_fetch_object($sqla5)){
	
	$casename[$i]  = $rowz5->ccity;
	$casetotal[$i] = $rowz5->total;
	
	$ctotal = $ctotal + $rowz5->total;
	$i++;
}

for($j=1; $j<=$ja5; $j++){
	
	$persen5[$j] = $casetotal[$j]/$ctotal*100;
	if($i <> $ja5) { 
	$name5 .="'".$casename[$j]."',"; 
	$jum5 .= $persen5[$j].",";
	}
	else { 
	$name5 .="'".$casename[$j]."'"; 
	$jum5 .= $persen5[$j];
	}
	
}

/////////////////////////////////////////////////// end 3
}

if(($carii[2] == 4) or ($carii[2] == 9)){
//echo $jum;
$i = 1; $name2 = ""; $jum2 = ""; $pday = 7;/* ba belum kembali lebih sudah > dari 10 hari dari tgl doring bongkar */
$jaz2 = 0; /* */
$sqla2 	= b_sql_query("select distinct c.ccode, c.cname from b_ap_transaction_invoice i join `b_ap_transaction_container` a on (i.id_trans_container=a.id_trans_container) join b_ap_transaction t on (a.cid_trans=t.cid_trans) join b_ap_vendor c on ( t.ccode_rekanan = c.ccode ) where i.ba_dterima_date='1970-01-01' and DATEDIFF('".date("Y-m-d")."', i.dooring_date)>'".$pday."' order by c.ccode asc");
$ja2 	= mysql_num_rows($sqla2);

$jumm2_ = b_fetch("select sum(a.price_dooring_) from b_ap_transaction_invoice i join `b_ap_transaction_container` a on (i.id_trans_container=a.id_trans_container) where i.ba_dterima_date='1970-01-01' and DATEDIFF('".date("Y-m-d")."', i.dooring_date)>'".$pday."'");

while($rowz2 = mysql_fetch_object($sqla2)){
	
	$jumm2 = b_fetch("select count(i.id_trans_inv) from b_ap_transaction_invoice i join `b_ap_transaction_container` a on (i.id_trans_container=a.id_trans_container) join b_ap_transaction c on (a.cid_trans=c.cid_trans) where i.ba_dterima_date='1970-01-01' and DATEDIFF('".date("Y-m-d")."', i.dooring_date)>'".$pday."' and c.ccode_rekanan='".$rowz2->ccode."'");
	
	
	
	if($i <> $ja2) { 
	
	if($jumm2 > 5){
	$tjumm2  = $tjumm2 + $jumm2;
	$jaz2++;
	
	$temp22 = explode(" ",$rowz2->cname);
	$name22[$jaz2] = eregi_replace("R0","",$rowz2->ccode).' '.$temp22[0].' '.$temp22[1];
	
	$name2 .="'".eregi_replace("R0","",$rowz2->ccode)."',"; 
	$jum2 .= $jumm2.",";
	}
	}
	else { 
	
	if($jumm2 > 5){
	$tjumm2  = $tjumm2 + $jumm2;
	$jaz2++;
	
	$temp22 = explode(" ",$rowz2->cname);
	$name22[$jaz2] = eregi_replace("R0","",$rowz2->ccode).' '.$temp22[0].' '.$temp22[1];
	
	$name2 .="'".eregi_replace("R0","",$rowz2->ccode)."'"; 
	$jum2 .= $jumm2;
	}
	}
	$i++;
}

//echo $jum1;

//////////////////////////////////////////////// end 4
}

if(($carii[2] == 5) or ($carii[2] == 9)){
$i = 1; $name1 = ""; $jum1 = ""; $pembagi1 = 1000000;
$sqla1 	= b_sql_query("select distinct c.ccode, c.cname from `b_ap_transaction_container` a join b_ap_transaction b on ( a.cid_trans = b.cid_trans ) join b_ap_vendor c on ( b.ccode_rekanan = c.ccode ) where a.ba_terima_date is not null and a.cid_invoice = '' order by c.ccode asc"); 
$ja1 	= mysql_num_rows($sqla1);
while($rowz1 = mysql_fetch_object($sqla1)){
	
	$temp11 = explode(" ",$rowz1->cname);
	$name11[$i] = eregi_replace("R0","",$rowz1->ccode).' '.$temp11[0].' '.$temp11[1];
	$jumm1 = (b_fetch("select sum(a.price_dooring_) from `b_ap_transaction_container` a join b_ap_transaction b on (a.cid_trans=b.cid_trans) where a.ba_terima_date is not null and a.cid_invoice='' and b.ccode_rekanan='".$rowz1->ccode."'")/$pembagi1);
	
	$tjumm1 = $tjumm1 + $jumm1;
	
	if($i <> $ja1) { 
	$name1 .="'".eregi_replace("R0","",$rowz1->ccode)."',"; 
	$jum1 .= $jumm1.",";
	}
	else { 
	$name1 .="'".eregi_replace("R0","",$rowz1->ccode)."'"; 
	$jum1 .= $jumm1;
	}
	$i++;
}

//echo $jum1;
/////////////////////////////////// end 5
}

if(($carii[2] == 6) or ($carii[2] == 9)){
$i = 1; $name3 = ""; $jum3 = ""; $jumm3 = ""; $pembagi3 = 1000000; $parmtampil = 30000000; /*50 jt*/ $ja33 = 0; $pday2 = 7; 
/*lebih dari 50 jt dah jatuh tempo and lebih dari 7 hari */
$sqla3 	= b_sql_query("select ccode, cname from b_ap_vendor where ctype='Rekanan' order by ccode asc");
$ja3 	= mysql_num_rows($sqla3);
while($rowz3 = mysql_fetch_object($sqla3)){
	
	if($i <> $ja3) { 	
	
	
		$ttjum3 = b_fetch("select sum(d.ntotalprice) from b_ar_invoices_detail d join b_ar_invoices i on (d.cid_invoice=i.cid_invoice) where d.cid_receive='' and DATEDIFF('".date("Y-m-d")."', i.ddue)>'".$pday2."' and i.cstatus='Posted' and i.ccode_rekanan='".$rowz3->ccode."'"); // and i.ddue<'".date("Y-m-d")."' 
	
		if($ttjum3 >= $parmtampil){
		
		$ja33++;
		
		$temp33 = explode(" ",$rowz3->cname);
		$name33[$ja33] = eregi_replace("R0","",$rowz3->ccode).' '.$temp33[0].' '.$temp33[1];
		$nilai33[$ja33] = $ttjum3;
		$tjumm3 = $tjumm3 + $ttjum3;
		
		$name3 .="'".eregi_replace("R0","",$rowz3->ccode)."',"; 
		$tjum3 = b_fetch("select sum(d.ntotalprice) from b_ar_invoices_detail d join b_ar_invoices i on (d.cid_invoice=i.cid_invoice) where d.cid_receive='' and i.cstatus in ('Draft','Release','Posted') and i.ccode_rekanan='".$rowz3->ccode."'");
		$jum3 .= ($tjum3/$pembagi3).",";
		
		$jumm3 .= ($ttjum3/$pembagi3).",";
		}
	}
	else { 	
	
	
		$ttjum3 = b_fetch("select sum(d.ntotalprice) from b_ar_invoices_detail d join b_ar_invoices i on (d.cid_invoice=i.cid_invoice) where d.cid_receive='' and i.ddue<'".date("Y-m-d")."' and i.cstatus='Posted' and i.ccode_rekanan='".$rowz3->ccode."'");
	
		if($ttjum3 >= $parmtampil){
		
		$ja33++;
		$temp33 = explode(" ",$rowz3->cname);
		$name33[$ja33] = eregi_replace("R0","",$rowz3->ccode).' '.$temp33[0].' '.$temp33[1];	
		$nilai33[$ja33] = $ttjum3;
		$tjumm3 = $tjumm3 + $ttjum3;
			
		$name3 .="'".eregi_replace("R0","",$rowz3->ccode)."'"; 
		$tjum3 = b_fetch("select sum(d.ntotalprice) from b_ar_invoices_detail d join b_ar_invoices i on (d.cid_invoice=i.cid_invoice) where d.cid_receive='' and i.cstatus in ('Draft','Release','Posted') and i.ccode_rekanan='".$rowz3->ccode."'");
		$jum3 .= ($tjum3/$pembagi3);
		
		$jumm3 .= ($ttjum3/$pembagi3);
		}
	}
	$i++;
}

//echo $jum1;
////////////////////////////// end 6
}

?>
        
<? if(($carii[2] == 1) or ($carii[2] == 9)){ ?>        
<div class="row">

	
	<div class="col-md-4">
		<div class="card card-chart">
			<div class="card-header" data-background-color="blue" data-header-animation="true">
				<div class="ct-chart" id="completedTasksChart"></div>
			</div>
			<div class="card-content">
				<div class="card-actions">
					<button type="button" class="btn btn-danger btn-simple fix-broken-card">
						<i class="material-icons">build</i> Fix Header!
					</button>

					<button type="button" class="btn btn-info btn-simple" rel="tooltip" data-placement="bottom" title="Refresh">
						<i class="material-icons">refresh</i>
					</button>
					<button type="button" class="btn btn-default btn-simple" rel="tooltip" data-placement="bottom" title="Change Date">
						<i class="material-icons">edit</i>
					</button>
				</div>

				<h4 class="card-title">Other Income</h4>
				<p class="category">44 - Pendapatan Lain-lain</p>
			</div>
			<div class="card-footer">
				<div class="stats">
					<i class="material-icons">access_time</i> <?=$pyear?>
				</div>
			</div>
		</div>
	</div>
    
	<div class="col-md-4">
		<div class="card card-chart">
			<div class="card-header" data-background-color="orange" data-header-animation="true">
				<div class="ct-chart" id="websiteViewsChart"></div>
			</div>
			<div class="card-content">
				<div class="card-actions">
					<button type="button" class="btn btn-danger btn-simple fix-broken-card">
						<i class="material-icons">build</i> Fix Header!
					</button>

					<button type="button" class="btn btn-info btn-simple" rel="tooltip" data-placement="bottom" title="Refresh">
						<i class="material-icons">refresh</i>
					</button>
					<button type="button" class="btn btn-default btn-simple" rel="tooltip" data-placement="bottom" title="Change Date">
						<i class="material-icons">edit</i>
					</button>
				</div>

				<h4 class="card-title">Other Cost</h4>
				<p class="category">62 - Biaya Tetap & Lain-lain</p>
			</div>
			<div class="card-footer">
				<div class="stats">
					<i class="material-icons">access_time</i> <?=$pyear?>
				</div>
			</div>

		</div>
	</div>

	

    
    <div class="col-md-4">
		<div class="card card-chart">
			<div class="card-header" data-background-color="green" data-header-animation="true">
				<div class="ct-chart" id="dailySalesChart"></div>
			</div>
			<div class="card-content">
				<div class="card-actions">
					<button type="button" class="btn btn-danger btn-simple fix-broken-card">
						<i class="material-icons">build</i> Fix Header!
					</button>

					<button type="button" class="btn btn-info btn-simple" rel="tooltip" data-placement="bottom" title="Refresh">
						<i class="material-icons">refresh</i>
					</button>
					<button type="button" class="btn btn-default btn-simple" rel="tooltip" data-placement="bottom" title="Change Date">
						<i class="material-icons">edit</i>
					</button>
				</div>

				<h4 class="card-title">Total Container</h4>
				<p class="category"><span class="text-success"><!--<i class="fa fa-long-arrow-down"></i>--> 
                Total : <?=$tkon ?> : <?=$vtkontainer?></span> | rata" : <?=number_format($vtkontainer/$pmonth)?> per-bulan</p>
			</div>
			<div class="card-footer">
				<div class="stats">
					<i class="material-icons">access_time</i> <?=$pyear?>
				</div>
			</div>
		</div>
	</div>
    
    
    
</div>
<? } ?>

<? if(($carii[2] == 2) or ($carii[2] == 9)){ ?> 
<div class="row">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header card-header-icon" data-background-color="blue">
                    <i class="material-icons">timeline</i>
                </div>
                <div class="card-content">
                    <h4 class="card-title">Margin <?=$pyear?> <small> - as Transaction</small></h4>
                </div>
                <div id="colouredBarsChart2" class="ct-chart"></div>
                <div class="card-footer">
                    <h6>Legend</h6>
                    <i class="fa fa-circle text-info"></i> Pendapatan : <?=number_format($tpen/$pembagi6)?> : <?=number_format($vpendapatan/$pembagi6)?> | rata" : <?=number_format(($vpendapatan/$pmonth)/$pembagi6)?> per-bulan
                    <i class="fa fa-circle text-danger"></i> Pengeluaran
                    <i class="fa fa-circle text-warning"></i> Laba / Rugi
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card">
                <div class="card-header card-header-icon" data-background-color="red">
                    <i class="material-icons">pie_chart</i>
                </div>
                <div class="card-content">
                    <h4 class="card-title">Customer <small> - Potensial</small></h4>
                </div>
                <div id="chartPreferences2" class="ct-chart"></div>
                <div class="card-footer">
                    <h6>Legend</h6>
                    <?
                    for($i=1; $i<=$ja7; $i++){
						$qq = explode(" ",ucwords(strtolower($casenamez[$i])));
						 
						?>
						<i class="fa fa-circle text-info"></i> <?=eregi_replace("R0","",$casenameq[$i]).' '.$qq[0].' '.$qq[1].' <b>'.number_format($persen7[$i]).'</b>% : '.$casetotalq[$i]?>
						<?	
					}
					?>
                    
                </div>

            </div>
        </div>

    </div>
<? } ?>

<? if(($carii[2] == 3) or ($carii[2] == 9)){ ?> 
<div class="row">
        <div class="col-md-7">
            <div class="card">
                <div class="card-header card-header-icon" data-background-color="blue">
                    <i class="material-icons">timeline</i>
                </div>
                <div class="card-content">
                    <h4 class="card-title">Cash Bank <?=$pyear?><small> - Profit or lost</small></h4>
                </div>
                <div id="colouredBarsChart" class="ct-chart"></div>
                <div class="card-footer">
                    <h6>Legend</h6>
                    <i class="fa fa-circle text-info"></i> Pendapatan : <?=number_format($tpen_/$pembagi4)?> : <?=number_format($vpendapatan_/$pembagi4)?> | rata" : <?=number_format(($vpendapatan_/$pmonth)/$pembagi4)?> per-bulan
                    <i class="fa fa-circle text-danger"></i> Pengeluaran
                    <i class="fa fa-circle text-warning"></i> Laba / Rugi
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card">
                <div class="card-header card-header-icon" data-background-color="red">
                    <i class="material-icons">pie_chart</i>
                </div>
                <div class="card-content">
                    <h4 class="card-title">Distination <small> - City Potensial</small></h4>
                </div>
                <div id="chartPreferences" class="ct-chart"></div>
                <div class="card-footer">
                    <h6>Legend</h6>
                    
                    <?
                    for($i=1; $i<=$ja5; $i++){
						$zz = $casename[$i];
						 
						?>
						<i class="fa fa-circle text-warning"></i> <?=$zz.' <b>'.number_format($persen5[$i]).'</b>% : '.$casetotal[$i]?>
						<?	
					}
					?>
                    
                </div>

            </div>
        </div>

    </div>
<? } ?>   
    
    
<? if(($carii[2] == 4) or ($carii[2] == 9)){ ?>     
<div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header card-header-icon" data-background-color="red">
                    <i class="material-icons">timeline</i>
                </div>
                <div class="card-content">
                    <h4 class="card-title">Sudah Dooring Bongkar s.d <?=date("d-m-Y")?><small> - BA belum kembali</small> &raquo; jobs Rekanan</h4>
                </div>
                <div id="colouredRoundedLineChart2" class="ct-chart"></div>
                <div class="card-footer">
                    <h6>Legend</h6>
                    
                    <i class="fa fa-circle text-warning"></i> Total : <b><?=number_format($tjumm2)?></b> Tujuan Pengiriman <b><?=number_format($jumm2_)?></b>
                    
                    <i class="fa fa-circle text-danger"></i> > <b><?=$pday?></b> hari dari tgl dooring
                    
                    <?
                    for($i=1; $i<=$jaz2; $i++){						 
						?>
                        <i class="fa fa-circle text-info"></i> <?=ucwords(strtolower($name22[$i]))?>
						<?	
					}
					?>
                    
                </div>
            </div>
        </div>

    </div>
<? } ?>    
 
<? if(($carii[2] == 5) or ($carii[2] == 9)){ ?> 
<div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header card-header-icon" data-background-color="blue">
                    <i class="material-icons">timeline</i>
                </div>
                <div class="card-content">
                    <h4 class="card-title">BA Sudah Kembali s.d <?=date("d-m-Y")?> <small> - Belum di buat invoice</small> &raquo; to Customer</h4>
                </div>
                <div id="colouredRoundedLineChart" class="ct-chart"></div>
                <div class="card-footer">
                    <h6>Legend</h6>
                    
                    
                    <i class="fa fa-circle text-warning"></i> Total : <b><?=number_format($tjumm1*$pembagi1)?></b>
                    <?
                    for($i=1; $i<=$ja1; $i++){						 
						?>
                        <i class="fa fa-circle text-info"></i> <?=ucwords(strtolower($name11[$i]))?>
						<?	
					}
					?>
                    
                </div>
            </div>
        </div>

    </div>
<? } ?>

<? if(($carii[2] == 6) or ($carii[2] == 9)){ ?> 
    <div class="row">

        <div class="col-md-12">
            <div class="card">
                <div class="card-header card-header-icon" data-background-color="rose">
                    <i class="material-icons">insert_chart</i>
                </div>
                <div class="card-content">
                    <h4 class="card-title">Outstanding Invoice s.d <?=date("d-m-Y")?><small>- From Customer</small></h4>
                </div>
                <div id="multipleBarsChart" class="ct-chart"></div>
                <div class="card-footer">
                    <h6>Legend</h6>
                    
                    <i class="fa fa-circle text-warning"></i> Total : <b><?=number_format($tjumm3)?></b>
                    <i class="fa fa-circle text-danger"></i> >= <b><?=number_format($parmtampil)?></b> dan sudah jatuh tempo > <b><?=$pday2?></b> hari
                    <?
                    for($i=1; $i<=$ja33; $i++){						 
						?>
                        <i class="fa fa-circle text-info"></i> <?=ucwords(strtolower($name33[$i]))?> 
						<?	
					}
					?>
                    
                </div>
            </div>
        </div>
    </div>
<? } ?>