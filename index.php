<?php
$user = "bilal tirafi";
$pass = "bilal123";
?>
<?php

session_start();

if ($_SESSION["cin"] != $user || $_SESSION["pass"] != $pass) {

    header('Location:login.php');

} else {

    ?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>HOME</title>
        <style>
            #gestion {
                text-align: center;
                margin-top: 75px;
            }

            body {
                background-color: mintcream;
            }
        </style>
    </head>
    <?php
    include ("header.php");
    ?>
    <?php
    include ("footer.php");
    ?>

    <body>
        <section id="gestion">
            <h1>STUDENTS MANAGEMENT</h1>
            <p class="p">Lorem ipsum dolor sit amet consectetur adipisicing elit. Debitis voluptas repellendus error quae ex
                amet, quasi molestias ab illum et totam id quia placeat sint inventore expedita laboriosam nulla doloribus.
                Lorem, ipsum dolor sit amet consectetur adipisicing elit. Ea, necessitatibus soluta voluptatem reprehenderit
                ad dolore, temporibus voluptas tempore fugiat repellendus modi, velit obcaecati totam aut nobis cupiditate
                impedit quam optio?
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Inventore dolores nostrum explicabo ducimus minima
                eum praesentium aliquam, dolor aperiam molestias recusandae saepe quo adipisci velit? Voluptatum explicabo
                molestiae velit excepturi!
                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Officia nobis voluptatem iusto saepe facere
                repudiandae neque numquam enim magnam, delectus quas ab id asperiores rem optio, nulla blanditiis officiis
                expedita?
                Lorem ipsum dolor, sit amet consectetur adipisicing elit. Iure totam dicta corporis labore officia hic
                earum! Consequuntur tempora consequatur nam nulla, facere dolore excepturi eos vero molestiae illo similique
                sit?
                Lorem ipsum dolor sit, amet consectetur adipisicing elit. Asperiores veritatis in veniam eveniet, unde cum
                deleniti quibusdam architecto dolorum ullam suscipit, animi aperiam enim odit voluptatum nam adipisci
                mollitia perferendis.
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Non adipisci culpa cupiditate eaque perspiciatis
                iure esse vero amet nisi dicta sint magni nihil voluptatum sequi, temporibus unde, tempora incidunt
                deserunt!
                Lorem ipsum dolor sit amet consectetur adipisicing elit. Vero repudiandae aut, reiciendis ea voluptate
                omnis. Iure alias consequuntur fugiat voluptates reiciendis at necessitatibus illo, delectus voluptas
                aspernatur eum rerum quae.
            </p>
        </section>


    </body>

    </html>
    <?php
}
?>