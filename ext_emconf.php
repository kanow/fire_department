<?php /** @noinspection PhpUndefinedVariableInspection */

/**
 * Extension Manager/Repository config file for ext "fire_department".
 */
$EM_CONF[$_EXTKEY] = [
    'title' => 'Fire department TYPO3 website theme',
    'description' => 'Complete TYPO3 site package (theme) to build a website for a fire department. With the extension "operations" you can show operations on the website. For latest news are templates for "news" extension prepared. The whole template is optimized for mobile devices too.',
    'category' => 'templates',
    'author' => 'Karsten Nowak',
    'author_email' => 'captnnowi@gmx.de',
    'version' => '1.4.0',
    'state' => 'beta',
    'constraints' => [
        'depends' => [
            'typo3' => '13.4.0 - 14.3.99',
            'fluid_styled_content' => '13.4.0 - 14.3.99',
            'operations' => '8.2.2 - 0.0.0',
            'news' => '12.3.0 - 0.0.0',
        ],
        'suggests' => [
            'seo' => '13.4.0 - 14.3.99',
        ],
    ],
];
