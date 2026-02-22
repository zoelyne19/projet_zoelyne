<h1>Accueil</h1>
<p>Remplir le putin de formulaire en dessus</p>
<a href="index.php?section=form">Aller vers le formulaire</a> <br>

<table>
    <tr>
        <th>ID</th>
        <th>Texte</th>
    </tr>
    <?php foreach ($content as $item): ?>
        <tr>
            <!-- htmlspcialchars() pour proteger contre les injection XSS (les injection de script) -->
            <td><?php echo htmlspecialchars($item['id']); ?></td>
            <td><?php echo htmlspecialchars($item['texte']); ?></td>
            <td><a href="index.php?section=edit&id=<?php echo htmlspecialchars($item['id']); ?>">Modifier</a></td>
            <td><a href="index.php?section=delete&id=<?php echo htmlspecialchars($item['id']); ?>">Supprimer</a></td>
        </tr>
    <?php endforeach; ?>    
</table>

<p>mise a jour ce projet est connecté à un repo github</p>