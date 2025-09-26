<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WEB1
    </title>
</head>
<body>
   <p><?php echo '<strong>TASK 1</strong>'; ?></p>
   <?php
   function hello()
   {
    echo "Hello, World!";
   }
   hello(); ?>

    <p><?php echo '<strong>TASK 2</strong>'; ?></p>
    <?php
    $theMonth = date("F");
    

    if ($theMonth == "August"){
        echo "It's August, so it's really hot";
    }
    else{
        echo"Not August, so at least not in the peak of the heat";
    }
    ?>
   <p><?php echo '<strong>TASK 3</strong>'; ?></p>
   <?php
   function rectangle($w, $h)
   {
    $area = $w * $h;
    echo ("A rectangle of width 3(cm) and height 5(cm) has an area of $area(cm)");
   }
   rectangle(3, 5); ?>
   
    
</body>
</html>