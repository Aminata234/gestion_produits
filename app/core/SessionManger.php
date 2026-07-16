<?php

define("KEY_PRODUCTS","produits");
define("KEY_CATEGORIE","categories");
function getData(string $key):mixed{
    return $_SESSION[$key]?? null;
}

function saveData(mixed $value,string $key){
    $_SESSION[$key]=$value;

}

function startSession(){
    if(session_status()=== PHP_SESSION_NONE){
        session_start();
    }

}


function initData(){
$_SESSION[KEY_PRODUCTS]=[   0=>['libelle'=>'Huile','prix'=>1000,'quantite'=>25,'id'=>1,'catId'=>1],
                            1=>['libelle'=>'Sucre','prix'=>600,'quantite'=>50,'id'=>2,'catId'=>1],
                            2=>['libelle'=>'Savon','prix'=>300,'quantite'=>25,'id'=>3,'catId'=>2],
                            3=>['libelle'=>'Lait de corps','prix'=>1600,'quantite'=>50,'catId'=>2]
                                                   
];

$_SESSION[KEY_CATEGORIE]=[ 0=>['libelle'=>"Alimentaire","id"=>1],
                           1=>['libelle'=>"Hygyene","id"=>2]

];

                
}