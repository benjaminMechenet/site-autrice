<?php

/** 
 * Affichage de la partie monitoring : liste des articles avec les infos pour chacun. 
 */
?>

<div class="flex flex-row justify-content-between align-items-center">
    <h2 class="w-auto">Monitoring des articles</h2>
    <a class="submit w-auto" href="index.php?action=admin">Accéder à l'édition des articles</a>
</div>

<div class="adminMonitoring">
    <table>
        <thead>
            <tr>
                <?php
                $sort = $_GET['sort'] ?? 'title';
                $order = $_GET['order'] ?? 'asc';
                ?>
                <th>
                    <a href="?action=monitoring&sort=title&order=<?= ($sort === 'title' && $order === 'asc') ? 'desc' : 'asc' ?>">
                        Titre de l'article
                        <?php if ($sort === 'title'): ?>
                            <?= $order === 'asc' ? '▲' : '▼' ?>
                        <?php else: ?> -
                        <?php endif; ?>
                    </a>
                </th>
                <th>
                    <a href="?action=monitoring&sort=view&order=<?= ($sort === 'view' && $order === 'asc') ? 'desc' : 'asc' ?>">
                        Nombre de vues
                        <?php if ($sort === 'view'): ?>
                            <?= $order === 'asc' ? '▲' : '▼' ?>
                        <?php else: ?> -
                        <?php endif; ?>
                    </a>
                </th>
                <th>
                    <a href="?action=monitoring&sort=commentNumber&order=<?= ($sort === 'commentNumber' && $order === 'asc') ? 'desc' : 'asc' ?>">
                        Nombre de commentaires
                        <?php if ($sort === 'commentNumber'): ?>
                            <?= $order === 'asc' ? '▲' : '▼' ?>
                        <?php else: ?> -
                        <?php endif; ?>
                    </a>
                </th>
                <th>
                    <a href="?action=monitoring&sort=dateCreation&order=<?= ($sort === 'dateCreation' && $order === 'asc') ? 'desc' : 'asc' ?>">
                        Date de publication
                        <?php if ($sort === 'dateCreation'): ?>
                            <?= $order === 'asc' ? '▲' : '▼' ?>
                        <?php else: ?> -
                        <?php endif; ?>
                    </a>
                </th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($articles as $article) { ?>
                <tr>
                    <td><?= $article->getTitle() ?></td>
                    <td><?= $article->getView() ?></td>
                    <td><?= $article->getCommentNumber() ?></td>
                    <td><?= Utils::convertDateToFrenchFormat($article->getDateCreation()) ?></td>
                    <td><a class="submit" href="index.php?action=moderateComment&id=<?= $article->getId() ?>">Modérer les commentaires</a></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>