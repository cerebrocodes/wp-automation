<?php
class WPA_Action_UpdateUserMeta {
    
    public static function run($post_id, $post, $update, $automation_params = []) {
        $author_id = $post->post_author;
        $meta_key = $automation_params['meta_key'] ?? 'custom_post_count';
        $operation = $automation_params['operation'] ?? 'increment';
        
        if ($operation === 'increment') {
            $current = (int) get_user_meta($author_id, $meta_key, true);
            update_user_meta($author_id, $meta_key, $current + 1);
        } elseif ($operation === 'set_timestamp') {
            update_user_meta($author_id, $meta_key, current_time('mysql'));
        }
        
        // Add any extra logic
        do_action('wpa_user_meta_updated', $author_id, $meta_key);
    }
}