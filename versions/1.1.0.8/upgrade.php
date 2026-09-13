<?php

    $this_upgrade = [
        'title'    => 'Updating Phoenix Cart 1.1.0.7 to 1.1.0.8',
        'requires' => '1.1.0.7',
        'delete'   => [],
        'disable'  => [],
        'enable'   => [],
        'sql'      => [],
        'notes'    => 'This is the 1.1.0.8 release, continuing the 1.1.0.* optimisation series.
This release includes minor bugfixes, a security fix and general updates.<br/> New Features:<ul>
    <li>[Shop] Password Forgotten is now a Notification module</li>
    <li>[Admin] Command Palette CLI introduced, eg go to orders</li>
    <li>[Admin] Template selection page</li>
</ul><br/> Bug Fixes:<ul>
    <li>[Admin] Fix Table Layout Class and Invoice page</li>
    <li>[README] [Admin] Fix developers link</li>
</ul><br/> Security Fix:<ul>
    <li>[Stripe] Fix Customer Auth</li>
</ul><br/> Other Optimisations:<ul>
    <li>[Admin] Packingslip updated to use Table Layout class</li>
    <li>[Admin] GROUP_KEYS is now flexible</li>
</ul>',
    ];

    $version_dir = __DIR__;

    require_once dirname(__DIR__) .  '/version_upgrade_builder.php';

