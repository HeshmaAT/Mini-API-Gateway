<?php

namespace App\Contracts;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

interface ServiceClient
{
    public function send(Request $request, string $baseUrl, string $path = ''): Response;
}
