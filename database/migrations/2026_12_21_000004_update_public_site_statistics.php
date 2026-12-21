<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private array $contentUpdates = [
        '/' => [
            'stat_farmers' => ['500+', '1,500+'],
            'stat_acres' => ['1,000+', '3,500+'],
            'stat_states' => ['10+', '12+'],
            'stat_crops' => ['14+', '15+'],
        ],
        '/trading-and-export' => [
            'highlight_1_description' => [
                '14+ herbal crops sourced from our farmer network.',
                'A broad selection of herbal crops sourced from our farmer network.',
            ],
            'highlight_3_description' => [
                'Scalable supply from 500+ farmers across 10+ states.',
                'Scalable supply through our farmer network across multiple regions.',
            ],
        ],
    ];

    public function up(): void
    {
        $this->replaceContentValues(false);
    }

    public function down(): void
    {
        $this->replaceContentValues(true);
    }

    private function replaceContentValues(bool $reverse): void
    {
        foreach ($this->contentUpdates as $path => $updates) {
            $page = DB::table('cms_pages')->where('path', $path)->first(['id', 'content_fields']);
            if (!$page) {
                continue;
            }

            $fields = json_decode($page->content_fields ?: '{}', true, 512, JSON_THROW_ON_ERROR);
            if (!is_array($fields)) {
                continue;
            }

            $changed = false;
            foreach ($updates as $key => [$oldValue, $newValue]) {
                [$from, $to] = $reverse ? [$newValue, $oldValue] : [$oldValue, $newValue];
                if (($fields[$key] ?? null) === $from) {
                    $fields[$key] = $to;
                    $changed = true;
                }
            }

            if ($changed) {
                DB::table('cms_pages')->where('id', $page->id)->update([
                    'content_fields' => json_encode($fields, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
                ]);
            }
        }
    }
};
