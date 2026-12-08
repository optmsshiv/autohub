<?php
// BUSINESS LOGIC ONLY - No SQL, No echo, No $_GET. Portable to Node in future.
require_once __DIR__.'/../repositories/ProductRepository.php';
class ProductService {
  public static function list($tenant_id,$search=''){ return ProductRepository::all($tenant_id,$search); }
  public static function create($tenant_id,$input){
    if(empty($input['name'])) throw new Exception('Product name required');
    if(($input['selling_price']??0) < ($input['purchase_price']??0)) throw new Exception('Selling price cannot be less than purchase price');
    $input['id']='prd_'.bin2hex(random_bytes(6));
    if(empty($input['sku'])) $input['sku']='SKU-'.strtoupper(substr($input['id'],-6));
    ProductRepository::create($tenant_id,$input);
    return $input;
  }
  public static function margin($product){ $sell=$product['selling_price']??0; $buy=$product['purchase_price']??0; return $sell-$buy; }
}
?>