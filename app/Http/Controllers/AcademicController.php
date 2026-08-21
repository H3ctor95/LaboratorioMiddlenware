<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class AcademicController extends Controller
{
    public function index(): JsonResponse
    {


        return response()->json([
            'courses' => [
                [
                    'id' => 1,
                    'name' => 'Programacion Web II',
                ],
                [
                    'id' => 2,
                    'name' => 'Base de Datos',
                ],
                [
                    'id' => 3,
                    'name' => 'Redes',
                ],
            ],
        ]);
    }
}