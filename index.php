<?php
require_once 'assets/vendor/autoload.php';
include_once 'helpers/general.helper.php';

use Dotenv\Dotenv;
$dotenv = Dotenv::createImmutable(__DIR__ . '');
$dotenv->load();

require_once 'controller/template.controller.php';
require_once 'controller/general.controller.php';
require_once 'controller/user.controller.php';
require_once 'controller/action.controller.php';
require_once 'controller/sending.controller.php';

require_once 'model/general.model.php';
require_once 'model/routes.php';

require_once 'services/mailer.php';

$template = new ControllerTemplate();
$template -> ctrTemplate();