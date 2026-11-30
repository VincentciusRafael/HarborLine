<?php

return [
    'draft_notice' => 'This document is still a draft and has not been reviewed by qualified legal counsel. Harborline cannot be published until this review is complete (see docs/DECISIONS.md).',

    'terms_title' => 'Terms & Conditions',
    'terms_intro' => [
        'Harborline is an internal service for students invited by campus staff or the organizing team. There is no self-registration.',
        'By using Harborline, you agree to provide accurate profile information (major, year, interests) to the extent you choose to fill it in — an empty profile is still allowed.',
        'Content posted by organizers (opportunities) and students (suggested resources) goes through moderation before it appears publicly in the app. Harborline may reject content that is inaccurate or inappropriate.',
        'An account deactivated by the superadmin loses access to the panel, but can still read these legal pages and sign out of any active session.',
    ],

    'privacy_title' => 'Privacy Policy',
    'privacy_intro' => [
        'Harborline stores limited personal data: name, campus email, major, year of study, program track, interests, and — only if you turn it on yourself — a contact method for peer discovery.',
        'The "Study Peers" feature is opt-in (peer_visible). Your name, major, year, and shared interests are shown to other students only if you turn this visibility on. Your contact info is shown only if you separately consent (contact_consent).',
        'Processing data for the Study Peers feature follows the principles of Indonesia\'s Personal Data Protection Law (UU PDP): explicit consent (opt-in), a clear purpose (helping students find study partners with the same major/interests), and you can turn it off at any time — the change takes effect immediately.',
        'Your data is not sold or shared with third parties beyond what the platform needs operationally (for example, an email service to send invitations).',
        'Deleting your account (done by the superadmin) marks your data as soft-deleted; you no longer appear in the study peers list, and opportunities you manage remain visible marked "Organizer unavailable".',
    ],

    'sla_title' => 'Service Level Agreement (SLA)',
    'sla_intro' => [
        'Harborline is operated on a best-effort basis by Tim Dukun Debug, with no contractually guaranteed uptime target for this pilot version.',
        'No service credits or compensation are offered for outages, per this version\'s SLA_CREDIT_ENABLED=false configuration.',
        'Technical support is available through the pilot organizing team\'s internal channels, not a public 24/7 support line.',
    ],
];
