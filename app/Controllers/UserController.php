<?php
declare(strict_types=1);

namespace App\Controllers;

use GuzzleHttp\Psr7\ServerRequest;
use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Utils;


class UserController
{
    public function delete(ServerRequest $request, $args) : Response
    {
        ob_start();
        $GLOBALS['deleteID'] = $args['id'];
        requireFile(dirname(__DIR__) . "/Models/delete_user_contact.php");

        $content = ob_get_clean();

        $stream = Utils::streamFor($content);

        $response = new Response;

        $response = $response->withBody($stream);
        
        return $response;
    }

    public function single(ServerRequest $request, $args) : Response
    {
        ob_start();
        $GLOBALS['editID'] = $args['id'];
        requireFile(dirname(__DIR__) . "/Models/get_particular_user_contact_data.php");

        $content = ob_get_clean();

        $stream = Utils::streamFor($content);

        $response = new Response;

        $response = $response->withBody($stream);
        
        return $response;
    }

    public function fields()
    {
        ob_start();

        requireFile(dirname(__DIR__) . "/Models/get_additional_fields.php");

        $content = ob_get_clean();

        $stream = Utils::streamFor($content);

        $response = new Response;

        $response = $response->withBody($stream);
        
        return $response;
    }
}
?>
