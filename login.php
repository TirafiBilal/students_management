" <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN</title>
    <style>
        body {
            background-image: url(img3.jpg);
            background-repeat:no-repeat ;
            background-size: 1320px 655px;
        }

        input {
            background-color: 	#E0E0E0;
            text-decoration: none;
            border-style: solid;
            border-color: rgba(0, 0, 0, 0.25);
            margin-left: 15px;
            font-size:large;
            border-radius: 15px;
        }

        input:hover {
            background-color: 	#F5F5F5;
        }

        input:focus {
            background-color: mintcream;
        }

        button:hover {
            transition: 350ms;
            background-color: gainsboro;
            color: black;
        }

        button {
            background-color:grey;
            width: 150px;
            height: 41px;
            margin-left: 150px;
            text-decoration: none;
            box-shadow: none;
            border: solid;
            border-color: #A0A0A0;
            border-radius: 15px;
            color: gainsboro;
            font-family: sans-serif;
            font-style: bold;
            font-size: large;
        }
        label {
            margin-left: 15px;
            color: gainsboro;
        }

        h1 {
            width: 150px;
            margin: auto;
            margin-top: 50px;
            font-family: sans-serif;
            color: gainsboro;
        }

        .container {
            padding-top: 5px;
            padding-bottom: 50px;
            width: 650px;
            margin: auto;
            margin-top: 145px;
            border-radius: 15px;
        }
        .welcome{
            position: absolute;
            display: flex;
            left: 100px;
            top: 51px;
        }
    </style>
</head>

<body>
    <h1 class="welcome">WELCOME</h1>
    <div class="container">
        <h1>LOG IN</h1>
        <form action="connexion.php" method="POST" style="width : 500px;margin : auto; margin-top:50px;">
            <label for="cin">CIN</label><br>
            <input type="text" name="cin" id="cin" style="width : 450px;height : 35px" value="<?php if(isset($_COOKIE["cin"])) echo $_COOKIE["cin"] ;?>"  required><br>
            <label for="pass">password</label><br>
            <input type="password" name="pass" id="pass" style="width : 450px;height : 35px" value="<?php if(isset($_COOKIE["password"])) echo $_COOKIE["password"] ;?>" required><br>
            <input type="checkbox" name="remember" id="remember">
            <label for="remember">REMEMBER ME</label>
            <button type="submit" name="sub" style="margin-top : 10px;">LOG IN</button><br>
        </form>
    </div>
</body>



</html>