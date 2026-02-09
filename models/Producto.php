<?php
require_once __DIR__.'/../config/database.php';
class Producto{
private $db;
public function __construct(){ $this->db=Database::connect(); }
public function all(){ return $this->db->query("SELECT * FROM productos")->fetchAll(PDO::FETCH_ASSOC); }
public function create($d){ $s=$this->db->prepare("INSERT INTO productos(nombre,descripcion,precio,stock) VALUES(?,?,?,?)"); return $s->execute([$d['nombre'],$d['descripcion'],$d['precio'],$d['stock']]); }
public function delete($id){ $s=$this->db->prepare("DELETE FROM productos WHERE id=?"); return $s->execute([$id]); }
}