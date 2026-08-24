<?php
// class-event-manager.php
class WPA_Event_Manager {
    private $registry;
    private $executor;
    
    public function __construct($registry) {
        $this->registry = $registry;
        $this->executor = new WPA_Action_Executor();
    }
    
    public function register_hooks() {
        $events = array_unique(array_column($this->registry->get_all(), 'event'));
        
        foreach ($events as $event) {
            add_action($event, [$this, 'dispatch'], 10, PHP_INT_MAX);
        }
    }
    
    public function dispatch() {
        $current_hook = current_filter();
        $automations = $this->registry->get_for_event($current_hook);
        $args = func_get_args(); // Original hook arguments
        
        foreach ($automations as $automation) {
            // Check conditions if any
            if (!$this->check_conditions($automation, $args)) {
                continue;
            }
            
            // Execute action
            $this->executor->execute($automation['action'], $args, $automation);
        }
    }
    
    private function check_conditions($automation, $args) {
        if (empty($automation['conditions'])) {
            return true;
        }
        
        foreach ($automation['conditions'] as $condition) {
            // Condition can be a callable or class method
            if (is_callable($condition)) {
                if (!call_user_func_array($condition, $args)) {
                    return false;
                }
            } elseif (is_array($condition) && class_exists($condition[0])) {
                $checker = new $condition[0]();
                if (!$checker->check($args)) {
                    return false;
                }
            }
        }
        return true;
    }
}