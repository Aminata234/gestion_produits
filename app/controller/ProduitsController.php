<?php
require_once(dirname(__DIR__)."/model/ProduitsModel.php");
require_once(dirname(__DIR__)."/model/CategorieModel.php");
require_once(dirname(__DIR__)."/core/Validator.php");



function enregistrerProduit(){
    $errors=[];
    $libele = trim($_POST['libele'] ?? "");
    $prix = trim($_POST['prix'] ?? 0);
    $qteStock = trim($_POST['qteStock'] ?? 0);
    $categorie = trim($_POST['categories'] ?? 0);
    $requiredResult = required($libele, 'libele', $errors);
    $products=getAllProduits();
    unique( $libele,'libelle', $products , $errors, $requiredResult);
    isPositif($prix, 'prix', $errors);
    isPositif($qteStock, 'qteStock', $errors);
    isPositif($categorie, 'categorie', $errors);
    if(count($errors)==0){
        $newProduct = [
            'libelle'=>$libele,
            'prix'=>$prix,
            'quantite'=>$qteStock,
            'catId'=>$categorie
            ];
        saveProduit($newProduct);
    }else{
        saveData($errors, 'errors');
    }
    header('Location:http://localhost:8001/produits/list');
    exit;
}
function listerProduit(){
    $categorieId=(int)$_GET['categories']?? 0;
    if($categorieId===0){
    $products=getAllProduits();
    // var_dump($products);
    // die;
    }else{
    $products=getProduitsByIdCategorie($categorieId);
    }
    $categories=getAllCategories();
    require_once dirname(__DIR__)."/view/produit/produits.html.php";
}
