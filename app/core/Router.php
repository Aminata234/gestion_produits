<?php

function getRoutes(){
    return $Routes=[
      ['POST','/produit/save','ProduitsController.php','enregistrerProduit'],
      ['GET','/produits/list','ProduitsController.php','listerProduit'],

    ];
}


function dispatch($uri){
    if($uri==='/'){

        header('Location:http://localhost:8001/produits/list');
        exit;
    }
    $routes=getRoutes();
    foreach($routes as $route){
        [$methodUri,$routeUri,$controllerFile,$action]=$route;
        if($uri===$routeUri){

        if(file_exists(dirname(__DIR__)."/controller/$controllerFile")){
            require_once dirname(__DIR__)."/controller/$controllerFile";
            if(function_exists($action)){

                $action() ;

            }
        }
               return;

        }
      
    }
       
            echo'page not found';
            http_response_code(404);
            
        
}