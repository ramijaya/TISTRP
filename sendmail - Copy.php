<?
require_once('PHPMailer/class.phpmailer.php'); //memanggil library php mailernya
require_once('PHPMailer/class.smtp.php');
/*
    NAME:: Mail Automatic Sender
    TYPE:: Frontend
    LEVEL:: 1
    INFO:: Automatic Send Mail Notification
    VERSION:: 1.0
    AUTHOR:: Yudhi Pramono
    URL:: www.meratusjaya.co.id
    SOURCE::
*/

/**
 * Fungsi untuk menulis email
 * @param <type> $vempid 		: kode emp id
 * @param <type> $vsubject		: subject mail
 * @param <type> $vmessage		: message mail
 * @param <type> $vcode			: code page signature direct
 * @param <type> $vsubjt		: subject transaction
 */

/* 
   Example : 
   sendmail($_POST['requisition_code'], "Module Advance - ".$reqno."", "request advances, with advance request code : ".$reqno."", "313", 
   $_POST['transnote']); 
*/ 

function smtpmailer($to, $from, $from_name, $subject, $body) {

global $error;

$mail = new PHPMailer();

$mail->IsSMTP();

//$mail->SMTPDebug = 2;  // untuk memunculkan pesan error /debug di layar

$mail->SMTPAuth = true;  // authentifikasi smtp enable atau disable

$mail->SMTPSecure = ''; // secure transfer membutuhkan authentifikasi dari mail server

$mail->Host ='mail.meratusjaya.co.id'; // masukkan nama host email “diawal ssl://”

$mail->Port = 25; //port secure ssl email

$mail->Username = 'mjis.itsystem@meratusjaya.co.id'; //username email

$mail->Password = ''; //password email

$mail->SetFrom($from, $from_name);

$mail->Subject = $subject;

//$mail->Body = $body;
$mail->MsgHTML($body);

$mail->IsHTML(true); 

$mail->AddAddress($to);

//$mail->AddAddress('person1@domain.com', 'Person One');
//$mail->AddCC('person1@domain.com', 'Person One');

/*$pdffile = "./Book1.xlsx";
$mail->AddAttachment($pdffile);*/

if(!$mail->Send()) {

$error = 'Mail error: '.$mail->ErrorInfo;

return false;

} else {

$error = 'Message sent!';

return true;

}

}

function sendmail($vempid,$vsubject,$vmessage,$vcode,$vsubjt){
	
$qemp	= b_sql_query("select u.cemail, e.name, e.gender_id 
					   from b_users u join hr.employees e on (u.cname=e.name) where e.emp_id='".$vempid."'");
$remp	= mysql_fetch_object($qemp);

if ($remp->gender_id == 1) $gender = "Mr"; else $gender = "Miss";

if($vcode >= 400) $vnote = "execute for repair planning &";

$to 		= $remp->cemail;
$subject 	= "Mail IT Aplication - ".$vsubject."";
$message 	= "<html><head><title></title></head><body style='font-family:Tahoma, Geneva, sans-serif; font-size:11px'>
Dear ".$gender.". ".ucwords(strtolower($remp->name))."<br/><br/>

The following is an automated email from the enterprise information system<br/><br/>

Notification for,<br/>
You must ".$vnote." approve the ".$vmessage.".<br/>
Subject : ".$vsubjt."<br/><br/>

and you can approve with click or copy the link below (Location Internet)<br/>
<b>Only VPN Connection</b><br/>

<a href='http://10.10.1.1/fico/?page=".$vcode."'>http://10.10.1.1/fico/?page=".$vcode."</a><br/><br/>

and you can approve with click or copy the link below (Location HO Cilegon)<br/>

<a href='http://10.100.100.1/fico/?page=".$vcode."'>http://10.100.100.1/fico/?page=".$vcode."</a><br/><br/>

and you can approve with click or copy the link below (Location Site Batulicin)<br/>

<a href='http://10.10.1.1/fico/?page=".$vcode."'>http://10.10.1.1/fico/?page=".$vcode."</a><br/><br/>

Thank you for your attention and cooperation<br/>

Contact us at yudhi.pramono@meratusjaya.co.id - IT Division,<br/>
Do not reply to this computer-generated email.<br/><br/>

PT Meratus Jaya Iron & Steel, <br/>
ADB Krakatau Steel Jl. Industri No. 5 Cilegon, Banten, Indonesia 42435.

</body></html>";

$from 		= "mjis.itsystem@meratusajaya.co.id";
$headers 	= "From:" . $from . "\r\n";
$headers 	.= "MIME-Version: 1.0\r\n";
$headers 	.= "Content-Type: text/html; charset=UTF-8\r\n";
// Tambahan Yudhi Pramono 04.06.2013 : Update jika tujuan send email not null
if (!empty($to)){
smtpmailer($to,'mjis.itsystem@meratusjaya.co.id','MJIS IT System',$subject,$message);
}
}

function sendmailinfo($vempid,$vsubject,$vmessage,$vcode,$vsubjt,$vkode_mwo,$vidclosed){
	
$qemp	= b_sql_query("select u.cemail, e.name, e.gender_id 
					   from b_users u join hr.employees e on (u.cname=e.name) where e.emp_id='".$vempid."'");
$remp	= mysql_fetch_object($qemp);

if ($remp->gender_id == 1) $gender = "Mr"; else $gender = "Miss";

$sqlx  = b_sql_query("select p.plann_mh, p.actual_mh, p.actual_mhstart, p.executorone, p.executortwo, p.executortree, s.subaccount from b_pnsmwo p join vw_subacc s on (p.id_subaccounttwo=s.nid) where p.kode_mwo='".$vkode_mwo."'");
$rowx  = mysql_fetch_object($sqlx);
$plann = explode("|",$rowx->plann_mh);
$actua = explode("|",$rowx->actual_mh);
$acstart = explode("|",$rowx->actual_mhstart);
$durasi = explode(":",$actua[0]);

if($vidclosed == 1){
	$vclose = "And <b>actual closed</b> execution problem is : Start <b>".$acstart[0]." ".$acstart[1]."</b> End <b>".$actua[1]." ".$actua[2]."</b>, and duration <b>".$durasi[0]."</b> Hours, <b>".$durasi[1]."</b> Minutes";
} else {
	$vclose = "hopefully the problem can be resolved";
}

$to 		= $remp->cemail;
$subject 	= "Mail IT Aplication - ".$vsubject."";
$message 	= "<html><head><title></title></head><body style='font-family:Tahoma, Geneva, sans-serif; font-size:11px'>
Dear ".$gender.". ".ucwords(strtolower($remp->name))."<br/><br/>

The following is an automated email from the enterprise information system<br/><br/>

Notification for,<br/>
You ".$vmessage.".<br/>
Subject : ".$vsubjt."<br/><br/>

<b>Planning</b> execution ".eregi_replace(" - Non Location","",$rowx->subaccount)." start is : <b>".$plann[1]." ".$plann[2]."</b> and duration <b>".substr($plann[0],0,2)."</b> Hours, <b>".substr($plann[0],3,2)."</b> Minutes<br/>
Executor is : ".$rowx->executorone.", ".$rowx->executortwo.", ".$rowx->executortree."<br/><br/>

".$vclose."<br/><br/>

Thank you for your attention and cooperation<br/>

Contact us at yudhi.pramono@meratusjaya.co.id - IT Division,<br/>
Do not reply to this computer-generated email.<br/><br/>

PT Meratus Jaya Iron & Steel, <br/>
ADB Krakatau Steel Jl. Industri No. 5 Cilegon, Banten, Indonesia 42435.

</body></html>";

$from 		= "mjis.itsystem@meratusajaya.co.id";
$headers 	= "From:" . $from . "\r\n";
$headers 	.= "MIME-Version: 1.0\r\n";
$headers 	.= "Content-Type: text/html; charset=UTF-8\r\n";
// Tambahan Yudhi Pramono 04.06.2013 : Update jika tujuan send email not null
if (!empty($to)){
smtpmailer($to,'mjis.itsystem@meratusjaya.co.id','MJIS IT System',$subject,$message);
}
}

function sendmpkata($vempid,$vsubject,$vmessage,$vcode,$vsubjt){
	
$qemp	= b_sql_query("select u.cemail, e.name, e.gender_id 
					   from b_users u join hr.employees e on (u.cname=e.name) where e.emp_id='".$vempid."'");
$remp	= mysql_fetch_object($qemp);

if ($remp->gender_id == 1) $gender = "Mr"; else $gender = "Miss";

$to 		= $remp->cemail;
$subject 	= "Mail IT Aplication - ".$vsubject."";
$message 	= "<html><head><title></title></head><body style='font-family:Tahoma, Geneva, sans-serif; font-size:11px'>
Dear ".$gender.". ".ucwords(strtolower($remp->name))."<br/><br/>

The following is an automated email from the enterprise information system<br/><br/>

Notification for,<br/>
You must create the ".$vmessage.".<br/>
Subject : ".$vsubjt."<br/><br/>

and you can approve with click or copy the link below (Location Internet)<br/>
<b>Only VPN Connection</b><br/>

<a href='http://10.10.1.1/fico/?page=".$vcode."'>http://10.10.1.1/fico/?page=".$vcode."</a><br/><br/>

and you can approve with click or copy the link below (Location HO Cilegon)<br/>

<a href='http://10.100.100.1/fico/?page=".$vcode."'>http://10.100.100.1/fico/?page=".$vcode."</a><br/><br/>

and you can approve with click or copy the link below (Location Site Batulicin)<br/>

<a href='http://10.10.1.1/fico/?page=".$vcode."'>http://10.10.1.1/fico/?page=".$vcode."</a><br/><br/>

Thank you for your attention and cooperation<br/>

Contact us at yudhi.pramono@meratusjaya.co.id - IT Division,<br/>
Do not reply to this computer-generated email.<br/><br/>

PT Meratus Jaya Iron & Steel, <br/>
ADB Krakatau Steel Jl. Industri No. 5 Cilegon, Banten, Indonesia 42435.

</body></html>";

$from 		= "mjis.itsystem@meratusajaya.co.id";
$headers 	= "From:" . $from . "\r\n";
$headers 	.= "MIME-Version: 1.0\r\n";
$headers 	.= "Content-Type: text/html; charset=UTF-8\r\n";
// Tambahan Yudhi Pramono 04.06.2013 : Update jika tujuan send email not null
if (!empty($to)){
smtpmailer($to,'mjis.itsystem@meratusjaya.co.id','MJIS IT System',$subject,$message);
}
}


function sendmail2($vempid,$vsubject,$vmessage,$vcode,$vsubjt){
	
$qemp	= b_sql_query("select u.cemail, e.name, e.gender_id 
					   from b_users u join hr.employees e on (u.cname=e.name) where e.emp_id='".$vempid."'");
$remp	= mysql_fetch_object($qemp);

if ($remp->gender_id == 1) $gender = "Mr"; else $gender = "Miss";

$to 		= $remp->cemail;
$subject 	= "Mail IT Aplication - ".$vsubject."";
$message 	= "<html><head><title></title></head><body style='font-family:Tahoma, Geneva, sans-serif; font-size:11px'>
Dear ".$gender.". ".ucwords(strtolower($remp->name))."<br/><br/>

The following is an automated email from the enterprise information system<br/><br/>

Notification for,<br/>
You must verify the ".$vmessage.".<br/>
Subject : ".$vsubjt."<br/><br/>

and you can approve with click or copy the link below (Location Internet)<br/>
<b>Only VPN Connection</b><br/>

<a href='http://10.10.1.1/fico/?page=".$vcode."'>http://10.10.1.1/fico/?page=".$vcode."</a><br/><br/>

and you can approve with click or copy the link below (Location HO Cilegon)<br/>

<a href='http://10.100.100.1/fico/?page=".$vcode."'>http://10.100.100.1/fico/?page=".$vcode."</a><br/><br/>

and you can approve with click or copy the link below (Location Site Batulicin)<br/>

<a href='http://10.10.1.1/fico/?page=".$vcode."'>http://10.10.1.1/fico/?page=".$vcode."</a><br/><br/>

Thank you for your attention and cooperation<br/>

Contact us at yudhi.pramono@meratusjaya.co.id - IT Division,<br/>
Do not reply to this computer-generated email.<br/><br/>

PT Meratus Jaya Iron & Steel, <br/>
ADB Krakatau Steel Jl. Industri No. 5 Cilegon, Banten, Indonesia 42435.

</body></html>";

$from 		= "mjis.itsystem@meratusajaya.co.id";
$headers 	= "From:" . $from . "\r\n";
$headers 	.= "MIME-Version: 1.0\r\n";
$headers 	.= "Content-Type: text/html; charset=UTF-8\r\n";
// Tambahan Yudhi Pramono 04.06.2013 : Update jika tujuan send email not null
if (!empty($to)){
smtpmailer($to,'mjis.itsystem@meratusjaya.co.id','MJIS IT System',$subject,$message);
}
}

function sendmailsppd($vempid,$vsubject,$vmessage,$vcode,$vsubjt,$tripid){
	
	$qemp	= b_sql_query("select u.cemail, e.name, e.gender_id 
					   from b_users u join hr.employees e on (u.cname=e.name) where e.emp_id='".$vempid."'");
	$remp	= mysql_fetch_object($qemp);
	
	$qempx	= b_sql_query("select e.emp_fixid, e.name namaemp, o.org_name, b.start_date, b.end_date, b.trip_days, c.name namacity from hr.employees e join hr.v_actual_organization o on (e.emp_id=o.emp_id) join hr.business_trip b on (e.emp_id=b.emp_id) join hr.mst_city c on (b.city_id=c.id) where b.trip_id='".$tripid."'");
	$rempx   = mysql_fetch_object($qempx);
	
	if ($remp->gender_id == 1) $gender = "Mr"; else $gender = "Miss";
	
	// if($vcode >= 400) $vnote = "execute for repair planning &";
	
	$to 		= $remp->cemail;
	$subject 	= "Mail IT Aplication - ".$vsubject."";
	$message 	= "<html><head><title></title></head><body style='font-family:Tahoma, Geneva, sans-serif; font-size:11px'>
	Dear ".$gender.". ".ucwords(strtolower($remp->name))."<br/><br/>
	
	The following is an automated email from the enterprise information system<br/><br/>
	
	Notification for,<br/>
	You must ".$vnote." approve the ".$vmessage.".<br/><br/>
	Subject : ".$vsubjt."<br/>
	An. ".$rempx->emp_fixid." ".$rempx->namaemp." (".date('d-m-Y', strtotime($rempx->start_date))." to ".date('d-m-Y', strtotime($rempx->start_date))." : ".$rempx->trip_days." Days) Distination ".$rempx->namacity."<br/><br/>
	
	and you can approve with click or copy the link below (Location Internet)<br/>
	<b>Only VPN Connection</b><br/>
	
	<a href='http://10.10.1.1/fico/?page=".$vcode."'>http://10.10.1.1/fico/?page=".$vcode."</a><br/><br/>
	
	and you can approve with click or copy the link below (Location HO Cilegon)<br/>
	
	<a href='http://10.100.100.1/fico/?page=".$vcode."'>http://10.100.100.1/fico/?page=".$vcode."</a><br/><br/>
	
	and you can approve with click or copy the link below (Location Site Batulicin)<br/>
	
	<a href='http://10.10.1.1/fico/?page=".$vcode."'>http://10.10.1.1/fico/?page=".$vcode."</a><br/><br/>
	
	Thank you for your attention and cooperation<br/>
	
	Contact us at yudhi.pramono@meratusjaya.co.id - IT Division,<br/>
	Do not reply to this computer-generated email.<br/><br/>
	
	PT Meratus Jaya Iron & Steel, <br/>
	ADB Krakatau Steel Jl. Industri No. 5 Cilegon, Banten, Indonesia 42435.
	
	</body></html>";
	
	$from 		= "mjis.itsystem@meratusajaya.co.id";
	$headers 	= "From:" . $from . "\r\n";
	$headers 	.= "MIME-Version: 1.0\r\n";
	$headers 	.= "Content-Type: text/html; charset=UTF-8\r\n";
	// Tambahan Yudhi Pramono 04.06.2013 : Update jika tujuan send email not null
	if (!empty($to)){
smtpmailer($to,'mjis.itsystem@meratusjaya.co.id','MJIS IT System',$subject,$message);
}
}

?>