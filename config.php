<?php
// microCMS APIキー設定
// 本番: public_html の一つ上（Webから到達不可能なディレクトリ）の .env から読み込む。
// ローカル開発: プロジェクトルート（public_html相当）の .env から読み込む。
// このファイル自体への直接HTTPアクセスも .htaccess で拒否している（多層防御）。

function load_env_value(string $key): ?string
{
    $candidates = [
        __DIR__ . '/../.env', // 本番: public_html の一つ上
        __DIR__ . '/.env',    // ローカル開発: プロジェクトルート直下
    ];
    foreach ($candidates as $path) {
        if (!is_file($path)) {
            continue;
        }
        foreach (file($path, FILE_IGNORE_NEW_LINES) as $line) {
            $line = trim($line);
            if ($line === '' || $line[0] === '#' || !str_contains($line, '=')) {
                continue;
            }
            [$k, $v] = explode('=', $line, 2);
            if (trim($k) === $key) {
                return trim($v, " \t\"'");
            }
        }
    }
    return null;
}

define('MICROCMS_API_KEY', load_env_value('MICROCMS_API_KEY') ?? '');
