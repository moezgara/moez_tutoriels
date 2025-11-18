<?php
require "./config/database.php";
require "./controllers/TutorialController.php";

$db = (new Database())->connect();
$controller = new TutorialController($db);

$action = $_GET["action"] ?? "index";

switch ($action) {
    case "show":
        $controller->show($_GET["id"]);
        break;

    case "adminList":
        $controller->adminList();
        break;

    case "add":
        $controller->create();
        break;

    case "edit":
        $controller->edit($_GET["id"]);
        break;

    case "delete":
        $controller->delete($_GET["id"]);
        break;

    default:
        $controller->index();
        break;
}
