<?php
return [
    'name'        => 'Add role on post save',
    'event'       => 'save_post_visa',
    'conditions'  => [
        function($post_id, $post, $update) {
            // Only on new posts (not updates)
            return !$update && $post->post_status === 'publish';
        }
    ],
    'action'      => ['WPA_Action_AddUserRole', 'run'],
    'parameters' => [
        'role_to_add' => 'new_role',
        'role_capabilities' => [  
            'read' => true,
            'edit_posts' => false,
            'delete_posts' => false,
            'publish_posts' => false
        ]
    ],
];