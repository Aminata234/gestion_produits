<?php
function required(string $value, string $key, array &$errors,string $msg = "champ obligatoire"):bool{
    if(empty($value)){
        $errors[$key]=$msg;
        return false;
    }
    return true;
}

function unique(string $value, string $key, array $datas, array &$errors, bool $required = true, string $msg = "le champ doit être unique"){
    if($required){
        foreach($datas as $data){
            if($data[$key]==$value){
                $errors[$key] = $msg;
                break;
            }
        }
    }
}

function isPositif(string $value, string $key, array &$errors, string $msg='le champ doit être un nombre et positif'){
    if(!is_numeric($value) || $value < 0){
        $errors[$key] = $msg;
    }
}