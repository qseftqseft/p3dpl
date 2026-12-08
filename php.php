<?php
    if(count($argv) > 1) {
        $myfile = fopen("$argv[1]", "r");
        $file = fread($myfile, filesize("$argv[1]"));
        fclose($myfile);
        
        $file = preg_split("/\r\n|\n|\r/", $file);
    }
    else{
        echo "3DPL interactive shell\nEnter your program line by line, then end it with 'end'\n";
        $file = [];
        $line = "";
        while($line != "end") {
            if(trim($line) != "") {
                array_push($file, $line);
            }
            $line = trim(fgets(STDIN));
        }
    }
    $file = labelChooser($file);
    
    
    
    
    
    
    
    
    $vars = [];
    $labels = [];
    $jumps = [];
    
    //find labels
    for($i = 0; $i < count($file); $i++) {
        $line = explode(" ", trim($file[$i]))[0];
        if(strlen($line) > 0 and $line[0] == ":"){
            $labels[$line] = $i-1;
            array_splice($file, $i, 1);
            $i--;
        }
        elseif((strlen($line) > 1 and substr(trim($file[$i]), 0, 2) == "//") or trim($file[$i]) == ""){
            array_splice($file, $i, 1);
            $i--;
        }
        
    }
    
    
    
    
    
    //run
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
    
    function labelChooser($file){
        if(isset(array_count_values($file)['end']) and array_count_values($file)['end'] > 1) {
            $filestr = implode("\n", $file);
            $fileend = explode("\nend\n", $filestr);
            
            echo "available starts: \n";
            for($i = 0; $i < count($fileend)-1; $i++){
                $cur = preg_split("/\r\n|\n|\r/", $fileend[$i]);
                $label = "";
                
                for($j = 0; $j < count($cur); $j++){
                    if(strlen($cur[$j]) > 0 and $cur[$j][0] == ":"){
                        $label = $cur[$j];
                        $j = count($cur);
                    }
                }
                
                echo "[" . ($i+1) . "] - " . $label . "\n";
            }
            
            $inp = "";
            while(!(is_numeric($inp) and $inp > 0 and $inp < count($fileend))){
                echo "enter label number: \n";
                $inp = trim(fgets(STDIN));
                
            }
            $file = preg_split("/\r\n|\n|\r/", $fileend[$inp-1]);
            
            return $file;
            
        }
        elseif (isset(array_count_values($file)['end']) and array_count_values($file)['end'] == 1) {
            return array_diff($file, array("end"));
        }
        else {
            return $file;
        }
    }
    function logJump(){
        array_push($GLOBALS['jumps'], $GLOBALS['programCounter']);
    }
    
    
    
    
    
?>
