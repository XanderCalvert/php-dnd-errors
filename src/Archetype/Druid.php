<?php

namespace Calvert\DndErrors\Archetype;

use Calvert\DndErrors\ErrorContext;

final class Druid implements ArchetypeInterface
{
    public function getSlug(): string
    {
        return 'druid';
    }

    public function render(ErrorContext $context): string
    {
        $location = 'Unknown location';
        if (is_string($context->file) && is_int($context->line)) {
            $location = $context->file . ':' . $context->line;
        }

        $header = $this->pickHeader($context);
        $flavour = $this->pickFlavourLine($context);

        $body = array(
            $header,
            '',
            $flavour,
            '',
            'Message: ' . $context->message,
            'Location: ' . $location,
        );

        return implode("\n", $body) . "\n";
    }

    private function pickHeader(ErrorContext $context): string
    {
        $headers = array(
            "🌿 A DRUID senses a blight in the natural order. 🌿",
            "🍃 The DRUID wild-shapes… and the runtime refuses the form. 🍃",
            "🦉 An owl familiar hoots: something in the grove has gone wrong. 🦉",
            "🍂 The DRUID reads the signs. The codepath is diseased. 🍂",
            "🌙 Moonlight reveals a corruption in the stack. 🌙",
        );

        if ($context->type === 'fatal') {
            $headers[] = "💀 BLIGHT: Fatal error—the grove falls silent. 💀";
            $headers[] = "🩸 The DRUID kneels. Even rebirth cannot restore this process. 🩸";
        }

        return $headers[random_int(0, count($headers) - 1)];
    }

    private function pickFlavourLine(ErrorContext $context): string
    {
        $lines = array(
            'The druid presses a palm to the soil: “The land remembers where it broke.”',
            'The druid murmurs: “Nature is patient. Debugging less so.”',
            'The druid studies the broken growth: “This was not meant to wither here.”',
            'The druid listens to the wind through the stack.',
            'The druid frowns: “Something unnatural has taken root.”',
            'The druid offers: “We can heal this, if we tend the wound properly.”',
        );

        if (stripos($context->message, 'undefined') !== false) {
            $lines[] = 'The druid searches the grove: “That name has never grown here. Undefined.”';
            $lines[] = 'The druid shakes their head: “You called a creature that does not exist in this wood.”';
        }

        if (stripos($context->message, 'null') !== false) {
            $lines[] = 'The druid finds an empty nest: “Null. Nothing nested here.”';
            $lines[] = 'The druid sighs: “You reached for a living thing and grasped only absence.”';
        }

        if (stripos($context->message, 'argument') !== false || stripos($context->message, 'type') !== false) {
            $lines[] = 'The druid inspects the offering: “Wrong seed for this soil. Type mismatch.”';
            $lines[] = 'The druid says: “Caller and callee must agree on the season.”';
        }

        if ($context->type === 'fatal') {
            $lines[] = 'The druid whispers: “Fatal. Even reincarnation cannot restart a dead process.”';
            $lines[] = 'The druid looks to the canopy: “The grove has fallen. Shutdown has begun.”';
            $lines[] = 'The druid bows: “No healing word can restore what has already collapsed.”';
        }

        if (stripos($context->message, 'parse') !== false || stripos($context->message, 'syntax') !== false) {
            $lines[] = 'The druid traces the bark: “The syntax is scarred. The interpreter will not read it.”';
            $lines[] = 'The druid winces: “These runes are tangled. The rite will not parse.”';
        }

        if (stripos($context->message, 'memory') !== false) {
            $lines[] = 'The druid checks the stores: “The grove is spent. Memory is exhausted.”';
            $lines[] = 'The druid counsels rest: “Too much growth, not enough soil. Resources are gone.”';
        }

        return $lines[random_int(0, count($lines) - 1)];
    }
}
