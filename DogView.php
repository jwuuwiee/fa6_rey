<?php

include("dbconnect.php");

$sql = "SELECT * FROM dogs";
$stmt = $conn->prepare($sql);
$stmt->execute();

$dogs = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>
<head>
<title>Dog Records</title>

<style>

body{
    font-family:Arial;
    background:#ffe4ec;
}

.container{
    width:90%;
    margin:auto;
}

h2{
    text-align:center;
    color:#e91e63;
}

.card{
    background:white;
    border:1px solid #ddd;
    border-radius:10px;
    padding:15px;
    margin-bottom:15px;
    box-shadow:0px 0px 5px lightgray;
}

.card p{
    margin:5px 0;
}

</style>

</head>
<body>

<?php include("menu.php"); ?>

<div class="container">

<h2>All Registered Dogs</h2>

<?php

$count = 1;

foreach($dogs as $dog)
{
    echo "
    <div class='card'>

        <h3>Dog $count</h3>

        <p><b>Name:</b> {$dog['d_name']}</p>
        <p><b>Breed:</b> {$dog['d_breed']}</p>
        <p><b>Age:</b> {$dog['d_age']}</p>
        <p><b>Address:</b> {$dog['d_add']}</p>
        <p><b>Color:</b> {$dog['d_color']}</p>
        <p><b>Height:</b> {$dog['d_height']}</p>
        <p><b>Weight:</b> {$dog['d_weight']}</p>

    </div>
    ";

    $count++;
}

?>

</div>

</body>
</html>