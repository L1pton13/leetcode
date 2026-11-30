<?php
function addBinary($a, $b) {
    $lengthA = strlen($a);
    $lengthB = strlen($b); 
    if ($lengthA > $lengthB){
        $b = str_pad($b, $lengthA, "0", STR_PAD_LEFT);
    }
    elseif($lengthA < $lengthB){
        $a = str_pad($a, $lengthB, "0", STR_PAD_LEFT);
        $lengthA = strlen($a);
    }
    print($a."\n");
    print($b."\n");
    $add = false;
    $result = str_repeat("0", $lengthA);
    for($i = $lengthA - 1; $i >= 0; $i--){
        if ($add){
            $result[$i] = ($a[$i] + $b[$i] + 1) % 2;
            if((($a[$i] + $b[$i]) / 2 === 1) || (($a[$i] + $b[$i] + 1) / 2 === 1))
                $add = true;
            else
                $add = false;
            if($i === 0 && $add === true){
                $resultNew = $result;
                $result = str_pad($resultNew, $lengthA + 1, "1", STR_PAD_LEFT);
            }
                
        }
        else{
            $result[$i] = ($a[$i] + $b[$i]) % 2;
            if(($a[$i] + $b[$i]) / 2 === 1)
                $add = true;
            else
                $add = false;
            if($i === 0 && $add === true){
                $resultNew = $result;
                $result = str_pad($resultNew, $lengthA + 1, "1", STR_PAD_LEFT);
            }
        }
    }
    return $result;
}
$a = "11";
$b = "1";
print(addBinary($a, $b));