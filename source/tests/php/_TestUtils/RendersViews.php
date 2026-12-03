<?php

namespace APIVolunteerManagerIntegration\Tests\_TestUtils;

use ComponentLibrary\Init;
use DOMDocument;
use DOMElement;
use DOMXPath;

/**
 * Renders the plugin's Blade views with the component library, without WordPress.
 */
trait RendersViews
{
    private function renderView(string $viewPath, string $view, array $data): DOMXPath
    {
        $engine = (new Init([dirname(__DIR__, 4).'/'.$viewPath]))->getEngine();

        set_error_handler(
            // The component library warns about prop types outside production; that is not what these tests check.
            static fn(int $errno, string $errstr, string $errfile): bool => str_contains($errfile, 'component-library'),
            E_USER_WARNING
        );

        try {
            $html = $engine->makeView($view, $data)->render();
        } finally {
            restore_error_handler();
        }

        $document = new DOMDocument();
        @$document->loadHTML('<?xml encoding="utf-8"?>'.$html);

        return new DOMXPath($document);
    }

    private function findElement(DOMXPath $html, string $className): DOMElement
    {
        $elements = $html->query("//*[contains(concat(' ', normalize-space(@class), ' '), ' {$className} ')]");
        $element  = $elements !== false ? $elements->item(0) : null;

        $this->assertInstanceOf(DOMElement::class, $element, "Expected an element with the class '{$className}'.");

        return $element;
    }
}
