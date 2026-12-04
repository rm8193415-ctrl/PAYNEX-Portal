<?php
// Sidebar structure. 'slug' becomes /user/<slug>.
return [
  'Dashboard' => [
    ['Dashboard',        'dashboard',        'grid'],
    ['Add Funds',        'add-funds',        'plus'],
    ['Payment Link',     'payment-link',     'link'],
    ['Transactions',     'transactions',     'swap',  [['All', 'transactions/all'], ['Completed', 'transactions/completed'], ['Pending', 'transactions/pending']]],
    ['Invoice',          'invoice',          'file',  [['All Invoices', 'invoice/all'], ['Create Invoice', 'invoice/create']]],
    ['Data',             'data',             'db',    [['Stored Data', 'data/stored']]],
    ['Brands',           'brands',           'tag'],
    ['Devices',          'devices',          'phone'],
    ['Payment Settings', 'payment-settings', 'cog',   [['Payment Methods', 'payment-settings/methods'], ['API Keys', 'payment-settings/api-keys']]],
  ],
  'Others' => [
    ['Affiliates',       'affiliates',       'users'],
    ['Support Tickets',  'support-tickets',  'life'],
    ['Plans',            'plans',            'layers'],
    ['My Plan',          'my-plan',          'check'],
    ['Android App',      'android-app',      'phone'],
    ['Home Page',        'home-page',        'globe'],
    ['Developer Docs',   'developer-docs',   'code'],
    ['Our Support',      'our-support',      'headset', [['Contact Us', 'our-support/contact']]],
  ],
];
