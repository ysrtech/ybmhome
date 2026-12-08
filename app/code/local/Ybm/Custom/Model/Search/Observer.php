<?php
/**
 * Barcode search: scanners often turn a 12-digit UPC into a 13-digit EAN by adding a leading
 * zero (or drop one). The full-text index only matches the exact stored value, so when the search
 * is all digits and doesn't match a stored UPC exactly, swap in the stored form that differs only
 * by leading zeros.
 */
class Ybm_Custom_Model_Search_Observer
{
    const UPC_ATTRIBUTE = 'upc';

    public function normalizeBarcodeQuery(Varien_Event_Observer $observer)
    {
        $request = $observer->getControllerAction()->getRequest();
        $param = Mage::helper('catalogsearch')->getQueryParamName();
        $query = preg_replace('/[\s-]+/', '', (string) $request->getParam($param));

        if (!preg_match('/^\d{8,14}$/', $query)) {
            return;
        }

        $stored = $this->_findStoredBarcode($query);
        if ($stored !== null && $stored !== $request->getParam($param)) {
            $request->setParam($param, $stored);
            $request->setQuery($param, $stored);
        }
    }

    /**
     * @param string $digits
     * @return string|null the UPC as stored, or null if none matches ignoring leading zeros
     */
    protected function _findStoredBarcode($digits)
    {
        $attribute = Mage::getSingleton('eav/config')->getAttribute(Mage_Catalog_Model_Product::ENTITY, self::UPC_ATTRIBUTE);
        if (!$attribute || !$attribute->getId()) {
            return null;
        }

        $resource = Mage::getSingleton('core/resource');
        $read = $resource->getConnection('core_read');
        $trimmed = ltrim($digits, '0');
        if ($trimmed === '') {
            return null;
        }

        // Candidates: the digits as typed, and with up to two leading zeros added or removed.
        $candidates = array($digits, $trimmed);
        for ($i = 1; $i <= 2; $i++) {
            $candidates[] = str_repeat('0', $i) . $trimmed;
        }

        $select = $read->select()
            ->from($attribute->getBackendTable(), array('value'))
            ->where('attribute_id = ?', $attribute->getId())
            ->where('value IN (?)', array_unique($candidates))
            ->order(new Zend_Db_Expr($read->quoteInto('value = ? DESC', $digits)))
            ->limit(1);

        $value = $read->fetchOne($select);
        return $value === false ? null : (string) $value;
    }
}
