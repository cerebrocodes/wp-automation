<?php
return [
    'name'        => 'Change role when user publishes 1 posts',
    'description' => 'When a user publishes a post, remove "old_role" role and add "new_role".',
    'event'       => 'save_post_POST_TYPE', // Replace POST_TYPE with the actual post type you want to monitor

    'conditions'  => [
        function($post_id, $post, $update) {
            // Only trigger on new posts that are published (not updates, not drafts)
            return !$update && $post->post_status === 'publish';
        }
    ],
    'action'      => ['WPA_Action_AddRemoveRoleByCount', 'run'],
    'parameters'  => [
        'post_type'          => 'POST_TYPE',
        'target_role_remove' => 'old_role',
        'target_role_add'    => 'new_role',
        'required_count'     => 1
    ]
];