<?php
/**
 * Meanbee Shipping Rules carrier with support for percentage-based rules.
 *
 * A rule whose price_type is "percent" charges (price / 100) x the order subtotal after discounts,
 * instead of a fixed dollar amount.
 */
class Ybm_Custom_Model_Shipping_Carrier extends Meanbee_Shippingrules_Model_Carrier
{
    const PRICE_TYPE_FIXED   = 'fixed';
    const PRICE_TYPE_PERCENT = 'percent';

    public static function getPriceTypeOptions()
    {
        return array(
            array('value' => self::PRICE_TYPE_FIXED,   'label' => Mage::helper('meanship')->__('Fixed amount ($)')),
            array('value' => self::PRICE_TYPE_PERCENT, 'label' => Mage::helper('meanship')->__('Percentage of subtotal (%)')),
        );
    }

    /**
     * Same as the parent, but each rule's price is first converted to the amount the customer
     * actually pays, so percentage rules are compared and charged correctly.
     */
    protected function _getApplicableRules(Mage_Shipping_Model_Rate_Request $request)
    {
        $methods = array();

        $rule_collection = Mage::getModel('meanship/rule')->getCollection()
            ->addFieldToFilter('is_active', 1)
            ->setOrder('sort_order', Varien_Data_Collection::SORT_ORDER_ASC);

        $request = $this->addCustomerDataToRequest($request);
        $request = $this->addAdminOrderDataToRequest($request);
        $request = $this->addPostcodePrefixToRequest($request);
        $request = $this->addPostalCodePartsToRequest($request);
        $request = $this->addCountryGroupToRequest($request);
        $request = $this->addNumericPostcodesToRequest($request);
        $request = $this->addPromoDataToRequest($request);
        $request = $this->addPaymentDataToRequest($request);
        $request = $this->addTimeDataToRequest($request);
        $request = $this->addStreetAddressToRequest($request);

        $stop_flag = array();

        foreach ($rule_collection as $rule) {
            /** @var $rule Meanbee_Shippingrules_Model_Rule */
            if (!$rule->validate($request)) {
                continue;
            }

            $rule_name = $rule->getName();
            $isPercent = $rule->getPriceType() === self::PRICE_TYPE_PERCENT;
            $price = $isPercent ? $this->_getPercentAmount($rule->getPrice(), $request) : $rule->getPrice();
            $cost  = $isPercent ? $this->_getPercentAmount($rule->getCost(), $request) : $rule->getCost();

            if (array_key_exists($rule_name, $methods)) {
                if (!isset($stop_flag[$rule_name])) {
                    $stop_flag[$rule_name] = false;
                }

                // Skip if we've already matched at a cheaper price, or hit a stop flag.
                if ($methods[$rule_name]->getPrice() < $price || $stop_flag[$rule_name]) {
                    continue;
                }
            }

            $methods[$rule_name] = new Varien_Object(array(
                'price'    => $price,
                'cost'     => $cost,
                'id'       => $rule->getId(),
                // A percentage already scales with the order, so never multiply it by item count.
                'per_item' => $isPercent ? 0 : (int) $rule->getPerItem(),
            ));

            if ($rule->getStopRulesProcessing()) {
                $stop_flag[$rule_name] = true;
            }

            if ($rule->getStopAllRulesProcessing()) {
                break;
            }
        }

        return $methods;
    }

    /**
     * @param float $percent e.g. 7 for 7%
     * @param Mage_Shipping_Model_Rate_Request $request
     * @return float
     */
    protected function _getPercentAmount($percent, Mage_Shipping_Model_Rate_Request $request)
    {
        $subtotal = $request->getPackageValueWithDiscount();
        if ($subtotal === null) {
            $subtotal = $request->getPackageValue();
        }

        return Mage::app()->getStore()->roundPrice(max(0, (float) $subtotal) * (float) $percent / 100);
    }
}
