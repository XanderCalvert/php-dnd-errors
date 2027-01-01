<?php

namespace Calvert\DndErrors\Archetype;

use Calvert\DndErrors\ErrorContext;

final class Rogue implements ArchetypeInterface
{
    public function getSlug(): string
    {
        return 'rogue';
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
            "🗡️ A ROGUE slips from the shadows—and trips a runtime trap. 🗡️",
            "🗝️ LOCKPICKED: An exception has forced the latch. 🗝️",
            "🥷 The ROGUE cases the stack… and finds it poorly guarded. 🥷",
            "🪙 SLEIGHT OF HAND: Something vanished from the codepath. 🪙",
            "🎭 The ROGUE checks for traps. The runtime was not disarmed. 🎭",
        );

        if ($context->type === 'fatal') {
            $headers[] = "💀 CRITICAL HIT: Fatal error—no death save this round. 💀";
            $headers[] = "🩸 The ROGUE’s last gambit fails. The heist is over. 🩸";
        }

        return $headers[random_int(0, count($headers) - 1)];
    }

    private function pickFlavourLine(ErrorContext $context): string
    {
        $lines = array(
            'The rogue mutters: “Should’ve cased the joint before we ran this.”',
            'The rogue palms a dagger: “Someone left a trap in the codepath.”',
            'The rogue grins: “Every mark leaves a trail. This one left a stack.”',
            'The rogue whispers: “Quiet now. We’re debugging, not looting.”',
            'The rogue checks the shadows: “The bug is still in the room.”',
            'The rogue sighs: “I can pick a lock. I cannot pick sense from this mess.”',
        );

        if (stripos($context->message, 'undefined') !== false) {
            $lines[] = 'The rogue searches empty pockets: “That name was never on the guest list.”';
            $lines[] = 'The rogue frowns: “You called a contact who does not exist. Undefined.”';
        }

        if (stripos($context->message, 'null') !== false) {
            $lines[] = 'The rogue opens the chest: “Empty. Null. Not even a copper.”';
            $lines[] = 'The rogue shrugs: “You reached for loot and found nothing at all.”';
        }

        if (stripos($context->message, 'argument') !== false || stripos($context->message, 'type') !== false) {
            $lines[] = 'The rogue eyes the goods: “Wrong fence, wrong type. This deal is off.”';
            $lines[] = 'The rogue tuts: “You handed over the wrong argument. The fence won’t take it.”';
        }

        if ($context->type === 'fatal') {
            $lines[] = 'The rogue sheathes the blade: “No second chance. The job has gone south.”';
            $lines[] = 'The rogue slips away: “Fatal. Even I cannot sneak past a dead process.”';
            $lines[] = 'The rogue whispers: “The hideout is compromised. Shutdown has begun.”';
        }

        if (stripos($context->message, 'parse') !== false || stripos($context->message, 'syntax') !== false) {
            $lines[] = 'The rogue squints at the cipher: “The syntax is scrambled. I cannot read the mark.”';
            $lines[] = 'The rogue taps the note: “Your code doesn’t parse. The fence refuses the job.”';
        }

        if (stripos($context->message, 'memory') !== false) {
            $lines[] = 'The rogue checks the bag: “We’re out of carrying capacity. Memory is spent.”';
            $lines[] = 'The rogue warns: “Too much loot, not enough pack. The system is overloaded.”';
        }

        return $lines[random_int(0, count($lines) - 1)];
    }
}
