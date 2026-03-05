<?php
require __DIR__ . '/autoload.php';

$locatie = new Locatie();
$locaties = $locatie->getReserveringenPerZaal();
?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <title>Locaties & Reserveringen</title>
    <link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

</head>
<?php include 'header.php'; ?>

<body class="LocatieBody">




<div class="map-container">
    <div id="map" style="height: 500px; width: 100%;"></div>
  </div>

    <div id="HL_container">

        <h2 id="HL_title">Reserveringen per Zaal</h2>

        <table id="HL_table">
            <tr>
                <th class="HL_col_zaal">Zaal</th>
                <th class="HL_col_reserveringen">Aantal Reserveringen</th>
            </tr>

            <?php foreach ($locaties as $zaal): ?>
                <tr class="HL_row">
                    <td class="HL_cell_zaal"><?= htmlspecialchars($zaal['zaal_naam']) ?></td>
                    <td class="HL_cell_reserveringen"><?= $zaal['totaal_reserveringen'] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

    </div>

    <script src="JavaScript/map.js"></script>
    <?php include 'footer.php'; ?>

</body>

</html>