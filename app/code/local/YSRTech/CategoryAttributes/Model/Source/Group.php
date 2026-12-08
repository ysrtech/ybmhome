<?php
 
class YSRTech_CategoryAttributes_Model_Source_Group extends Mage_Eav_Model_Entity_Attribute_Source_Abstract
{
    public function getAllOptions()
    {
        if (!$this->_options) {
            $this->_options = array(
            1 => 'Tops',
            2 => 'Bottoms',
            3 => 'Outfits',
            4 => 'Accesories'
        );
            array_unshift($this->_options, array('value'=>'', 'label'=>Mage::helper('catalog')->__('Select a group...')));
        }
        return $this->_options;
    }
}