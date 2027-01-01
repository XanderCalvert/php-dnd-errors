<?php

namespace Calvert\DndErrors\Archetype;

use Calvert\DndErrors\ErrorContext;

final class Warlock implements ArchetypeInterface
{
    public function getSlug(): string
    {
        return 'warlock';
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
            "🕯️ A WARLOCK’s patron stirs—an error has broken the pact. 🕯️",
            "👁️ Eldritch sight reveals corruption in the stack. 👁️",
            "📜 The WARLOCK consults the pact. The terms were not honoured. 📜",
            "🖤 Otherworldly power answers… with an exception. 🖤",
            "🧿 The WARLOCK feels the patron’s displeasure. Something is wrong. 🧿",
        );

        if ($context->type === 'fatal') {
            $headers[] = "💀 BROKEN PACT: Fatal error—the patron withdraws. 💀";
            $headers[] = "🩸 The WARLOCK kneels. Even the patron cannot restore this process. 🩸";
        }

        return $headers[random_int(0, count($headers) - 1)];
    }

    private function pickFlavourLine(ErrorContext $context): string
    {
        $lines = array(
            'The warlock murmurs to an unseen patron: “This was not in the bargain.”',
            'The warlock studies the error as if it were a clause gone sour.',
            'The warlock says: “Power has a price. So does sloppy code.”',
            'The warlock traces a sigil: “The pact is intact. The runtime is not.”',
            'The warlock frowns: “My patron is unimpressed. So am I.”',
            'The warlock offers: “We can renegotiate this… after we find the fault.”',
        );

        if (stripos($context->message, 'undefined') !== false) {
            $lines[] = 'The warlock checks the pact: “That name was never written in. Undefined.”';
            $lines[] = 'The warlock shakes their head: “You invoked a servant the patron never granted.”';
        }

        if (stripos($context->message, 'null') !== false) {
            $lines[] = 'The warlock opens an empty palm: “Null. The patron sent nothing.”';
            $lines[] = 'The warlock sighs: “You reached for a boon and grasped only absence.”';
        }

        if (stripos($context->message, 'argument') !== false || stripos($context->message, 'type') !== false) {
            $lines[] = 'The warlock inspects the offering: “Wrong tribute for this clause. Type mismatch.”';
            $lines[] = 'The warlock says: “Caller and callee must honour the same terms.”';
        }

        if ($context->type === 'fatal') {
            $lines[] = 'The warlock whispers: “Fatal. Even the patron cannot restart a dead process.”';
            $lines[] = 'The warlock looks away: “The pact-chamber is silent. Shutdown has begun.”';
            $lines[] = 'The warlock bows: “No eldritch bargain can restore what has already collapsed.”';
        }

        if (stripos($context->message, 'parse') !== false || stripos($context->message, 'syntax') !== false) {
            $lines[] = 'The warlock studies the contract: “The syntax is broken. The pact will not parse.”';
            $lines[] = 'The warlock winces: “These clauses are disordered. The interpreter refuses the rite.”';
        }

        if (stripos($context->message, 'memory') !== false) {
            $lines[] = 'The warlock notes: “The patron’s gifts are spent. Memory is exhausted.”';
            $lines[] = 'The warlock counsels rest: “We have drawn all we can. Resources are gone.”';
        }

        return $lines[random_int(0, count($lines) - 1)];
    }
}
