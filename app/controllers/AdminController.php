<?php
class AdminController extends Controller {
    public function index() {
        $this->renderAdminView('Admin/Usuarios/usuarios', [], 'Panel de Usuarios Administrativos');
    }
}