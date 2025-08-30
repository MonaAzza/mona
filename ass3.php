<?php
//Apply math function
echo  "abs= ".abs(-7) ."<br>";
echo  "round= ".round(pi()) ."<br>";
echo "bi= ". pi(). "<br>";
echo "main number : ".min(10,20,30) . "<br>";
//constant 
define("MESSAGE"," Hello World");
echo "constant Message: ". MESSAGE."<br>";
//path file
echo "path file:(".__FILE__. ")"."<br>";
//Directory
echo "Directory:(".__DIR__.")"."<br>";
//create two var 
$x=10;
$y=3;
//Arithetic operation
echo "x + y = ".$x+$y."<br>";
echo "x - y = ".$x-$y."<br>";
echo "x * y = ".$x*$y."<br>";
echo "x / y = ".$x/$y."<br>";
echo "x % y = ".$x%$y."<br>";
//comparison operation
echo" $x==$y :  " .($x==$y? 'true':'false')."<br>";
echo" $x!=$y :  " .($x!=$y? 'true':'false')."<br>";
echo" $x>$y :  " .($x>$y? 'true':'false')."<br>";
echo" $x<$y :  " .($x<$y? 'true':'false')."<br>";
echo" $x>=$y :  " .($x>=$y? 'true':'false')."<br>";
echo" $x<=$y :  " .($x<=$y? 'true':'false')."<br>";
//increment&&decrement
echo"increment: ". ++$x ."<br>";
echo"decrement: ". $y-- ."<br>";
echo "new y".$y. "<br>";
//length
$string="Mona.A";
if(strlen($string>=7)){
echo "String check: accepted" ."<br>";
}else{
    echo "String check :rejected"."<br>";
}
$names=["mona","ola","saja","farah"];
echo "names in array "."<br>";
foreach($names as $name){
    echo $name."<br>";
}
//associative array
$students=["name"=>"mona","age"=>21,"grade"=>"90.5"];
echo "associative array =>Value"."<br>";
foreach($students as $value){
    echo $value."<br>";
}echo "associative array =>Key  and Value"."<br>";
foreach($students as $key =>$value){
    echo "$key=> $value"."<br>";
}
//number is even
function isEven($a){
    return $a%2===0;
}
echo "is 4 even? ".(isEven(4)? 'true':'false')."<br>";
echo "is 9 even? ".(isEven(9)? 'true':'false')."<br>";


?>