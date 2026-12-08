<?php
// microCMS 共通取得処理
// APIキーは config.php の定数を使用（.htaccess で直接HTTPアクセスを拒否済み）。
// .env は本番デプロイ対象外（upload_sftp.py の ALL_IGNORE_NAMES）のため使用しない。
require_once __DIR__ . '/../config.php';

const MICROCMS_SERVICE_DOMAIN = 'acusfukuyama';
const MICROCMS_COLUMN_ENDPOINT = 'colum';
const MICROCMS_CACHE_DIR = __DIR__ . '/../cache/microcms';
const MICROCMS_CACHE_TTL = 1800; // 30分
const MICROCMS_TIMEOUT = 5;

/**
 * microCMS コラム記事一覧を取得する。
 * 失敗時は常に ['contents' => [], 'totalCount' => 0] を返す（画面にエラー詳細は出さない）。
 */
function microcms_fetch_articles(
    string $fields = 'id,title,publishedAt,thumbnail,category,description',
    int $limit = 100,
    int $offset = 0
): array {
    $limit = max(1, min(100, $limit));
    $offset = max(0, $offset);

    $cacheKey = md5($fields . '|' . $limit . '|' . $offset);
    $cached = microcms_cache_get($cacheKey);
    if ($cached !== null) {
        return $cached;
    }

    $empty = ['contents' => [], 'totalCount' => 0];

    if (!defined('MICROCMS_API_KEY') || !MICROCMS_API_KEY) {
        return $empty;
    }

    $url = sprintf(
        'https://%s.microcms.io/api/v1/%s?limit=%d&offset=%d&orders=-publishedAt&fields=%s',
        MICROCMS_SERVICE_DOMAIN,
        MICROCMS_COLUMN_ENDPOINT,
        $limit,
        $offset,
        rawurlencode($fields)
    );

    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'header' => 'X-MICROCMS-API-KEY: ' . MICROCMS_API_KEY,
            'timeout' => MICROCMS_TIMEOUT,
        ],
    ]);

    $json = @file_get_contents($url, false, $context);
    if ($json === false) {
        return $empty;
    }

    $data = json_decode($json, true);
    if (!is_array($data) || !isset($data['contents']) || !is_array($data['contents'])) {
        return $empty;
    }

    $result = [
        'contents' => $data['contents'],
        'totalCount' => (int)($data['totalCount'] ?? count($data['contents'])),
    ];

    microcms_cache_set($cacheKey, $result);
    return $result;
}

function microcms_cache_get(string $key): ?array
{
    $path = MICROCMS_CACHE_DIR . '/' . $key . '.json';
    if (!is_file($path)) {
        return null;
    }
    if (time() - filemtime($path) > MICROCMS_CACHE_TTL) {
        return null;
    }
    $raw = @file_get_contents($path);
    if ($raw === false) {
        return null;
    }
    $data = json_decode($raw, true);
    return is_array($data) ? $data : null;
}

function microcms_cache_set(string $key, array $data): void
{
    if (!is_dir(MICROCMS_CACHE_DIR)) {
        @mkdir(MICROCMS_CACHE_DIR, 0775, true);
    }
    if (!is_dir(MICROCMS_CACHE_DIR)) {
        return; // キャッシュ書き込み不可でも致命的にしない
    }
    @file_put_contents(MICROCMS_CACHE_DIR . '/' . $key . '.json', json_encode($data));
}

/** category フィールドは配列/文字列どちらでも来るため正規化する */
function microcms_norm_categories($category): array
{
    if (!$category) {
        return [];
    }
    $arr = is_array($category) ? $category : [$category];
    $arr = array_map('trim', $arr);
    return array_values(array_filter($arr));
}

function microcms_format_date_dot(string $iso): string
{
    $ts = strtotime($iso);
    if ($ts === false) {
        return '';
    }
    return date('Y.m.d', $ts);
}
