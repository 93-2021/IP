<?php

require_once "DAO.php";

if(!isset($_SESSION))session_start();

//var_dump($_SESSION["korisnik"]);
if($_SESSION["korisnik"]!="")
{
    $dao=new DAO();
    $student=$dao->getStudent($_SESSION['korisnik']);
    ?>

    <html>

    <head>
    </head>


    <body>

    <table  style="width:100%; border-collapse: collapse;">

<tr>

<th colspan="2">IP ISPIT </th>

</tr>


<tr>

 <td align="center">BROJ INDEXA </td>
 <td>
    id:<?= $student["id"]  ?><br>
    ime:<?= $student["ime"]  ?><br>
    prezime:<?= $student["prezime"]  ?><br>
    brIndexa:<?= $student["brIndexa"]  ?><br>
    <a href="controllerStudent.php?action=logout">LOGOUT</a>


 </td>

</tr>

<tr>

<th colspan="2">IME PREZIME BRINDEXA </th>

</tr>



</table>


    </body>


    </html>




<?php
}
else
{

header("Location:index.php");


}





?>