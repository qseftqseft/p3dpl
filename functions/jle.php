<?php
$iargs = arrayArgs($args);
if(evalLine($iargs[0]) <= evalLine($iargs[1])) {
    logJump();
    $GLOBALS['programCounter'] = evalLine($iargs[2]);
}
?>
