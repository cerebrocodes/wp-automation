<?php
// class-action-log-post-publish.php
class WPA_Action_LogPostPublish {
    
    public static function run($post_id, $post, $automation_params = []) {
        // Prepare a log entry
        $log_entry = sprintf(
            "[%s] Post published - ID: %d, Title: %s, Author: %s (ID: %d)\n",
            current_time('mysql'),
            $post_id,
            $post->post_title,
            $post->post_author,
            $post->post_author
        );
        
        // Write to debug.log
        error_log($log_entry);
        
        // Also set a transient (visible admin notice)
        set_transient('wpa_last_published_post', $log_entry, 60);
    }
}