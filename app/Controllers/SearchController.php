<?php
declare(strict_types=1);

namespace App\Controllers;

use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Utils;


class SearchController
{
    public function index()
    {
        ob_start();

        requireFile(dirname(__DIR__) . "/Views/search.php");

        $content = ob_get_clean();

        $stream = Utils::streamFor($content);

        $response = new Response;

        $response = $response->withBody($stream);
        
        return $response;
    }

    public function search()
    {
        ob_start();

        requireFile(dirname(__DIR__) . "/Models/search_user_contacts.php");

        $content = ob_get_clean();

        $stream = Utils::streamFor($content);

        $response = new Response;

        $response = $response->withBody($stream);
        
        return $response;
    }
}
?>
