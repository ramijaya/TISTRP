<?  /**
    * Mendapatkan daftar file disuatu directory beserta sub directorynya
    * @param <type> $cdir
    * @return <type>
    */
    function b_getlistfile($cdir="./extensions")
    {
        $cdirectory="";
        if($dirhandle=opendir($cdir))  //buka directorynya
        {
            while ($cfile = readdir($dirhandle)) //baca directory nya sampai habis
            {
                if ($cfile != "." && $cfile != "..")  //apakah dapat filenya ?
                {
                    if(is_dir($cdir."/".$cfile)) //apakah directory
                    {
                        $alistfiletemp=b_getlistfile($cdir."/".$cfile,$cfilter); //cari di directory tersebut
                        if(count($alistfiletemp)>0) foreach($alistfiletemp as $cfiletemp) $alistfile[]=$cfiletemp; //masukkan ke array
                    }
                    else $alistfile[]=$cdir."/".$cfile;
                }
            }
        }
        return $alistfile;
    }

    /**
     * Mendapatkan daftar directory extension
     * @return <type>
     */
    function b_getlistextension()
    {
        $cdir="./extensions"; //default folder extension
        if($dirhandle=opendir($cdir))  //buka directorynya
        {
            while ($cfile = readdir($dirhandle)) if ($cfile != "." && $cfile != "..") if(is_dir($cdir."/".$cfile)) $alistext[]=$cfile;
        }
        return $alistext;
    }

    /**
     * mendapatkan nilai suatu query
     * @param <type> $csql
     * @return <type>
     */
    function b_fetch($csql)
    {
        $csql=str_replace("from"," as xxxxxxxxxx from ",$csql);
        $nresult=b_sql_query($csql);
        if(!$nresult) echo $csql;
        $oreturn=mysql_fetch_object($nresult);
        return $oreturn->xxxxxxxxxx;
    }

    /**
    * Cek apakah user memiliki akses sebagai admin
    * @param integer $nid
    * @return boolean
    */
    function b_admin($nid)
    {
        $csql="select nstatus from ".PREFIX."users where nid=\"$nid\"";
        (b_fetch($csql)==4)?$breturn=true:$breturn=false;
        return $breturn;
    }

    /**
     * cek yang sedang login admin atau user biasa
     * @return <type>
     */
    function b_isadminlogin()
    {
        if($_SESSION['user']['nstatus']==4) return true;else return false;
    }

    /**
    * Baca keterangan dari file init
    * @param string $cfile
    */
    function b_readinit($cfile)
    {
        if(file_exists($cfile)) //filenya ada gak ?
        {
            $handle=fopen($cfile,"r"); //buka file
            $cread = fread($handle, filesize($cfile)); //baca file
            fclose($handle); //tutup file
            $aline=explode("\n",$cread); //jadiin array
            foreach($aline as $craw) //looping sampe abis
            {
                $araw=explode("::",$craw); //pisain dengan tandai ::
                if(trim($araw[0])=="*/") break;else if(trim($araw[0])<>"/*") $ainfo[strtolower(trim($araw[0]))]=trim($araw[1]);
            }
            return $ainfo;
        }
        else return 0;
    }

    /**
    * Mengembalikan parameter index.php (admin)
    * @return string
    */
    function b_urlact()
    {
        return $_SERVER['PHP_SELF']."?cact=".$_GET['cact'];
    }

    /**
     * Untuk Login User
     * @param <type> $cuser
     * @param <type> $cpass
     * @return <type>
     */
    function b_login($cuser, $cpass, $page)
    {
        $breturn=false; //default return false
        if(b_antisqlinjection($cuser) and b_antisqlinjection($cpass)) //cek di tambahin yang gak2 sql nya
        {
            $csql   =   "select user.*, company.cname as ccompany,company.nid_mcurrency from ".PREFIX."users as user
                        left join ".PREFIX."mcoy as company on company.cid=user.cid_mcoy
                        where cuser=\"".$cuser."\" and cpass=\"".md5($cpass)."\"";  //kalo ada cokies check pake cokies, kalo gak dari database

            $nresult=b_sql_query($csql); //query it
            $row=mysql_fetch_object($nresult); //ambil datanye
            if(!empty($row->nid)) //id nya ada isi nya, lanjut dibawah
            {
                if(isset($_SESSION['user']['nid'])) unset($_SESSION['user']['nid']); //kalo ada isinya di unset Session nya
                $dlogin=date("Y-m-d H:i:s");
                $csql="insert into ".PREFIX."history (nid_users, dlogin, cip) values (\"$row->nid\", \"".$dlogin."\", \"".$_SERVER["REMOTE_ADDR"]."\")";
                b_sql_query($csql); //tambahin history login user ke table history
                $_SESSION['user']['nid']=$row->nid; //isi session nid login dengan nid user yang barusan login
                $_SESSION['user']['cid_mcoy']=$row->cid_mcoy; //isi session user cid_mcoy dengan kode perusahaan
                $_SESSION['user']['cname']=$row->cname; //isi session user cname dengan nama user
                $_SESSION['user']['cusername']=$cuser; //isi dengan kode usernya
                $_SESSION['user']['ccompany']=$row->ccompany; //isi dengan nama company
                $_SESSION['user']['cmenugranter']=$row->cmenugranter; //isi dengan menu granter yang diperoleh
                $_SESSION['user']['dlogged']=date("H:i:s - d F Y",strtotime($dlogin));  //waktu dia login
                $_SESSION['user']['cip']=$_SERVER["REMOTE_ADDR"];   //alamat ip login
                $_SESSION['user']['nstatus']=$row->nstatus; //status nya 1=staff, 2=Supervisor, 3=Manager
                $_SESSION['user']['nid_base_currency']=$row->nid_mcurrency; //dapatkan nid base currency user login
                $_SESSION['user']['ccoa4_location']=$row->ccoa4_location;
                $_SESSION['user']['ccoa4_departement']=$row->ccoa4_departement;
				$_SESSION['user']['ccoa4_warehouse']=$row->ccoa4_warehouse;
                $_SESSION['user']['ubudget']=$row->ubudget; //status user budget 0=staff/spv/mgr, 1=user budget
				$_SESSION['user']['uhrd']=$row->uhrd; //status user hrd 0=staff/spv/mgr, 1=user hrd, 2=user hrd staft
				$_SESSION['user']['uplanner']=$row->uplanner; //status user planner 0=biasa, 1=planner
				$_SESSION['user']['handover']=$row->handover; //status handover account fico
				$_SESSION['user']['lockhr']=$row->lockhr; //status lock module hr ketika dinas/cuti
				$_SESSION['user']['access']=$row->access;
				$_SESSION['user']['boss']=$row->boss;
				$_SESSION['logkode']='tisbbp';
				$_GET["page"] = $page;
                $breturn=true; //kasih flag berhasil
            }
            else //ternyata nid kosong berarti salah user atau password, lanjut di bawah
            {
?>              <!--<div class="Warning"><ul><li>Incorrect User Name or Password</li></ul></div>-->
<?          }
        }
        return $breturn; //kasih return sesuai proses sebelumnya
    }

    /**
    * logout
    *
    */
    function b_logout()
    {
        $csql="select max(nid) from ".PREFIX."history where nid_users=\"".$_SESSION['user']['nid']."\"";
        $nid_histtory=b_fetch($csql);
        $csql="update ".PREFIX."history set dlogout=now() where nid=\"$nid_histtory\"";
        b_sql_query($csql);
        session_unset();
		session_destroy();
    }

    /**
    * Cek apakah sudah login atau belum
    * @return boolean
    *
    */
    function b_logged()
    {
        return isset($_SESSION['user']['nid']);
    }

    /**
    * Anti SQL Injection
    * @param string $csql
    * @return boolean
    */
    function b_antisqlinjection($csql)
    {
        $aforbidden = array ("insert", "select", "update", "delete", "truncate","replace", "drop", " or ", ";", "#", "--", "=" );
        $breturn=true;
        foreach($aforbidden as $cforbidden)
        {
            if(stripos($csql, $cforbidden) !== false)
            {
    		$breturn=false;
                break;
            }
        }
        return $breturn;
    }


    /**
     * Konversi bytes ke satuan yang lebih tinggi
     * @param <integer> $nsize nilai bytes
     * @return <string>  Nilai satuan baru
     */

    function b_size2byte($nsize)
    {
        if ($nsize >= "1099511627776")
        {
            $cfinalsize = sprintf ("%01.7f",$nsize/"1099511627776") . " TB ";
        }
        elseif ($nsize >= "1073741824")
        {
            $cfinalsize = sprintf ("%01.5f",$nsize/"1073741824") . " GB ";
        }
        elseif ($nsize >= "1048576")
        {
            $cfinalsize = sprintf ("%01.3f",$nsize/"1048576") . " MB ";
        }
        elseif ($nsize >= "1024")
        {
            $cfinalsize = sprintf ("%01.1f",$nsize/"1024") . " KB ";
        }
        else
        {
            $cfinalsize = $nsize . " B ";
        }
        return $cfinalsize;
    }

    /**
     * fungsi untuk sekedar nambahin ajaxdo di script
     */
    function b_ajaxdo()
    {
?>      <script type="text/javascript" src="./js/ajax_do.js"></script>
<?  }

    /**
     *  Fungsi untuk menamba script currencyedit di init file
     */
    function b_jscurrency() //fungsi untuk nambahin currency di script
    {
?>      <script type="text/javascript" src="./js/currencyeditcontrol.js"></script>
        <link type="text/css" rel="stylesheet" href="./js/currencyeditcontrol.css">
<?  }

    /**
     * Fungsi untuk menambah html input hidden currencyedit
     * @param <type> $csymbol symbol currencynya
     */
    function b_htmlcurrency($ndecimal="2")
    {
?>      <input id="CEC_CURRENCY_SYMBOL" value="<?=$csymbol?>" type="hidden">
        <input id="CEC_CURRENCY_SYMBOL_POS" value="l" type="hidden">
        <input type="hidden" id="CEC_DECIMAL_SEPARATOR" value=".">
        <input type="hidden" id="CEC_THOUSANDS_SEPARATOR" value=",">
        <input type="hidden" id="CEC_DECIMAL_QUANTITY" value="<?=$ndecimal?>">
<?  }

    /**
     *  Fungsi untuk menambah script datepicker di init file
     */
    function b_jsdate()
    {
?>      <script type="text/javascript" src="./js/datepickercontrol.js"></script>
        <link type="text/css" rel="stylesheet" href="./js/datepickercontrol.css">
<?  }

    /**
     * Fungsi untuk menambhan html input hidden pendukukng datepicker javascript
     */
    function b_htmldate()
    {
        $csql="select cformatdate,cday1,cday2,cday3,cday4,cday5,cday6,cday7,cmonth1,cmonth2,cmonth3,cmonth4,cmonth5,cmonth6,cmonth7,cmonth8,cmonth9,cmonth10,cmonth11,cmonth12 from ".PREFIX."accinfo";
        $result=b_sql_query($csql);
        $row=mysql_fetch_object($result);
?>	<input type="hidden" id="DPC_TODAY_TEXT" value="today">
	<input type="hidden" id="DPC_BUTTON_TITLE" value="Open calendar...">
	<input type="hidden" id="DPC_MONTH_NAMES" value="['<?=$row->cmonth1?>', '<?=$row->cmonth2?>', '<?=$row->cmonth3?>', '<?=$row->cmonth4?>', '<?=$row->cmonth5?>', '<?=$row->cmonth6?>', '<?=$row->cmonth7?>', '<?=$row->cmonth8?>', '<?=$row->cmonth9?>', '<?=$row->cmonth10?>', '<?=$row->cmonth11?>', '<?=$row->cmonth12?>']">
	<input type="hidden" id="DPC_DEFAULT_FORMAT" value="<?=$row->cformatdate?>">
	<input type="hidden" id="DPC_AUTO_SHOW" value="true">
	<input type="hidden" id="DPC_DAY_NAMES" value="['<?=$row->cday1?>', '<?=$row->cday2?>', '<?=$row->cday3?>', '<?=$row->cday4?>', '<?=$row->cday5?>', '<?=$row->cday6?>', '<?=$row->cday7?>']">
        <!-- <input type="hidden" id="DPC_SUBMIT_FORMAT" value="YYYY-MM-DD"> -->
<?  }

    /**
     * fungsi untuk membuat tombol paginator
     * @param <integer> $ntotalpage total halamannya
     */
    function b_paging($ntotalpage)
    {
        $narg = func_num_args();
        $aarg = func_get_args();
        $nmaxlist = 10;
        if( $narg>1 ) $nmaxlist = $aarg[1];
        if( $nmaxlist<1 ) $nmaxlist = 10;
        $npn	= $_GET['pn'];
        if( $narg>2 ) $npn = $narg[2];
        if( $npn<1 	) $npn = 1;
        if( $npn>$ntotalpage ) $npn = $ntotalpage;
		$nmaxlist=15;
        $nminpage = max( $npn-round( $nmaxlist/2 ), 1);
        $nmaxpage = min( $npn+round( $nmaxlist/2 ), $ntotalpage );
        $cdeflink = $_SERVER['QUERY_STRING'];
        $adeflink = explode( '&', $cdeflink );
        $cnewlink = '';
        for( $ii=0; $ii<count( $adeflink ); $ii++ )
        {
            $aparlink = explode( '=', $adeflink[$ii] );
            if( $aparlink[0]!='pn' )
            {
                $cnewlink .= ((trim( $cnewlink )=='')?'':'&').$aparlink[0].'='.$aparlink[1];
            }
        }
?>      <div id="navsite">
            <ul class="navsite">
                <li class="navsite">Page&nbsp;:&nbsp;</li>
<?              if( $npn>( round( $nmaxlist/2 ) + 1 ) )
                {
?>                  <li class="navsite"><a id="navsite" href="?<?=$cnewlink;?>&pn=1" title="goto first page #1">&nbsp;First&nbsp;</a></li><?
                }
                if( $npn>1 )
                {
?>                  <li class="navsite"><a id="navsite" href="?<?=$cnewlink;?>&pn=<?=$npn-1;?>" title="previous page #<?=$npn-1;?>">&lt;</a></li><?
                }
                for( $ii=$nminpage; $ii<=$nmaxpage; $ii++ )
                {
?>                  <li class="navsite">
<?                    if( $ii==$npn )
                        {
?>                          <a id="current" href="?<?=$cnewlink;?>&pn=<?=$ii;?>"><b><?=$ii;?></b></a><?
                        }
                        else
                        {
?>                          <a id="navsite" href="?<?=$cnewlink;?>&pn=<?=$ii;?>" title="goto page #<?=$ii;?>"><?=$ii;?></a><?
                        }
?>                      </li>
<?              }
                if( $npn<$nmaxpage )
                {
?>                  <li class="navsite"><a id="navsite" href="?<?=$cnewlink;?>&pn=<?=$npn+1;?>" title="next page #<?=$npn+1;?>">&gt;</a></li><?
                }
                if( $npn<( $ntotalpage - round( $nmaxlist/2 ) - 1 ) )
                {
?>                  <li class="navsite"><a id="navsite" href="?<?=$cnewlink;?>&pn=<?=$ntotalpage;?>" title="goto last page #<?=$ntotalpage;?>">&nbsp;Last&nbsp;</a></li><?
                }
?>          </ul>
        </div>
<?  }

    /**
     * Fungsi untuk bikin kode random buat cegat dobol posting
     * @return <MD5> Kode unik
     */
    function b_ais_save()
    {
        return $_SESSION['ais_save'] = md5(uniqid(rand(), true));
    }

    /**
     * Fungsi untuk bikin unik kode number
     * @param <string> $cheader
     * @param <integer> $nlength panjangnya
     * @return <string> kode unik
     */
    function b_autonumber($cid_mcoy,$cheader,$nlength)
    {
    	$cnewnumber = str_repeat( '0', $nlength ); //bikin counter 0 sebanyak $nlength
    	$csql  = "SELECT ncounter FROM ".PREFIX."counter WHERE cheader=\"".$cheader."\" and cid_mcoy=\"".$cid_mcoy."\"";
        $result = b_sql_query($csql); //cari di database sesuai dengan $cheader        
        if(mysql_num_rows($result)==0)  //lum ada
        {
            $ncounter=1;
            b_sql_query("INSERT INTO ".PREFIX."counter (cid_mcoy,cheader,ncounter) values (\"".$cid_mcoy."\",\"".$cheader."\", \"".$ncounter."\")"); //bikin row baru
        }
        else
        {
            $row = mysql_fetch_object($result); //dapatkan nilainya
            $ncounter=($row->ncounter+1);
            b_sql_query("UPDATE ".PREFIX."counter SET ncounter = \"".$ncounter."\" WHERE cheader=\"".$cheader."\" and cid_mcoy=\"".$cid_mcoy."\""); //update counter dengan counter yang baru                        
        }
        $cnewnumber = str_repeat('0',$nlength-strlen( $ncounter ) ).$ncounter; //tambahin dengan counternya
        return $cheader.$cnewnumber;
    }

function b_autonumber_fa($cid_mcoy,$cheader,$nlength,$cyear)
    {
    	$cnewnumber = str_repeat( '0', $nlength ); //bikin counter 0 sebanyak $nlength
    	$csql  = "SELECT ncounter FROM ".PREFIX."counter WHERE cheader=\"".$cheader."\" and cid_mcoy=\"".$cid_mcoy."\"";
        $result = b_sql_query($csql); //cari di database sesuai dengan $cheader
        if(mysql_num_rows($result)==0)  //lum ada
        {
            $ncounter=1;
            b_sql_query("INSERT INTO ".PREFIX."counter (cid_mcoy,cheader,ncounter) values (\"".$cid_mcoy."\",\"".$cheader."\", \"".$ncounter."\")"); //bikin row baru
        }
        else
        {
            $row = mysql_fetch_object($result); //dapatkan nilainya
            $ncounter=($row->ncounter+1);
            b_sql_query("UPDATE ".PREFIX."counter SET ncounter = \"".$ncounter."\" WHERE cheader=\"".$cheader."\" and cid_mcoy=\"".$cid_mcoy."\""); //update counter dengan counter yang baru
        }
        $cnewnumber = str_repeat('0',$nlength-strlen( $ncounter ) ).$ncounter; //tambahin dengan counternya
        return $cheader.$cyear.$cnewnumber;
    }

    /**
     * Fungsi untuk mengconvert nilai ke romawi
     * @param <type> $x
     */
    function b_romawi($x)
    {
        $cromawi="";
        if($x==1) $cromawi="I";else
        if($x==2) $cromawi="II";else
        if($x==3) $cromawi="III";else
        if($x==4) $cromawi="IV";else
        if($x==5) $cromawi="V";else
        if($x==6) $cromawi="VI";else
        if($x==7) $cromawi="VII";else
        if($x==8) $cromawi="VIII";else
        if($x==9) $cromawi="IX";else
        if($x==10) $cromawi="X";else
        if($x==11) $cromawi="XI";else
        if($x==12) $cromawi="XII";
        return $cromawi;
    }

    /**
     * Mengganti Password user yang login
     * @param <int> $nid_user nid user yang sedang login
     * @param <string> $coldpass password lama user login
     * @param <string> $cnewpass1 password baru user login
     * @param <string> $cnewpass2 password confirm baru user login
     */
    function b_changepassword($nid_user,$coldpass,$cnewpass1,$cnewpass2)
    {
        $cmsg="";
        $cpass=b_fetch("select cpass from ".PREFIX."users where nid=\"".$nid_user."\"");
        $coldpass=md5($coldpass);
        if($coldpass<>$cpass) $cmsg="<li>Old Password didn't match</li>";
        if($cnewpass1<>$cnewpass2) $cmsg="<li>New Password didn't match</li>";
        if(empty($cmsg))
        {
            $cnewpass=md5($cnewpass1);
            $csql="update ".PREFIX."users set cpass=\"".$cnewpass."\" where nid=\"".$nid_user."\"";
            if(!b_sql_query($csql)) echo "Error Update Password";
            $cmsg="<li>Password has been changed successfully</li>";
        }
?>      <div class="warning"><ul><?=$cmsg?></ul></div>
<?  }

    /**
     * fungsi untuk mengambil waktu milidetik
     * @return <type> time
     */
    function b_microtime()
    {
        $time = microtime();
        $time = explode(' ', $time);
        $time = $time[1] + $time[0];
        return $time;
    }

    /**
     * Fungsi untuk mengexecute query sql sekalian ngitung berapa jumlah query dalam 1 page
     * @param <type> $csql
     * @return <type>
     */
    function b_sql_query($csql)
    {
        $_SESSION['nquery']++;
        return mysql_query($csql);
    }

    function b_show_footer($tpage_start)
    {
        /* Catatan oleh Dani
            Terpaksa parameter STYLE dimasukkan ke dalam DIV (bukan dalam file CSS) agar
            tombol hide/show user info juga bisa bekerja di browser Opera. Sorry..*/
?>      <div id="userinfobox" style="display:block;top:10px;right:10px;">
<?          $br = strtolower($_SERVER['HTTP_USER_AGENT']); // what browser they use.
            if(ereg("msie", $br))
            {
                echo "<div id='footer-ie'>";
            }
            else
            {
                echo "<div id='footer'>";
            }
?>          Logged as <b><?=$_SESSION['user']['cname']?></b> on <?=$_SESSION['user']['dlogged'] ?> from IP <?=$_SESSION['user']['cip']?><br>
            Last Login on <?=$_SESSION['user']['dlast_login']?> until <?=$_SESSION['user']['dlast_logout']?> from IP <?=$_SESSION['user']['clast_ip'] ?> | <b><a style="color: black" href="index.php?do=logout">Logout</a></b> | <b><a style="color: black" href="index.php?do=changepass">Change Password</a></b><br>
<?          $tpage_end=b_microtime(); //ambil waktu untuk mengukur time loading page
            $tpage_total = round(($tpage_end - $tpage_start), 4);
            echo "Page generated in ".$tpage_total." seconds with ".$_SESSION['nquery']." queries<br />";
			//Check if rate has been set
			echo "Copyright &copy; <a href='http://infopedia.co.id/?menu=jasadetail&content=infopedia-it-consultant-team' target='_blank' style='text-decoration:none;'><strong style='text-decoration:none; color:#000'>Infopedia Team</strong></a> 2016-2018";
            $ncount=b_fetch("select count(nid) from ".PREFIX."cr_rate where date(ddate)=date(now()) and nid_mcurrency=3 and nid_ratetype=2");
            if($ncount==0){
                $kursNotSet=1;
            } else $kursNotSet=0;
?>      </div>
        </div>
<?      if(!ereg("msie", $br)) //hilangkan tombol hide/show dari page jika browser adalah Internet Explorer
        {  
?>          <!-- <input type="button" id="btnuserinfo" value=">" onClick="if(this.value=='<') { this.value='>';document.getElementById('userinfobox').style.position='fixed';document.getElementById('userinfobox').style.display='block';}	else { this.value='<';document.getElementById('userinfobox').style.position='static';document.getElementById('userinfobox').style.display='none';}">-->
<?      }
    }


    /**
     * Fungsi untuk meg load file lib pada depency .init module
     * @param <type> $cinitinfo
     */
    function b_load_lib($cdependency,$ccallback="admin")
    {
        $string = "'" . str_replace(",", "','", $cdependency) . "'";
        $csql="select * from ".PREFIX."moduls where cfile in (".$string.")";
        $nresult_modul=b_sql_query($csql);
        while($row_modul=mysql_fetch_object($nresult_modul))
        {
            if($ccallback=="admin") $clibfile="./extensions/".$row_modul->cfile."/".$row_modul->cfile.".lib.php";
            elseif($ccallback=="frontend") $clibfile="./admin/extensions/$row_modul->cfile/".$row_modul->cfile.".lib.php";
            elseif($ccallback=="extension") $clibfile="../$row_modul->cfile/".$row_modul->cfile.".lib.php";
            if(!file_exists($clibfile))
            {
?>              <div class="warning"><li>File <?=$clibfile?> not found. Terminated!</li></div>
<?              die();
            }
            include($clibfile);
        }
    }

    /**
     * Fungsi untuk mendapatkan extension yang terinstal berserta nama filenya
     * @param <type> $cmodule
     * @return <type>
     */
    function b_getfileextension($cmodule="",$ccallback="admin")
    {
        $aextension=NULL;
        $csql="select * from ".PREFIX."moduls";
        if(!empty($cmodule)) $csql.=" where cfile=\"".$cmodule."\"";
        $nresult=b_sql_query($csql);
        $nindex=0;
        while($row=mysql_fetch_object($nresult))
        {
            $aextension[$nindex]['cfile']=$row->cfile;
            if($ccallback=="admin")
            {
                $aextension[$nindex]['cinitfile']="./extensions/".$row->cfile."/".$row->cfile.".init.php";
                $aextension[$nindex]['cphpfile']="./extensions/".$row->cfile."/".$row->cfile.".php";
                $aextension[$nindex]['clibfile']="./extensions/".$row->cfile."/".$row->cfile.".lib.php";
            }
            else
            {
                $aextension[$nindex]['cinitfile']="./admin/extensions/$row->cfile/".$row->cfile.".init.php";
                $aextension[$nindex]['cphpfile']="./admin/extensions/$row->cfile/".$row->cfile.".php";
                $aextension[$nindex]['clibfile']="./admin/extensions/$row->cfile/".$row->cfile.".lib.php";
            }
            $nindex++;
        }
        return $aextension;
    }

    function b_get_init($cpage)
    {
        $nresult_menu=b_sql_query("select cmenu,cextension from ".PREFIX."frontmenus where nid=\"".$cpage."\""); //cari informasi menu dan extensionnya di database
        $row_menu=mysql_fetch_object($nresult_menu); //query itu
        if((!empty($row_menu->cmenu)) and (!empty($row_menu->cextension))) //apakah dapat nilai cmenu dan cextension ?
        {
            $aextension=b_getfileextension($row_menu->cextension,"frontend"); //ambil nama file .init.php .lib.php .php beserta path nya
            if((file_exists($aextension[0]['cinitfile'])) and (file_exists($aextension[0]['cphpfile']))) //apakah ada file init dan php nya
            {
                $ainfo=b_readinit($aextension[0]['cinitfile']); //baca ketereangan init taroh di variable $ainfo
                define('PATHEXTENSION',dirname($aextension[0]['cinitfile'])."/"); //define path extensionnya
                yui_load($ainfo['yui']); //load css dan js dari yui yang dibutuhkan
                if(file_exists($aextension[0]['clibfile'])) include($aextension[0]['clibfile']); //kalo ada file lib nya include library extension yang bersangkutan
                b_load_lib($ainfo['dependency'],"frontend"); //include library yang dibutuhkan oleh extension
                include($aextension[0]['cinitfile']); //include init filenya                
                $acontent['cmenu']=$row_menu->cmenu; //isi nama menu untuk di taruh di title
                $acontent['cphpfile']=$aextension[0]['cphpfile']; //isi nama php untuk menampilkan contentnya
?>              <title><?=$_SESSION['user']['ccompanya']?> - <?=$acontent['cmenu']?></title>
<?              return $acontent;
            }
            else
            {
?>              <div class="warning"><ul><li><? echo "File ".$aextension[0]['cinitfile']." or ".$aextension[0]['cphpfile']." not fount. Terminated!!.";?></li></ul></div>
<?              die();
            }
        }
    }

    function b_date($cday,$cmonth,$cyear,$nday="",$nmonth="",$nyear="")
    {
?>      <input type="text" name="<?=$cday?>" id="<?=$cday?>" size="2" maxlength="2" value="<?=$nday?>" style="text-align:center">
        &nbsp;-&nbsp;
        <select name="<?=$cmonth?>" id="<?=$cmonth?>">
            <option value="01" <?=($nmonth=="01")?"selected":""?>>Januari</option>
            <option value="02" <?=($nmonth=="02")?"selected":""?>>Februari</option>
            <option value="03" <?=($nmonth=="03")?"selected":""?>>Maret</option>
            <option value="04" <?=($nmonth=="04")?"selected":""?>>April</option>
            <option value="05" <?=($nmonth=="05")?"selected":""?>>Mei</option>
            <option value="06" <?=($nmonth=="06")?"selected":""?>>Juni</option>
            <option value="07" <?=($nmonth=="07")?"selected":""?>>Juli</option>
            <option value="08" <?=($nmonth=="08")?"selected":""?>>Agustus</option>
            <option value="09" <?=($nmonth=="09")?"selected":""?>>September</option>
            <option value="10" <?=($nmonth=="10")?"selected":""?>>Oktober</option>
            <option value="11" <?=($nmonth=="11")?"selected":""?>>November</option>
            <option value="12" <?=($nmonth=="12")?"selected":""?>>Desember</option>
        </select>
        &nbsp;-&nbsp;
        <input type="text" name="<?=$cyear?>" id="<?=$cyear?>" size="4" maxlength="4" value="<?=$nyear?>" style="text-align:center">
<?  }

	function b_item(){
		ob_start();
		system('getmac');
		$Content = ob_get_contents();
		ob_clean();
		return md5(substr($Content, strpos($Content,'\\')-20, 17));
	}

    /**
     * Fungsi untuk mengembalikan path ke theme yang sudah dipilih
     * @return <type>
     */
    function b_get_theme_folder()
    {
        $csql="select cconfig from ".PREFIX."config where cname='theme'";
        $cthemeselected=b_fetch($csql);
        $cpath="./themes/".$cthemeselected;
        //$cpath="./themes/skyblue/css/style.css";
        return $cpath;
    }

    function b_message($cmsginform,$cmsgwarning)
    {
        if(!empty($cmsgwarning)) //ada error tampilin
        {
?>          <div class="warning"><ul><?=$cmsgwarning?></ul></div>
<?      }
        if(!empty($cmsginform)) //ada informasi tampilin
        {
?>          <div class="inform"><ul><?=$cmsginform?></ul></div>
<?      }
    }

    function b_terbilang_in($nx) {
	$nx = abs($nx);
	$cangka = array("", "satu", "dua", "tiga", "empat", "lima",
					"enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas");
	if ($nx <12) {
		$ctemp = " ". $cangka[$nx];
	} else if ($nx <20) {
		$ctemp = b_terbilang_in($nx - 10). " belas";
	} else if ($nx <100) {
		$ctemp = b_terbilang_in($nx/10)." puluh". b_terbilang_in($nx % 10);
	} else if ($nx <200) {
		$ctemp = " seratus" . b_terbilang_in($nx - 100);
	} else if ($nx <1000) {
		$ctemp = b_terbilang_in($nx/100) . " ratus" . b_terbilang_in($nx % 100);
	} else if ($nx <2000) {
		$ctemp = " seribu" . b_terbilang_in($nx - 1000);
	} else if ($nx <1000000) {
		$ctemp = b_terbilang_in($nx/1000) . " ribu" . b_terbilang_in($nx % 1000);
	} else if ($nx <1000000000) {
		$ctemp = b_terbilang_in($nx/1000000) . " juta" . b_terbilang_in($nx % 1000000);
	} else if ($nx <1000000000000) {
		$ctemp = b_terbilang_in($nx/1000000000) . " milyar" . b_terbilang_in(fmod($nx,1000000000));
	} else if ($nx <1000000000000000) {
		$ctemp = b_terbilang_in($nx/1000000000000) . " trilyun" . b_terbilang_in(fmod($nx,1000000000000));
	}
	return $ctemp;
}

    function b_terbilang_en($nx, $bpuluh=false)
    {
	$nx = abs($nx);
	if($bpuluh) $cangka=array("", "", "twenty", "thirty", "fourty", "fifty", "sixty", "seventy", "eighty", "ninety");
	else $cangka = array("", "one", "two", "three", "four", "five",	"six", "seven", "eight", "nine", "ten",	"eleven", "twelve", "thirteen", "fourteen", "fifteen", "sixteen", "seventeen", "eighteen", "nineteen");
	if ($nx <20)
        {
            $ctemp = " ". $cangka[$nx];
	}
        else if ($nx <100)
        {
            $ctemp = b_terbilang_en($nx/10, true). b_terbilang_en($nx % 10);
	}
        else if ($nx <1000)
        {
            $ctemp = b_terbilang_en($nx/100)." hundred" . b_terbilang_en($nx % 100);
	} 
        else if ($nx <1000000)
        {
            $ctemp = b_terbilang_en($nx/1000) . " thousand" . b_terbilang_en($nx % 1000);
	} 
        else if ($nx <1000000000)
        {
            $ctemp = b_terbilang_en($nx/1000000) . " million" . b_terbilang_en($nx % 1000000);
	} 
        else if ($nx <1000000000000)
        {
            $ctemp = b_terbilang_en($nx/1000000000) . " billion" . b_terbilang_en(fmod($nx,1000000000));
	} 
        else if ($nx <1000000000000000)
        {
            $ctemp = b_terbilang_en($nx/1000000000000) . " trillion" . b_terbilang_en(fmod($nx,1000000000000));
	}
	return $ctemp;
    }
    /*
    function b_tulisbilangan($nx, $nid_currency, $clang="in")
    {
	if($clang=="in")
        {
            if($nx<0) $chasil = "minus ". trim(b_terbilang_in($nx));else $chasil = trim(b_terbilang_in($nx));
	} 
        elseif($clang=="en")
        {
            if($nx<0) $chasil = "negative ". trim(b_terbilang_en($nx));else $chasil = trim(b_terbilang_en($nx));
	}
        $chasil.=" ".currency_getname($nid_currency);
	return ucwords($chasil);
    }
    */
    
    function b_tulisbilangan($nx, $nid_currency, $clang="in")
    {
        //echo $nx;
        // $nx=(int)$nx;
        $nx=explode(".", $nx);
        // print_r($nx);
        if($clang=="in")
        {
                $prefix=trim(b_terbilang_in($nx[0]));
                if($nx[1]>0){
                    $sufix=trim(b_terbilang_in($nx[1]));
                    $chasil=$prefix." koma ".$sufix;
                } else $chasil=$prefix;
                if($nx[0]<0) $chasil = "minus ".$chasil;

        }
            elseif($clang=="en")
            {
                $prefix=trim(b_terbilang_en($nx[0]));
                if($nx[1]>0){
                    $sufix=trim(b_terbilang_en($nx[1]));
                    $chasil=$prefix." point ".$sufix;
                } else $chasil=$prefix;
                if($nx[0]<0) $chasil = "minus ".$chasil;
        }
        $chasil.=" ".currency_getname($nid_currency);
        return ucwords($chasil);
    }

    
    function setTanggal($date){
            if(strpos($date,"/")>0) $thedate=explode("/",$date);
            elseif(strpos($date,"-")>0) $thedate=explode("-",$date);
            $tgl=$thedate[0];
            $bln=$thedate[1];
            $thn=$thedate[2];
            return $thn."-".$bln."-".$tgl;
    }

    //merubah format tanggal menjadi dd-mm-yyyy
    function getTanggal($strdate){
            if(empty($strdate)) return;
            if(strpos($strdate,"/")) $thedate=explode("/",$strdate);
            elseif(strpos($strdate,"-")) $thedate=explode("-",$strdate);
            $tgl=$thedate[2];
            $bln=$thedate[1];
            $thn=$thedate[0];
            return $tgl."-".$bln."-".$thn;
    }

   function b_isduplicate($codeVendor)
    {
        $csql = "select * from ".PREFIX."ap_vendor where ccode='". $codeVendor."'";
        
        $result = b_sql_query($csql); //cari di database sesuai dengan $cheader        
        if(mysql_num_rows($result)>0)  //lum ada
        {
            return true;            
        }
        else
        {
            return false;
        }
    }


    /**
     * Fungsi untuk mendapatkan kurs USD pada tanggal tertentu
     * @param <string> $ctype Jenis Kurs (BI/Tax)
     * @param <string> $ddate Tanggal Transaksi (yyyy-mm-dd)
     * @return <array> $akurs
     */
    function b_getKurs($ddate,$ctype="BI")
    {
        
        if(strtoupper($ctype)=="BI") $nid_ratetype=2;
        elseif(strtoupper($ctype)=="TAX") $nid_ratetype=3;

    	$csql   =   "select x.nid,nrate from ".PREFIX."cr_rate as x Inner Join ".PREFIX."cr_code as y ON x.nid_mcurrency = y.nid
                     where cid_mcoy='MJIS' and
                     nid_mcurrency=3 and nid_ratetype=".$nid_ratetype." and
                     ddate<='".$ddate." 23:59:59'
                     order by ddate desc
                     limit 0,1";
        $query=mysql_query($csql);
        $row=mysql_fetch_object($query);
        $akurs['nid']=$row->nid;
        $akurs['nrate']=$row->nrate;
        return $akurs;

    }
	
	
    function b_getKursCurrency($ddate,$nid_currency)
    {
        
    	$csql   =   "select x.nid,nrate,date(ddate) as cdate from ".PREFIX."cr_rate as x Inner Join ".PREFIX."cr_code as y ON x.nid_mcurrency = y.nid
                     where cid_mcoy='MJIS' and
                     nid_mcurrency=".$nid_currency." and nid_ratetype=2 and
                     ddate<='".$ddate." 23:59:59'
                     order by ddate desc
                     limit 0,1";
        $query=mysql_query($csql);
        $row=mysql_fetch_object($query);
        list ($year,$month,$day)=split("-",$row->cdate);
        $akurs['nid']=$row->nid;
        $akurs['nrate']=$row->nrate;
        $akurs['month']=$month;
        $akurs['day']=$day;
        return $akurs;

    }
    
    function extractRemark($cremark){
        $aremark=explode(";",$cremark);
        $cremark="";
        $ncount=count($aremark);
        $i=1;
        foreach($aremark as $value){
            if($value=="") continue;
            if($i<>$ncount) $cremark.=$value."<br />";
            else $cremark.=$value;
            $i++;
        }
        return $cremark;
    }
    
    function getJournalErrors($cid_journal){
        $cerror="";
        //Cek Balance
        $csql="select round(sum(ndebit_based),0) as ndebit, round(sum(ncredit_based),0) as ncredit 
            from ".PREFIX."gl_dgj where cid_journal='".$cid_journal."'";
        $xquery=mysql_query($csql);
        $xrow = mysql_fetch_object($xquery);
        if($xrow->ndebit<>$xrow->ncredit) $cerror.='Journal '.$cid_journal.' not balance and not posted';
        
        //Cek Period
        $nid_period="select nid_period from ".PREFIX."gl_mgj where cid_journal='".$cid_journal."'";
        if($nid_period=="" or $nid_period=="0") $cerror.=', nid period not set';
        
        $csql="select * from ".PREFIX."gl_dgj where cid_journal='".$cid_journal."'";
        $query=mysql_query($csql);
        while ($row = mysql_fetch_object($query)) {
            if($row->ccoa=="") $cerror.=', account not set';
            if($row->nid_subaccount==0) $cerror.=', subaccount not set';
        }
        if($cerror<>"") $cerror="<li>Journal ".$cid_journal." ".$cerror."</li>";
        return $cerror;
    } define("users",md5(getenv('COMPUTERNAME')));

    function getOrgInfo($cname){
        $org_id=b_fetch("select Org_id from hr.vw_employee where Name='".$cname."'");
        $cuser_prepared_level=b_fetch("select org_name from hr.comp_organizations where org_id='".$org_id."'");
        
        $parent_id=b_fetch("select parent_id from hr.comp_organizations where org_id='".$org_id."'");
        $org_name=b_fetch("select org_name from hr.comp_organizations where org_id='".$parent_id."'");
        $cname=b_fetch("select Name from hr.vw_employee where Org_id='".$parent_id."' and Emp_Id not in(select emp_id from hr.emp_resign)");
        
        if($cname==''){
            $parent_id=b_fetch("select parent_id from hr.comp_organizations where org_id='".$parent_id."'");
            $org_name=b_fetch("select org_name from hr.comp_organizations where org_id='".$parent_id."'");
            $cname=b_fetch("select Name from hr.vw_employee where Org_id='".$parent_id."' and Emp_Id not in(select emp_id from hr.emp_resign)");
        }
        
        $data['user_level']=$cuser_prepared_level;
        $data['parent_name']=$cname;
        $data['parent_level']=$org_name;
        return $data;
    }
	
function b_autonumber_prolog($cid_mcoy,$cheader,$cadd,$nlength)
 {
 $cnewnumber = str_repeat( '0', $nlength ); //bikin counter 0 sebanyak $nlength
 $csql = "SELECT ncounter FROM ".PREFIX."counter WHERE cheader=\"".$cheader."\" and cid_mcoy=\"".$cid_mcoy."\"";
 $result = b_sql_query($csql); //cari di database sesuai dengan $cheader 
if(mysql_num_rows($result)==0) //lum ada
 {
 $ncounter=1;
 b_sql_query("INSERT INTO ".PREFIX."counter (cid_mcoy,cheader,ncounter) values (\"".$cid_mcoy."\",\"".$cheader."\", \"".$ncounter."\")"); //bikin row baru
 }
 else
 {
 $row = mysql_fetch_object($result); //dapatkan nilainya
 $ncounter=($row->ncounter+1);
 b_sql_query("UPDATE ".PREFIX."counter SET ncounter = \"".$ncounter."\" WHERE cheader=\"".$cheader."\" and cid_mcoy=\"".$cid_mcoy."\""); //update counter dengan counter yang baru 
}
 $cnewnumber = str_repeat('0',$nlength-strlen( $ncounter ) ).$ncounter; //tambahin dengan counternya
 return $cheader.$cadd.$cnewnumber;
 }


/**
     * [untuk mendeskripsikan format coa : coa1,coa2,coa3:coa4,coa5]
     * @param  [type] $ccoa [coa yang akan di explode]
     * @return [type]       [description]
     */
    function explodeCOA($ccoa){
        $acoa_single=array();
        $acoa_between=array();
        $acoa=  explode(",", $ccoa);

        foreach($acoa as $coa){
            $abetween=explode(":",$coa);
            if(count($abetween)>1) $acoa_between[]="between '".$abetween[0]."' and '".$abetween[1]."'";
            else $acoa_single[]=$coa;
        }
        
        if(count($acoa_single>0)) $ccoa=implode("','", $acoa_single);
        $csql="";
        if($ccoa<>'') $csql.=" and (ccoa in ('".trim($ccoa)."') ";
        foreach($acoa_between as $between){
            if($ccoa<>'') $csql.=" or (ccoa ".trim($between).") ";
            else $csql.=" and (ccoa ".trim($between).") ";
        }
        if($ccoa<>'') $csql.=")";
        return $csql;
    }


    function cftemplate_select($cname,$cselect="",$cextend="",$nid_template,$withempty=true)
    {
        
?>      <select name="<?=$cname?>" id="<?=$cname?>" <?=$cextend?> >
<?
        if ($withempty) echo "<option></option>";

            $csql="select * from b_template_cashflow_range where nid_template=".$nid_template." and ctype<>'3' order by norder";
            $result=b_sql_query($csql);
            $bgroup=false;
            $n=0;
            while($row=mysql_fetch_object($result))
            {
                if($row->ctype=='0'){ 
                    if($n==0) echo '</optgroup>';
                    echo '<optgroup label="'.$row->cdescription.'">';
                    
                } else {
?>              <option value="<?=$row->nid?>" <?=($row->nid==$cselect)?"selected":""?>><?=$row->cdescription?></option>
<?          } $n++; }
?>      </select>
<?  }

function b_checkposition($parent_id){
    $bos = b_fetch("select Emp_Id from hr.vw_employee where Org_id='".$parent_id."' and Emp_Id not in (select emp_id from hr.emp_resign)");
    if(!empty($bos)) { return $parent_id; }
    else {
    $idbos = b_fetch("select parent_id from hr.comp_organizations where org_id='".$parent_id."'");
    $idemp = b_fetch("select Emp_Id from hr.vw_employee where Org_id='".$idbos."'");
    if(empty($idemp)) { return checkposition($idbos); } else { return $idbos; }
    }
}

function esc($value){
    return mysql_real_escape_string($value);
}


function IntervalDays($CheckIn,$CheckOut){ 
    $CheckInX = explode("-", $CheckIn); 
    $CheckOutX =  explode("-", $CheckOut); 
    $date1 =  mktime(0, 0, 0, $CheckInX[1],$CheckInX[2],$CheckInX[0]); 
    $date2 =  mktime(0, 0, 0, $CheckOutX[1],$CheckOutX[2],$CheckOutX[0]); 
     $interval =($date2 - $date1)/(3600*24); 

    // returns numberofdays 
    return  $interval ; 

}

function getHari($tgl){
        $day=substr($tgl,0,2);
        $bln=substr($tgl,3,2);
        $thn=substr($tgl,6,4);
        $hari=date("w", mktime(0, 0, 0, $bln, $day, $thn));
        $nama_hari=array("Minggu","Senin","Selasa","Rabu","Kamis","Jumat","Sabtu");
        $hari_ini=$nama_hari[$hari];
        return $hari_ini;
    }

    function getItemVndGroup($ccode_item){
        $csql="select item.citem, ig.nid from b_item item left join b_item_group ig on 
            case when (substr(item.ccode,1,2)='SE') then (substr(item.ccode,3,4)=ig.ccode and ig.ctype='2') 
            when (substr(item.ccode,1,2)='SM') then (substr(item.ccode,3,4)=ig.ccode and ig.ctype='1') 
            when (substr(item.ccode,1,2)='SI') then (substr(item.ccode,3,4)=ig.ccode and ig.ctype='3') 
            else substr(item.ccode,3,4)=ig.ccode 
            end
            where item.ccode='".$ccode_item."'";
        $csql="select item.citem, ig.nid from b_item item left join b_item_group ig on 
            case when (substr(item.ccode,1,2)='SE') then (substr(item.ccode,3,4)=ig.ccode and ig.ctype='2') 
            when (substr(item.ccode,1,2)='SM') then (substr(item.ccode,3,4)=ig.ccode and ig.ctype='1') 
            when (substr(item.ccode,1,2)='SI') then (substr(item.ccode,3,4)=ig.ccode and ig.ctype='3') 
            else substr(item.ccode,3,4)=ig.ccode 
            end
            where item.ccode='".$ccode_item."'";    
        // echo $csql."<br/>";    
        $query=mysql_query($csql);
        $row=mysql_fetch_object($query);
        return $row->nid;
    }