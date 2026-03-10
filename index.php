<?php

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/config/database.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

use App\Models\Cat;
use App\Controllers\CatsController;
use Bramus\Router\Router;  

$router = new Router();
$db = getConnection();
$catModel = new Cat($db);
$controller = new CatsController($catModel);

$router->get('/cats', function () use ($controller) {
    $controller->index();
});
$router->get('/cats/(\d+)', function ($id) use ($controller) {
    $controller->show($id);
});
$router->post('/cats', function () use ($controller){
    $controller->store();
});
$router->put('/cats/(\d+)', function ($id) use ($controller) {
    $controller->update($id);
});
$router->patch('/cats/(\d+)', function ($id) use ($controller) {
    $controller->update($id);
});
$router->delete('/cats/(\d+)', function ($id) use ($controller){
    $controller->destroy($id);
});


$router->run();
