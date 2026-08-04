<?php

namespace Douxelia\CommerceBot\Tests\Support;

use Douxelia\CommerceBot\Contracts\TelegramGateway;
use Douxelia\CommerceBot\Telegram\Keyboard;

final class SpyTelegram implements TelegramGateway
{
    /** @var list<array{chat: int, text: string, keyboard: Keyboard|null}> */
    public array $messages = [];

    /** @var list<string|null> */
    public array $callbackAnswers = [];

    public string $fileContents = 'binaire';

    public function sendMessage(int $chatId, string $text, ?Keyboard $keyboard = null): void
    {
        $this->messages[] = ['chat' => $chatId, 'text' => $text, 'keyboard' => $keyboard];
    }

    public function answerCallback(string $callbackId, ?string $notice = null): void
    {
        $this->callbackAnswers[] = $notice;
    }

    public function downloadFile(string $fileId): string
    {
        return $this->fileContents;
    }

    public function lastMessage(): ?string
    {
        $last = end($this->messages);

        return $last === false ? null : $last['text'];
    }

    public function lastKeyboard(): ?Keyboard
    {
        $last = end($this->messages);

        return $last === false ? null : $last['keyboard'];
    }

    public function texts(): array
    {
        return array_column($this->messages, 'text');
    }

    public function saidSomethingContaining(string $needle): bool
    {
        foreach ($this->texts() as $text) {
            if (str_contains($text, $needle)) {
                return true;
            }
        }

        return false;
    }
}
