<?php
// class-automation-registry.php
class WPA_Automation_Registry {
    private $automations = [];
    
    public function register($automation) {
        $this->automations[] = $automation;
    }
    
    public function get_for_event($event_hook) {
        return array_filter($this->automations, function($auto) use ($event_hook) {
            return $auto['event'] === $event_hook;
        });
    }
    
    public function get_all() {
        return $this->automations;
    }
}