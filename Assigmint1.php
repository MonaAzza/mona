<?php
//create 
$name ="Mona Azzam";
$age =21;
$salary=350.50;
$bb=true;
//print data typy
echo gettype($name);
echo " , ";
echo gettype($age);
echo " , ";
echo gettype($salary);
echo " , ";
echo gettype($bb);
echo "<br>";

//print var
echo ($name );
echo " , ";
echo ($age);
echo " , ";
echo ($salary);
echo " , ";
echo ($bb);
echo "<br>";
//local scope
function localScope(){
    $newFun="Hi scoope";
    echo $newFun;
    echo "<br>";

}
localScope();
//function my function
function myFunction(){
$text0 = "I am mona Atta Azzam, I live in the UAE Abu Dhabi,  I am learning PHP with ,the instructor\" Sohaib\"";
echo $text0;
echo "<br>";

//print length
$len=strlen($text0);
var_dump($len);
echo "<br>";
//upper
$upper=strtoupper($text0);
var_dump($upper);
echo "<br>";
//replace
$replace=str_replace(" m"," M",$text0);
var_dump($replace);
echo "<br>";
//reverse the text
$rev=strrev($text0);
var_dump($rev);
echo "<br>";
//array
$array=explode(" ,",$text0);
var_dump($array);
echo "<br>";
}
myFunction();
//int to floay
$id=500;
var_dump($id);
echo "<br>";
$newId=(float)$id;
var_dump ($newId);
echo "<br>";
//float to in
$flot=20.20;
var_dump($flot);
echo "<br>";
$newFloat=(int) $flot;
var_dump($newFloat);
echo "<br>";
//string to boolean
$text="";
$textBool=(bool)$text;
var_dump($textBool);
echo "<br>";
//int to boolean 
$num=0;
var_dump($num);
$boolNum=(bool)$num;
var_dump($boolNum);


?>