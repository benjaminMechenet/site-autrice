<?php

/** 
 * Affichage de la partie admin : liste des commentaires d'un article avec un bouton "supprimer" pour chacun. 
 */
?>

<div class="flex flex-row justify-content-between align-items-center">
    <h2 class="w-auto">Modération des commentaires</h2>
    <a class="submit w-auto" href="index.php?action=admin">Revenir à l'édition des articles</a>
</div>

<div class="adminMonitoring">
    <table>
        <thead>
            <tr>
                <th>Auteur</th>
                <th>Contenu du commentaire</th>
                <th>Date de publication</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($comments as $comment) { ?>
                <tr>
                    <td><?= $comment->getPseudo() ?></td>
                    <td><?= $comment->getContent() ?></td>
                    <td><?= Utils::convertDateToFrenchFormat($comment->getDateCreation()) ?></td>
                    <td>
                        <a class="submit" href="index.php?action=deleteComment&id=<?= $comment->getId() ?>" <?= Utils::askConfirmation("Êtes-vous sûr de vouloir supprimer ce commentaire ?") ?>>Supprimer</a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>