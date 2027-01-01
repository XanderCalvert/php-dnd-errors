<?php

namespace Calvert\DndErrors\Archetype;

use Calvert\DndErrors\ErrorContext;

final class Monk implements ArchetypeInterface
{
    public function getSlug(): string
    {
        return 'monk';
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
            "🥋 A MONK stills their breath—and hears a flaw in the runtime. 🥋",
            "☯️ The MONK centres themselves. The stack is out of balance. ☯️",
            "🙏 An exception breaks the MONK’s meditation. 🙏",
            "🌀 Ki falters. Something in the code has lost its flow. 🌀",
            "🪷 The MONK opens one eye: this error was not invited. 🪷",
        );

        if ($context->type === 'fatal') {
            $headers[] = "💀 STILLNESS: Fatal error—the breath does not return. 💀";
            $headers[] = "🩸 The MONK bows. Even perfect form cannot restore this process. 🩸";
        }

        return $headers[random_int(0, count($headers) - 1)];
    }

    private function pickFlavourLine(ErrorContext $context): string
    {
        $lines = array(
            'The monk sits with the error, neither rushing nor retreating.',
            'The monk murmurs: “Balance first. Then we mend what broke.”',
            'The monk traces the stack as if following a kata.',
            'The monk says quietly: “The mind that wrote this was not centred.”',
            'The monk exhales: “Every flaw is a teacher, if we listen.”',
            'The monk places a hand on the parchment: “Here. This is where the form failed.”',
        );

        if (stripos($context->message, 'undefined') !== false) {
            $lines[] = 'The monk searches the monastery rolls: “That name was never initiated. Undefined.”';
            $lines[] = 'The monk shakes their head: “You invoked a student who does not exist.”';
        }

        if (stripos($context->message, 'null') !== false) {
            $lines[] = 'The monk opens empty hands: “Null. The bowl holds nothing.”';
            $lines[] = 'The monk sighs: “You reached for ki and found only absence.”';
        }

        if (stripos($context->message, 'argument') !== false || stripos($context->message, 'type') !== false) {
            $lines[] = 'The monk corrects the stance: “Wrong form for this technique. Type mismatch.”';
            $lines[] = 'The monk says: “Caller and callee must move as one.”';
        }

        if ($context->type === 'fatal') {
            $lines[] = 'The monk whispers: “Fatal. Even stillness cannot restart a dead process.”';
            $lines[] = 'The monk looks away: “The temple is quiet. Shutdown has begun.”';
            $lines[] = 'The monk bows: “No restoration can mend what has already collapsed.”';
        }

        if (stripos($context->message, 'parse') !== false || stripos($context->message, 'syntax') !== false) {
            $lines[] = 'The monk studies the scroll: “The syntax is broken. The form will not parse.”';
            $lines[] = 'The monk winces: “These steps are disordered. The interpreter refuses the kata.”';
        }

        if (stripos($context->message, 'memory') !== false) {
            $lines[] = 'The monk notes: “The monastery stores are spent. Memory is exhausted.”';
            $lines[] = 'The monk counsels rest: “We have given all we can. Resources are gone.”';
        }

        return $lines[random_int(0, count($lines) - 1)];
    }
}
