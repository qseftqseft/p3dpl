<?php
$iargs = arrayArgs($args);
if(evalLine($iargs[0]) == evalLine($iargs[1])) {
    $GLOBALS['programCounter'] = evalLine($iargs[2]);
}
?>
