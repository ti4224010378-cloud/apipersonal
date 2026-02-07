<?php
// ===============================
// Capa de Procesos: Lógica del servicio
// ===============================

$juego = "Red Dead Redemption";

$apiUrl = "https://api.rawg.io/api/games?key=a93df72281ad42c78828959a9e7225f6&search=red+dead+redemtion";

$response = file_get_contents($apiUrl);
$data = json_decode($response, true);

// Tomamos el primer resultado
$game = $data['results'][0];

// ===============================
// Capa de Acceso: Presentación
// ===============================
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mashup SOA - Videojuegos</title>
    <style>
        body { 
            font-family: Arial; 
            background: #ec96c2ff; 
            text-align: center; 
        }
        .card { 
            background: white; 
            padding: 20px; 
            border-radius: 8px; 
            display: inline-block; 
            margin-top: 50px; 
            box-shadow: 0 2px 10px rgba(170, 103, 237, 0.45); 
            width: 400px;
        }
        img {
            width: 100%;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="card">
    <h1>Servicio de Videojuegos 5B</h1>
    <img src="<?php echo $game['background_image']; ?>" alt="Portada del juego">

    <p><strong>Juego:</strong> <?php echo $game['name']; ?></p>
    <p><strong>Fecha de lanzamiento:</strong> <?php echo $game['released']; ?></p>
    <p><strong>Rating:</strong> <?php echo $game['rating']; ?> / 5</p>
    <p><strong>Metacritic:</strong> <?php echo $game['metacritic']; ?></p>

    <p><strong>Plataformas:</strong>
        <?php
        foreach ($game['platforms'] as $p) {
            echo $p['platform']['name'] . " ";
        }
        ?>
    </p>

</div>

</body>
</html>
