<?php
    //Bắt đầu session 
    session_start() ; 
    $_SESSION['Name'] = "user" ; 

    echo "Session Name : " . $_SESSION['Name']; 

    //Cookie 
    $cookieName = "user" ;
    $cookieValue = "DinhHuy" ;
    setcookie($cookieName , $cookieValue , time() + 86400 , "/") ;
    if(isset($_COOKIE[$cookieName]))
        echo "Cookie đã tồn tại ";
    else 
        echo "Cookie chưa được thiết lập";
?>