<?php
class YSRTech_Subscriber_Model_Observer
{
    /**
     * @param Varien_Event_Observer $observer
     */
    public function saveAdditionalData(Varien_Event_Observer $observer)
    {
        $subscriber  = $observer->getSubscriber();
        $source = Mage::app()->getRequest()->getParam('source') ;
        
        if(!empty($source) && $source !='' && !$subscriber->isSubscribed()){
            $subscriber->setSource($source);
        }
    }

    /**
     * @param Varien_Event_Observer $observer
     */
    public function addGridColumn(Varien_Event_Observer $observer)
    {
        $block = $observer->getBlock();
        if ($block && $block instanceof Mage_Adminhtml_Block_Newsletter_Subscriber_Grid) {
            /** @var Mage_Adminhtml_Block_Newsletter_Subscriber_Grid $block */
            $block->addColumnAfter('source', array(
                'header'    => 'Signup Source',
                'type'      => 'text',
                'index'     => 'source',
            ), 'lastname');
        }
    }
}