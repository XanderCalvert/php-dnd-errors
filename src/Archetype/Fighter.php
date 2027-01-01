<?php

namespace Calvert\DndErrors\Archetype;

use Calvert\DndErrors\ErrorContext;

final class Fighter implements ArchetypeInterface
{
    public function getSlug(): string
    {
        return 'fighter';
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
            "⚔️ A FIGHTER draws steel—an error has entered the field. ⚔️",
            "🛡️ The FIGHTER raises a shield. The stack is under assault. 🛡️",
            "🪖 Formation broken: an exception has flanked the runtime. 🪖",
            "🗡️ The FIGHTER sizes up the bug and does not like the odds. 🗡️",
            "📯 A horn sounds. Something in the code has gone to war. 📯",
        );

        if ($context->type === 'fatal') {
            $headers[] = "💀 ROUT: Fatal error—the line has collapsed. 💀";
            $headers[] = "🩸 The FIGHTER falls. There will be no second wind. 🩸";
        }

        return $headers[random_int(0, count($headers) - 1)];
    }

    private function pickFlavourLine(ErrorContext $context): string
    {
        $lines = array(
            'The fighter plants their feet: “We hold this line until the bug is found.”',
            'The fighter checks their kit: “A poor loadout for this fight.”',
            'The fighter grunts: “Point me at the offending line.”',
            'The fighter surveys the field: “This skirmish should not have happened.”',
            'The fighter tightens a gauntlet: “Discipline first. Then the counter-attack.”',
            'The fighter mutters: “I’ve seen cleaner charges than this.”',
        );

        if (stripos($context->message, 'undefined') !== false) {
            $lines[] = 'The fighter calls the roll: “That name is not in the company. Undefined.”';
            $lines[] = 'The fighter scowls: “You ordered a soldier who never enlisted.”';
        }

        if (stripos($context->message, 'null') !== false) {
            $lines[] = 'The fighter opens an empty scabbard: “Null. No weapon, no value.”';
            $lines[] = 'The fighter says: “You swung at a foe that was never there.”';
        }

        if (stripos($context->message, 'argument') !== false || stripos($context->message, 'type') !== false) {
            $lines[] = 'The fighter inspects the gear: “Wrong weapon for this engagement. Type mismatch.”';
            $lines[] = 'The fighter refuses: “That argument does not match the orders given.”';
        }

        if ($context->type === 'fatal') {
            $lines[] = 'The fighter lowers the blade: “Fatal. Even a rally cannot restart a dead process.”';
            $lines[] = 'The fighter looks around: “The field is lost. Shutdown has begun.”';
            $lines[] = 'The fighter spits: “No second wind for this one. The realm has fallen.”';
        }

        if (stripos($context->message, 'parse') !== false || stripos($context->message, 'syntax') !== false) {
            $lines[] = 'The fighter squints at the orders: “The syntax is garbled. These commands will not parse.”';
            $lines[] = 'The fighter growls: “The interpreter refused the manoeuvre. Fix the wording.”';
        }

        if (stripos($context->message, 'memory') !== false) {
            $lines[] = 'The fighter checks supplies: “Memory is exhausted. We cannot hold for ever.”';
            $lines[] = 'The fighter calls a halt: “Too much weight. The system cannot carry more.”';
        }

        return $lines[random_int(0, count($lines) - 1)];
    }
}
