<?php
declare(strict_types=1);

namespace App\Controllers;

use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Utils;


class ChangeController
{
    public function index()
    {
        ob_start();

        requireFile(dirname(__DIR__) . "/Views/changepassword.php");

        $content = ob_get_clean();

        $stream = Utils::streamFor($content);

        $response = new Response;

        $response = $response->withBody($stream);
        
        return $response;
    }

    public function change()
    {
        ob_start();

        requireFile(dirname(__DIR__) . "/Models/change_user_password.php");

        $content = ob_get_clean();

        $stream = Utils::streamFor($content);

        $response = new Response;

        $response = $response->withBody($stream);
        
        return $response;
    }
}
?>
