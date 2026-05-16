<?php
$hashs = ['673559ce466346e84d7f0ab82adcf59','01f10ab61bccb82f03cfbd46bfeea69f','9c838a7c02e29c3c55e3019c24e33209'];
$words = ['admin','password','123456','password1','afrizal','owner','users','finance','office'];
foreach($words as $w){ foreach($hashs as $h){ if(md5($w)==$h) echo "$w => $h\n"; }}
