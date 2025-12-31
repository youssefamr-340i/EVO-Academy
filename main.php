<?php

$conn = mysqli_connect('localhost','root','','moderairport');

if ($conn != false ){

header('index.html');

}else{

echo 'not connected ';

}
if($_SERVER['REQUEST_METHOD'] =='POST'){
    $username = $_POST['email'];
    $password = $_POST['password'];
    $query = "INSERT INTO users (id, username, password) VALUES (NULL, '$email', '$password');";
    mysqli_query($conn,$query);
    echo 'inserted successfully';
}