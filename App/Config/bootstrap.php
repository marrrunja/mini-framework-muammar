<?php


session_start();

require_once __DIR__ .'/Config.php';
require_once __DIR__ .'/helpers.php';
require_once __DIR__ . '/../Config/Session.php';
require_once __DIR__ .'/View.php';
require_once __DIR__ .'/../Database/Database.php';
require_once __DIR__ .'/../Middleware/Middleware.php';
require_once __DIR__ . '/../Models/Interfaces/CRUD/Readable.php';
require_once __DIR__ .'/../Models/Interfaces/CRUD/Insertable.php';
require_once __DIR__ .'/../Models/Interfaces/CRUD/Updateable.php';
require_once __DIR__ .'/../Models/Interfaces/CRUD/Deleteable.php';
require_once __DIR__ .'/../Models/Model.php';
require_once __DIR__ .'/../Models/User.php';
require_once __DIR__ .'/../Services/UserService.php';







