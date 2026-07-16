<select name="categories" id="">
    <option value="0">All</option>
    <?php foreach($categories as $categorie):?>
    <option value="<?=$categorie['id'] ?>"><?=$categorie['libelle'] ?></option>
    <?php endforeach?>
</select>