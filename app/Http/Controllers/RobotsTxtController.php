<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class RobotsTxtController extends Controller
{
    public function index()
    {
        $content = "User-agent: *\n";
        $content .= "Disallow: /admin/\n";
        $content .= "Disallow: /login/\n";
        $content .= "Disallow: /register/\n\n";
        $content .= "Sitemap: " . url('sitemap.xml');

        return Response::make($content, 200, ['Content-Type' => 'text/plain']);
    }
}
