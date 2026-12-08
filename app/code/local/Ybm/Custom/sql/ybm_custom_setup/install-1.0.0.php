<?php
/**
 * Add a price type to Meanbee shipping rules: fixed amount (default) or percentage of subtotal.
 */
/** @var Mage_Core_Model_Resource_Setup $installer */
$installer = $this;
$installer->startSetup();

$table = $installer->getTable('meanship/rule');
$connection = $installer->getConnection();
if (!$connection->tableColumnExists($table, 'price_type')) {
    $connection->addColumn($table, 'price_type', array(
        'type'     => Varien_Db_Ddl_Table::TYPE_TEXT,
        'length'   => 16,
        'nullable' => false,
        'default'  => 'fixed',
        'comment'  => 'fixed = dollar amount, percent = % of subtotal after discounts',
    ));
}

$installer->endSetup();
