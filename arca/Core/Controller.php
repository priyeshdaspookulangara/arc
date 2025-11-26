<?php
namespace App\Core;

class Controller {
    protected function loadModel($model) {
        $modelClass = "App\\Modules\\" . $model . "Model";
        return new $modelClass();
    }
}
?>