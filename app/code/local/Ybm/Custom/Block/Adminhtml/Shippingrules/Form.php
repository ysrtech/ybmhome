<?php
/**
 * Adds a "Price Type" choice (fixed amount / percentage of subtotal) to the shipping rule edit form.
 */
class Ybm_Custom_Block_Adminhtml_Shippingrules_Form extends Meanbee_Shippingrules_Block_Adminhtml_Rules_Edit_Form
{
    protected function _prepareForm()
    {
        parent::_prepareForm();

        $fieldset = $this->getForm()->getElement('meanbee_shippingrules_form');
        if (!$fieldset) {
            return $this;
        }

        $fieldset->addField('price_type', 'select', array(
            'label'    => Mage::helper('meanship')->__('Price Type'),
            'name'     => 'price_type',
            'values'   => Ybm_Custom_Model_Shipping_Carrier::getPriceTypeOptions(),
            'note'     => Mage::helper('meanship')->__('Percentage: the price above is a percent of the order subtotal after discounts (e.g. 7 = 7%). "Per Item Pricing" is ignored for percentage rules.'),
            'disabled' => !$this->isAllowedToWrite(),
        ), 'price');

        $rule = Mage::registry('meanship_data');
        $value = Ybm_Custom_Model_Shipping_Carrier::PRICE_TYPE_FIXED;
        if ($rule && $rule->getPriceType()) {
            $value = $rule->getPriceType();
        }
        $this->getForm()->getElement('price_type')->setValue($value);

        return $this;
    }
}
