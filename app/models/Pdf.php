<?php

require_once __DIR__ . '/../libs/fpdf/fpdf.php';

class Pdf extends FPDF
{
    private $pedido;
    private $items;

    public function __construct($pedido, $items, $orientation='P', $unit='mm', $size='A4')
    {
        parent::__construct($orientation, $unit, $size);

        $this->pedido = $pedido; // datos cliente, pedido, fecha, etc.
        $this->items  = $items;  // lista de combos/productos
    }
    public function fix($txt)
    {
        return iconv('UTF-8', 'ISO-8859-1//TRANSLIT', $txt);
    }

    function Header()
    {
        // Logo
        //$this->Image(__DIR__ . '/../../public/logo.png', 10, 8, 30);

        // Encabezado empresa
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(0, 6, 'Restaurante Del Sabor', 0, 1, 'C');
        
        $this->SetFont('Arial', '', 9);
        $this->Cell(0, 5, $this->fix('Nido Heron 2971, Col. Jardines del Bosque'), 0, 1, 'R');
        $this->Cell(0, 5, $this->fix('Guadalajara, México, Tel. +52 (33) 3817 4486'), 0, 1, 'R');

        $this->Ln(3);

        // Cuadro FOLIO / FECHA
        $this->SetFont('Arial', 'B', 10);
        $this->SetFillColor(230, 230, 230);
        $this->SetXY(150, 10);
        $this->Cell(25, 7, 'FOLIO:', 1, 1, 'L', true);
        $this->SetXY(150, 17);
        $this->Cell(25, 7, 'FECHA:', 1, 1, 'L', true);

        $this->Ln(10);
    }

    function Footer()
    {
        $this->SetY(-20);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, $this->fix('Derechos fiscales al pago'), 0, 0, 'C');
    }

    public function cuerpo()
{
    $this->SetFont('Arial', 'B', 10);

    // Datos del cliente
    $this->Cell(190, 7, 'NOMBRE: ' . $this->fix($this->pedido['nombre_cliente']), 1, 1);
    $this->Cell(190, 7, 'DOMICILIO: ' . $this->fix($this->pedido['direccion_envio']), 1, 1);
    $this->Cell(190, 7, 'DOCUMENTO: ' . $this->fix($this->pedido['dni']), 1, 1);

    $this->Ln(3);

    // Encabezado tabla
    $this->SetFillColor(80, 0, 80);
    $this->SetTextColor(255, 255, 255);
    $this->SetFont('Arial', 'B', 10);

    $this->Cell(25, 8, 'CANTIDAD', 1, 0, 'C', true);
    $this->Cell(95, 8, 'DESCRIPCION', 1, 0, 'C', true);
    $this->Cell(35, 8, 'P. UNITARIO', 1, 0, 'C', true);
    $this->Cell(35, 8, 'IMPORTE', 1, 1, 'C', true);

    // Restaurar color
    $this->SetTextColor(0, 0, 0);
    $this->SetFont('Arial', '', 10);

    $total = 0;

    foreach ($this->items as $item) {

        $importe = $item['cantidad'] * $item['precio'];
        $total += $importe;

        $this->Cell(25, 8, $item['cantidad'], 1, 0, 'C');
        $this->Cell(95, 8, $this->fix($item['descripcion']), 1, 0);
        $this->Cell(35, 8, number_format($item['precio'], 2), 1, 0, 'R');
        $this->Cell(35, 8, number_format($importe, 2), 1, 1, 'R');
    }

    // SUBTOTAL / TOTAL
    $this->Ln(3);
    $this->SetFont('Arial', 'B', 10);

    $this->Cell(140, 8, '', 0, 0);
    $this->Cell(30, 8, 'TOTAL:', 1, 0);
    $this->Cell(20, 8, number_format($total, 2), 1, 1);
}
}
