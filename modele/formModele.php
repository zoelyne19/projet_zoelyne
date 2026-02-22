<?php
function addContent($texte)
{
    global $bdd;

    $req = $bdd->prepare("INSERT INTO test (texte) VALUES (:texte)");
    $req->execute([
            'texte' => $texte
        ]);
}

function getContent()
{
    global $bdd;

    $req = $bdd->prepare("SELECT * FROM test");
    $req->execute();
    $content = $req->fetchAll();

    return $content;
}

function getContentById($id)
{
    global $bdd;

    $req = $bdd->prepare("SELECT * FROM test WHERE id = :id");
    $req->execute([
            'id' => $id
        ]);
    $content = $req->fetch();

    return $content;
}

function editContent($id, $contenu){
    global $bdd;

    $req = $bdd->prepare("UPDATE test SET texte = :texte WHERE id = :id");
    $req->execute([
        'id' => $id,
        'texte' => $contenu
    ]);
}

function deleteContent($id){
    global $bdd;

    $req = $bdd->prepare("DELETE FROM test WHERE id = :id");
    $req->execute([
        'id' => $id
    ]);
}

?>