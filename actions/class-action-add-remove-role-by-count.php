<?php
class WPA_Action_AddRemoveRoleByCount {
    
    public static function run($post_id, $post, $update, $automation_params = []) {
        $author_id = $post->post_author;
        if (!$author_id) return;
        
        // Get parameters from config
        $post_type   = $automation_params['post_type'] ?? $post->post_type; // fallback to current post type
        $remove_role = $automation_params['target_role_remove'] ?? null;
        $add_role    = $automation_params['target_role_add'] ?? null;
        $required    = (int)($automation_params['required_count'] ?? 1);
        
        // If no roles to change, exit early
        if (!$remove_role && !$add_role) {
            error_log("[WP-Automation] No roles specified for threshold action");
            return;
        }
        
        // Count published target posts by this author
        $posts_count = self::count_user_published_posts($author_id, $post_type);
        
        error_log("[WP-Automation] User {$author_id} has {$posts_count} published '{$post_type}' posts (need {$required})");
        
        // If threshold reached, change roles
        if ($posts_count >= $required) {
            $user = new WP_User($author_id);
            if (!$user->exists()) return;
            
            // Remove role if specified and user has it
            if ($remove_role && in_array($remove_role, (array)$user->roles)) {
                $user->remove_role($remove_role);
                error_log("[WP-Automation] Removed role '{$remove_role}' from user {$author_id}");
            }
            
            // Add role if specified and user does not already have it
            if ($add_role && !in_array($add_role, (array)$user->roles)) {
                $user->add_role($add_role);
                error_log("[WP-Automation] Added role '{$add_role}' to user {$author_id}");
            }
        }
    }
    
    /**
     * Count how many published posts of a given post type a user has.
     *
     * @param int    $user_id
     * @param string $post_type
     * @return int
     */
    private static function count_user_published_posts($user_id, $post_type) {
        $posts = get_posts([
            'post_type'      => $post_type,
            'post_status'    => 'publish',
            'author'         => $user_id,
            'posts_per_page' => -1,
            'fields'         => 'ids',
            'no_found_rows'  => true,
        ]);
        return count($posts);
    }
}