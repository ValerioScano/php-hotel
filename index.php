<?php 
$filterparking =$_GET["filterparking"];
$filterstars = $_GET["filterstars"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">


</head>
<body>
    <?php

    $hotels = [

        [
            'name' => 'Hotel Belvedere',
            'description' => 'Hotel Belvedere Descrizione',
            'parking' => true,
            'vote' => 4,
            'distance_to_center' => 10.4
        ],
        [
            'name' => 'Hotel Futuro',
            'description' => 'Hotel Futuro Descrizione',
            'parking' => true,
            'vote' => 2,
            'distance_to_center' => 2
        ],
        [
            'name' => 'Hotel Rivamare',
            'description' => 'Hotel Rivamare Descrizione',
            'parking' => false,
            'vote' => 1,
            'distance_to_center' => 1
        ],
        [
            'name' => 'Hotel Bellavista',
            'description' => 'Hotel Bellavista Descrizione',
            'parking' => false,
            'vote' => 5,
            'distance_to_center' => 5.5
        ],
        [
            'name' => 'Hotel Milano',
            'description' => 'Hotel Milano Descrizione',
            'parking' => true,
            'vote' => 2,
            'distance_to_center' => 50
        ],

    ];

    if ($filterparking == true && $filterstars == false) {
        $hotels = array_filter($hotels, function($hotel) {
            return $hotel["parking"] == true;
        });
        } elseif ($filterparking == false && $filterstars == true) {
        $hotels = array_filter($hotels, function($hotel) {
            return $hotel["vote"] >= 3;
        });} elseif ($filterparking && $filterstars) {
        $hotels = array_filter($hotels, function($hotel) {
            return $hotel["parking"] == true && $hotel["vote"] >= 3;
        });
    }
?>
<header>
    <div class="d-flex justify-content-center p-3 mb-5">
    <h1>Cerca l'hotel che fa per te</h1>
    </div>
</header>

<main>
    <div class="container">
        <row>
            <form action="index.php" method="get">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="filterparking" value="true" id="checkDefault">
                    <label class="form-check-label" for="checkDefault">
                        Parking available
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="filterstars" value="3" id="checkChecked">
                    <label class="form-check-label" for="checkChecked">
                        3+ stars 
                    </label>
                </div>
                <button type="submit" value="submit">Cerca</button>
            </form>
        </row>
    <row>
            <table class="table">
              <thead>
                <tr>
    <?php
            foreach($hotels[0] as $key => $value) {
                echo "<th>$key</th>";
            };
    
    ?>
                </tr>
              </thead>
              
              <tbody>
                <?php
                    foreach($hotels as $hotel) {  
                            echo "<tr>";
                        foreach($hotel as $key=>$value) {
                            echo "<td>$value</td>";
                        }
                            echo "</tr>";
                    }
    
                ?>
              </tbody>
            </table>
        </row>
    </div>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>