<?  if(basename( __FILE__ )==basename( $_SERVER['PHP_SELF'])) die();
    function extension_exist($amodule,$cmodule)
    {  
        for($ii=0;$ii<count($amodule);$ii++)
        {
            if($amodule[$ii]['cfile']==$cmodule) return true;
        }
        return false;
    }

?>  <div class="judul">Extension</div>
<?  $cdir="./extensions";
    $alistext=b_getlistextension(); //cari directory di directory extension
    $ncountext=count($alistext); //dapatkan jumlahnya
    if($ncountext>0) //apakah datanya ada lebih 0
    {
?>      <form action="<?=b_urlact()?>" method="POST">
            <table>
                <tr>
                    <th>No</th>
                    <th>Module Name</th>
                    <th>Description</th>
                    <th>Installed</th>
                </tr>
<?              $amodule=b_getfileextension(); //ambil informasi extension yang terinstall dan taruh divariabel array $amodule
                $nindex=0;
                for($ii=0;$ii<$ncountext;$ii++) //looping sejumlah directory yand ada di directory extension
                {
                    $cinitfile=$cdir."/".$alistext[$ii]."/".$alistext[$ii].".init.php"; //bikin init file
                    $crealdirectory=$cdir."/".$alistext[$ii]; //bikin direcotry extension
                    if(file_exists($cinitfile)) //file init nya ada gak ? harus ada..kalo ada lanjut dibawah
                    {
                        $ainfo=b_readinit($cinitfile); //baca file initnya
                        if(extension_exist($amodule, $alistext[$ii])) $bcek=true;else $bcek=false;  //kalo ada true, gak ada false
                        ($ainfo['url']<>"")?$cby="<a href=\"".$ainfo['url']."\" target=\"_blank\">".$ainfo['author']."</a>":$cby=$ainfo['author']; //bikin text informasi url
                        ($ainfo['source']<>"")?$csource="<a href=\"".$ainfo['source']."\" target=\"_blank\">".$ainfo['source']."</a>":$csource=" - "; //bikin text link source nya
?>                      <tr class="<?=($nindex % 2==0)?"ganjil":"genap"?>">
                            <td align="center" valign="top"><?=($nindex+1)?></td>
                            <td valign="top">
                                <b>
                                    <?=$ainfo['name']?>
                                    <?=$ainfo['version']?>
                                    <input type="hidden" name="cfile[<?=$nindex?>]" value="<?=$alistext[$ii]?>">
                                </b>
                            </td>
                            <td>
                                <?=$ainfo['info']."<br>";?>
                                Dependency: <?=($ainfo['dependency']<>"")?strtolower($ainfo['dependency']):" - " ?><br>
                                by:&nbsp;<?=$cby;?><br>
                                Source:&nbsp;<?$csource?>
                            </td>
                            <td align="center" valign="middle"><input type="checkbox" name="bcheck[<?=$nindex?>]" id="bcheck_<?=$nindex?>" <?=($bcek==true)?"checked":""?>></td>
                        </tr>                   
<?                  }
                    else //ternyata file .init nya gak ada, tampilin error nya
                    {
?>                      <tr bgcolor="red">
                            <td align="center" valign="top"><?=($nindex+1)?></td>
                            <td colspan="3">Warning..Directory <?=$alistext[$ii]?> .init file is missing</td>
                        </tr>
<?                  }
                    $nindex++; 
                }
?>              <tr>
                    <td colspan="3" align="right"><b>Select All Extensions</b></td>
                    <td align="center" valign="middle"><input type="checkbox" name="bcheck[<?=$nindex?>]" onclick="for(ii=0;ii<<?=$nindex?>;ii++) document.getElementById('bcheck_'+ii).checked=this.checked"></td>
                </tr>
            </table>
            <br>
            <input type="hidden" name="nmodule" value="<?=$nindex?>">
            <input type="submit" name="csubmit" value="Apply Updates">
        </form>
<?  }