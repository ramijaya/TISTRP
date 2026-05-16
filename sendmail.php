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
    URL:: www.meratusjaya.com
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


function smtpmailer($to, $from, $from_name, $subject, $body, $filename) {


	
global $error;

$mail = new PHPMailer();

$mail->IsSMTP();

$mail->SMTPDebug = 0;  // untuk memunculkan pesan error /debug di layar = 2

$mail->SMTPAuth = true;  // authentifikasi smtp enable atau disable

$mail->SMTPSecure = 'tls'; // secure transfer membutuhkan authentifikasi dari mail server

$mail->Host ='smtp.gmail.com'; // masukkan nama host email �diawal ssl://�

$mail->Port = 587; //port secure ssl email

$mail->Username = 'banjar.kode@gmail.com'; //username email

$mail->Password = 'eiaf drnr qwws gyuv'; //password email

$mail->SetFrom($from, $from_name);

$mail->Subject = $subject;

//$mail->Body = $body;
$mail->MsgHTML($body);

$mail->IsHTML(true); 

$to = str_replace(" ; ",";",$to);
$to = str_replace("; ",";",$to);
$to = str_replace(" ;",";",$to);
$to = str_replace(";",";",$to);
$to = str_replace(" , ",";",$to);
$to = str_replace(", ",";",$to);
$to = str_replace(" ,",";",$to);
$to = str_replace(" / ",";",$to);
$to = str_replace("/ ",";",$to);
$to = str_replace(" /",";",$to);
$too = explode(";",$to);
$jum = count($too);

for($i = 0; $i<$jum; $i++){
    $tou = explode("|",$too[$i]);
	$mail->AddAddress($tou[0],$tou[1]);
}

// $mail->AddCC('automail@banjarkode.com', 'Infopedia Team');

//$mail->addBCC("automail@banjarkode.com", "QIS Mail System");

//$mail->AddAddress('person1@domain.com', 'Person One');
$mail->AddCC('banjar.kode@gmail.com', 'BanjarKode Team');

$pdffile = "./".$filename;
$mail->AddAttachment($pdffile);

if(!$mail->Send()) {

$error = 'Mail error: '.$mail->ErrorInfo;

return false;

} else {

$error = 'Message sent!';

return true;

}

}

function sendmail($to, $calias, $cname, $sysi, $filename){
	
/*	$sql_ = b_sql_query("select * from tb_user a where a.user_id='".$kode."'");
	$row_ = mysqli_fetch_array($sql_);*/


$hri_ = array('','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu');
$idxhri  = date('N', strtotime(date("Y-m-d")));

$hari  = $hri_[$idxhri];

$kettgl = $hari.', '.date('d-m-Y', strtotime(date("Y-m-d")));

					$uri = ''; $folder = '';
					
					

$to 		= $to;
$subject 	= 'DIALY REPORT : '.$sysi.' '.$calias.' '.date("d/m/Y");
$message 	= '<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<style>
/* -------------------------------------
    GLOBAL
    A very basic CSS reset
------------------------------------- */
* {
  margin: 0;
  font-family: "Helvetica Neue", Helvetica, Arial, sans-serif;
  box-sizing: border-box;
  font-size: 14px;
}

img {
  max-width: 100%;
}

body {
  -webkit-font-smoothing: antialiased;
  -webkit-text-size-adjust: none;
  width: 100% !important;
  height: 100%;
  line-height: 1.6em;
  /* 1.6em * 14px = 22.4px, use px to get airier line-height also in Thunderbird, and Yahoo!, Outlook.com, AOL webmail clients */
  /*line-height: 22px;*/
}

/* Lets make sure all tables have defaults */
table td {
  vertical-align: top;
}

/* -------------------------------------
    BODY & CONTAINER
------------------------------------- */
body {
  background-color: #f6f6f6;
}

.body-wrap {
  background-color: #f6f6f6;
  width: 100%;
}

.container {
  display: block !important;
  max-width: 800px !important;
  margin: 0 auto !important;
  /* makes it centered */
  clear: both !important;
}

.content {
  max-width: 800px;
  margin: 0 auto;
  display: block;
  padding: 20px;
}

/* -------------------------------------
    HEADER, FOOTER, MAIN
------------------------------------- */
.main {
  background-color: #fff;
  border: 1px solid #e9e9e9;
  border-radius: 3px;
}

.content-wrap {
  padding: 20px;
  border: 1px solid #FFFFFF; /* Change Line Color #10C469*/
  border-radius: 7px; 
  background-color: #fff;
}

.content-block {
  padding: 0 0 20px;
}

.header {
  width: 100%;
  margin-bottom: 20px;
}

.footer {
  width: 100%;
  clear: both;
  color: #999;
  padding: 20px;
}
.footer p, .footer a, .footer td {
  color: #999;
  font-size: 12px;
}

/* -------------------------------------
    TYPOGRAPHY
------------------------------------- */
h1, h2, h3 {
  font-family: "Helvetica Neue", Helvetica, Arial, "Lucida Grande", sans-serif;
  color: #000;
  margin: 10px 0 0;
  line-height: 1.2em;
  font-weight: 400;
}

h1 {
  font-size: 32px;
  font-weight: 500;
  /* 1.2em * 32px = 38.4px, use px to get airier line-height also in Thunderbird, and Yahoo!, Outlook.com, AOL webmail clients */
  /*line-height: 38px;*/
}

h2 {
  font-size: 24px;
  /* 1.2em * 24px = 28.8px, use px to get airier line-height also in Thunderbird, and Yahoo!, Outlook.com, AOL webmail clients */
  /*line-height: 29px;*/
}

u {font-size: 24px;}

h3 {
  font-size: 18px;
  /* 1.2em * 18px = 21.6px, use px to get airier line-height also in Thunderbird, and Yahoo!, Outlook.com, AOL webmail clients */
  /*line-height: 22px;*/
}

h4 {
  font-size: 14px;
  font-weight: 600;
}

p, ul, ol {
  margin-bottom: 10px;
  font-weight: normal;
}
p li, ul li, ol li {
  margin-left: 5px;
  list-style-position: inside;
}

/* -------------------------------------
    LINKS & BUTTONS
------------------------------------- */
a {
  color: #348eda;
  text-decoration: underline;
}

.btn-approve {
  text-decoration: none;
  color: #FFF;
  background-color: #4CAF50;;
  border: solid #4CAF50;;
  border-width: 10px 20px;
  line-height: 2em;
  /* 2em * 14px = 28px, use px to get airier line-height also in Thunderbird, and Yahoo!, Outlook.com, AOL webmail clients */
  /*line-height: 28px;*/
  font-weight: bold;
  text-align: center;
  cursor: pointer;
  display: inline-block;
  border-radius: 5px;
  text-transform: capitalize;
}

.btn-reject {
  text-decoration: none;
  color: #FFF;
  background-color: #f44336;
  border: solid #f44336;
  border-width: 10px 20px;
  line-height: 2em;
  /* 2em * 14px = 28px, use px to get airier line-height also in Thunderbird, and Yahoo!, Outlook.com, AOL webmail clients */
  /*line-height: 28px;*/
  font-weight: bold;
  text-align: center;
  cursor: pointer;
  display: inline-block;
  border-radius: 5px;
  text-transform: capitalize;
}


.btn-attch {
  text-decoration: none;
  color: #FFF;
  background-color: #008CBA;
  border: solid #008CBA;
  border-width: 10px 20px;
  line-height: 2em;
  /* 2em * 14px = 28px, use px to get airier line-height also in Thunderbird, and Yahoo!, Outlook.com, AOL webmail clients */
  /*line-height: 28px;*/
  font-weight: bold;
  text-align: center;
  cursor: pointer;
  display: inline-block;
  border-radius: 5px;
  text-transform: capitalize;
}
/* -------------------------------------
    OTHER STYLES THAT MIGHT BE USEFUL
------------------------------------- */
.last {
  margin-bottom: 0;
}

.first {

  margin-top: 0;
}

.aligncenter {
  text-align: center;
}

.alignright {
  text-align: right;
}

.alignleft {
  text-align: left;
}

.clear {
  clear: both;
}

/* -------------------------------------
    ALERTS
    Change the class depending on warning email, good email or bad email
------------------------------------- */
.alert {
  font-size: 16px;
  color: #fff;
  font-weight: 500;
  padding: 20px;
  text-align: center;
  border-radius: 3px 3px 0 0;
}
.alert a {
  color: #fff;
  text-decoration: none;
  font-weight: 500;
  font-size: 16px;
}
.alert.alert-warning {
  background-color: #FF9F00;
}
.alert.alert-bad {
  background-color: #D0021B;
}
.alert.alert-good {
  background-color: #68B90F;
}

/* -------------------------------------
    INVOICE
    Styles for the billing table
------------------------------------- */
.invoice {
  margin: 10px auto;
  text-align: left;
  width: 80%;
}
.invoice td {
  padding: 5px 10px;
}
.invoice .invoice-items {
  width: 100%;
}
.invoice .invoice-items td {
  border-bottom: #eee 1px solid;
}
.invoice .invoice-items .total td {
  border-top: 1px solid #333;
  border-bottom: 1px solid #333;
  font-weight: 600;
}

.invoice .invoice-items .header_ td {
  border-top: 1px solid #333;
  border-bottom: 1px solid #333;
  font-weight: 600;
  text-align: center;
  vertical-align:middle;
}


.invoice .invoice-name td {
  border-bottom: #eee 1px solid;
}

.invoice .invoice-name td:first-child {
  font-weight: 700;
}

.r1 {
  width: 25%;
}

.r2 {
  width: 7%;
}

.r3 {
  width: 68%;
}



/* -------------------------------------
    RESPONSIVE AND MOBILE FRIENDLY STYLES
------------------------------------- */
@media only screen and (max-width: 640px) {
  body {
    padding: 0 !important;
  }

  h1, h2, h3, h4 {
    font-weight: 800 !important;
    margin: 20px 0 5px !important;
  }

  h1 {
    font-size: 22px !important;
  }

  h2 {
    font-size: 18px !important;
  }

  h3 {
    font-size: 16px !important;
  }
  
  u {font-size: 18px !important;}

  .container {
    padding: 0 !important;
    width: 100% !important;
  }

  .content {
    padding: 0 !important;
  }

  .content-wrap {
    padding: 10px !important;
  }

  .invoice {
    width: 100% !important;
  }
}

/*# sourceMappingURL=styles.css.map */


</style>
</head>

<body itemscope itemtype="http://schema.org/EmailMessage">



<table class="body-wrap">
	<tr>
		<td></td>
		<td class="container" width="800">
			<div class="content">
				<table class="main" width="100%" cellpadding="0" cellspacing="0">
					<tr>
						<td class="content-wrap aligncenter">
							<table width="100%" cellpadding="0" cellspacing="0">
								<tr>
									<td class="content-block aligncenter">
										<table class="invoice">
											<tr>
												<td><br/>
												MAIL SYSTEM<br/>
												REGISTER : <strong style="color:#20589C">INFORMASI</strong></td>
                                                <td class="alignright"><img src="https://banjarkode.com/assets/img/faces/logo_banjarkode-vertical.jpg" width="100" /></td>
											</tr>
                                        </table>
									</td>
								</tr>
								<tr>
									<td class="content-block">
										<h2 class="aligncenter">DIALY <u>REPORT SUMMARY</u></h2>
									</td>
								</tr>
								<tr>
									<td class="content-block aligncenter">
										<table class="invoice">
											<tr>
												<td>
													<table class="invoice-name" cellpadding="2" cellspacing="0" width="100%">										
                                                    	<tr>
															<td class="r1" >Kepada YTH</td>
                                                            <td class="r2" align="center">:</td>
                                                            <td class="r3"><strong>MAS IHSAN & MBA YENNY</strong></td>
														</tr>
														<tr>
															<td class="r1" >&nbsp;</td>
                                                            <td class="r2" align="center">&nbsp;</td>
                                                            <td class="r3">&nbsp;</td>
														</tr>
														<tr>
															<td class="r3" colspan="3">DETAIL INFO REPORT</td>
														</tr>';
														$message .= '<tr>
															<td class="r1" >COMPANY</td>
                                                            <td class="r2" align="center">:</td>
                                                            <td class="r3"><strong>'.$cname.'</strong></td>
														</tr>
                                                        <tr>
															<td class="r1" >ALIAS</td>
                                                            <td class="r2" align="center">:</td>
                                                            <td class="r3">'.$calias.'</td>
														</tr>
                                                        <tr>
															<td class="r1">&nbsp;</td>
                                                            <td class="r2" align="center">&nbsp;</td>
                                                            <td class="r3">&nbsp;</td>
														</tr>';
														
                                                        $message .= '
                                                        <tr>
															<td class="r1">TANGGAL</td>
                                                            <td class="r2" align="center">:</td>
                                                            <td class="r3">'.$kettgl.'</td>
														</tr>
														
													</table>
												</td>
											</tr>

										</table>
									</td>
								</tr>
								
							</table>
						</td>
					</tr>
				</table>
				<div class="footer">
					<table width="100%">
						<tr>
							<td class="aligncenter content-block">Apakah ada pertanyaan ? Email <a href="mailto:banjar.kode@gmail.com" style="text-decoration:none">banjar.kode@gmail.com</a><br/>
                            @2025
            <a href="https://banjarkode.com" target="_blank" style="text-decoration:none">BanjarKode</a></td>
						</tr>
                        
                        
					</table>
				</div></div>
		</td>
		<td></td>
	</tr>
</table>

</body>
</html>';

// , annisa.agustina@meratusjaya.co.id, aulia.rachman@meratusjaya.co.id or untung.safari@meratusjaya.co.id

$from 		= "banjar.kode@gmail.com";
$headers 	= "From:" . $from . "\r\n";
$headers 	.= "MIME-Version: 1.0\r\n";
$headers 	.= "Content-Type: text/html; charset=UTF-8\r\n";
// Tambahan Yudhi Pramono 04.06.2013 : Update jika tujuan send email not null
if (!empty($to)){
smtpmailer($to,'banjar.kode@gmail.com','Mail System',$subject,$message,$filename);
}
}

?>