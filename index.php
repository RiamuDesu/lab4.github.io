<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <?php

        include 'include.php';
        function radius($a){
            return $a / (2*pi());
        }
        $cirfumference = 10;
        $result = radius($cirfumference);
        echo "
        The circle's circumference is $cirfumference. <br>
        The circle's radius is $result.
        ";
    ?>

</body>
</html>