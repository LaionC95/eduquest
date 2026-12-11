<?php
require_once __DIR__ . '/../models/PuntosModel.php';

/**
 * ShopController - Tienda de canjes
 */
class ShopController extends Controller
{
    private $puntosModel;

    public function __construct()
    {
        parent::__construct();
        $this->puntosModel = new PuntosModel();
    }

    public function index()
    {
        $userId = Session::userId();
        $productos = $this->puntosModel->getProductos();
        $puntos = $this->puntosModel->getPuntos($userId);

        $this->view('shop/index', [
            'productos' => $productos,
            'puntos'    => $puntos,
            'pageTitle' => 'Tienda'
        ], 'student');
    }

    public function buy()
    {
        if (!$this->isPost()) {
            $this->redirect('shop');
            return;
        }

        $userId = Session::userId();
        $productoId = (int) $this->input('producto_id');

        try {
            $this->puntosModel->canjear($userId, $productoId);
            $this->logActivity('canje', "Producto canjeado ID: $productoId");

            if ($this->isAjax()) {
                $puntos = $this->puntosModel->getPuntos($userId);
                $this->json(['success' => true, 'message' => '¡Canje exitoso!', 'puntos' => $puntos]);
            }
            Session::flash('success', '¡Canje realizado exitosamente!');
        } catch (Exception $e) {
            if ($this->isAjax()) {
                $this->json(['success' => false, 'message' => $e->getMessage()]);
            }
            Session::flash('error', $e->getMessage());
        }

        $this->redirect('shop');
    }

    public function history()
    {
        $userId = Session::userId();
        $canjes = $this->puntosModel->getCanjes($userId);
        $puntos = $this->puntosModel->getPuntos($userId);

        $this->view('shop/history', [
            'canjes'    => $canjes,
            'puntos'    => $puntos,
            'pageTitle' => 'Mis Canjes'
        ], 'student');
    }
}
