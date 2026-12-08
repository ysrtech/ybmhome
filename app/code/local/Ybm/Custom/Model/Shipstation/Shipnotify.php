<?php
/**
 * Fixes ShipStation ship notifications only shipping the first line item of an order.
 *
 * The original Auctane code looked up each order item's SKU in the posted XML, then read the
 * result at position $count, a counter that went up for every order item. A SKU lookup normally
 * returns one result (position 0), so every item after the first was skipped. The shipment then
 * contained only the first line, and because the order could still ship, it was never invoiced.
 *
 * This version gives each posted item to the order line(s) with the same SKU, in order, up to the
 * quantity still left to ship on that line.
 */
class Ybm_Custom_Model_Shipstation_Shipnotify extends Auctane_Api_Model_Action_Shipnotify
{
    protected function _getOrderItemQtys(SimpleXMLElement $xmlItems, Mage_Sales_Model_Order $order)
    {
        // Quantity reported shipped by ShipStation, per normalized SKU.
        $shippedBySku = array();
        foreach ($xmlItems->Item as $xmlItem) {
            $sku = $this->_normalizeSku((string) $xmlItem->SKU);
            if ($sku === '') {
                continue;
            }
            if (!isset($shippedBySku[$sku])) {
                $shippedBySku[$sku] = 0;
            }
            $shippedBySku[$sku] += (float) $xmlItem->Quantity;
        }

        // No items posted: ship everything, as the original module did.
        if (!$shippedBySku) {
            return $this->_getAllItemQtys($order);
        }

        $qtys = array();
        $bundleChildren = Mage::getStoreConfig('auctaneapi/general/import_child_products') == 2;

        /* @var $item Mage_Sales_Model_Order_Item */
        foreach ($order->getAllItems() as $item) {
            $parent = $item->getParentItem();
            if (!$parent && $item->getParentItemId()) {
                $parent = $order->getItemById($item->getParentItemId());
            }

            // Configurable parents are not sent to ShipStation; their simple children are, and
            // Magento ships configurables through the parent line. So: skip the parent here, and
            // book the child's quantity on the parent.
            if ($item->getProductType() === Mage_Catalog_Model_Product_Type::TYPE_CONFIGURABLE) {
                continue;
            }
            $shipLine = $item;
            if ($parent && $parent->getProductType() === Mage_Catalog_Model_Product_Type::TYPE_CONFIGURABLE) {
                $shipLine = $parent;
            }

            $sku = $this->_normalizeSku($item->getSku());
            if (empty($shippedBySku[$sku])) {
                continue;
            }

            $qty = min($shippedBySku[$sku], (float) $shipLine->getQtyToShip());
            if ($qty <= 0) {
                continue;
            }

            $qtys[$shipLine->getId()] = (isset($qtys[$shipLine->getId()]) ? $qtys[$shipLine->getId()] : 0) + $qty;
            $shippedBySku[$sku] -= $qty;
        }

        // Bundle children shipped together follow their bundle's quantity (original behavior).
        if ($bundleChildren) {
            foreach ($order->getAllItems() as $item) {
                $parent = $item->getParentItem();
                if ($parent && $parent->getProductType() === 'bundle' && isset($qtys[$parent->getId()])) {
                    $qtys[$item->getId()] = $qtys[$parent->getId()];
                }
            }
        }

        if (!$qtys) {
            // An empty array would make Magento ship the whole order, so refuse instead.
            throw new Exception(sprintf(
                "None of the shipped SKUs (%s) match an unshipped item on order %s",
                implode(', ', array_keys($shippedBySku)),
                $order->getIncrementId()
            ), 400);
        }

        // Lines not in $qtys are left unshipped by Mage_Sales_Model_Service_Order::prepareShipment().
        return $qtys;
    }

    protected function _getAllItemQtys(Mage_Sales_Model_Order $order)
    {
        $qtys = array();
        foreach ($order->getAllItems() as $item) {
            if (!$item->getParentItemId()) {
                $qtys[$item->getId()] = $item->getQtyToShip();
            }
        }
        return $qtys;
    }

    protected function _normalizeSku($sku)
    {
        return strtolower(trim((string) $sku));
    }
}
