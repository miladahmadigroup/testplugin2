<?php
class HelloTestPlugin {
    private $pluginDir;
    
    public function __construct() {
        // دریافت نام پوشه واقعی افزونه
        $this->pluginDir = basename(dirname(__FILE__));
        
        add_action('plugin_loaded', [$this, 'init']);
        add_filter('admin_menu_items', [$this, 'addAdminMenu']);
    }
    
    public function init() {
        // مقداردهی ساده
    }
    
    public function addAdminMenu($menuItems) {
        $menuItems[] = [
            'title' => 'تست افزونه',
            'url' => BASE_URL . '/plugins/' . $this->pluginDir . '/admin/dashboard.php',
            'icon' => 'fas fa-flask',
            'badge' => 'تست'
        ];
        return $menuItems;
    }
}

new HelloTestPlugin();