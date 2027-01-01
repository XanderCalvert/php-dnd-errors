<?php

namespace Calvert\DndErrors\Archetype;

use Calvert\DndErrors\ErrorContext;

final class Sorcerer implements ArchetypeInterface
{
    public function getSlug(): string
    {
        return 'sorcerer';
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
            "✨ A SORCERER feels wild magic surge—and misfire. ✨",
            "🔮 Innate power crackles. The runtime rejects the surge. 🔮",
            "⚡ The SORCERER’s bloodline magic stutters mid-cast. ⚡",
            "🌟 Raw magic answers… with an exception. 🌟",
            "💫 The SORCERER frowns: this was not the spell they meant. 💫",
        );

        if ($context->type === 'fatal') {
            $headers[] = "💀 BACKLASH: Fatal error—the surge consumes the caster. 💀";
            $headers[] = "🩸 The SORCERER’s power gutters out. The process is gone. 🩸";
        }

        return $headers[random_int(0, count($headers) - 1)];
    }

    private function pickFlavourLine(ErrorContext $context): string
    {
        $lines = array(
            'The sorcerer flexes their fingers: “The magic is there. The code is not.”',
            'The sorcerer mutters: “I did not study this. I simply am this. And yet it failed.”',
            'The sorcerer glares at the stack: “Wild magic, meet wild bugs.”',
            'The sorcerer sighs: “Even innate power needs a stable weave.”',
            'The sorcerer shrugs: “Sometimes the surge just… goes wrong.”',
            'The sorcerer points: “That line. That’s where the magic broke.”',
        );

        if (stripos($context->message, 'undefined') !== false) {
            $lines[] = 'The sorcerer searches their bloodline: “That name was never in the gift. Undefined.”';
            $lines[] = 'The sorcerer frowns: “You invoked a power that does not live in you.”';
        }

        if (stripos($context->message, 'null') !== false) {
            $lines[] = 'The sorcerer opens a hand: “Null. The surge found nothing to shape.”';
            $lines[] = 'The sorcerer says: “You reached for power and grasped only absence.”';
        }

        if (stripos($context->message, 'argument') !== false || stripos($context->message, 'type') !== false) {
            $lines[] = 'The sorcerer scowls: “Wrong essence for this working. Type mismatch.”';
            $lines[] = 'The sorcerer refuses: “That argument does not match the magic asked for.”';
        }

        if ($context->type === 'fatal') {
            $lines[] = 'The sorcerer lowers their hands: “Fatal. Even a surge cannot restart a dead process.”';
            $lines[] = 'The sorcerer looks around: “The weave is gone. Shutdown has begun.”';
            $lines[] = 'The sorcerer whispers: “No innate gift can restore what has already collapsed.”';
        }

        if (stripos($context->message, 'parse') !== false || stripos($context->message, 'syntax') !== false) {
            $lines[] = 'The sorcerer squints: “The syntax is wild in the wrong way. It will not parse.”';
            $lines[] = 'The sorcerer winces: “The interpreter refused the surge. Fix the words.”';
        }

        if (stripos($context->message, 'memory') !== false) {
            $lines[] = 'The sorcerer checks their reserves: “Memory is exhausted. The well is dry.”';
            $lines[] = 'The sorcerer calls a halt: “Too much power, not enough vessel. Resources are gone.”';
        }

        return $lines[random_int(0, count($lines) - 1)];
    }
}
