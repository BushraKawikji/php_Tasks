<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $txt = "bushra abd qaweqji";
    echo "<h2>1)</h2>
    length: ".strlen($txt)."<br>number of words: ". str_word_count($txt).
    "<br>to upper: ". strtoupper($txt). "<br>to lower: ". strtolower($txt). "<br>capital first: ". 
    ucfirst($txt). "<br>capitalize first of each word: ". ucwords($txt) . "<hr>";
    echo "<h2>2)</h2>";
    $txt = "085119";
    $one = substr($txt,0,2);
    $two = substr($txt,2,2);
    $three = substr($txt,4,2);
    echo $one . ":" . $two . ":" . $three . "<hr><h2>3)</h2>";
    $txt =  "I am a full stack developer at orange coding academy" ;
    $word = strtolower('Orange');
    echo str_contains($txt, $word) ? "Word Found! <hr><h2>4)</h2>" : "Word Not Found! <hr><h2>4)</h2>";
    $url =  'www.orange.com/index.php';
    echo basename($url);
    echo "<h2>5)</h2>";
    $url = "info@orange.com";
    $arr = explode('@',$url);
    echo $arr[0];
    echo "<h2>6)</h2>";
    $arr = explode('.',$url);
    echo $arr[1];
    echo "<h2>7</h2>";
    $passStr = '1234567890ABCDEFGHIJKLMNOPQRSTUVWXYZabcefghijklmnopqrstuvwxyz';
    echo "<h2>8</h2>";
    $txt = "That new trainee is so genius";
    $w = "Our ";
    echo str_replace(explode(" ",$txt)[0],$w,$txt);
    echo "<h2>9</h2>";
    $str1 = 'dragonball'; $str2 = 'dragonboll';
    $index = -1; $char1; $char2;
    for($i = 0;$i<strlen($str1);$i++){
        if($str1[$i] == $str2[$i]){
            continue;
        }else{
            $index = $i+1;
            $char1 = $str1[$i];
            $char2 = $str2[$i];
            break;
        }
    }
    echo "First difference between two strings at position ". $index . ":". "\"$char1\"". " vs ". "\"$char2\"";
    echo "<h2>10</h2>";
    $str = "Twinkle, twinkle, little star.";
    $arr = explode(",",$str);
    var_dump($arr);
    echo "<h2>11</h2>";
    $char = 'b';
    if($char != 'z' && $char != 'Z'){
        echo ++$char;
    }else if($char == 'z'){
        echo 'a';
    }else{
        echo 'A';
    }
    echo "<h2>12</h2>";
    $str =  'The brown fox';
    $insertedWord = 'quick ';
    $result = substr_replace($str, $insertedWord, 4, 0);
    $arr = explode(' ',$str);
    echo $result ." / ". $arr[0];
    echo "<h2>13</h2>";
    $str = '0000657022.24';
    echo str_replace('0','',$str);
    echo "<h2>14</h2>";
    
    ?>
</body>
</html>