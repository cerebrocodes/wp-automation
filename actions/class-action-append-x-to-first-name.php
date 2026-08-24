<?php
// class-action-append-x-to-first-name.php
class WPA_Action_AppendXToFirstName {
    
    public static function run($post_id, $post, $automation_params = []) {
        // Get the author ID
        $author_id = $post->post_author;
        if (!$author_id) return;
        
        // Get current first name (user meta)
        $current_first_name = get_user_meta($author_id, 'first_name', true);
        if ($current_first_name === '') {
            $current_first_name = '';
        }
        
        // Append "X" (no limits, no checks)
        $new_first_name = $current_first_name . 'X';
        
        // Update the first name
        update_user_meta($author_id, 'first_name', $new_first_name);

        //error_log("AppendXToFirstName ran for user {$author_id}, new first name: {$new_first_name}");
    }
}