<?php
session_start();
?>
<?php
include ("header.php");
?>
<?php
include ("footer.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PROFILE</title>
    <style>
        body {
            background: linear-gradient(145deg, mintcream, lightgray, lightgreen, lightpink, lightblue, lightyellow, #23d5ab);
            animation: color 9s ease-in-out infinite;
            background-size: 500% 500%;
        }

        @keyframes color {
            0% {
                background-position: 0 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0 50%;
            }
        }

        .container {
            width: 500px;
            float: right;
            height: 350px;
            padding: 50px;
            margin-top: 50px;
            margin-right: 103px;
            background: linear-gradient(145deg, #d2001a, #7462ff, #f48e21, #23d5ab);
            background-size: 200% 100%;
            animation: color 12s ease-in-out infinite;
        }

        @keyframes color {
            0% {
                background-position: 0 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0 50%;
            }
        }

        label {
            margin-left: 150px;
        }

        input {
            width: 150px;
            height: 75px;
            margin: 15px 0px 15px 155px;
        }

        #arial {
            height: 31px;
        }


        h2 {
            text-align: center;
            margin-top: 275px;
        }  
        .color {
            background: linear-gradient(45deg, #d2001a, #7462ff, #f48e21, #23d5ab);
            margin-left: 111px;
            padding-top: 55px;
            padding-left: 55px;
            margin-top: 189px;
            width: 355px;
            background-size: 300% 300%;
            animation: color 12s ease-in-out infinite;
        }

        @keyframes color {
            0% {
                background-position: 0 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0 50%;
            }
        }

        button {
            margin-left: 207px;
            border: none;
            margin-top: 35px;
            height: 35px;
        }

        button:hover {
            transition: 355ms;
            background: linear-gradient(#d2001a, #7462ff, #f48e21, #23d5ab);
        }

        select {
            width: 350px;
            height: 35px;
            position: relative;
            display: flex;
            left: 55px;
            top: 15px;
        }
    </style>
</head>

<body>
    <div class="container">
        <form action="cookies.php" method="POST">
            <label for="bgcolor">BACKGROUND COLOR : </label><br><input type="color" name="backgroundcolor" id="bgcolor"
                value="#DCDCDC"><br>
            <label for="bgcolor">TEXT COLOR : </label><br><input type="color" class="arial" name="color" id="color"
                value="#FFFFFF"><br>
            <label for="bgcolor">FONTFAMILY : </label><br>
            <select name="fonts">
                <option value=""></option>
                <option value="franklin">'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif</option>
                <option value="gill">'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif</option>
                <option value="segoe">'Segoe UI', Tahoma, Geneva, Verdana, sans-serif</option>
                <option value="courier">'Courier New', Courier, monospace</option>
                <option value="arial">Arial, Helvetica, sans-serif</option>
                <option value="trebuchet">'Trebuchet MS', 'Lucida Sans Unicode', 'Lucida Grande', 'Lucida Sans', Arial,
                    sans-serif</option>
                <option value="cambria">Cambria, Cochin, Georgia, Times, 'Times New Roman', serif</option>
                <option value="georgia">Georgia, 'Times New Roman', Times, serif</option>
            </select>
            <button type="submit" name="change">APPLY</button>
        </form>
    </div>
    <div class="color">
        CUSTOMISE FOR A BETTER NAVIGATION

    </div>
</body>

</html>