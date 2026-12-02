<?php

namespace Tests;

use DOMDocument;
use DOMNodeList;
use DOMXPath;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Find elements carrying every given class (in any order, alongside any
     * other utility classes) plus optional exact attribute values. Matching
     * classes as tokens keeps tests stable when Tailwind utilities are added.
     *
     * @param  array<int, string>  $classes
     * @param  array<string, string>  $attributes
     */
    protected function elementsWithClasses(string $html, array $classes, array $attributes = [], string $tag = '*'): DOMNodeList
    {
        $dom = new DOMDocument();
        @$dom->loadHTML('<?xml encoding="UTF-8">' . $html);

        $conditions = array_map(
            fn (string $class) => sprintf('contains(concat(" ", normalize-space(@class), " "), " %s ")', $class),
            $classes
        );
        foreach ($attributes as $name => $value) {
            $conditions[] = sprintf('@%s="%s"', $name, $value);
        }

        return (new DOMXPath($dom))->query(sprintf('//%s[%s]', $tag, implode(' and ', $conditions)));
    }

    /**
     * @param  array<int, string>  $classes
     * @param  array<string, string>  $attributes
     */
    protected function assertHasElementWithClasses(string $html, array $classes, array $attributes = [], string $tag = '*'): void
    {
        $this->assertGreaterThan(
            0,
            $this->elementsWithClasses($html, $classes, $attributes, $tag)->length,
            sprintf('Failed asserting that the HTML contains <%s> with classes [%s] and attributes %s.', $tag, implode(' ', $classes), json_encode($attributes))
        );
    }
}
