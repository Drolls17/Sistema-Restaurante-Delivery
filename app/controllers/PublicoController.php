<?php
class PublicoController extends Controller {
    public function index(): void {
        $this->renderView('Publico/inicio', [], 'Inicio');
    }
}