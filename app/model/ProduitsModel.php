<?php
function getProduitsByIdCategorie(int $idCat):array{
    $produits = getData(KEY_PRODUCTS);
    $produitsTrouve = [];
    foreach ($produits as $key => $produit) {
        if($produit["catId"] === $idCat){
            $produitsTrouve[]=$produit;
        }
    }
    return $produitsTrouve;
}



function lastID():int{
    $produits = getData(KEY_PRODUCTS);
    $maxID = $produits[0]["id"];
    foreach($produits as $produit){
        if($produit["id"]>$maxID)
            {
                $maxID = $produit["id"];
            }
    }
    return $maxID;
}

function saveProduit(array $newProduit):void{
    $produits = getData(KEY_PRODUCTS);
    $newProduit['id']=lastID()+1;
    array_push($produits,$newProduit);
    saveData($produits,KEY_PRODUCTS);
}

function getAllProduits():array{
    return getData(KEY_PRODUCTS);
}



