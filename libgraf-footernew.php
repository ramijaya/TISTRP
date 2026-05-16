<script type="text/javascript">
    
<?
$carii = explode("-",$_POST["carigraf"]);

if(!empty($carii[0])) $pyear  = "".$carii[0].""; else $pyear  = "".date("Y")."";
if(!empty($carii[1])) $pmonth = "".$carii[1].""; else $pmonth = "".date("m")."";    
    
/*$hasil = "";

for ($i = 1; $i <= $pmonth; $i++) {
    $bulan = "'Bulan " . str_pad($i, 2, "0", STR_PAD_LEFT) . "'";

    if ($i < 12) {
        $hasil .= $bulan . ", ";
    } else {
        $hasil .= $bulan; // tanpa koma terakhir
    }
}
*/
    
$bulanNama = array("Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");

$hasil = "";

for ($i = 0; $i < $pmonth; $i++) {
    $item = "'Bulan " . $bulanNama[$i] . "'";
    
    if ($i < ($pmonth-1)) {
        $hasil .= $item . ", ";
    } else {
        $hasil .= $item; // tanpa koma terakhir
    }
}
   
$omzet = "";
for ($i = 1; $i <= $pmonth; $i++) {
    $bln = str_pad($i, 2, "0", STR_PAD_LEFT);
    $vomzet = b_fetch("select sum(a.price_dooring_) from b_ap_transaction_container a join b_ap_transaction b on (a.cid_trans=b.cid_trans) where b.trans_date like '".$pyear."-".$bln."-%'");
    $plus = b_fetch("select sum(aa.price_other+ppnexc) from b_ap_transaction_cother aa join b_ap_transaction_container a on (aa.id_trans_container=a.id_trans_container) join b_ap_transaction b on (a.cid_trans=b.cid_trans) where b.trans_date like '".$pyear."-".$bln."-%' and aa.o_dcost_rekanan like '1' and aa.ccoa='6101201'");
    $plus2 = 0; //b_fetch("select sum(aa.price_other+ppnexc) from b_ap_transaction_other aa join b_ap_transaction_invoice bb on (aa.id_trans_inv=bb.id_trans_inv) join b_ap_transaction_container a on (bb.id_trans_container=a.id_trans_container) join b_ap_transaction b on (a.cid_trans=b.cid_trans) where b.trans_date like '".$pyear."-".$bln."-%' and aa.o_dcost_rekanan like '1'");
    if ($i < $pmonth) {
        $omzet .= ($vomzet+$plus+$plus2) . ", ";
    } else {
        $omzet .= ($vomzet+$plus+$plus2); // tanpa koma terakhir
    }
}

?>
    
Highcharts.chart('container', {
    chart: {
        type: 'column'
    },
    title: {
        text: 'Omzet Pengiriman Tahun <?=$pyear?>'
    },
    subtitle: {
        text:
            'Source: <a ' +
            'href="./">Forwarding Information System</a>'
    },
    xAxis: {
        categories: [<?=$hasil?>],
        crosshair: true,
        accessibility: {
            description: 'Countries'
        }
    },
    yAxis: {
        min: 0,
        title: {
            text: 'Omzet Penjualan'
        }
    },
    tooltip: {
        valueSuffix: ''
    },
    plotOptions: {
        column: {
            pointPadding: 0.2,
            borderWidth: 0
        }
    },
    series: [
        {
            name: 'Omzet',
            data: [<?=$omzet?>]
        }
    ]
});

    
    
Highcharts.chart('container1', {
    
     chart: {
        type: 'line',
        backgroundColor: '#ffffff'
    },

    title: {
        text: 'Omzet Marketing Tahun <?=$pyear?>',
        align: 'left'
    },

    subtitle: {
        text: 'Per Month.',
        align: 'left'
    },

    yAxis: {
        title: {
            text: 'Omzet Penjualan'
        }
    },

    xAxis: {
        accessibility: {
            rangeDescription: 'Range: Januari sd <?=$bulanNama[($pmonth-1)]?> <?=$pyear?>'
        }
    },

    legend: {
        layout: 'vertical',
        align: 'right',
        verticalAlign: 'middle'
    },

    plotOptions: {
        series: {
            label: {
                connectorAllowed: false
            },
            pointStart: 1
        }
    },

    series: [
    <? $j = 1;
    $sales = b_sql_query("select distinct c.nid, c.cname from b_ap_transaction_container a join b_ap_transaction b on (a.cid_trans=b.cid_trans) left join b_users c on (a.nid_marketing=c.nid) where b.trans_date like '".$pyear."-%'");
    $jsales = mysql_num_rows($sales);
    while($rowm = mysql_fetch_object($sales)){
        
    $vnid[$j] = $rowm->nid;
    $vcname[$j] = $rowm->cname;
    
    $omzet = "";
    for ($i = 1; $i <= $pmonth; $i++) {
        $bln = str_pad($i, 2, "0", STR_PAD_LEFT);
        $vomzet = b_fetch("select sum(a.price_dooring_) from b_ap_transaction_container a join b_ap_transaction b on (a.cid_trans=b.cid_trans) where b.trans_date like '".$pyear."-".$bln."-%' and a.nid_marketing='".$rowm->nid."'");
        
        $plus = b_fetch("select sum(aa.price_other+ppnexc) from b_ap_transaction_cother aa join b_ap_transaction_container a on (aa.id_trans_container=a.id_trans_container) join b_ap_transaction b on (a.cid_trans=b.cid_trans) where b.trans_date like '".$pyear."-".$bln."-%' and aa.o_dcost_rekanan like '1'  and aa.ccoa='6101201' and a.nid_marketing='".$rowm->nid."'");
        $plus2 = 0; //b_fetch("select sum(aa.price_other+ppnexc) from b_ap_transaction_other aa join b_ap_transaction_invoice bb on (aa.id_trans_inv=bb.id_trans_inv) join b_ap_transaction_container a on (bb.id_trans_container=a.id_trans_container) join b_ap_transaction b on (a.cid_trans=b.cid_trans) where b.trans_date like '".$pyear."-".$bln."-%' and aa.o_dcost_rekanan like '1' and a.nid_marketing='".$rowm->nid."'");
        if ($i < $pmonth) {
            $omzet .= ($vomzet+$plus+$plus2) . ", ";
        } else {
            $omzet .= ($vomzet+$plus+$plus2); // tanpa koma terakhir
        }
    }
    
    if ($j < $jsales) {
    ?>
    {
        name: '<?=$rowm->cname?>',
        data: [<?=$omzet?>]
    },     
    <?
    } else {
    ?>
    {
        name: '<?=$rowm->cname?>',
        data: [<?=$omzet?>]
    }    
    <?
    }
    $j++;
    }
    ?>
    ],

    responsive: {
        rules: [{
            condition: {
                maxWidth: 500
            },
            chartOptions: {
                legend: {
                    layout: 'horizontal',
                    align: 'center',
                    verticalAlign: 'bottom'
                }
            }
        }]
    }

});
    
Highcharts.chart('container2', {
    
     chart: {
        type: 'line',
        backgroundColor: '#ffffff'
    },

    title: {
        text: 'Container per Marketing Tahun <?=$pyear?>',
        align: 'left'
    },

    subtitle: {
        text: 'Per Month.',
        align: 'left'
    },

    yAxis: {
        title: {
            text: 'Jumah Container'
        }
    },

    xAxis: {
        accessibility: {
            rangeDescription: 'Range: Januari sd <?=$bulanNama[($pmonth-1)]?> <?=$pyear?>'
        }
    },

    legend: {
        layout: 'vertical',
        align: 'right',
        verticalAlign: 'middle'
    },

    plotOptions: {
        series: {
            label: {
                connectorAllowed: false
            },
            pointStart: 1
        }
    },

    series: [<? 
        
    for ($j = 1; $j <= $jsales; $j++) {
    
    $omzet = "";
    for ($i = 1; $i <= $pmonth; $i++) {
        $bln = str_pad($i, 2, "0", STR_PAD_LEFT);
        $vomzet = b_fetch("select count(a.id_trans_container) from b_ap_transaction_container a join b_ap_transaction b on (a.cid_trans=b.cid_trans) where b.trans_date like '".$pyear."-".$bln."-%' and a.nid_marketing='".$vnid[$j]."'");
        if ($i < $pmonth) {
            $omzet .= $vomzet . ", ";
        } else {
            $omzet .= $vomzet; // tanpa koma terakhir
        }
    }
    
    if ($j < $jsales) {
    ?>
    {
        name: '<?=$vcname[$j]?>',
        data: [<?=$omzet?>]
    },     
    <?
    } else {
    ?>
    {
        name: '<?=$vcname[$j]?>',
        data: [<?=$omzet?>]
    }    
    <?
    }
        
    }
    ?>],

    responsive: {
        rules: [{
            condition: {
                maxWidth: 500
            },
            chartOptions: {
                legend: {
                    layout: 'horizontal',
                    align: 'center',
                    verticalAlign: 'bottom'
                }
            }
        }]
    }

});
    
    
Highcharts.chart('container11', {
    chart: {
        type: 'pie',
        zooming: {
            type: 'xy'
        },
        panning: {
            enabled: true,
            type: 'xy'
        },
        panKey: 'shift'
    },
    title: {
        text: 'Most Ordering Customer, <?=$pyear?>'
    },
    tooltip: {
        valueSuffix: '%'
    },
    subtitle: {
        text:
        'per Year'
    },
    plotOptions: {
        pie: {
            allowPointSelect: true,
            cursor: 'pointer',
            dataLabels: [{
                enabled: true,
                distance: 20
            }, {
                enabled: true,
                distance: -40,
                format: '{point.percentage:.1f}%',
                style: {
                    fontSize: '1.2em',
                    textOutline: 'none',
                    opacity: 0.7
                },
                filter: {
                    operator: '>',
                    property: 'percentage',
                    value: 10
                }
            }]
        }
    },
    series: [
        <?
        b_sql_query("create or replace view vw_mostcustomer as SELECT c.ccode, c.cname, a.price_dooring_ FROM `b_ap_transaction_container` a join b_ap_transaction b on (a.cid_trans=b.cid_trans) join b_ap_vendor c on (b.ccode_rekanan=c.ccode) where b.trans_date like '".$pyear."-%'");
        
        $sql = b_sql_query("select ccode, cname, sum(price_dooring_) total from vw_mostcustomer group by ccode, cname order by total desc limit 0,10"); // , count(ccode) jumlah
        ?>
        {
            name: 'Total',
            colorByPoint: true,
            data: [
                <? while($row=mysql_fetch_object($sql)){ ?> 
                {
                    name: '<?=$row->cname?>',
                    y: <?=$row->total?>
                },
                <? } ?>
                
            ]
        }
    ]
});
    
Highcharts.chart('container22', {
    chart: {
        type: 'variablepie'
    },
    title: {
        text: 'Most Ordering Destination, <?=$pyear?>'
    },
    tooltip: {
        headerFormat: '',
        pointFormat: '<span style="color:{point.color}">\u25CF</span> <b> ' +
            '{point.name}</b><br/>' +
            'Estimasi : <b>{point.z}</b><br/>' +
            'Total Jumlah Container : <b>{point.y}</b><br/>'
    },
    series: [
        <?
        b_sql_query("create or replace view vw_mostdest as SELECT c.ccode, c.cname, c.ccity, a.price_dooring_ FROM b_ap_transaction_invoice aa join `b_ap_transaction_container` a on (aa.id_trans_container=a.id_trans_container) join b_ap_transaction b on (a.cid_trans=b.cid_trans) join b_ap_vendor c on (aa.ccode_consignee=c.ccode) where b.trans_date like '".$pyear."-%'");
        
        $sql = b_sql_query("select ccity, sum(price_dooring_) total, count(ccode) jumlah from vw_mostdest group by ccity order by jumlah desc limit 0,10");
        ?>
        {
        minPointSize: 10,
        innerSize: '20%',
        zMin: 0,
        name: 'city',
        borderRadius: 5,
        data: [
        <? while($row=mysql_fetch_object($sql)){ ?>    
        {
            name: '<?=$row->ccity?>',
            y: <?=$row->jumlah?>,
            z: <?=$row->total?>
        }, 
        <? } ?>    
       ],
        colors: [
            '#FFA200',
            '#FFE100',
            '#A100FF',
            '#4caefe',
            '#3dc3e8',
            '#2dd9db',
            '#1feeaf',
            '#0ff3a0',
            '#00e887',
            '#23e274'
        ]
    }]
});

		</script>