wp-automation/
├── wp-automation.php                 # Main plugin file
├── includes/
│   ├── class-automation-loader.php   # Discovers and loads automation configs
│   ├── class-event-manager.php       # Hooks into WordPress events
│   ├── class-action-executor.php     # Executes action callbacks
│   └── class-automation-registry.php # Stores registered automations
├── automations/                      # Configuration files (hardcoded automations)
│   ├── automation-post-creation.php
│   ├── automation-user-update.php
│   └── ... (add more as needed)
├── actions/                          # Action handler classes
│   ├── class-update-user-meta.php
│   ├── class-send-email.php
│   ├── class-add-user-role.php
│   └── ... (other actions)
├── conditions/ (optional)            # Condition check classes
│   └── class-check-post-status.php
└── vendor/ (if using composer autoloading)