<?php
include("config.php");

$select = $db->prepare('SELECT * FROM students');
$select -> execute();
$students = $select->fetchAll(PDO::FETCH_ASSOC);


?>
<?php




session_start();
if (!isset($_SESSION["cin"]) || !isset($_SESSION["pass"])) {

    header('Location:login.php');

} else {
    ?>
<?php

    $code = isset($_POST["code"]) ? $_POST["code"] : "";
    $nom = isset($_POST["nom"]) ? $_POST["nom"] : "";
    $prenom = isset($_POST["prenom"]) ? $_POST["prenom"] : "";
    $filiere = isset($_POST["filiere"]) ? $_POST["filiere"] : "";
    $note = isset($_POST["note"]) ? $_POST["note"] : "";

    ?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>LIST</title>
        <style>
            .p {
                margin-bottom: 0px;
                position: fixed;
            }

            body {
                background-color: mintcream;
                position: relative;
                margin: 0;
            }

            table {
                border-color: burlywood;
                border: solid;
            }
            td {
                background-color: #CCCCFF;
                color: black;
                height: 50px;
                text-transform: uppercase;
            }
        </style>
    </head>

    <body>
        <?php
        include ("header.php");
        ?>
        <?php
        include ("footer.php");
        ?>
        <section>
            <h1 style="margin-left: 535px;
    margin-top: 50px;">STUDENTS LIST</h1>
            <table style="width : 900px;margin : auto ;">
             <tr><th>CODE</th><th>NOM</th><th>PRENOM</th><th>FILIERE</th><th>NOTE</th></tr>
                <?php
                        foreach ($students as $student){
                ?>
                <tr>
                    <td><?=$student['code']?></td>
                    <td><?=$student['nom']?></td>
                    <td><?=$student['prenom']?></td>
                    <td><?=$student['filiere']?></td>
                    <td><?=$student['note']?></td>
                </tr>
                <?php } ?>
<?php
$select1 = $db->prepare('SELECT * FROM students WHERE filiere="INFORMATIQUE" and note > 10');
$select1 -> execute();
$students1 = $select1->fetchAll(PDO::FETCH_ASSOC);
?>
            <table style="width : 900px;margin : auto ;">
            <h1 style="margin-left: 475px; margin-top: 50px;">IT ADMIT STUDENTS LIST</h1>
             <tr><th>CODE</th><th>NOM</th><th>PRENOM</th><th>FILIERE</th><th>NOTE</th></tr>
                    <?php
                    foreach ($students1 as $student1){
                    ?>
                    <td><?=$student1['code']?></td>
                    <td><?=$student1['nom']?></td>
                    <td><?=$student1['prenom']?></td>
                    <td><?=$student1['filiere']?></td>
                    <td><?=$student1['note']?></td>
                </tr>
                     <?php } ?>
                     <?php
$select2 = $db->prepare('SELECT * FROM students WHERE filiere="MANAGEMENT" and note > 10');
$select2 -> execute();
$students2 = $select2->fetchAll(PDO::FETCH_ASSOC);
?>
            <table style="width : 900px;margin : auto ;">
            <h1 style="margin-left: 395px; margin-top: 50px;">MANAGEMENT ADMIT STUDENTS LIST</h1>
             <tr><th>CODE</th><th>NOM</th><th>PRENOM</th><th>FILIERE</th><th>NOTE</th></tr>
                    <?php
                    foreach ($students2 as $student2){
                    ?>
                    <td><?=$student2['code']?></td>
                    <td><?=$student2['nom']?></td>
                    <td><?=$student2['prenom']?></td>
                    <td><?=$student2['filiere']?></td>
                    <td><?=$student2['note']?></td>
                </tr>
                     <?php } ?>
        </section>
    </body>

    </html>
    <?php
}
?>