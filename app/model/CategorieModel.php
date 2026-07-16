<?php

function getAllCategories():array{
    return getData(KEY_CATEGORIE);
}

function getCategorieByID(int $id):array | null{
    $categories = getData(KEY_CATEGORIE);
    foreach ($categories as $categorie) {
        if($categorie["id"] === $id){
            return $categorie;
        }
    }
    return null;
}