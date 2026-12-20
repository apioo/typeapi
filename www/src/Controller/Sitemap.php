<?php

namespace App\Controller;

use PSX\Api\Attribute\Get;
use PSX\Api\Attribute\Path;
use PSX\Framework\Controller\ControllerAbstract;
use PSX\Framework\Loader\ReverseRouter;
use PSX\Http\Environment\HttpResponse;

class Sitemap extends ControllerAbstract
{
    public function __construct(private ReverseRouter $reverseRouter)
    {
    }

    #[Get]
    #[Path('/sitemap.xml')]
    public function show(): mixed
    {
        $pages = [
            [Index::class, 'show'],
            [GettingStarted::class, 'show'],
            [Specification::class, 'show'],
            [Integration::class, 'show'],
            [Migration::class, 'show'],
            [Ecosystem::class, 'show'],
        ];

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml.= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($pages as $page) {
            $xml.= '  <url><loc>' . htmlspecialchars($this->reverseRouter->getUrl($page), ENT_XML1) . '</loc></url>' . "\n";
        }
        $xml.= '</urlset>' . "\n";

        return new HttpResponse(200, ['Content-Type' => 'application/xml'], $xml);
    }
}
