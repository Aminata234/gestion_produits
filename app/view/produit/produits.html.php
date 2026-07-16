<?php 
$products=$products??[];
$categories=$categories??[];
$errors = getData('errors');

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .container{display:flex; flex-direction: column;}
        .header{}
        .tableau-produit{ width: 50vw; height: 80vh;}
        tr{border: 1px solid;}
        td{text-align: center}
        select{padding: 2px;}
        .main{display: flex; gap: 20px;}
    </style>
</head>
<body>

    <div class="container">
        <div class="header">
            <form action="http://localhost:8001/produits/list">
                <label for="Categories">Categories</label>
                    <?php require dirname(__DIR__)."/../view/produit/select.categorie.html.php" ?>
                <button type="submit">OK</button>
            </form>
        </div>
        <div class="main">
            <div class="tableau-produit">
                <table border="1px" width="100%">
                    <thead>
                        <tr style="border=1px solid" border-collapse="2px">
                            <th>libelle</th>
                            <th>prix</th>
                            <th>qte</th>
                            <th>categorie</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($products as $product):?>
                        <tr>
                            <td><?=$product['libelle'] ?></td>
                            <td><?=$product['prix'] ?></td>
                            <td><?=$product['quantite'] ?></td>
                            <td><?=$product['catId'] ?></td>
                        </tr>
                         <?php endforeach?>
                    </tbody>
                </table>
            </div>
            <div class="ajouter-produit" width="100%">
                <form action="http://localhost:8001/produit/save" method="POST">
                    <div>
                        <label for="libele">libele</label>
                        <input type="text" name="libele">
                    </div>
                    <div>
                        <label for="prix">prix</label>
                        <input type="text" name="prix">
                    </div>
                    <div>
                        <label for="qteStock">qteStock</label>
                        <input type="text" name="qteStock">
                    </div>
                    <div>
                        <label for="categories">categorie</label>
                        <?php require dirname(__DIR__)."/../view/produit/select.categorie.html.php" ?>
                    </div>
                    <button type="submit">Enregistre</button>
                    <?php foreach($errors as $error) :?>
                    <p><?= $error ?></p>
                    <?php endforeach?>
                </form>
            </div>
        </div>
        <div >
            
        </div>
    </div>
</body>
</html>