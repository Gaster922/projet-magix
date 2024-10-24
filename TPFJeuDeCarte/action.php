<?php
    require_once("action/AjaxActionPartie.php");

    $action = new AjaxActionPartie();
    $data = $action->execute();

    echo json_encode($data["result"]);