<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $colors = array("red","green","white");
        echo "
        <h2>1)</h2>
        <p>
            The memory of that scene for me is like a frame of film forever frozen at that moment: 
                the <span style = 'color : red';>$colors[0] </span>carpet, 
                the <span style = 'color : green';>$colors[1]</span> lawn, the <span style = 'color: white ; -webkit-text-stroke: 0.25px black;';>$colors[2]</span> house,
                the leaden sky. The new president and his first lady. - Richard M. Nixon
        </p> <hr>

        <h2>2)</h2>
        <ul>
                <li>$colors[1]</li>
                <li>$colors[2]</li>
                <li>$colors[0]</li>
        </ul> <hr>
        
        <h2>3)</h3>";
        $cities= array( "Italy"=>"Rome", "Luxembourg"=>"Luxembourg", "Belgium"=> "Brussels", "Denmark"=>"Copenhagen", "Finland"=>"Helsinki", "France" => "Paris", "Slovakia"=>"Bratislava", "Slovenia"=>"Ljubljana", "Germany" => "Berlin", "Greece" => "Athens", "Ireland"=>"Dublin", "Netherlands"=>"Amsterdam", "Portugal"=>"Lisbon", "Spain"=>"Madrid" );
        asort($cities);
        foreach($cities as $country => $capital){
            echo "The capital of ".$country." is ".$capital. "<br>";
        };
        echo "<hr> <h2>4)</h2>";
        $color = array (4 => 'white', 6 => 'green', 11=> 'red'); 
        print_r($color["4"]);
        echo "<hr> <h2>5)</h2>";
        function insertNewItem ($arr, $newItem, $location){
            for($i=0; $i<count($arr);$i++){
                if($i == $location){
                    array_splice($arr,$location-1,0,$newItem);
                };
            };
            return $arr;
        };
        print_r(insertNewItem(array(1,2,3,4,5),'$', 4));
        echo "<hr> <h2>6)</h2>";
        $fruits = array("d" => "lemon", "a" => "orange", "b" => "banana", "c" => "apple");
        asort($fruits);
        echo "Sort ASC to values : <br>";
        foreach($fruits as $key => $val){
            echo "$key = $val <br>";
        }
        echo "<br>Sort ASC to keys : <br>";
        ksort($fruits);
        foreach($fruits as $key => $val){
            echo "$key = $val <br>";
        }
        echo "<br>Sort DESC to keys : <br>";
        krsort($fruits);
        foreach($fruits as $key => $val){
            echo "$key = $val <br>";
        }
        echo "<br>Sort DESC to values : <br>";
        arsort($fruits);
        foreach($fruits as $key => $val){
            echo "$key = $val <br>";
        }
        echo "<hr><h2>7)</h2>";
        $temperature = array(78, 60, 62, 68, 71, 68, 73, 85, 66, 64, 76, 63, 75, 76, 73, 68, 62, 73, 72, 65, 74, 62, 62, 65, 64, 68, 73, 75, 79, 73);
        $sum = array_sum($temperature); 
        $avg = round($sum/count($temperature),2);
        $fiveMinArr = $temperature;
        sort($fiveMinArr);
        $fiveMinArr = array_slice($fiveMinArr,0,5);
        $fiveMaxArr = $temperature;
        rsort($fiveMaxArr);
        $fiveMaxArr = array_slice($fiveMaxArr,0,5);
        echo "Average Tempreture is: ". $avg. "<br>";
        echo "List of five lowest temperatures: " . implode(", ", $fiveMinArr) . "<br>";
        echo "List of five highest  temperatures: " . implode(", ", $fiveMaxArr) . "<hr>";
        echo "<h2>8)</h2>";
        $array1 = array("color" => "red", 2, 4); 
        $array2 = array("a", "b", "color" => "green", "shape" => "trapezoid", 4);
        $mergerdArr = array_merge($array1,$array2);
        print_r($mergerdArr);
        echo "<hr><h2>9)</h2>";
        $colorss = array("red","blue","white","yellow");
        foreach($colorss as &$c){
            $c = strtoupper($c);
        }
        print_r($colorss);
        echo "<hr><h2>10)</h2>";
        foreach($colorss as &$c){
            $c = strtolower($c);
        }
        print_r($colorss);
        echo "<hr><h2>11)</h2>";
        for($i =200;$i<=250;$i++){
            if($i % 4 == 0){
                echo $i . " , ";
            }
        }
        echo "<hr><h2>12)</h2>";
        $words = array("abcd","abc","de","hjjj","g","wer");
        $shortest = strlen($words[0]); $longest = strlen($words[0]);
        foreach($words as $w){
            if(strlen($w) < $shortest){
                $shortest = strlen($w);
            }
            else if (strlen($w) > $longest){
                $longest = strlen($w);
            }
        }
        echo "The shortest array length is $shortest, The longest array length is $longest <hr><h2>13)</h2>";
        for($i=1; $i<=10;$i++){
            $random = rand(11,20);
            echo "$random ";
        }
        echo "<hr><h2>14)</h2>";
         $array1 = array(2, 0, 10, 12, 6);
         $min = $array1[0];
        foreach($array1 as $a){
            if($a < $min && $a > 0){
                $min = $a;
            }
        }
        echo "$min";
    ?>
</body>
</html>