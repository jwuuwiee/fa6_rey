<?php

include("dbconnect.php");

$message = "";

if(isset($_POST['save']))
{
    $name = $_POST['name'];
    $breed = $_POST['breed'];
    $age = $_POST['age'];
    $address = $_POST['address'];
    $color = $_POST['color'];
    $height = $_POST['height'];
    $weight = $_POST['weight'];

    $sql = "INSERT INTO dogs
            (d_name,d_breed,d_age,d_add,d_color,d_height,d_weight)
            VALUES
            (:name,:breed,:age,:address,:color,:height,:weight)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ':name'=>$name,
        ':breed'=>$breed,
        ':age'=>$age,
        ':address'=>$address,
        ':color'=>$color,
        ':height'=>$height,
        ':weight'=>$weight
    ]);

    $message = "Dog information saved successfully!";
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Dog Register</title>

<style>

body{
    font-family:Arial;
    background:#ffe4ec;
}

.container{
    width:400px;
    margin:30px auto;
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0px 0px 10px lightgray;
}

h2{
    text-align:center;
    color:#e91e63;
}

label{
    display:block;
    margin-top:10px;
}

input{
    width:100%;
    padding:8px;
    margin-top:5px;
    border:1px solid #ccc;
}

button{
    width:100%;
    margin-top:15px;
    padding:10px;
    background:#f48fb1;
    color:white;
    border:none;
    cursor:pointer;
}

button:hover{
    background:#ec407a;
}

.success{
    text-align:center;
    color:green;
    font-weight:bold;
}

</style>

</head>
<body>

<?php include("menu.php"); ?>

<div class="container">

<h2>Dog Information</h2>

<?php
if($message != "")
{
    echo "<p class='success'>$message</p>";
}
?>

<form method="POST">

<label>Name</label>
<input type="text" name="name" required>

<label>Breed</label>
<input type="text" name="breed" required>

<label>Age</label>
<input type="text" name="age" required>

<label>Address</label>
<input type="text" name="address" required>

<label>Color</label>
<input type="text" name="color" required>

<label>Height</label>
<input type="text" name="height" required>

<label>Weight</label>
<input type="text" name="weight" required>

<button type="submit" name="save">
Save Dog
</button>

</form>

</div>

</body>
</html>