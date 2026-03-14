<?php
include_once DOL_DOCUMENT_ROOT.'/core/modules/DolibarrModules.class.php';

class modIoLogin extends DolibarrModules
{
    public function __construct($db)
    {
        global $conf, $langs;

        $this->db = $db;

        $this->numero = 500123;
        $this->rights_class = 'iologin';

        $this->family = 'other';
        $this->module_position = '90';
        $this->name = 'IoLogin';
        $this->description = 'Hide Dolibarr version on login page';
        $this->version = '1.0.0';
        $this->const_name = 'MAIN_MODULE_IOLOGIN';
        $this->picto = 'generic';

        $this->module_parts = array(
            'triggers' => 0,
            'login' => 0,
            'substitutions' => 0,
            'menus' => 0,
            'tpl' => 1,
            'barcode' => 0,
            'models' => 0,
            'printing' => 0,
            'theme' => 0,
            'css' => array(),
            'js' => array(),
            'hooks' => array(),
            'moduleforexternal' => 0,
            'websitetemplates' => 0,
            'captcha' => 0
        );

        $this->dirs = array();
        $this->config_page_url = array();
        $this->hidden = 0;
        $this->depends = array();
        $this->requiredby = array();
        $this->langfiles = array();
        $this->const = array();
        $this->tabs = array();
        $this->rights = array();
        $this->menu = array();

        if (!isset($conf->iologin)) {
            $conf->iologin = new stdClass();
            $conf->iologin->enabled = 0;
        }
    }
}