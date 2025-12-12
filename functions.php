<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    echo "<h2>Func - 1</h2>";
    function isPrime($num){
        $flag = true;
        for($i=2;$i<$num;$i++){
            if($num%$i == 0){
                $flag = false;
                break;
            }
        }
        if($flag)
            echo $num .' is a Prime number';
        else
            echo $num . 'is Not a Prime number';
    }
    isPrime(7);

    echo "<hr><h2>Func - 2</h2>";
    function strReverse($str){
        return strrev($str);
    }
    $str = 'Bushra';
    echo "Reversed string of ". $str . " is: " . strReverse($str);

    echo "<hr><h2>Func - 3</h2>";
    function checkLower($str) {
        return ctype_lower($str);
    }
    $str = 'hello';
    if(checkLower($str))
        echo $str . " is all lower";
    else
        echo $str . " is not all lower";

    echo "<hr><h2>Func - 4</h2>";
    function swap($first, $second){
        $swap = $first;
        $first = $second;
        $second = $swap;
        return "swapped: ". $first ." ". $second;
    }
    echo swap(10,20);

    echo "<hr><h2>Func - 6</h2>";
    function armstrong($number){
        $digitsCubicSum = 0;
        $num = $number;
        while($num!=0){
            $digitsCubicSum+=pow(((int)$num%10),3);
            $num= (int)$num/10;
        }
        if($number == $digitsCubicSum){
            echo $number . " is Armstrong Number";
        }else{
            echo $number . " is NOT an Armstrong Number";
        }
    }
    armstrong(153);

    echo "<hr><h2>Func - 7</h2>";
    function removeDuplicats($arr){
        return array_unique($arr);
    }
    $arr1 = array(2,4,7,4,8,4);
    print_r($arr1);
    echo " Without duplications : ";
    print_r(removeDuplicats($arr1));
    ?>
</body>
</html>