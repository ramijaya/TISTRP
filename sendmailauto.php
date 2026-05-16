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


function smtpmailer($to, $from, $from_name, $subject, $body) {

global $error;

$mail = new PHPMailer();

$mail->IsSMTP();

//$mail->SMTPDebug = 2;  // untuk memunculkan pesan error /debug di layar

$mail->SMTPAuth = true;  // authentifikasi smtp enable atau disable

$mail->SMTPSecure = ''; // secure transfer membutuhkan authentifikasi dari mail server

$mail->Host ='mail.meratusjaya.co.id'; // masukkan nama host email “diawal ssl://”

$mail->Port = 25; //port secure ssl email

$mail->Username = 'mjis.mailsystem@meratusjaya.co.id'; //username email

$mail->Password = 'dhifel1703'; //password email

$mail->SetFrom($from, $from_name);

$mail->Subject = $subject;

//$mail->Body = $body;
$mail->MsgHTML($body);

$mail->IsHTML(true); 

$to = eregi_replace(" ; ",";",$to);
$to = eregi_replace("; ",";",$to);
$to = eregi_replace(" ;",";",$to);
$to = eregi_replace(";",";",$to);
$to = eregi_replace(" , ",";",$to);
$to = eregi_replace(", ",";",$to);
$to = eregi_replace(" ,",";",$to);
$to = eregi_replace(" / ",";",$to);
$to = eregi_replace("/ ",";",$to);
$to = eregi_replace(" /",";",$to);
$too = explode(";",$to);
$jum = count($too);

for($i = 0; $i<$jum; $i++){
	$mail->AddAddress($too[$i]);
}

$mail->AddCC('milis.purchasing@meratusjaya.co.id', 'Milis Purchasing PT MJIS');
$mail->AddCC('annisa.agustina@meratusjaya.co.id', 'Annisa Agustina');
$mail->AddCC('aulia.rachman@meratusjaya.co.id', 'Aulia Rachman');
$mail->AddCC('untung.safari@meratusjaya.co.id', 'Untung Safari');

$mail->addBCC("mjis.mailsystem@meratusjaya.co.id", "MJIS Mail System");

//$mail->AddAddress('person1@domain.com', 'Person One');
//$mail->AddCC('person1@domain.com', 'Person One');

$pdffile = "./../../../RFQ_PTMJIS.pdf";
$mail->AddAttachment($pdffile);

if(!$mail->Send()) {

$error = 'Mail error: '.$mail->ErrorInfo;

return false;

} else {

$error = 'Message sent!';

return true;

}

}

function sendmail($vto, $vvendor, $rfqnumber, $vbefore, $process){

$to 		= $vto;
$subject 	= "Mail IT Aplication - Request For Qotation PT Meratus Jaya Iron & Steel";
$message 	= "<html><head><title></title></head><body style='font-family:Tahoma, Geneva, sans-serif; font-size:11px'>
Dear <b>".$vvendor."</b><br/><br/>

The following is an automated email from the enterprise information system<br/><br/>

Notification for,<br/>

Please your download attachment Request For Qotation Requirement <b>".$rfqnumber."</b> PT Meratus Jaya Iron & Steel<br/>
Document quotes from your company may be sent to the email address milis.purchasing@meratusjaya.co.id, annisa.agustina@meratusjaya.co.id, aulia.rachman@meratusjaya.co.id or untung.safari@meratusjaya.co.id<br/>
We are waiting for feedback from companies before : <b>".$vbefore."</b><br/><br/>

Process Send Automatic Email By : <b>".$process."</b><br/><br/>

Thank you for your attention and cooperation<br/>

Contact us at yudhi.pramono@meratusjaya.co.id - IT Division<br/>
Do not reply to this computer-generated email<br/><br/>

PT Meratus Jaya Iron & Steel<br/>
ADB Krakatau Steel Jl. Industri No. 5 Cilegon, Banten, Indonesia 42435

</body></html>";

$from 		= "mjis.mailsystem@meratusajaya.co.id";
$headers 	= "From:" . $from . "\r\n";
$headers 	.= "MIME-Version: 1.0\r\n";
$headers 	.= "Content-Type: text/html; charset=UTF-8\r\n";
// Tambahan Yudhi Pramono 04.06.2013 : Update jika tujuan send email not null
if (!empty($to)){
smtpmailer($to,'mjis.mailsystem@meratusjaya.co.id','MJIS Mail System',$subject,$message);
}
}

?>