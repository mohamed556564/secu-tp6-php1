<?php
// tableau asscociatif vu slide 64
$serveurs = [
    "api-01" => ["cpu" => 45, "ram" => 60, "status" => "1"],
    "api-02" => ["cpu" => 92, "ram" => 78, "status" => "1"],
    "db-prod" => ["cpu" => 70, "ram" => 95, "status" => "1"],
    "web-01" => ["cpu" => 30, "ram" => 40, "status" => "1"],
    "web-02" => ["cpu" => 55, "ram" => 65, "status" => "0"],
    "cache-01" => ["cpu" => 88, "ram" => 92, "status" => "1"]
];

// les operateurs vu slide 66 du cours ,les conditions vu slide 67 et les boucles slide 69
//les fonction vu slide 71
function score($cpu, $ram)
{
    return 100 - (($cpu + $ram) / 2); // Calcul du score basé sur la moyenne de l'utilisation CPU et RAM
}
function couleurStatus($cpu, $ram, $status)
{
    $score = score($cpu, $ram); // Utilisation de la fonction score
    if ($status == "0") {
        return "RGB(200,200,200)"; // Gris si le serveur est hors service
    } elseif ($cpu > 85 || $ram > 90) {
        return "RGB(255,180,180)"; // Rouge si le serveur est en surcharge
    } elseif ($score >= 50) {
        return "RGB(180,255,180)"; // Vert si le serveur est en bonne santé
    } else {
        return "RGB(255,220,150)"; // orange si le serveur est en état moyen
    }
}
function etat($cpu, $ram)
{
    if ($cpu > 85 || $ram > 90) {
        return "CRITIQUE";
    } elseif (score($cpu, $ram) >= 50) {
        return "OK";
    } else {
        return "ATTENTION";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Exercice 2 - Serveurs</title>
</head>

<body>
    <table id="table2" border="1">
        <thead>
            <tr>
                <th>Serveur</th>
                <th>CPU (%)</th>
                <th>RAM (%)</th>
                <th>Status</th>
                <th>Score</th>
                <th>Etat</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($serveurs as $nom => $infos) {
                $couleur = couleurStatus($infos["cpu"], $infos["ram"], $infos["status"]);
                // echo vu slide 61 du cours
                echo "<tr class='row' style='background-color: $couleur;'>";
                echo "<td class='server'>$nom</td>";
                echo "<td class='cpu'>{$infos['cpu']}</td>";
                echo "<td class='ram'>{$infos['ram']}</td>";

                $texteStatus = ($infos['status'] == "1") ? "online" : "offline";
                echo "<td class='status'>$texteStatus</td>";

                $score = score($infos["cpu"], $infos["ram"]);
                echo "<td class='score'>$score</td>";

                $etat = etat($infos["cpu"], $infos["ram"]);
                echo "<td class='etat'>$etat</td>";
                echo "</tr>";
            }
            ?>

        </tbody>
    </table>
    <?php
    echo "<h1>Resume</h1>";
    $nbOnline = 0;
    $scoreMoyen = 0;
    foreach ($serveurs as $nom => $infos) {
        if ($infos["status"] == "1") {
            $nbOnline++; // Équivalent à $nbOnline = $nbOnline + 1;
        }
        $scoreMoyen += score($infos["cpu"], $infos["ram"]);
    }
    echo "<p>serveurs online:<span id='total_online_servers'> $nbOnline </span></p>";
    echo "<p>Score moyen: <span id='moy_score'>" . ($scoreMoyen / count($serveurs)) . "</span></p>";
    
    // voir slide 65 du cours pour l'utilisation de array_map et array_search
    $scores = array_map(fn($infos) => score($infos["cpu"], $infos["ram"]), $serveurs);
    $meilleurServeur = array_search(max($scores), $scores);

    echo "<p>Meilleur serveur:<span id='best_server'>$meilleurServeur</span></p>";
    ?>