<?php
/** Papar teks dengan selamat */
function escape(string|int|null $text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

/** Pindah ke halaman lain dan henti */
function redirectTo(string $page): void
{
    header("Location: $page");
    exit;
}
