<?php
$iargs = arrayArgs($args);
if(evalLine($iargs[0]) > evalLine($iargs[1])) {
    
    array_push($GLOBALS['jumps'], $GLOBALS['programCounter']);
    
    $GLOBALS['programCounter'] = evalLine($iargs[2]);
}
?>
