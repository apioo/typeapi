<?php

namespace App\Controller;

use PSX\Api\Attribute\Get;
use PSX\Api\Attribute\Path;
use PSX\Framework\Controller\ControllerAbstract;
use PSX\Framework\Http\Writer\Template;
use PSX\Framework\Loader\ReverseRouter;

class Migration extends ControllerAbstract
{
    public function __construct(private ReverseRouter $reverseRouter)
    {
    }

    #[Get]
    #[Path('/migration/openapi')]
    public function show(): Template
    {
        $data = [
            'method' => explode('::', __METHOD__),
            'title' => 'Migrating from OpenAPI | TypeAPI',
            'description' => 'How OpenAPI and TypeAPI differ, how to convert an existing OpenAPI specification to TypeAPI and what to check afterwards.',
            'keywords' => 'OpenAPI to TypeAPI, migration, convert OpenAPI, OpenAPI alternative, comparison',
        ];

        $templateFile = __DIR__ . '/../../resources/template/migration.php';
        return new Template($data, $templateFile, $this->reverseRouter);
    }
}
