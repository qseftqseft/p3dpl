<?php
$iargs = arrayArgs($args);
$var = $iargs[0];
array_splice($iargs, 0, 1);
$GLOBALS['vars'][$var] = resultArgs($iargs)[0];
?>
