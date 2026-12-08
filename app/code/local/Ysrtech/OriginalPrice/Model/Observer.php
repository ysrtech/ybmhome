<?php
class Ysrtech_OriginalPrice_Model_Observer extends Varien_Object
{
   public function setOriginalFullRetailPrice($observer)
    {
        $quoteItem = $observer->getQuoteItem();
        $product = $observer->getProduct();
        $quoteItem->setOriginalFullretailPrice($product->getPrice());
    }

}