<?php
// tableau asscociatif vu slide 64
$etudiantsNote = [
    "JOHN"=> "9",
    "BOB"=> "15.5",
    "RAYANE"=> "7",
    "ROSIE"=> "13",
];

// 
function estAdmissible($note) {
    return $note>=10;
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 1 - Étudiants Notes</title>
</head>
<body>
    <table id="table1" border="1">
    <thead>
        <tr>
            <th>Étudiant</th>
            <th>Note</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // Boucle foreach pour parcourir le tableau associatif (voir slide 69 du cours)
        foreach ($etudiantsNote as $nom => $note) {
            // Appel de la fonction d'admissibilité (voir slide 71 du cours)
            if (estAdmissible($note)) {
                $couleur = "RGB(136,248,136)"; // Vert si admissible
            } else {
                $couleur = "RGB(251,173,173)"; // Rouge sinon
            }

            // Génération de la ligne HTML avec le style inline et les classes demandées
            echo "<tr class='row' style='background-color: $couleur;'>";
            echo "<td class='etud'>$nom</td>";
            echo "<td class='note'>$note</td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</body>
</html>