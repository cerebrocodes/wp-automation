<?php
class WPA_Action_Executor {
    
    /**
     * Execute an action.
     *
     * @param array|callable $action      The action to call.
     * @param array          $args        Arguments from the WordPress hook.
     * @param array          $automation  Full automation config (includes 'parameters').
     */
    public function execute($action, $args, $automation = []) {
        // Extract parameters from automation config
        $params = $automation['parameters'] ?? [];
        
        // Append parameters as an additional argument at the end
        $new_args = array_merge($args, [$params]);
        
        if (is_callable($action)) {
            return call_user_func_array($action, $new_args);
        }
        
        if (is_array($action) && count($action) === 2) {
            $class = $action[0];
            $method = $action[1];
            
            if (class_exists($class)) {
                $instance = new $class();
                if (method_exists($instance, $method)) {
                    return call_user_func_array([$instance, $method], $new_args);
                } else {
                    error_log("[WP-AUTOMATION] Method {$method} not found in class {$class}");
                }
            } else {
                error_log("[WP-AUTOMATION] Class {$class} not found for action");
            }
        }
        
        do_action('wpa_action_failed', $action, $automation);
        return false;
    }
}