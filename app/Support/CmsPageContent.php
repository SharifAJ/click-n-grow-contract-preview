<?php

namespace App\Support;

use App\Models\CmsPage;
use Illuminate\Http\Request;

class CmsPageContent
{
    public static function templates(): array
    {
        return config('cms_content.templates', []);
    }

    public static function templateForPath(string $path): ?array
    {
        foreach (self::templates() as $key => $template) {
            if (in_array($path, $template['paths'] ?? [$template['path']], true)) {
                return ['key' => $key] + $template;
            }
        }

        return null;
    }

    public static function fieldsForPath(string $path): array
    {
        return self::templateForPath($path)['fields'] ?? [];
    }

    public function value(string $key, ?string $fallbackOverride = null): string
    {
        [$templateKey, $fieldKey] = array_pad(explode('.', $key, 2), 2, null);
        $template = self::templates()[$templateKey] ?? null;
        if (!$template || !$fieldKey) {
            return '';
        }

        $field = $template['fields'][$fieldKey] ?? null;
        $fallback = $fallbackOverride ?? (string) ($field['default'] ?? '');
        $pageData = $this->pageData($template['path']);

        $contentFields = $pageData['content_fields'];

        return is_string($contentFields[$fieldKey] ?? null)
            ? $contentFields[$fieldKey]
            : $fallback;
    }

    public function meta(string $field): ?string
    {
        if (!in_array($field, ['meta_title', 'meta_description'], true)) {
            return null;
        }

        $requestPath = trim(app(Request::class)->decodedPath(), '/');
        $path = $requestPath === '' ? '/' : '/' . $requestPath;
        $template = self::templateForPath($path);
        if (!$template) {
            return null;
        }

        $value = $this->pageData($template['path'])[$field];

        return is_string($value) && $value !== '' ? $value : null;
    }

    public function asset(string $key): string
    {
        $path = $this->value($key);

        if ($path === '' || preg_match('#^https?://#i', $path)) {
            return $path;
        }

        return asset(ltrim($path, '/'));
    }

    public function isVisible(string $key): bool
    {
        return filter_var($this->value($key), FILTER_VALIDATE_BOOLEAN);
    }

    private function pageData(string $contentPath): array
    {
        $cacheKey = 'cms_page_content:' . $contentPath;
        $request = app(Request::class);

        if (!$request->attributes->has($cacheKey)) {
            $page = CmsPage::query()
                ->published()
                ->where('path', $contentPath)
                ->first();

            $request->attributes->set($cacheKey, [
                'content_fields' => $page?->content_fields ?? [],
                'meta_title' => $page?->meta_title,
                'meta_description' => $page?->meta_description,
            ]);
        }

        return $request->attributes->get($cacheKey);
    }
}
