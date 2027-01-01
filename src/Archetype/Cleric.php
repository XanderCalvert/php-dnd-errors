<?php

namespace Calvert\DndErrors\Archetype;

use Calvert\DndErrors\ErrorContext;

final class Cleric implements ArchetypeInterface
{
    public function getSlug(): string
    {
        return 'cleric';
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
            "🙏 A CLERIC senses unrest in the divine order. 🙏",
            "⚕️ The CLERIC raises a holy symbol—an error profanes the rite. ⚕️",
            "🕯️ Bless this runtime, for it has sinned. 🕯️",
            "📿 The CLERIC prepares a healing word. The wound is in the stack. 📿",
            "✨ Divine favour wavers. Something in the code is unwell. ✨",
        );

        if ($context->type === 'fatal') {
            $headers[] = "💀 LAST RITES: Fatal error—the spirit has departed. 💀";
            $headers[] = "🩸 The CLERIC kneels. No resurrection will restore this process. 🩸";
        }

        return $headers[random_int(0, count($headers) - 1)];
    }

    private function pickFlavourLine(ErrorContext $context): string
    {
        $lines = array(
            'The cleric murmurs a quiet prayer over the broken line.',
            'The cleric offers: “We can mend this, if we tend the wound properly.”',
            'The cleric consults the sacred texts… and finds a stack trace.',
            'The cleric lays a hand on the parchment: “Peace. Then diagnosis.”',
            'The cleric frowns gently: “This is not how the rite was written.”',
            'The cleric lights a candle: “Let us see clearly what went wrong.”',
        );

        if (stripos($context->message, 'undefined') !== false) {
            $lines[] = 'The cleric intones: “You invoked a saint who is not in the canon.”';
            $lines[] = 'The cleric shakes their head: “That name has never been consecrated. Define it.”';
        }

        if (stripos($context->message, 'null') !== false) {
            $lines[] = 'The cleric opens empty hands: “You offered a blessing of nothing. Null.”';
            $lines[] = 'The cleric sighs: “The chalice is empty. There is no value to receive.”';
        }

        if (stripos($context->message, 'argument') !== false || stripos($context->message, 'type') !== false) {
            $lines[] = 'The cleric corrects the offering: “The rite demands the proper type. Honour it.”';
            $lines[] = 'The cleric says: “Caller and callee must share the same sacrament.”';
        }

        if ($context->type === 'fatal') {
            $lines[] = 'The cleric whispers last rites: “The process has left this plane.”';
            $lines[] = 'The cleric attempts Revivify… but shutdown has already begun.';
            $lines[] = 'The cleric bows: “Even divine magic cannot restore a fatal collapse.”';
        }

        if (stripos($context->message, 'parse') !== false || stripos($context->message, 'syntax') !== false) {
            $lines[] = 'The cleric studies the scripture: “The syntax is broken. The prayer will not parse.”';
            $lines[] = 'The cleric winces: “These runes are disordered. The interpreter refuses the rite.”';
        }

        if (stripos($context->message, 'memory') !== false) {
            $lines[] = 'The cleric notes: “The temple stores are spent. Memory is exhausted.”';
            $lines[] = 'The cleric counsels rest: “We have given all we can. Resources are gone.”';
        }

        return $lines[random_int(0, count($lines) - 1)];
    }
}
