<?php
/**
 * Fancy Italian Soda - ErrorController
 * Manejo de errores HTTP (404 Not Found, etc.)
 */

class ErrorController extends Controller
{
    public function notFound(): void
    {
        http_response_code(404);
        $this->render('404', [
            'titulo_pagina' => 'Fancy Italian Soda - Página no encontrada',
        ]);
    }
}
