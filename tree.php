<?php
$words=array("apple", "fruit", "pomo",
"red delicious", "golden delicious", "Macintosh");
srand();
$start = rand(0, count($words)-2);
$end = rand($start+1, count($words)-1);
for ($i=$start; $i<=$end; $i++) {
  $dest2 = "nav|syn|<a href=\"index.php\">".$words[$i]."</a>\n";
  $dest = $dest.$dest2;
}
echo $dest;
?>