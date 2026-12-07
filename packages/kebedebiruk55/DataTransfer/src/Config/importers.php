<?php

return [
    'persons' => [
        'title'       => 'data_transfer::app.importers.persons.title',
        'importer'    => 'kebedebiruk55\DataTransfer\Helpers\Importers\Persons\Importer',
        'sample_path' => 'data-transfer/samples/persons.csv',
    ],

    'products' => [
        'title'       => 'data_transfer::app.importers.products.title',
        'importer'    => 'kebedebiruk55\DataTransfer\Helpers\Importers\Products\Importer',
        'sample_path' => 'data-transfer/samples/products.csv',
    ],

    'leads' => [
        'title'       => 'data_transfer::app.importers.leads.title',
        'importer'    => 'kebedebiruk55\DataTransfer\Helpers\Importers\Leads\Importer',
        'sample_path' => 'data-transfer/samples/leads.csv',
    ],
];
