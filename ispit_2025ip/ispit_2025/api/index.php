<?php
require 'flight/Flight.php';
require_once '../DAO.php';

Flight::route('/', function(){
    echo 'hello world!';
});

Flight::route('GET /students/@id',function($id){
    $dao=new DAO();
    $result=$dao->studentExist($id);
    echo json_encode($result);
});

Flight::route('PUT /students/@id', function($id)
{

$dao=new DAO();
$ime=FLIGHT::request()->data->ime;
$prezime=FLIGHT::request()->data->prezime;
$brIndexa=FLIGHT::request()->data->brIndexa;
$result=$dao->update($id,$ime,$prezime,$brIndexa);
echo json_encode($result);

});




Flight::start();
