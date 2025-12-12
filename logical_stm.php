<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $year = 2013;
    echo "<h2>1)</h2>";
    if (($year % 400 == 0) || ($year % 4 == 0 && $year % 100 != 0)) {
    echo "This year is a leap year";
    } else {
        echo "This year is NOT a leap year";
    }
    echo "<h2>2)</h2>";
    $temp = 27;
    if($temp < 20){
        echo "Winter";
    }else {
        echo "Summer";
    }
    echo "<h2>3)</h2>";
    $first = 2; $second = 2;
    if($first != $second){
        echo "Sum is: ". $first+$second;
    }else{
        echo "Triple is: " . ($first+$second)*3;
    }
    echo "<h2>4)</h2>";
    $first = 10; $second = 10;
    // $flag = true;
    if($first+$second == 30){
        echo "Sum is: ".$first+$second;
    }else{
        echo 'false';
    }
    echo "<h2>5)</h2>";
    $num = 30;
    if ($num %3 == 0)
        echo "true";
    else echo "false";
    echo "<h2>6)</h2>";
    $num = 50;
    if($num>= 20 && $num<=50)
        echo 'true';
    else echo 'false';
    echo "<h2>7)</h2>";
    $fN = 1; $sN = 5; $tN = 9;
    if($fN>$sN && $fN>$tN){
            echo 'Max is: '. $fN;
    }
    elseif ($sN>$fN && $sN>$tN) {
            echo 'Max is: '. $sN;
    }else
        echo 'Max is: '. $tN;

    echo "<h2>8)</h2>";
    
    echo "<h2>9)</h2>";
    $fnum = 10; $sNum = 10; $operator = '+';
    switch($operator){
        case '+': echo $fnum+$sNum; break;
        case '-': echo $fnum-$sNum; break;
        case '*': echo $fnum*$sNum; break;
        case '/': echo $fnum/$sNum; break;
    }
    echo "<h2>10)</h2>";
    $age = 15;
    if($age<18)
        echo "is no eligible to vote";
    else
        echo "eligible to vote";
    echo "<h2>11)</h2>";
    $num = -60;
    if($num<0)
        echo "Negative";
    elseif ($num>0)
        echo "Positive";
    else
        echo "Zero";
    echo "<h2>12)</h2>";
    $gardes = array(60,86,95,63,55,74,79,62,50);
    $avg = array_sum($gardes)/count($gardes);
    if($avg<=100 && $avg>=90)
        echo "A";
    elseif($avg<=90 && $avg>=80)
        echo "B";
    elseif($avg>=70 && $avg<=80)
        echo "C";
    elseif($avg>=60 && $avg<=70)
        echo "D";
    else echo "F";
    ?>
</body>
</html>