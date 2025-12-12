<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <h3>Question 1</h3>
    <table border="1">

            <tr>
                <td><?php echo "Salary of Ms.Bushra"?></td>
                <td><?php echo 1000 ?></td>
            </tr>
            <tr>
                <td><?php echo "Salary of Ms.Bushra"?></td>
                <td><?php echo 1200 ?></td>
            </tr>
            <tr>
                <td><?php echo "Salary of Ms.Bushra"?></td>
                <td><?php echo 1000 ?></td>
            </tr>
    </table>
    
    <h3>Question 2</h3>
    <?php
    $fileName = 'file.txt';
    echo "Last modification at : " . date("F d Y",filemtime($fileName));
    ?>
    <h3>Question 3</h3>
    <?php
        $numOfLines = file("file.txt");
        echo "number of lines in file.txt = ".count($numOfLines);
    ?>
</table>

</body>
</html>
