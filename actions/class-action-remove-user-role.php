<?php
class WPA_Action_RemoveUserRole {
    
    public static function run($post_id, $post, $automation_params = []) {
        $author_id = $post->post_author;
        if (!$author_id) return;
        
        $role = $automation_params['role_to_remove'] ?? 'subscriber';
        
        $user = new WP_User($author_id);
        if (!$user->exists()) return;
        
        // Remove role (does nothing if not assigned)
        $user->remove_role($role);
        
        error_log("[WP-CPT] Removed role '{$role}' from user {$author_id} for visa post {$post_id}");
    }
}