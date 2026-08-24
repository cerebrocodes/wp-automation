<?php
// class-automation-loader.php
class WPA_Automation_Loader {
    
    private $registry;
    private $event_manager;
    
    public function __construct() {
        $this->registry = new WPA_Automation_Registry();
        $this->event_manager = new WPA_Event_Manager($this->registry);
    }
    
    public function load_automations() {
        if (isset($GLOBALS['wpa_automations_loaded']) && $GLOBALS['wpa_automations_loaded'] === true) {
            return;
        }
        $GLOBALS['wpa_automations_loaded'] = true;
        
        $directories = $this->get_automation_directories();
        
        foreach ($directories as $dir) {
            $automation_files = glob($dir . '*.php');
            foreach ($automation_files as $file) {
                $automation = include $file;
                if (is_array($automation) && isset($automation['event'])) {
                    $this->registry->register($automation);
                }
            }
        }
        
        $this->event_manager->register_hooks();
    }

    private function get_automation_directories() {
        $dirs = [WPA_AUTOMATIONS_DIR];
        
        // Theme directories
        $child_theme_dir = get_stylesheet_directory() . '/wp-automation/automations';
        if (is_dir($child_theme_dir)) {
            $dirs[] = trailingslashit($child_theme_dir);
        }
        $parent_theme_dir = get_template_directory() . '/wp-automation/automations';
        if (is_dir($parent_theme_dir)) {
            $dirs[] = trailingslashit($parent_theme_dir);
        }
        
        return apply_filters('wpa_automation_directories', $dirs);
    }

}