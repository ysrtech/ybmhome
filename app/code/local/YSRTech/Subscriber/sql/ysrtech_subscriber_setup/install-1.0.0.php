<?php
// Add Country code column to newsletter subscriber table
$this->getConnection()->addColumn($this->getTable('newsletter/subscriber'), 'source', 'varchar(255) null');