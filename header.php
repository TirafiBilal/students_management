<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            margin: 0px;
            margin-top: -17px;
        }
        div{
            background-color: <?php if(isset($_POST['change'])){ echo $_POST['backgroundcolor'] ;}else{echo "gainsboro";} ?>;
            height: 75px;
            padding-top: 35px;
            box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.25 ) ;
        }
        ul li{
            display: inline;
            padding-left: 135px;
        }
        #pro{
            margin-left: -131px;
            margin-right: 265px;
            text-transform: uppercase;
        }
        a{
            text-decoration: none;
            color: <?php if(isset($_POST['change'])){ echo $_POST['color'] ;}else{echo "white";} ?>;
            border: solid;
            border-color: <?php if(isset($_POST['change'])){ echo $_POST['color'] ;}else{echo "white";} ?>;
            padding: 5px;
            border-radius: 15px;
            font-family: <?php if(isset($_POST['change'])){ echo $_POST['fonts'] ;}else{echo "";} ?>;
        }
        a:hover{
            color: rgba(0, 0, 0, 0.25 ) ;
            border-color: rgba(0, 0, 0, 0.25 );
            transition: 355ms;
            padding: 7px;   
        }
    </style>
</head>
<body>
    <header>
        <div class="head">
            <ul>
                <li><a href="cookies.php" id="pro"><?php echo $_SESSION["cin"]; ?></a></li>
                <li><a href="index.php">HOME</a></li>
                <li><a href="liste.php">LIST</a></li>
                <li><a href="ajouter.php">ADD</a></li>
                <li><a href="logout.php">LOGOUT</a></li>
            </ul>
        </div>
    </header>
</body>
</html>