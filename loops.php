<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    echo "<h2>1)</h2>";
    for($i=1;$i<=10;$i++){
        if($i<10){
            echo $i . "-";
        }else{
            echo $i;
        }
    }
    echo "<hr><h2>2)</h2>";
    $sum=0;
    for($i=0;$i<=30;$i++){
        $sum+=$i;
    }
    echo $sum;
    echo "<hr><h2>3)</h2>";
    $arr = array('A','B','C','D','E');
    $c = 0;
    for($i=4;$i>=0;$i--){
        for($j=0;$j<=4;$j++){
            if($j<$i){
                echo 'A ';
            }
            else {
                echo $arr[$c] . ' ';
            }
        }
        $c++;
        echo "<br>";
    }
    echo "<hr><h2>4)</h2>";
    $arr = array(1,2,3,4,5);
    for($i=0;$i<5;$i++){
        $c = 0;
        for($j=0;$j<5;$j++){
            if($i<3){
                echo $arr[$c];
            }
            else{
                echo $arr[$c];
                $c++;
            }
        }
        echo "<br>";
    }
    echo "<hr><h2>5)</h2>";
    for($i=0;$i<5;$i++){
        for($j=0;$j<5;$j++){
            if($i == $j){
                echo $i+1 . " ";
            }else{
                echo 0 . " ";
            }
        }
        echo "<br>";
    }
    echo "<hr><h2>6)</h2>";
    $num = 5; $factorial = 1;
    for($i=1;$i<=$num;$i++){
        $factorial*=$i;
    }
    echo "Factorial of ". $num . " = " . $factorial;
    echo "<hr><h2>7)</h2>";
    $fNum = 0;
    $sNum = 1;
    $sum = 0;
    for($i=0; $i<=10;$i++){
        if($i == 0 || $i == 1)
            echo $i . " ";
        $sum = $fNum+$sNum;
        echo $sum . " ";
        $fNum = $sNum;
        $sNum = $sum;
    }
    echo "<hr><h2>8)</h2>";
    $txt = "Orange Coding School";
    $count = 0; $char = 'o';
    for($i=0;$i<strlen($txt);$i++){
        if(strtolower(substr($txt,$i,1)) == $char){
            $count++;
        }
    }
    echo "count of " . $char . " = " . $count;
    echo "<hr><h2>9)</h2>";
    echo "<table border = 1>";
    for($i=1;$i<=6;$i++){
        echo "<tr>";
        for($j=1;$j<=5;$j++){
            $mul = $i*$j;
            echo "<td>$i * $j = $mul</td>";
        }
        echo "</tr>";
    }
    echo "</table>";
    echo "<hr><h2>10)</h2>";
    for($i=1;$i<=15;$i++){
        if($i%3 == 0 && $i%5 == 0) echo "FizzBuz ";
        elseif($i%3 == 0) echo "Fizz ";
        elseif($i%5 == 0) echo "Buzz ";
        else echo $i . " ";
    }
    echo "<hr><h2>11)</h2>";
    $num = 1;
    for($i=1;$i<=6;$i++){
        for($j=1;$j<=6;$j++){
            if($j < $i){
                echo $num . " ";
                $num++;
            }
        }
        echo "<br>";
    }
    echo "<hr><h2>12)</h2>";
    

    ?>
</body>
</html>