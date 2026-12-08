<?php

class Mango_Attributeswatches_Model_Observer {

    public function addLayoutHandler($observer) {
        //if (Mage::app()->getRequest()->getParam("ajax") && !Mage::app()->getStore()->isAdmin()) {
        $action = $observer->getEvent()->getAction();
        //print_r($action->getRequest());
        if ($action->getRequest()->getModuleName() == 'quickview' && $action->getRequest()->getControllerName() == 'product' && $action->getRequest()->getActionName() == 'view') {
            $layout = $observer->getEvent()->getLayout();
            $layout->getUpdate()->addHandle("QUICKVIEW_PRODUCT_PAGE");
        }
        //}
    }

    /**
     * Apply after style section is saved....
     */
    public function makeAttributeVisible(Varien_Event_Observer $observer) {
        $section = Mage::app()->getRequest()->getParam('section');
        if ($section == 'attributeswatches') {

            //SELECT * FROM eav_attribute WHERE attribute_code = 'hover_image'
            $_resource = Mage::getSingleton('core/resource');
            $_catalog_eav_attribute_table = $_resource->getTableName("catalog/eav_attribute");
            $_eav_attribute_table = $_resource->getTableName("eav/attribute");

            //Mage::log(Mage::app()->getRequest());
            
            $_values = Mage::app()->getRequest()->getParam('groups');
            
            
            if(isset($_values['productlist']['fields']['alternate_image_source']['value'])){
                $_field = trim( $_values['productlist']['fields']['alternate_image_source']['value'] );
            }
            if ($_field) {
                $query = "UPDATE ". $_eav_attribute_table ." ea 
                INNER JOIN ". $_catalog_eav_attribute_table ." cea 
                ON ea.attribute_id = cea.attribute_id 
                SET used_in_product_listing = 1 
                WHERE attribute_code =  :attribute_code;";
                $connection = $_resource->getConnection('core_write');
                $connection->beginTransaction();

                $connection->query($query, array("attribute_code"=>$_field));
                $connection->commit();
            }
        }
    }

}
