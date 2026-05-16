 <?php

function DBB(){
	$host 		= "127.0.0.1";      			
	$user 		= "apiuser";    					
	$password 	= "dhifel1703"; 			
	$database 	= "dbtisponti";  // mjis
			

	$koneksi=mysql_connect($host,$user,$password) or die ('Error : '.mysql_error().' (Koneksi gagal)');
	mysql_select_db($database,$koneksi);
	return $koneksi;
}

function b_sql_query($csql){
    $koneksi = DBB(); 
    return mysql_query($csql, $koneksi);
}


if(!empty($_POST["query"]) and $_POST["type"]=='select'){
	
	$sql = stripslashes($_POST["query"]);

	$query = b_sql_query('SELECT '.$sql);
	//echo 'SELECT '.$_POST["query"];
	while ($row = mysql_fetch_assoc($query)) {
		$json[] = $row;
	}
	//echo '<pre>'; print_r($json); echo '</pre>';
	$json = json_encode($json);
	echo $json;
}

if(!empty($_POST["query"]) and $_POST["type"]=='insert'){
	
	$sql = stripslashes($_POST["query"]);
	b_sql_query('INSERT '.$sql);

}

if(!empty($_POST["query"]) and $_POST["type"]=='update'){
	
	$sql = stripslashes($_POST["query"]);
	b_sql_query('UPDATE '.$sql);

}

if(!empty($_POST["query"]) and $_POST["type"]=='delete'){
	
	$sql = stripslashes($_POST["query"]);
	b_sql_query('DELETE '.$sql);

}


 ?>