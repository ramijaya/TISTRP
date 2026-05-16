<?  if(basename( __FILE__ )==basename( $_SERVER['PHP_SELF'])) die();
	define("item","ef4475367a3368dd7da7e04ab3c7c98c"); 
    function yui_load($cyui)
    {
        $cyui=explode(",", $cyui);
        for($ii=0;$ii<count($cyui);$ii++)
        {
            switch($cyui[$ii])
            {
                case "button"       :   $ayuicss[]='<link rel="stylesheet" type="text/css" href="yui/button/assets/skins/sam/button.css">';
                                        $ayuijs[]='<script type="text/javascript" src="yui/element/element.js"></script>';
                                        $ayuijs[]='<script type="text/javascript" src="yui/button/button.js"></script>';
                                        break;
                case "calendar"     :   $ayuicss[]='<link rel="stylesheet" type="text/css" href="yui/calendar/assets/skins/sam/calendar.css';
                                        $ayuijs[]='<script type="text/javascript" src="yui/calendar/calendar.js"></script>';
                                        break;                
                case "container"    :   $ayuicss[]='<link rel="stylesheet" type="text/css" href="yui/container/assets/skins/sam/container.css">';
                                        $ayuijs[]='<script type="text/javascript" src="yui/dragdrop/dragdrop.js"></script>';
                                        $ayuijs[]='<script type="text/javascript" src="yui/animation/animation.js"></script>';
                                        break;
                case "connection"   :   $ayuijs[]='<script type="text/javascript" src="yui/connection/connection.js"></script>';
                                        break;
                case "editor"       :   $ayuicss[]='<link rel="stylesheet" type="text/css" href="yui/editor/assets/skins/sam/editor.css" />';
                                        $ayuijs[]='<script type="text/javascript" src="yui/editor/editor.js"></script>';
                                        break;
                case "menu"         :   $ayuicss[]='<link rel="stylesheet" type="text/css" href="yui/grids/grids.css">';
                                        $ayuicss[]='<link rel="stylesheet" type="text/css" href="yui/fonts/fonts.css">';
                                        $ayuicss[]='<link rel="stylesheet" type="text/css" href="yui/menu/assets/skins/sam/menu.css">';
                                        $ayuijs[]='<script type="text/javascript" src="yui/yahoo-dom-event/yahoo-dom-event.js"></script>';
                                        $ayuijs[]='<script type="text/javascript" src="yui/container/container.js"></script>';
                                        $ayuijs[]='<script type="text/javascript" src="yui/menu/menu.js"></script>';
                                        break;
                case "tabview"      :   $ayuicss[]='<link rel="stylesheet" type="text/css" href="yui/tabview/assets/skins/sam/tabview.css" />';
                                        $ayuijs[]='<script type="text/javascript" src="yui/element/element.js"></script>';
                                        $ayuijs[]='<script type="text/javascript" src="yui/tabview/tabview.js"></script>';
                                        break;
                case "treeview"     :   $ayuicss[]='<link rel="stylesheet" type="text/css" href="yui/treeview/assets/skins/sam/treeview.css"/>';
                                        $ayuijs[]='<script type="text/javascript" src="yui/treeview/treeview.js"></script>';
            }
        }
        $ayuicss_result=array();
        $ayuijs_result=array();
        for($ii=0;$ii<count($ayuicss);$ii++) if(!array_search($ayuicss[$ii],$ayuicss_result)) $ayuicss_result[]=$ayuicss[$ii];
        for($ii=0;$ii<count($ayuijs);$ii++) if(!array_search($ayuijs[$ii],$ayuijs_result)) $ayuijs_result[]=$ayuijs[$ii];

        for($ii=0;$ii<count($ayuicss_result);$ii++) echo $ayuicss_result[$ii].chr(13);
        for($ii=0;$ii<count($ayuijs_result);$ii++) echo $ayuijs_result[$ii].chr(13);
    }