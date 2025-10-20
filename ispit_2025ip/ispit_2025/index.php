
<?php

$msg=isset($msg)?$msg:"";

?>

<html>

<head>
<title>NAZIV PROJEKTA</title>
</head>

<body>

<?php  echo $msg; ?>

<table  style="width:100%; border-collapse: collapse;">

<tr>

<th colspan="2">IP ISPIT </th>

</tr>


<tr>

 <td align="center">BROJ INDEXA </td>
 <td>

    <form action="controllerStudent.php" method="post" align="center" >

    ID:<br>
    <input type="text" name="id"><br>

    ime:<br>
    <input type="text" name="ime"><br>

    prezime:<br>
    <input type="text" name="prezime"><br>

    indeks:<br>
    <input type="text" name="indeks"><br>

    <input type="submit" name="action" value="Update">

    </form>



 </td>

</tr>

<tr>

<th colspan="2">IME PREZIME BRINDEXA </th>

</tr>



</table>


</body>



</html>