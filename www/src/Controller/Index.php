<?php

namespace App\Controller;

use PSX\Api\Attribute\Get;
use PSX\Api\Attribute\Path;
use PSX\Framework\Controller\ControllerAbstract;
use PSX\Framework\Http\Writer\Template;
use PSX\Framework\Loader\ReverseRouter;

class Index extends ControllerAbstract
{
    private ReverseRouter $reverseRouter;

    public function __construct(ReverseRouter $reverseRouter)
    {
        $this->reverseRouter = $reverseRouter;
    }

    #[Get]
    #[Path('/')]
    public function show(): Template
    {
        $data = [
            'method' => explode('::', __METHOD__),
            'title' => 'OpenAPI alternative for type-safe code generation | TypeAPI',
            'description' => 'TypeAPI is an OpenAPI alternative: a JSON format to describe REST APIs and generate type-safe client SDKs and server stubs.',
            'keywords' => 'TypeAPI, OpenAPI alternative, REST API, API description, code generation, type-safe, client SDK, server stub'
        ];

        $templateFile = __DIR__ . '/../../resources/template/index.php';
        return new Template($data, $templateFile, $this->reverseRouter);
    }
}
