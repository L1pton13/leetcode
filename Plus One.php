<?php
function plusOne($digits) {
    global $digits;
    $length = count($digits) - 1;
    if ($digits[$length] < 9){
        $digits[$length]++;
        return $digits;
    }   
    $add = true;
    for ($i = $length; $i >= 0; $i--){
        if ($add){
            $digits[$i] += 1;
            if($digits[$i] === 10){
                $digits[$i] = 0;
                $add = true;
            }
            else{
                $add = false;
            }
            if ($i === 0 && $digits[$i] === 0 && $add === true){
                $length += 1;
                $newarr = array_fill(0, $length + 1, null);
                $newarr[0] = 1;
                for($j = 1; $j < $length + 1; $j++){
                    $elem = $j;
                    $newarr[$elem] = $digits[$elem - 1];
                }
                $digits = $newarr;
            }
        }
    }
    return $digits;
}
$digits = [7,2,8,5,0,9,1,2,9,5,3,6,6,7,3,2,8,4,3,7,9,5,7,7,4,7,4,9,4,7,0,1,1,1,7,4,0,0,6];
plusOne($digits);
print_r($digits);