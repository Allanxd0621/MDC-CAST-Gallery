<?php 

session_start();
$error = false;
$boboMessage = '';

$arrayko = [

'name' ,
'password'

];

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    foreach($arrayko as $info){

        if(empty($_POST[$info])){

            $error = true;
            $boboMessage = 'hoy nalimtan nimo ang ' . $info;
            

        } else if(!$error){
            $_SESSION['name'] = $_POST['name'];
            $_SESSION['password'] = $_POST['password'];

            header('location: home.php');
            exit();
        }

    }

}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BSIT2 SEC1 Gallary shitpost</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <h1 class="logo">Manalo Tech</h1>
    <div class="body">
        
        <form method="POST">

        <h1>Welcome Nimal</h1>
        <div class="img">
            <img src="EMO_094.gif" alt="">
        </div>
            <label for="name">Imong ngan</label>
            <input type="text" name="name" placeholder="name">
            <br>
            <label for="password">Sag unsa ayra kalimti</label>
            <input type="password" name="password" placeholder="password">
            <br>
            <br>
            <button type="submit">Submit</button>
            <p><?php echo $boboMessage; ?></p>

        </form>
    </div>


</body>
</html>