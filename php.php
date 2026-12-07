<?php
    $file = [];
    $line = "";
    while($line != "end") {
        if(trim($line) != "") {
            array_push($file, $line);
        }
        
        $line = trim(fgets(STDIN));
    }
    
    
    
    $vars = [];
    $labels = [];
    
    //find labels
    for($i = 0; $i < count($file); $i++) {
        $line = explode(" ", trim($file[$i]))[0];
        if(strlen($line) > 0 and $line[0] == ":"){
            $labels[$line] = $i-1;
            array_splice($file, $i, 1);
        }
        elseif((strlen($line) > 1 and substr(trim($file[$i]), 0, 2) == "//")or trim($file[$i]) == ""){
            array_splice($file, $i, 1);
        }
    }
    
    for($programCounter = 0; $programCounter < count($file); $programCounter++) {
        evalLine($file[$programCounter]);
    }
    
    
    
    function evalFunc($inp) {
        $outp = "";
        $inp = trim($inp);
        
        $out = explode("(", $inp, 2);
        $func = $out[0];
        $args = chop($out[1], ")");
        
        //runs function
        include "functions/$func.php";
        
        return  $outp;
    }
    
    function evalArgs($inp) {
        $inp = trim($inp);
        $args = arrayArgs($inp);
        $outp = resultArgs($args);
        
        return  $outp;
    }
    
    function resultArgs($args) {
        $outp = [];
        foreach($args as $arg){
            array_push($outp, evalLine($arg));
        }
        
        return $outp;
    }
    
    function arrayArgs($inp){
        $inp = trim($inp);
        
        //level   -> the number of levels in parenthesies
        //counter -> increments on ',' (next argument)
        $level = 0;
        $counter = 0;
        $args = [];
        for($i = 0; $i < strlen($inp); $i++){
            if($inp[$i] == "("){
                $level++;
            }
            elseif($inp[$i] == ")"){
                $level--;
            }
            
            if($level == 0 && $inp[$i] == ","){
                $counter++;
            }
            else {
                if(isset($args[$counter])){
                    $args[$counter] = $args[$counter] . $inp[$i];
                }
                else{
                    $args[$counter] = $inp[$i];
                }
                
                
            }
            
        }
        $args = array_map('trim', $args);
        
        return $args;
    }
    
    function evalLine($a) {
        $outp = "";
        $inp = trim($a);
        $level = strlen($inp) - strlen($a);
        
        if(is_numeric($inp)) {
            $outp = $inp;
        }
        elseif($inp[0] == "_") {
            $outp = $GLOBALS['vars'][explode(" ", $inp)[0]];
        }
        elseif($inp[0] == ":") {
            $outp = $GLOBALS['labels'][explode(" ", $inp)[0]];
        }
        else {
            $outp = evalFunc($inp);
        }
        
        return  $outp;
    }
?>
