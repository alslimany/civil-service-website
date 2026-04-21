<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->string('slug_ar')->nullable()->after('slug');
            $table->string('slug_en')->nullable()->after('slug_ar');
        });

        $posts = DB::table('posts')->select(['id', 'slug', 'title'])->orderBy('id')->get();

        foreach ($posts as $post) {
            $title = json_decode((string) $post->title, true) ?: [];
            $titleAr = trim((string) ($title['ar'] ?? ''));
            $titleEn = trim((string) ($title['en'] ?? ''));

            $baseAr = $this->makeArabicSlug($titleAr) ?: $this->makeArabicSlug((string) $post->slug) ?: 'post';
            $baseEn = Str::slug($titleEn) ?: Str::slug((string) $post->slug) ?: 'post';

            DB::table('posts')->where('id', $post->id)->update([
                'slug_ar' => $this->uniqueSlug($baseAr, 'slug_ar', (int) $post->id),
                'slug_en' => $this->uniqueSlug($baseEn, 'slug_en', (int) $post->id),
            ]);
        }

        Schema::table('posts', function (Blueprint $table) {
            $table->unique('slug_ar');
            $table->unique('slug_en');
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropUnique(['slug_ar']);
            $table->dropUnique(['slug_en']);
            $table->dropColumn(['slug_ar', 'slug_en']);
        });
    }

    private function makeArabicSlug(string $value): string
    {
        $slug = mb_strtolower(trim($value));
        $slug = preg_replace('/[^\p{Arabic}\p{N}\s\-]+/u', '', $slug) ?? '';
        $slug = preg_replace('/[\s\-]+/u', '-', $slug) ?? '';

        return trim($slug, '-');
    }

    private function uniqueSlug(string $base, string $column, int $ignoreId): string
    {
        $base = trim($base, '-');
        $base = $base !== '' ? $base : 'post';
        $candidate = $base;
        $suffix = 2;

        while (DB::table('posts')->where($column, $candidate)->where('id', '!=', $ignoreId)->exists()) {
            $candidate = $base.'-'.$suffix;
            $suffix++;
        }

        return $candidate;
    }
};
