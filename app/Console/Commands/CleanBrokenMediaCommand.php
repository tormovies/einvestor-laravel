<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CleanBrokenMediaCommand extends Command
{
    protected $signature = 'media:clean-broken {--dry : Только показать, ничего не менять}';

    protected $description = 'Отвязывает featured-картинки со старыми WordPress-путями и удаляет осиротевшие битые media-записи';

    public function handle(): int
    {
        $dry = (bool) $this->option('dry');

        $broken = DB::table('media')
            ->where('path', 'like', '%wp-content%')
            ->orWhere('path', 'like', '%C:%')
            ->pluck('id');

        $this->info("Битых media-записей: " . $broken->count());

        // 1. Отвязываем featured_image_id у постов, страниц и товаров
        $detached = 0;
        foreach (['posts', 'pages', 'products'] as $table) {
            $count = DB::table($table)
                ->whereIn('featured_image_id', $broken)
                ->when(!$dry, fn($q) => $q->update(['featured_image_id' => null]));
            $affected = $dry
                ? DB::table($table)->whereIn('featured_image_id', $broken)->count()
                : $count;
            $detached += $affected;
            $this->line("  {$table}: отвязано {$affected}");
        }

        // 2. Удаляем осиротевшие битые media-записи (нигде не используются)
        $orphans = DB::table('media')
            ->whereIn('id', $broken)
            ->whereNotExists(fn($q) => $q->select(DB::raw(1))->from('posts')->whereColumn('posts.featured_image_id', 'media.id'))
            ->whereNotExists(fn($q) => $q->select(DB::raw(1))->from('pages')->whereColumn('pages.featured_image_id', 'media.id'))
            ->whereNotExists(fn($q) => $q->select(DB::raw(1))->from('products')->whereColumn('products.featured_image_id', 'media.id'))
            ->pluck('id');

        $this->info("Осиротевших битых media: " . $orphans->count());
        if (!$dry && $orphans->isNotEmpty()) {
            DB::table('media')->whereIn('id', $orphans)->delete();
            $this->line("  удалено: " . $orphans->count());
        }

        if ($dry) {
            $this->warn('DRY RUN — ничего не изменено. Запустите без --dry для применения.');
        } else {
            $this->info('Готово.');
        }

        return self::SUCCESS;
    }
}
