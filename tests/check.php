<?php
declare(strict_types=1);
require dirname(__DIR__).'/src/bootstrap.php';
$root=dirname(__DIR__);
function check(bool $ok,string $label): void { if(!$ok)throw new RuntimeException($label);echo "OK: $label\n"; }
$categories=new App\Repositories\JsonCategoryRepository($root.'/dataset/categories.json');
$products=new App\Repositories\JsonProductRepository($root.'/dataset/products.json',$categories);
check($products->find(1)!==null && $products->find(99999)===null,'Поиск id');
$h=fopen($root.'/dataset/catalog_cases.csv','rb');fgetcsv($h,0,';','"','');while(($row=fgetcsv($h,0,';','"',''))!==false){[$case,$category,$sort,$min]=$row;$items=$products->filtered($category===''?null:(int)$category,$sort);check((int)$min===0?count($items)===0:count($items)>=(int)$min,$case);}fclose($h);


