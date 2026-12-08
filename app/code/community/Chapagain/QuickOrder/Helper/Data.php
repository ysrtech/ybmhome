<?php

class Chapagain_QuickOrder_Helper_Data extends Mage_Core_Helper_Abstract
{	
	/**
     * Retrieve configuration settings 
     * To show quickorder block in shopping cart page
     *
     * @return boolean
     */
	public function getShowInCart()
    { 		
        return Mage::getStoreConfig('chapagain_quickorder/general/show_in_cart');
    }

    public function getShowInLeftSidebar()
    { 		
        return Mage::getStoreConfig('chapagain_quickorder/general/show_in_left_sidebar');
    }

    public function getShowInRightSidebar()
    { 		
        return Mage::getStoreConfig('chapagain_quickorder/general/show_in_right_sidebar');
    }    
    
    public function getVersion()
    {
		return Mage::getVersion();
	}
	
	public function getVersion19() 
	{
		if (version_compare($this->getVersion(), '1.9', '>=')){
			return true;
		} 
		return false;
	}
}
