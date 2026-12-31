<?php

declare(strict_types=1);

return [
    'types' => [
        'lead' => 'Lead block',
        'breaking' => 'Breaking ticker',
        'latest' => 'Latest',
        'most_read' => 'Most read',
        'category' => 'Category block',
        'event' => 'Special event block',
    ],
    'help' => [
        'lead' => 'The top stories. Pinned first, then those marked “lead”, then the newest.',
        'breaking' => 'Breaking news of the last 24 hours.',
        'latest' => 'The newest stories from every category.',
        'most_read' => 'The most viewed stories.',
        'category' => 'Stories of one category and its sub-categories.',
        'event' => 'Stories of a special event. Hidden automatically when it ends.',
    ],
    'styles' => ['big-left' => 'One big story and a list', 'grid' => 'Cards in a row', 'list' => 'Narrow column', 'opinion' => 'Opinion cards', 'banner' => 'Slim band without stories', 'day' => 'Last 24 hours', 'week' => 'Last 7 days'],
    'title' => 'Homepage',
    'intro' => 'Drag, or use the arrows, to change the order of the sections.',
    'type' => 'Section type',
    'add' => 'Add section',
    'heading' => 'Heading',
    'heading_hint' => 'Leave empty to use the usual name.',
    'items' => 'Number of stories',
    'item_count' => ':count stories',
    'style' => 'Style',
    'period' => 'Period',
    'empty' => 'No sections yet',
    'pins' => 'Pinned stories',
    'no_pins' => 'Nothing is pinned. Pin a story from its editing screen.',
    'pinned_at' => ':section, place :position',
    'until' => 'until :time',
    'unpin' => 'Unpin',
    'saved' => 'Section saved.',
    'deleted' => 'Section deleted.',
    'unpinned' => 'Story unpinned.',
];
