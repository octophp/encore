<?php

namespace Octophp\Core\Controllers;

use Laminas\Diactoros\Response\JsonResponse;

class Controller
{
    public function view(?array $data = []): JsonResponse
    {
        $data = $data ?? [];
        return new JsonResponse($data, 200, ['Content-Type' => ['application/hal+json']]);
    }
}