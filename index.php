<?  session_start(); //mulai session
    session_regenerate_id(); //tau nih
	ob_start("ob_gzhandler");
	date_default_timezone_set('Asia/Jakarta'); // Set default timezone to avoid warnings
	$yurl = explode("/",$_SERVER["REQUEST_URI"]);
	if($_SERVER['HTTP_HOST'] <> 'localhost') header("location:http://localhost/tisbbp".$yurl[1]);
    
    include("config.php"); //load konfigurasi database
	$debug = "false";  
    include('connect.php'); //konek ke database
	include('function.php'); 
    include('lib.php'); //load libary pendukung
    include('yuilib.php'); //load library YUI
	
	$sqlix = b_sql_query("select * from b_parameter where id_parameter='1'");
	$rowix = mysql_fetch_object($sqlix);
	
	
    $_SESSION['nquery']=0; //set session nquery=0 untuk menghitung total query yang dijalanin untuk menghasilkan 1 page
	if(users == b_users) { //cek data users dependency table b_users
    if($_GET['do']=='logout') b_logout(); //logout
    if($_POST['psubmit']=="LOGIN") b_login($_POST['cuser'],$_POST['cpass'],$_POST['page']); 
    if($_POST['psubmit']=="Change Password") b_changepassword($_SESSION['user']['nid'],$_POST['coldpass'],$_POST['cnewpass1'],$_POST['cnewpass2']); //kalo di pencet tombol change password panggil ganti paswword user
	
	if(empty($_SESSION['gmenu']) and empty($_GET['gmenu'])) $_GET['gmenu'] = 99;
	
    if (isset($_GET['gmenu']))
	 {
			$_SESSION['gmenu'] = trim($_GET['gmenu']);
			$_SESSION['submenu'] = "";
	 }
	 
	 if (!empty($_GET['submenu']))
	 {
			$_SESSION['submenu'] = trim($_GET['submenu']);
	 }
	 if(!b_antisqlinjection($_GET['page'])) die(); //cek variable $_GET di utak-atik gak, kalo iye die aje
	 if(b_isadminlogin()) header('Location:'.LOCATION.'/admin/?cact=users');else{
        include("./admin/extensions/menu/menu.lib.php"); //load libary menu
        $tpage_start=b_microtime(); //ambil waktu untuk mengukur time loading page
?><!doctype html>
<html lang="en">
<head>





	<meta charset="utf-8" />
	<link rel="apple-touch-icon" sizes="76x76" href="<?=b_get_theme_folder()."/images/favicon.png";?>" />
	<link rel="icon" type="image/png" href="<?=b_get_theme_folder()."/images/favicon.png";?>" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />

	<title><?=$rowix->company_name?></title>
<?              
	yui_load("menu"); //load css dan js yui menu  
	if(!empty($_GET['page'])) {
        $acontent=b_get_init($_GET['page']);
        // echo "cmenu ->".$acontent['cmenu']." | cphpfile ->".$acontent['cphpfile'];
    } //load init file, include lib dependency, yui dependency dan title nya
?>

	<meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0' name='viewport' />
	<meta name="viewport" content="width=device-width" />

<? if(b_logged() and $_SESSION['logkode'] == 'tisbbp'){ ?>
	
<? if($_GET['page'] == '455') $vcss = ''; ?>
<link rel="stylesheet" type="text/css" href="<?=b_get_theme_folder()."/css/style".$vcss.".css";?>">
<? } ?>
<link rel="stylesheet" type="text/css" href="yui/treeview/assets/combo.css">
<script type="text/javascript" src="yui/treeview/combo.js"></script>
<script type="text/javascript" src="yui/cookie/cookie-min.js"></script>
<script src="./assets/js/jquery.min.js" type="text/javascript"></script>

<? if(empty($_GET["page"]) and (strpos($_SESSION['user']['access'],'db,') !== false)) { ?>
<script src="./Highcharts-12.4.0/code/highcharts.js"></script>
<script src="./Highcharts-12.4.0/code/modules/variable-pie.js"></script>
<script src="./Highcharts-12.4.0/code/modules/series-label.js"></script>
<script src="./Highcharts-12.4.0/code/modules/exporting.js"></script>
<script src="./Highcharts-12.4.0/code/modules/export-data.js"></script>
<script src="./Highcharts-12.4.0/code/modules/accessibility.js"></script>
<? } ?>
    
	<!-- Bootstrap core CSS     -->
	<link href="./assets/css/bootstrap.min.css" rel="stylesheet" />
	

	<!--  Material Dashboard CSS    -->
	<link href="./assets/css/material-dashboard.css?v=1.3.0" rel="stylesheet"/>

	<!--  CSS for Demo Purpose, don't include it in your project     -->
	<link href="./assets/css/demo.css" rel="stylesheet" />

	
	<!--     Fonts and icons     -->
	<link href="./assets/other/font-awesome.min.css" rel="stylesheet">
	<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" />
	<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons" />

</head>

<? if(!b_logged() or $_SESSION['logkode'] <> 'tisbbp'){ ?>
<body class="off-canvas-sidebar">
<? } else { ?>
<body class="yui-skin-sam" style="text-align: left;">
<? } ?>

<?
// Script anti hack inject url by Yudhi Pramono 10.03.2013
$vopenpage = 0;
$sqlinjk = b_fetch("select cname from b_grantedgroup where cname='".$_SESSION['user']['cmenugranter']."' 
and nid_frontmenus='".$_GET['page']."' and bgrant='1'");
if (!empty($_GET['page']) and (!empty($sqlinjk))){ $vopenpage = 1; }
if (!empty($_GET['gmenu'])){ $vopenpage = 1; }
if (empty($_GET['page']) and empty($_GET['gmenu'])){ $vopenpage = 1; }

if ($_GET['page'] == 320) { $vopenpage = 1; }

if ($vopenpage == 1){
?>
	<?          
        if(!b_logged() or $_SESSION['logkode'] <> 'tisbbp') {
            include("login.php");
        } else {
    ?> 

	<div class="wrapper">

<!--blok kiri menu-->
<div class="sidebar" data-active-color="white" data-background-color="red" data-image="./assets/img/sidebar-3.jpg">
    <!--
        Tip 1: You can change the color of active element of the sidebar using: data-active-color="purple | blue | green | orange | red | rose"
        Tip 2: you can also add an image using data-image tag
        Tip 3: you can change the color of the sidebar with data-background-color="white | black"
    -->

    <div class="logo">
        <a href="./" class="simple-text logo-mini">
             TS
        </a>

        <a href="./" class="simple-text logo-normal">
             Trucking Sys
        </a>
    </div>
	
    <!--menu kiri-->
    <div class="sidebar-wrapper">
        <div class="user">
            <div class="photo">
            <? $heighta = "120";
			// $avatar = b_fetch("select gambar from hr.employees where name='".$_SESSION['user']['cname']."'"); 
			if(empty($avatar)) { $avatar = "no-image.png"; $heighta = "100"; }
			?>
                <img src="./admin/foto/<?=$avatar?>" style=" width:100%; height:<?=$heighta?>%;" />
            </div>
            <div class="info">
                <a data-toggle="collapse" href="#collapseExample" class="collapsed">
                    <span>
                         <?=$_SESSION['user']['cname']?>
                        <b class="caret"></b>
                    </span>
                </a>
                <div class="clearfix"></div>
                <div class="collapse" id="collapseExample">
                            <ul class="nav">
                                <? $caseid = "";
								$sqlop = b_sql_query("select distinct nid_groupfrontmenus from b_grantedgroup a join b_frontmenus b on (a.nid_frontmenus=b.nid) where a.cname='".$_SESSION['user']['cmenugranter']."' and a.bgrant='1' and b.bhide='0'");
								while($rowop = mysql_fetch_object($sqlop)){
									$caseid .= $rowop->nid_groupfrontmenus.",";
								}
								
                                $sqlm1 = b_sql_query("select * from b_groupfrontmenus where nid in ('".eregi_replace(",","','",$caseid)."') order by nurut asc");
								while($rowm1 = mysql_fetch_object($sqlm1)){
									$sname = explode(" ", $rowm1->cgroup);
									$vname = substr($sname[0],0,1).substr($sname[1],0,1);
								?>
                                <li>
                                    <a href="./?gmenu=<?=$rowm1->nid?>">
                                        <span class="sidebar-mini"> <?=$vname?> </span>
                                        <span class="sidebar-normal"> <?=$rowm1->cgroup?> </span>
                                    </a>
                                </li>
                                <?
								}
								?>
                            </ul>
                        </div>
            </div>
        </div>
        
        
        
        <ul class="nav">
                	<? $classactive = ""; if(empty($_GET["page"]) and empty($_GET["do"])) $classactive = " class='active'"; ?>
                    <li<?=$classactive?>>
                        <a href="./">
                            <i class="material-icons">dashboard</i>
                            <? $dashboard = b_fetch("select cgroup from b_groupfrontmenus where nid='".$_SESSION['gmenu']."'"); ?>
                            <p> <?=$dashboard?> </p>
                        </a>
                    </li>
                    
					<?
                    $sqlm2 = b_sql_query("select distinct a.nid_groupfrontsubmenus, b.cname, b.cicon from b_frontmenus a join b_groupfrontsubmenus b on (a.nid_groupfrontsubmenus=b.nid) join b_grantedgroup c on (a.nid=c.nid_frontmenus) where a.nid_groupfrontmenus='".$_SESSION['gmenu']."' and c.cname='".$_SESSION['user']['cmenugranter']."' and c.bgrant='1' and a.bhide='0' order by a.nurut asc");
					while($rowm2 = mysql_fetch_object($sqlm2)){
						
					$col = ""; $classactive = ""; $expanded = "";
					if($_SESSION['submenu'] == $rowm2->nid_groupfrontsubmenus){ 
						$col = " in"; $classactive = " class='active'"; $expanded = " aria-expanded='true'";
					}
					?>
                    <li<?=$classactive?>>
                        <a data-toggle="collapse" href="#<?=$rowm2->nid_groupfrontsubmenus?>"<?=$expanded?>>
                            <i class="material-icons"><?=$rowm2->cicon?></i>
                            <p> <?=$rowm2->cname?>
                                <b class="caret"></b>
                            </p>
                        </a>
                        <div class="collapse<?=$col?>" id="<?=$rowm2->nid_groupfrontsubmenus?>">
                            <ul class="nav">
                            	<?
                                $sqlm3 = b_sql_query("select * from b_frontmenus a join b_grantedgroup c on (a.nid=c.nid_frontmenus) where a.nid_groupfrontmenus='".$_SESSION['gmenu']."' and a.nid_groupfrontsubmenus='".$rowm2->nid_groupfrontsubmenus."' and c.cname='".$_SESSION['user']['cmenugranter']."' and c.bgrant='1' and a.bhide='0' order by a.nurut asc");
								while($rowm3 = mysql_fetch_object($sqlm3)){
									$sname = explode(" ", $rowm3->cmenu);
									$vname = substr($sname[0],0,1).substr($sname[1],0,1);
								
								$classactive = ""; if($_GET["page"] == $rowm3->nid) $classactive = " class='active'";
								?>
                                <li<?=$classactive?>>
                                    <a href="./?page=<?=$rowm3->nid?>&submenu=<?=$rowm3->nid_groupfrontsubmenus?>">
                                        <span class="sidebar-mini"> <?=$vname?> </span>
                                        <span class="sidebar-normal"> <?=$rowm3->cmenu?> </span>
                                    </a>
                                </li>
                                <?
								}
								?>
                                <!--<li>
                                    <a href="./pages/rtl.html">
                                        <span class="sidebar-mini"> RS </span>
                                        <span class="sidebar-normal"> RTL Support </span>
                                    </a>
                                </li>-->
                            </ul>
                        </div>
                    </li>
                    <?
					}
					?>
                    
                    <?
                    $sqlm4 = b_sql_query("select * from b_frontmenus a join b_grantedgroup c on (a.nid=c.nid_frontmenus) where a.nid_groupfrontmenus='".$_SESSION['gmenu']."' and a.nid_groupfrontsubmenus='0' and c.cname='".$_SESSION['user']['cmenugranter']."' and c.bgrant='1' and a.bhide='0' order by a.nurut asc");
					while($rowm4 = mysql_fetch_object($sqlm4)){
						$sname = explode(" ", $rowm4->cmenu);
						$vname = substr($sname[0],0,1).substr($sname[1],0,1);
								
					$classactive = ""; if($_GET["page"] == $rowm4->nid) $classactive = " class='active'";
					?>
                    <li<?=$classactive?>>
                            <a href="./?page=<?=$rowm4->nid?>">
                            <i class="material-icons">exit_to_app</i>
                            <p> <?=$rowm4->cmenu?> </p>
                        </a>
                    </li>
                    <?
					}
					?>
                </ul>
        
        
        
    </div>
</div>
<!--end blok kiri menu-->


<!--blok kanan menu-->
<div class="main-panel">

<!--menu atas--> 
<nav class="navbar navbar-transparent navbar-absolute">
    <div class="container-fluid">
        <div class="navbar-minimize">
            <button id="minimizeSidebar" class="btn btn-round btn-white btn-fill btn-just-icon">
                <i class="material-icons visible-on-sidebar-regular">more_vert</i>
                <i class="material-icons visible-on-sidebar-mini">view_list</i>
            </button>
        </div>
        <div class="navbar-header">
            <button type="button" class="navbar-toggle" data-toggle="collapse">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <a class="navbar-brand" href="#"> <?=$rowix->company_name?> </a>
        </div>
        <div class="collapse navbar-collapse">
            <ul class="nav navbar-nav navbar-right">
                <li>
                    <a href="./" title="home">
                        <i class="material-icons">dashboard</i>
                        <p class="hidden-lg hidden-md">Dashboard</p>
                    </a>
                </li>
                <? if((strpos($_SESSION['user']['access'],'2,') !== false) or (strpos($_SESSION['user']['access'],'3,') !== false)){ ?>
                <li class="dropdown">
                <? $notiv = 0; 
				   $notiv = $notiv + b_fetch("select count(cid_receive) from b_cm_receives where reject='1'"); 
				   $notiv = $notiv + b_fetch("select count(cid_dppc) from b_cm_dppc where reject='1'"); 
				?>
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <i class="material-icons">notifications</i>
                        <span class="notification"><?=$notiv?></span>
                        <p class="hidden-lg hidden-md">
                            Reject
                            <b class="caret"></b>
                        </p>
                    </a>
                    <ul class="dropdown-menu">
                    	<? $sqlis = b_sql_query("select * from b_cm_receives where reject='1'");
						   while($rowis = mysql_fetch_object($sqlis)){ ?>
                           <li><a href="./?page=450&re=1"><?=$rowis->cid_receive?></a></li>
                        <? } ?>
                        <? $sqlis = b_sql_query("select * from b_cm_dppc where reject='1'");
						   while($rowis = mysql_fetch_object($sqlis)){ 
						   if(substr($rowis->cid_dppc,0,2) == 'DP') $qkode = '451'; else $qkode = '455';
						   ?>
                           <li><a href="./?page=<?=$qkode?>&re=1"><?=$rowis->cid_dppc?></a></li>
                        <? } ?>
                    </ul>
                </li>
                <? } ?>
                
                <li class="dropdown">
                <? $notiv = 0; ?>
                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                        <i class="material-icons">error_outline</i>
                        <p class="hidden-lg hidden-md">
                            Info Login
                            <b class="caret"></b>
                        </p>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="#"><?=$_SESSION['user']['dlogged'] ?> from IP <?=$_SESSION['user']['cip']?></a></li>
                        <li><a href="http://banjarkode.com" target="_blank">Copyright &copy; <b>BanjarKode</b> 2016-<?=date("Y")?></a></li>
                        

                        
                    </ul>
                </li>
                <li>
                    <a href="./?do=changepass" title="change password">
                    <i class="material-icons">fingerprint</i>
                    <p class="hidden-lg hidden-md">Change Password</p>
                    </a>
                </li>
                     <li>
                     <a href="./?do=logout" title="logout">
                     <i class="material-icons">power_settings_new</i>
                     <p class="hidden-lg hidden-md">Logout</p>
                     </a>
                     </li>

                <li class="separator hidden-lg hidden-md"></li>
            </ul>


            <form class="navbar-form navbar-right" role="search" method="post" action="./">
                <div class="form-group form-search is-empty">
                    <input type="text" class="form-control" placeholder=" Search " name="carigraf" id="carigraf" value="<?=$_POST["carigraf"]?>">
                    <span class="material-input"></span>
                </div>
                <button type="submit" class="btn btn-white btn-round btn-just-icon" name="submitgraf" id="submitgraf">
                    <i class="material-icons">search</i><div class="ripple-container"></div>
                </button>
            </form>
        </div>
    </div>
</nav>


			

				<div class="content">
					<div class="container-fluid">
                      <div class="row">
					 	
        
        
        <!--isi content  -->
        <div class="col-md-12">
        
        
        <?
        if(empty($_GET["page"]) and (strpos($_SESSION['user']['access'],'db,') !== false)) { include "./libgrafnew.php"; } else {
		?>
        
        
            <div class="card">
                <div class="card-header card-header-icon" data-background-color="rose">
                    <i class="material-icons">assignment</i>
                </div>
                <div class="card-content">
                    <h4 class="card-title"><?php if(isset($acontent)) echo $acontent['cmenu']; 
					if(!empty($_GET['page'])) {
						$folder = explode("/",$acontent['cphpfile']);
						//echo '<span style="font-size:9px; font-style:italic"> : '.$folder[3].'</span>';
					}
					?></h4> 
                    <div class="table-responsive">
					
                    <?                             
					if(isset($acontent))
					{                                 
					include($acontent['cphpfile']);     //disini menunya di inisiasi
					}
					elseif($_GET['do']=="changepass")
					{
						include("changepassword.php");
					}else{
						include("welcome.php");
					}
					?>
                    
                    </div>
                </div>
            </div> 
            <? } ?>
        </div>
                        
                        
                    
						</div>    
					</div>
				</div>

			 

			
<footer class="footer" style="font-size:10px">
    <div class="container-fluid">
        <nav class="pull-left">
            <ul>
                <li>
                    <a href="./">
                         Home 
                    </a>
                </li>
                <li>
                	<a href="#" style="font-size:8px; font-weight:normal">
                    <?
                    $tpage_end=b_microtime(); //ambil waktu untuk mengukur time loading page
					$tpage_total = round(($tpage_end - $tpage_start), 4);
					echo "Page generated in ".$tpage_total." : ".$_SESSION['nquery']." queries";
					?>
                    </a>
                </li>
            </ul>
        </nav>
        <p class="copyright pull-right">
            &copy; 2016-<?=date("Y")?> <a href="http://banjarkode.com" target="_blank">BanjarKode</a>,  <?=$rowix->company_name?>
        </p>
    </div>
</footer>

			
		</div>
        <!--end blok kanan menu-->
        
        
	</div>
    
<? } 
	
} ?>
</body>
  
	<!--   Core JS Files   -->
<script src="./assets/js/bootstrap.min.js" type="text/javascript"></script>
<script src="./assets/js/material.min.js" type="text/javascript"></script>
<script src="./assets/js/perfect-scrollbar.jquery.min.js" type="text/javascript"></script>

<!-- Include a polyfill for ES6 Promises (optional) for IE11, UC Browser and Android browser support SweetAlert -->
<script src="./assets/other/core.js"></script>

<!-- Library for adding dinamically elements -->
<script src="./assets/js/arrive.min.js" type="text/javascript"></script>

<!-- Forms Validations Plugin -->
<script src="./assets/js/jquery.validate.min.js"></script>

<!--  Plugin for Date Time Picker and Full Calendar Plugin-->
<script src="./assets/js/moment.min.js"></script>

<!--  Charts Plugin, full documentation here: https://gionkunz.github.io/chartist-js/ -->
<script src="./assets/js/chartist.min.js"></script>

<!--  Plugin for the Wizard, full documentation here: https://github.com/VinceG/twitter-bootstrap-wizard -->
<script src="./assets/js/jquery.bootstrap-wizard.js"></script>

<!--  Notifications Plugin, full documentation here: http://bootstrap-notify.remabledesigns.com/    -->
<script src="./assets/js/bootstrap-notify.js"></script>

<!--  Plugin for the DateTimePicker, full documentation here: https://eonasdan.github.io/bootstrap-datetimepicker/ -->
<script src="./assets/js/bootstrap-datetimepicker.js"></script>

<!-- Vector Map plugin, full documentation here: http://jvectormap.com/documentation/ -->
<script src="./assets/js/jquery-jvectormap.js"></script>

<!-- Sliders Plugin, full documentation here: https://refreshless.com/nouislider/ -->
<script src="./assets/js/nouislider.min.js"></script>

<!--  Google Maps Plugin    -->
<!--<script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?key=YOUR_KEY_HERE"></script>-->

<!--  Plugin for Select, full documentation here: http://silviomoreto.github.io/bootstrap-select -->
<script src="./assets/js/jquery.select-bootstrap.js"></script>

<!--  DataTables.net Plugin, full documentation here: https://datatables.net/    -->
<script src="./assets/js/jquery.datatables.js"></script>

<!-- Sweet Alert 2 plugin, full documentation here: https://limonte.github.io/sweetalert2/ -->
<script src="./assets/js/sweetalert2.js"></script>

<!-- Plugin for Fileupload, full documentation here: http://www.jasny.net/bootstrap/javascript/#fileinput -->
<script src="./assets/js/jasny-bootstrap.min.js"></script>

<!--  Full Calendar Plugin, full documentation here: https://github.com/fullcalendar/fullcalendar    -->
<script src="./assets/js/fullcalendar.min.js"></script>

<!-- Plugin for Tags, full documentation here: https://github.com/bootstrap-tagsinput/bootstrap-tagsinputs  -->
<script src="./assets/js/jquery.tagsinput.js"></script>

<!-- Material Dashboard javascript methods -->
<script src="./assets/js/material-dashboard.js?v=1.3.0"></script>

<!-- Material Dashboard DEMO methods, don't include it in your project! -->
<script src="./assets/js/demo.js"></script>

<?
if(empty($_GET["page"]) and (strpos($_SESSION['user']['access'],'db,') !== false)) include "./libgraf-footernew.php";
?>

<script type="text/javascript">
		YAHOO.namespace("navSel.container");
		YAHOO.util.Event.onDOMReady(function () {
	
			// Remove progressively enhanced content class, just before creating the module
			YAHOO.util.Dom.removeClass("navSelect", "yui-pe-content");
			
			var navHeight = YAHOO.util.Dom.getStyle('navigation', 'height').replace('px', '');
			var headerHeight = YAHOO.util.Dom.getStyle('subHeader', 'height').replace('px', '');
			var navSelHeight = YAHOO.util.Dom.getStyle('navSelect', 'height').replace('px', '');
			YAHOO.util.Dom.setStyle('navPanel', 'height', (navHeight-headerHeight-navSelHeight) + "px");
	
			YAHOO.navSel.container.navSelect = new YAHOO.widget.Module("navSelect", { visible: true });

			YAHOO.navSel.container.navSelect.render();
			
			var currMTSHValue = YAHOO.util.Cookie.get("mjisTreeShowHide");
			
			if (currMTSHValue=="")
			{
				currMTSHValue="Yes"
			}
			
			if (currMTSHValue=="Yes")
			{
				YAHOO.util.Dom.setStyle('navSelect', 'display', 'block');
				var navHeight = YAHOO.util.Dom.getStyle('navigation', 'height').replace('px', '');
				var headerHeight = YAHOO.util.Dom.getStyle('subHeader', 'height').replace('px', '');
				var navSelHeight = YAHOO.util.Dom.getStyle('navSelect', 'height').replace('px', '');
				YAHOO.util.Dom.setStyle('navPanel', 'height', (navHeight-headerHeight-navSelHeight+6) + "px");
			}else{
				var navHeight = YAHOO.util.Dom.getStyle('navigation', 'height').replace('px', '');
				var headerHeight = YAHOO.util.Dom.getStyle('subHeader', 'height').replace('px', '');
				YAHOO.util.Dom.setStyle('navSelect', 'display', 'none');
				YAHOO.util.Dom.setStyle('navPanel', 'height', (navHeight-headerHeight-5) + "px");
			}
			
			var hideNavSelectContainer = function(o)
			{
				var navHeight = YAHOO.util.Dom.getStyle('navigation', 'height').replace('px', '');
				var headerHeight = YAHOO.util.Dom.getStyle('subHeader', 'height').replace('px', '');
				YAHOO.util.Dom.setStyle('navSelect', 'display', 'none');
				YAHOO.util.Dom.setStyle('navPanel', 'height', (navHeight-headerHeight-30) + "px");
				YAHOO.util.Cookie.set("mjisTreeShowHide", "No");
			};
			
			var showNavSelectContainer = function(o)
			{
				YAHOO.util.Dom.setStyle('navSelect', 'display', 'block');
				var navHeight = YAHOO.util.Dom.getStyle('navigation', 'height').replace('px', '');
				var headerHeight = YAHOO.util.Dom.getStyle('subHeader', 'height').replace('px', '');
				var navSelHeight = YAHOO.util.Dom.getStyle('navSelect', 'height').replace('px', '');
				YAHOO.util.Dom.setStyle('navPanel', 'height', (navHeight-headerHeight-navSelHeight) + "px");
				YAHOO.util.Cookie.set("mjisTreeShowHide", "Yes");
			};
	
			YAHOO.util.Event.addListener("showNavSelect", "click", showNavSelectContainer, YAHOO.navSel.container.navSelect, true);
			YAHOO.util.Event.addListener("hideNavSelect", "click", hideNavSelectContainer, YAHOO.navSel.container.navSelect, true);
		});
            
        function resizeWindow() 
        {
            var windowHeight = getWindowHeight();
            var hContent = document.getElementById('content').offsetHeight;
            if(hContent < (windowHeight - 120)){
                document.getElementById("content").style.height = (windowHeight - 110) + "px";
                document.getElementById("contentPanel").style.height = (windowHeight - 160) + "px";
            }
            document.getElementById("navigation").style.height = (windowHeight - 110) + "px";
        }
  
        function getWindowHeight() 
        {
            var windowHeight=0;
            if (typeof(window.innerHeight)=='number') 
            {
                windowHeight = window.innerHeight;
            }
            else {
                if (document.documentElement && document.documentElement.clientHeight) 
                {
                    windowHeight = document.documentElement.clientHeight;
                }
                else 
                {
                    if (document.body && document.body.clientHeight) 
                    {
                        windowHeight = document.body.clientHeight;
                    }
                }
            }
            return windowHeight;
        }
    </script>



</html>

<? }} ?>
