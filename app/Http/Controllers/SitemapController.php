<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\Tag;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $xml = Cache::remember('sitemap.xml', now()->addHours(2), function () {
            return $this->buildXml();
        });

        return response($xml, 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    private function buildXml(): string
    {
        $urls = [];

        // Главная
        $urls[] = $this->makeEntry(route('home'), now(), 'daily', '1.0');

        // Списки
        $urls[] = $this->makeEntry(route('products.index'), Page::where('slug', '_products_list')->value('updated_at') ?? now(), 'daily', '0.9');
        $urls[] = $this->makeEntry(route('articles.index'), Page::where('slug', '_articles_list')->value('updated_at') ?? now(), 'daily', '0.9');

        // Страницы (только опубликованные, кроме системных и служебных)
        $excludeSlugs = ['_home', '_products_list', '_articles_list', 'cart', 'checkout', 'my-account', 'caldera_forms_preview'];
        Page::where('status', 'publish')
            ->whereNotNull('published_at')
            ->whereNotIn('slug', $excludeSlugs)
            ->orderBy('id')
            ->chunk(200, function ($pages) use (&$urls) {
                foreach ($pages as $page) {
                    $urls[] = $this->makeEntry(route('pages.show', $page->slug), $page->updated_at ?? $page->created_at, 'monthly', '0.7');
                }
            });

        // Статьи
        Post::where('status', 'publish')
            ->orderBy('id')
            ->chunk(200, function ($posts) use (&$urls) {
                foreach ($posts as $post) {
                    $urls[] = $this->makeEntry(route('articles.show', $post->slug), $post->updated_at, 'weekly', '0.8');
                }
            });

        // Товары
        Product::where('status', 'publish')
            ->orderBy('id')
            ->chunk(200, function ($products) use (&$urls) {
                foreach ($products as $product) {
                    $urls[] = $this->makeEntry(route('products.show', $product->slug), $product->updated_at, 'weekly', '0.8');
                }
            });

        // Категории товаров и статей
        Category::orderBy('id')
            ->chunk(200, function ($categories) use (&$urls) {
                foreach ($categories as $category) {
                    $urls[] = $this->makeEntry(route('category.show', $category->slug), $category->updated_at, 'weekly', '0.6');
                }
            });

        // Теги
        Tag::orderBy('id')
            ->chunk(200, function ($tags) use (&$urls) {
                foreach ($tags as $tag) {
                    $urls[] = $this->makeEntry(route('tag.show', $tag->slug), $tag->updated_at, 'monthly', '0.4');
                    }
            });

        $header = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $header .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        $footer = '</urlset>';

        return $header . implode('', $urls) . $footer;
    }

    private function makeEntry(string $loc, $lastmod, string $changefreq, string $priority): string
    {
        $lastmod = $lastmod ? \Illuminate\Support\Carbon::parse($lastmod)->toAtomString() : now()->toAtomString();

        return "  <url>\n"
            . '    <loc>' . htmlspecialchars($loc, ENT_XML1) . "</loc>\n"
            . '    <lastmod>' . $lastmod . "</lastmod>\n"
            . '    <changefreq>' . $changefreq . "</changefreq>\n"
            . '    <priority>' . $priority . "</priority>\n"
            . "  </url>\n";
    }
}
