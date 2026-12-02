<?php
// data.php — les données du projet, stockées en mémoire dans des tableaux.
// Ce fichier ne contient ni logique ni HTML : il retourne seulement les données.
return [
    'user' => 'Fatima',

    'menu' => [
        ['icon' => '⌂', 'label' => 'Dashboard', 'page' => 'dashboard', 'top' => true],
        ['icon' => '☷', 'label' => 'My Tasks',  'page' => 'tasks',     'top' => true],
        ['icon' => '▦', 'label' => 'Calendar',  'page' => 'calendar',  'top' => true],
        ['icon' => '▤', 'label' => 'Notes',     'page' => 'notes',     'top' => true],
        ['icon' => '⚙', 'label' => 'Settings',  'page' => 'settings',  'top' => false],
    ],

    'tasks' => [
        ['subject' => 'Math',    'title' => 'Exercise 3',        'done' => true,  'priority' => 'high'],
        ['subject' => 'English', 'title' => 'Read chapter 2',    'done' => false, 'priority' => 'medium'],
        ['subject' => 'Project', 'title' => 'Finish the design', 'done' => false, 'priority' => 'high'],
        ['subject' => 'Science', 'title' => 'Revision',          'done' => false, 'priority' => 'low'],
    ],

    // Heures d'étude par jour
    'week' => [
        'Mon' => 1.5, 'Tue' => 2.5, 'Wed' => 1.0, 'Thu' => 3.0,
        'Fri' => 1.5, 'Sat' => 2.0, 'Sun' => 1.5,
    ],

    'weekly_goal' => 20,   // heures
    'study_today' => 3,    // heures

    'upcoming' => [
        ['title' => 'Biology revision', 'time' => '2:00 PM'],
    ],
];