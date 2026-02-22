<table>
    <form action="index.php?section=edit&id=<?php echo $contentById['id']?>" method="post">
        <td><label for="name">Texte : </label></td>
        <td><input type="text" name="texte" required value="<?php echo $contentById['texte']; ?>"></td>
        <td><input type="submit" value="Envoyer" ></td>
</table>  