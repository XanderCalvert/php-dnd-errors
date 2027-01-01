<?php

namespace Calvert\DndErrors\Archetype;

use Calvert\DndErrors\ErrorContext;

final class Barbarian implements ArchetypeInterface
{
    public function getSlug(): string
    {
        return 'barbarian';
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
            "🪓 A BARBARIAN hears the crash of battle—and of the runtime. 🪓",
            "💢 RAGE: An exception has dared to show its face. 💢",
            "🛡️ The BARBARIAN swings first. The bug swings back. 🛡️",
            "🔥 Something broke. The BARBARIAN intends to break it further, then fix it. 🔥",
            "📯 The BARBARIAN roars: the stack has been disturbed. 📯",
        );

        if ($context->type === 'fatal') {
            $headers[] = "💀 BERSERK ENDING: Fatal error—the warband falls. 💀";
            $headers[] = "🩸 The BARBARIAN drops to one knee. The fight is over. 🩸";
        }

        return $headers[random_int(0, count($headers) - 1)];
    }

    private function pickFlavourLine(ErrorContext $context): string
    {
        $lines = array(
            'The barbarian glares at the offending line as if it insulted their clan.',
            'The barbarian grunts: “Point me at the bug. I will handle the rest.”',
            'The barbarian cracks their knuckles: “Debugging is just combat with extra steps.”',
            'The barbarian sniffs the air: “Something here smells of failure.”',
            'The barbarian plants their feet: “We do not flee a stack trace.”',
            'The barbarian mutters: “Clever magic. Shame it exploded.”',
        );

        if (stripos($context->message, 'undefined') !== false) {
            $lines[] = 'The barbarian bellows: “You called a warrior who never joined the warband!”';
            $lines[] = 'The barbarian squints: “That name is undefined. I cannot hit what is not there.”';
        }

        if (stripos($context->message, 'null') !== false) {
            $lines[] = 'The barbarian opens an empty fist: “Null. Nothing to smash. Disappointing.”';
            $lines[] = 'The barbarian growls: “You promised a foe and handed me air.”';
        }

        if (stripos($context->message, 'argument') !== false || stripos($context->message, 'type') !== false) {
            $lines[] = 'The barbarian scowls: “Wrong weapon for this fight. Type mismatch.”';
            $lines[] = 'The barbarian refuses the offering: “That argument is not what was asked for.”';
        }

        if ($context->type === 'fatal') {
            $lines[] = 'The barbarian lowers the axe: “Fatal. Even rage cannot restart a dead process.”';
            $lines[] = 'The barbarian looks around: “The battlefield is gone. Shutdown has begun.”';
            $lines[] = 'The barbarian spits: “No second wind for this one. The realm has fallen.”';
        }

        if (stripos($context->message, 'parse') !== false || stripos($context->message, 'syntax') !== false) {
            $lines[] = 'The barbarian squints at the runes: “This syntax is gibberish. It will not parse.”';
            $lines[] = 'The barbarian growls: “The interpreter refused the challenge. Fix the words.”';
        }

        if (stripos($context->message, 'memory') !== false) {
            $lines[] = 'The barbarian checks the supplies: “Memory is exhausted. We cannot rage for ever.”';
            $lines[] = 'The barbarian calls a halt: “Too much weight. The system cannot carry more.”';
        }

        return $lines[random_int(0, count($lines) - 1)];
    }
}
