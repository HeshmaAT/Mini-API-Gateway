<?php

namespace App\Contracts;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

interface RequestHandler
{
    public function handle(Request $request, string $service, string $path = ''): Response;
}
