<?php

use SimpleFramework\Container;
use SimpleFramework\Controller\HomeController;

return function (Container $container) {
    // Configure primitive arguments for HomeController
    $container->setArg(HomeController::class, 'appName', 'Simple Framework');
};

