<?php

namespace App\Parsers;

class Parser
{
    public static function apply(?string $string, array $parsers): ?string
    {

        $parsedString = htmlspecialchars($string);

        foreach ($parsers as $parser) {

            if (! is_string($parser) || ! class_exists($parser)) {
                throw new \InvalidArgumentException('Invalid parser :'.$parser);
            }

            $parserClass = new $parser;

            if (! $parserClass instanceof Parseable) {
                throw new \InvalidArgumentException('Parser '.$parser.' must implement '.Parseable::class.' interface');
            }

            $parsedString = $parserClass->parse($parsedString);
        }

        return $parsedString;
    }
}
