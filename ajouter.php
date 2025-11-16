<?php
include("config.php");

?>
<?php

session_start();
if (!isset($_SESSION["cin"]) || !isset($_SESSION["pass"])) {

    header('Location:login.php');

} else {
    ?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>ADD</title>
        <style>
            h3{
                text-transform: uppercase;
                text-decoration: none;
                font-size: 45px;
                text-align: center;
                margin-top: 150px;
                letter-spacing:1px ;
            }
        body{
            background-image: url(img2.jpg);
            }
        h1,form{
            text-align: center;
        }
        h1{
            border: solid;
            border-color: gray;
            border-radius: 11px;
            margin-left: 350px;
            margin-right: 350px;
        }
        form{
            width:500px ;
            float: right;
            margin-right: 111px;
            border: solid;
            border-color: grey;
            border-radius: 17px;
            margin-top: 45px;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1),rgba(255, 255, 255, 0));
            padding: 15px;
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }
        input{
            width: 355px;
            height: 33px;
            background-color: #E0E0E0;
            border: dashed;
            border-color: gray;
            margin-top: 9px;
            margin-bottom: 9px;
        }
        button{
            width: 179px;
            background-color: #CCCCFF;
            border: solid;
            border-color: gray;
            height: 29px;
        }
        button:hover{
            transition: 350ms;
            background-color: grey;
        }
        input:hover {
            background-color: lightgray;
        }

        input:focus {
            background-color: mintcream;
        }
        </style>
    </head>

    <body>
        <?php include ("header.php"); ?>
        <?php include ("footer.php"); ?>
        <section>
            <h1 style="margin-top : 50px;">ADD MORE STUDENTS</h1>
            <form action="insert.php" method="POST" >
                <table>
                    <tr>
                        <th><label for="code">code</label></th>
                        <td><input type="text" name="code" id="code" required></td>
                    </tr>
                    <tr>
                        <th><label for="nom">nom</label></th>
                        <td><input type="text" name="nom" id="nom" required></td>
                    </tr>
                    <tr>
                        <th><label for="prenom">prenom</label></th>
                        <td><input type="text" name="prenom" id="prenom" required></td>
                    </tr>
                    <tr>
                        <th><label for="filiere">filiere</label></th>
                        <td><input type="text" name="filiere" id="filiere" required></td>
                    </tr>
                    <tr>
                        <th><label for="note">note</label></th>
                        <td><input type="text" name="note" id="note" required></td>
                    </tr>
                    <tr>
                        <th></th>
                        <td>
                            <button type="reset">Annuler</button>
                            <button type="submit" name="save">Enregitrer</button>
                        </td>
                    </tr>
                </table>
            </form>
            <h3>please enter the student full name<br>his code and filier<br>dont forget his note </h3>
        </section>
    </body>

    </html>
    <?php
}
?>

