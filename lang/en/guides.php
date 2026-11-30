<?php

return [
    'open_button' => 'Open guide',
    'index_title' => 'User Guide',

    'topics' => [
        'memulai' => [
            'title' => 'Getting Started with Harborline',
            'body' => [
                'Harborline helps you find scholarships, competitions, and campus events, with their study resources attached, all in one place.',
                'After accepting your invitation and setting a password, complete your profile under Profile so recommendations fit you better.',
                'The main menu is on the left: Browse Opportunities, Saved Opportunities, Study Peers, and Profile.',
            ],
        ],
        'jelajah-peluang' => [
            'title' => 'Filtering and Searching Opportunities',
            'body' => [
                'On the Browse Opportunities page, use the category, major, interest, and deadline range filters to narrow the list.',
                'The keyword box searches title and description, case-insensitively.',
                'Turn on "Show expired" to see opportunities past their deadline.',
                'Click Save on an opportunity card to add it to Saved Opportunities.',
            ],
        ],
        'profil-minat' => [
            'title' => 'Filling In Your Major and Interests',
            'body' => [
                'Open the Profile menu to fill in your major, year, program track, and up to 10 interests.',
                'A more complete profile makes the Browse page order better match you — each card shows its recommendation reason.',
                'An empty profile is still valid; opportunities fall back to nearest-deadline order.',
            ],
        ],
        'teman-belajar' => [
            'title' => 'Turning On Study Peer Visibility',
            'body' => [
                'Study Peers is opt-in. Turn on "Show me to other students" on the Profile page to start appearing to students with the same major or interests.',
                'Your contact info only shows up if you separately agree to the contact consent field.',
                'You can turn visibility off any time — the change takes effect immediately, you disappear from others\' lists right away.',
            ],
        ],
        'usul-materi' => [
            'title' => 'Suggesting a Study Resource',
            'body' => [
                'On an opportunity\'s detail page, open "Suggest a study resource" to submit a link or note.',
                'Your suggestion waits for moderator approval before other students see it.',
                'The same URL cannot be suggested twice for the same opportunity.',
            ],
        ],
        'posting-peluang' => [
            'title' => 'Creating and Updating Opportunities (Organizer)',
            'body' => [
                'Open My Opportunities, then "Create Opportunity" to submit a new one. It always starts as "Pending Moderation".',
                'Scholarships and competitions require a deadline; events may skip a registration deadline.',
                'Changing the title, deadline, or source link on an already-published opportunity sends it back to moderation.',
                'An opportunity with the same title and deadline as one you already have gets rejected as a duplicate.',
            ],
        ],
        'moderasi-peluang' => [
            'title' => 'Approving or Rejecting Opportunities (Moderator)',
            'body' => [
                'Open the Moderation menu to see opportunities and resources waiting for approval.',
                'Approving an already-published opportunity does nothing (safe to click repeatedly).',
                'Rejecting requires a short reason, which the organizer will see.',
                'A rejected opportunity must be edited by the organizer before it can be approved again.',
            ],
        ],
        'impor-pengguna' => [
            'title' => 'Inviting and Importing Users (Superadmin)',
            'body' => [
                'Open Users & Import to invite a single user or upload a CSV for bulk import.',
                'CSV columns: name, email, major, year, program_track. Bad rows are reported by row number without failing good rows.',
                'Large imports are processed via queue and the report may be delayed a few minutes.',
                'Resending an invitation makes the previous link stop working.',
            ],
        ],
        'akun-keamanan' => [
            'title' => 'Account and Security',
            'body' => [
                'Use the "Forgot password?" link on the sign-in page to reset your password by email.',
                'Sign out of your session from the panel any time.',
                'Contact the superadmin if you need to change your email or your account was deactivated by mistake.',
            ],
        ],
        'pengguna' => [
            'title' => 'Managing Users (Superadmin)',
            'body' => [
                'The user list under Users & Import shows active, deactivated, or deleted status.',
                'The last superadmin cannot be deactivated — the system rejects it automatically.',
                'Deactivating a user stops their panel access without deleting their historical data.',
            ],
        ],
        'audit-log' => [
            'title' => 'Reading the Activity Log (Superadmin)',
            'body' => [
                'Open the Activity Log menu to see opportunity and resource approvals and rejections, role changes, CSV imports, settings changes, and data exports.',
                'The list is newest-first and shows the time, action, actor, and changed object.',
                'Use this page to trace who changed what when a user reports a problem.',
            ],
        ],
        'maintenance' => [
            'title' => 'Maintenance Mode (Superadmin)',
            'body' => [
                'Open Settings, then the Maintenance section, to turn on maintenance mode before a deploy or data fix.',
                'While on, regular users see the 503 maintenance page; superadmins can still sign in to turn it back off.',
                'Sign-in, sign-out, and legal pages stay reachable for everyone so a superadmin never gets locked out.',
            ],
        ],
        'bantuan' => [
            'title' => 'More Help',
            'body' => [
                'If you run into a technical issue, contact the pilot organizing team through your campus\'s internal channel.',
                'Harborline is still in pilot — some features may change based on user feedback.',
            ],
        ],
    ],
];
