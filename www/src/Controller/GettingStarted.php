<?php

namespace App\Controller;

use PSX\Api\Attribute\Get;
use PSX\Api\Attribute\Path;
use PSX\Framework\Controller\ControllerAbstract;
use PSX\Framework\Http\Writer\Template;
use PSX\Framework\Loader\ReverseRouter;

class GettingStarted extends ControllerAbstract
{
    public function __construct(private ReverseRouter $reverseRouter)
    {
    }

    #[Get]
    #[Path('/getting-started')]
    public function show(): Template
    {
        $data = [
            'method' => explode('::', __METHOD__),
            'title' => 'Getting Started | TypeAPI',
            'description' => 'Write a TypeAPI specification, generate a client SDK and a server stub with the SDKgen CLI, Docker or GitHub Action, and call your API.',
            'keywords' => 'TypeAPI tutorial, getting started, client SDK, server stub, SDKgen CLI, Docker, GitHub Action',
        ];

        $templateFile = __DIR__ . '/../../resources/template/getting-started.php';
        return new Template($data, $templateFile, $this->reverseRouter);
    }
}
