<?php
if(count($GLOBALS['jumps']) > 0) {
    $GLOBALS['programCounter'] = $GLOBALS['jumps'][count($GLOBALS['jumps'])-1];
    array_splice($GLOBALS['jumps'], count($GLOBALS['jumps'])-1, 1);
}
?>
