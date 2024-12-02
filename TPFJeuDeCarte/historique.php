<?php
    require_once("action/HistoriqueAction.php");

    $action = new HistoriqueAction();
    $data = $action->execute();

    echo json_encode(["status" => "success"]);
