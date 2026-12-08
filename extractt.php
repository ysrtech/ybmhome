<?php
define('MAGENTO', realpath(dirname(__FILE__)));
require_once MAGENTO . '/app/Mage.php';
umask(0);
ini_set('display_errors', 1);
$adminStoreId = Mage_Core_Model_App::ADMIN_STORE_ID;
Mage::app()->setCurrentStore($adminStoreId);
$products = Mage::getResourceModel('catalog/product_collection');

    foreach($products as $prod) {
        $_product = Mage::getModel('catalog/product')->load($prod->getId());
        if($desc = $_product->getShortDescription()){
            preg_match('/Case Pack\s*(\d+)/', $desc, $matches);
            echo $_product->getSku().','.strip_tags($matches[1]).'<br>';
        }
    }
?>
