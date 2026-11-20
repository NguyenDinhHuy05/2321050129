<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    <body>
        <?php
            // Code php
            // in ra màn hình 
            echo "Hello word ! " ; 

            // BIến 
            $fullName = "Đình Huy" ;
            $Age = 21 ;

            echo $fullName . " " . $Age . " tuổi<br>" ;

            $number1 = 10 ;
            $number2 = 5 ;

            echo ($number1 + $number2) . "<br>" ;
            $score = 2 ;
            echo ($score >= 8) 
                ? "Điểm A"
                : (($score >= 7 )
                    ? 'Điểm B'
                    : (($score >= 5 )
                        ? "Điểm C"
                        :(($score >= 4)
                            ? "Điểm D" 
                            : "Điểm F "))) ;

            echo "<br>" ; 
            echo "<br>" ; 
            $color = "red";

            switch ($color) {
                case "red":
                    echo "Màu đỏ";                    
                    break;
                case "blue":
                    echo "Màu xanh";
                    break;
                case "green":
                    echo "Màu xanh lá";
                    break;
                default:
                    echo "Không xác định màu sắc";
                    break;
            }

            for ($i=0; $i <= 10; $i++) { 
                echo $i . "<br>" ;
            }
            
        ?>
    </body>
</html>