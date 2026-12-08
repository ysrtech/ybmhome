<?php
/**
 * Shows each shipping rule's price type in the rules grid and CSV export.
 */
class Ybm_Custom_Block_Adminhtml_Shippingrules_Grid extends Meanbee_Shippingrules_Block_Adminhtml_Rules_Grid
{
    protected function _prepareUserColumns()
    {
        parent::_prepareUserColumns();

        $options = array();
        foreach (Ybm_Custom_Model_Shipping_Carrier::getPriceTypeOptions() as $option) {
            $options[$option['value']] = $option['label'];
        }

        $this->addColumnAfter('price_type', array(
            'header'  => Mage::helper('meanship')->__('Price Type'),
            'align'   => 'left',
            'index'   => 'price_type',
            'type'    => 'options',
            'options' => $options,
            'width'   => '120px',
        ), 'price');
        $this->sortColumnsByOrder();
    }

    protected function _prepareExportColumns()
    {
        parent::_prepareExportColumns();

        $this->addColumn('price_type', array(
            'header'         => 'price_type',
            'index'          => 'price_type',
            'frame_callback' => array($this, 'decorateExportValue'),
        ));
    }
}
