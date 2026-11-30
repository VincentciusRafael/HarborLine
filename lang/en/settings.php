<?php

return [
    'title' => 'Platform Settings',
    'updated' => 'Settings saved successfully.',

    'section_branding' => 'Platform Branding',
    'field_platform_name' => 'Platform Name',
    'field_platform_name_help' => 'Leave empty to use the default name from app configuration.',

    'section_guides' => 'Guides & Help',
    'field_guides_enabled' => 'Show the floating help button',

    'section_language' => 'Language and Timezone',
    'field_default_locale' => 'Default language for new visitors',
    'field_default_timezone' => 'Default display timezone',

    'section_security' => 'Platform Security',
    'field_password_min_length' => 'Minimum password length',

    'section_maintenance' => 'Maintenance Mode',
    'field_maintenance_mode' => 'Enable maintenance mode',
    'field_maintenance_mode_help' => 'When on, only the superadmin can access the panel. Other users see a maintenance page.',
    'field_maintenance_message' => 'Maintenance Message (optional)',

    'save' => 'Save Settings',

    'section_llm' => 'LLM Integration',
    'llm_notice' => 'Standard platform capability. No feature in Harborline currently uses this integration.',
    'llm_updated' => 'LLM settings saved successfully.',
    'field_llm_provider' => 'Provider',
    'field_llm_mode' => 'Mode',
    'llm_mode_cloud' => 'Cloud (API key)',
    'llm_mode_local' => 'Local (self-hosted)',
    'field_llm_api_key' => 'API Key',
    'field_llm_api_key_current' => 'Stored: :masked',
    'field_llm_api_key_help' => 'Leave empty to keep the currently stored key unchanged.',
    'field_llm_base_url' => 'Base URL',
    'field_llm_model_name' => 'Model Name',
    'field_llm_is_active' => 'Enable this integration',
    'save_llm' => 'Save LLM Settings',
    'test_connection' => 'Test Connection',
    'llm_test_ok' => 'Base URL is reachable.',
    'llm_test_unreachable' => 'Base URL could not be reached.',
    'llm_test_missing_base_url' => 'Fill in the Base URL first.',
    'llm_test_missing_fields' => 'Fill in the API Key and Model Name first.',
    'llm_test_fields_present' => 'API Key and Model Name are filled in.',
];
