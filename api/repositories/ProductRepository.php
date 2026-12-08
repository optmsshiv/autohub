<?php
// ONLY place with SQL for products. Service calls this, never writes SQL itself.
// To switch MySQL->Postgres: SQL here is already standard, no change needed in 95% cases.
require_once __DIR__.'/../core/Database.php';
class ProductRepository {
  public static function all($tenant_id, $search='', $limit=100){
    if($search) return Database::select("SELECT * FROM products WHERE tenant_id=? AND (name LIKE ? OR sku LIKE ?) ORDER BY created_at DESC LIMIT ?", [$tenant_id, "%$search%","%$search%", $limit]);
    return Database::select("SELECT * FROM products WHERE tenant_id=? ORDER BY created_at DESC LIMIT ?", [$tenant_id, $limit]);
  }
  public static function find($tenant_id,$id){ return Database::selectOne("SELECT * FROM products WHERE tenant_id=? AND id=?", [$tenant_id,$id]); }
  public static function create($tenant_id,$d){ Database::query("INSERT INTO products (id,tenant_id,sku,name,category,brand,purchase_price,selling_price,mrp,current_stock,min_stock,rack) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)", [$d['id'],$tenant_id,$d['sku']??'',$d['name'],$d['category']??'',$d['brand']??'', $d['purchase_price']??0,$d['selling_price']??0,$d['mrp']??0,$d['current_stock']??0,$d['min_stock']??5,$d['rack']??'']); return $d['id']; }
  public static function updateStock($tenant_id,$id,$qtyChange){ Database::query("UPDATE products SET current_stock = current_stock + ? WHERE tenant_id=? AND id=?", [$qtyChange,$tenant_id,$id]); }
}
?>