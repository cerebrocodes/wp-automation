<?php
class WPA_Action_AddUserRole {
    
    // Accept 4 arguments: post_id, post, update (unused), automation_params
    public static function run($post_id, $post, $update, $automation_params = []) {
        // DEBUG: Log everything received
        error_log("[WP-Automation] Received automation_params: " . print_r($automation_params, true));
        
        $author_id = $post->post_author;
        if (!$author_id) return;
        
        $role = $automation_params['role_to_add'] ?? 'subscriber';
        error_log("[WP-Automation] role_to_add = {$role}");
        
        // Check if role exists; if not, create it
        if (!get_role($role)) {
            $capabilities = $automation_params['role_capabilities'] ?? ['read' => true];
            $result = add_role($role, ucfirst(str_replace('_', ' ', $role)), $capabilities);
            if ($result === null) {
                error_log("[WP-Automation] Failed to create role '{$role}'");
            } else {
                error_log("[WP-Automation] Role '{$role}' created successfully");
            }
        }
        
        $user = new WP_User($author_id);
        if (!$user->exists()) return;
        
        $user->add_role($role);
        
        error_log("[WP-Automation] Added role '{$role}' to user {$author_id} for post {$post_id}");
    }
}