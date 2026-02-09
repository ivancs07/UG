<?php
require_once __DIR__.'/../models/Producto.php';
class ProductoController{
private $m;
public function __construct(){ $this->m=new Producto(); }
public function index(){ $productos=$this->m->all(); require __DIR__.'/../views/productos/index.php'; }
}