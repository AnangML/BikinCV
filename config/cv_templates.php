<?php

declare(strict_types=1);

return [
    'groups' => [
        [
            'key' => 'ats',
            'label' => 'Klasik & Korporat (1 Kolom · 100% ATS)',
            'items' => [
                ['id' => 'classic', 'label' => 'The Classic Executive', 'groupKey' => 'ats', 'photoFeatured' => false, 'badge' => '1 Kolom'],
                ['id' => 'modern', 'label' => 'Modern Minimalist', 'groupKey' => 'ats', 'photoFeatured' => true, 'badge' => '1 Kolom · Foto'],
                ['id' => 'tech', 'label' => 'Tech & Engineering', 'groupKey' => 'ats', 'photoFeatured' => false, 'badge' => '1 Kolom'],
                ['id' => 'compact', 'label' => 'Compact One-Pager', 'groupKey' => 'ats', 'photoFeatured' => false, 'badge' => 'Padat'],
                ['id' => 'academic', 'label' => 'Academic & Ivy League', 'groupKey' => 'ats', 'photoFeatured' => false, 'badge' => 'Akademik'],
                ['id' => 'nordic', 'label' => 'The Nordic Clean', 'groupKey' => 'ats', 'photoFeatured' => false, 'badge' => 'Minimalis'],
                ['id' => 'finance', 'label' => 'Finance & Wall Street', 'groupKey' => 'ats', 'photoFeatured' => false, 'badge' => '1 Kolom'],
                ['id' => 'corporate', 'label' => 'Corporate Enterprise', 'groupKey' => 'ats', 'photoFeatured' => false, 'badge' => 'Korporat'],
                ['id' => 'harvard', 'label' => "The Harvard / Jake's ATS", 'groupKey' => 'ats', 'photoFeatured' => false, 'badge' => 'LaTeX'],
                ['id' => 'formal', 'label' => 'The Formal BUMN & Corporate', 'groupKey' => 'ats', 'photoFeatured' => true, 'badge' => 'BUMN · Foto'],
            ],
        ],
        [
            'key' => 'modern',
            'label' => 'Modern & Ekspresif (1 Kolom · 100% ATS)',
            'items' => [
                ['id' => 'bold', 'label' => 'The Bold Header (Foto & Banner)', 'groupKey' => 'modern', 'photoFeatured' => true, 'badge' => 'Banner · Foto'],
                ['id' => 'banner', 'label' => 'The Signature Dark Banner', 'groupKey' => 'modern', 'photoFeatured' => true, 'badge' => 'Banner · Foto'],
                ['id' => 'editorial', 'label' => 'The Editorial / Modern Creative', 'groupKey' => 'modern', 'photoFeatured' => true, 'badge' => 'Editorial · Foto'],
            ],
        ],
    ],
    'filters' => [
        ['key' => 'all', 'label' => 'Semua (13)'],
        ['key' => 'ats', 'label' => 'Klasik & Korporat (10)'],
        ['key' => 'modern', 'label' => 'Modern & Ekspresif (3)'],
        ['key' => 'photo', 'label' => 'Unggulan Foto (5)'],
    ],
];
