<?php

// Affiche uniquement les disponibilités ouvertes (now entre dateheureDebut et dateheureFin)
// Variables attendues : $dispos (array), $map (idArticle => nom)

$now = time();
$open = [];
$map = isset($map) && is_array($map) ? $map : [];

// Vérification des données
if (!empty($dispos) && is_array($dispos)) {

    foreach ($dispos as $d) {

        // Vérifier la présence des dates
        if (empty($d['dateheureDebut']) || empty($d['dateheureFin'])) {
            continue; // lignes invalides : on les ignore proprement
        }

        // Conversion des dates
        $deb = strtotime($d['dateheureDebut']);
        $fin = strtotime($d['dateheureFin']);

        // Si conversion échoue, on ignore la ligne
        if ($deb === false || $fin === false) {
            continue;
        }

        // On garde uniquement les disponibilités "ouvertes"
        if ($deb <= $now && $fin >= $now) {
            $open[] = $d;
        }
    }
}
?>
<h2>Disponibilités ouvertes maintenant</h2>

<?php if (empty($open)): ?>
    <p>Aucune disponibilité ouverte actuellement.</p>
<?php else: ?>
    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>Article</th>
                <th>Début</th>
                <th>Fin</th>
                <th>Quantité max</th>
                <th>Réserver</th>
            </tr>
        </thead>
        <tbody>

        <?php foreach ($open as $d): ?>
            <?php
                // Remplacement de l'opérateur '??' pour compatibilité PHP < 7
                $aid = isset($d['idArticle']) ? $d['idArticle'] : null;

                // Trouver le nom de l'article
                if ($aid && isset($map[$aid])) {
                    $name = $map[$aid];
                } elseif (isset($d['nom'])) {
                    $name = $d['nom'];
                } else {
                    $name = 'Article inconnu';
                }
            ?>
            <tr>
                <td><?= htmlspecialchars($name) ?></td>
                <td><?= htmlspecialchars($d['dateheureDebut']) ?></td>
                <td><?= htmlspecialchars($d['dateheureFin']) ?></td>
                <td><?= isset($d['quantiteMax']) ? (int)$d['quantiteMax'] : 0 ?></td>
                // ...existing code...

                <td>
                    <?php if ($aid): ?>
                        <a href="index.php?controleur=commande&action=reserver&article_id=<?= (int)$aid ?>">
                            Réserver
                        </a>
                    <?php else: ?>
                        —
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>

        </tbody>
    </table>
<?php endif; ?>