<?php

namespace App\Services;

use App\Models\Setting;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\ServerException;
use Illuminate\Support\Str;

class DeepSeekService
{
    private const DEFAULT_MODEL = 'deepseek-flash';
    private const DEFAULT_BASE_URL = 'https://api.deepseek.com';

    private const SEO_SYSTEM_PROMPT = <<<PROMPT
Ты — SEO-специалист русскоязычного сайта об инвестициях и трейдинге (EInvestor). Тебе дают материал страницы. Предложи оптимизированные SEO-поля. Ответ верни СТРОГО одним валидным JSON-объектом без markdown-ограждений и пояснений, с ключами: seo_title, seo_description, seo_h1, seo_intro_text, excerpt.
Требования:
- seo_title: заголовок для поисковиков, 50-60 символов, с главным ключевым запросом.
- seo_description: мета-описание, 150-160 символов, конкретная польза для читателя.
- seo_h1: заголовок H1 страницы, до 70 символов, может быть вариацией исходного заголовка.
- seo_intro_text: 1-2 предложения (до 200 символов) вводного текста под H1.
- excerpt: краткое описание материала, до 160 символов.
Язык — русский. Используй только факты из материала, ничего не выдумывай и не добавляй обещаний доходности. Если поле неприменимо — верни для него пустую строку.
PROMPT;

    private const FORMAT_SYSTEM_PROMPT = <<<PROMPT
Ты — редактор HTML-статей сайта об инвестициях. Отформатируй присланную статью, улучшив читаемость и структуру.
ЖЁСТКИЕ ПРАВИЛА (нарушать нельзя):
1. Изображения: не удаляй, не добавляй и не перемещай теги <img>. Каждый <img> остаётся ровно на своём месте с теми же значениями атрибутов src, alt и class. Не оборачивай изображения в новые теги.
2. Блоки кода: не изменяй ни одного символа внутри <pre>...</pre> (и <pre><code>...</code></pre>): сохраняй текст, отступы, переносы строк и экранированные сущности (&lt; &gt; &amp;) в точности. Не перемещай, не удаляй и не разбивай блоки кода, не добавляй новых. Код внутри <pre> не является текстом статьи — не исправляй в нём опечатки и не переформатируй.
3. Таблицы: сохраняй каждый тег <table>...</table> целиком со всей его внутренней структурой (<thead>, <tbody>, <tr>, <th>, <td>) без изменений: не переставляй, не объединяй, не удаляй и не добавляй строки, колонки и ячейки, не меняй текст внутри ячеек. Не переноси таблицу в другое место статьи.
4. Не меняй факты: числа, суммы, проценты, тикеры, названия инструментов, даты, имена, названия компаний и сервисов. Ничего не дописывай и не удаляй по смыслу.
5. Сохраняй все ссылки <a> вместе с их href без изменений.
6. Разрешено: исправлять опечатки, пунктуацию и согласование; делить длинные абзацы; назначать подзаголовки <h2>/<h3> там, где это улучшает структуру; оформлять перечисления списками <ul>/<ol>; умеренно выделять <strong> или <em> ключевые мысли; убирать пустые и дублирующие теги форматирования.
7. Не добавляй комментарии, вступление или заключение от себя.
Ответ: ТОЛЬКО готовый HTML-код статьи, без markdown-ограждений и пояснений.
PROMPT;

    private string $apiKey;
    private string $model;
    private Client $client;

    public function __construct(?string $apiKey = null, ?string $model = null)
    {
        $this->apiKey = trim($apiKey ?? (string) Setting::get('deepseek.api_key', ''));
        $this->model = trim($model ?? (string) Setting::get('deepseek.model', self::DEFAULT_MODEL));
        if ($this->model === '') {
            $this->model = self::DEFAULT_MODEL;
        }

        $this->client = new Client([
            'base_uri' => self::DEFAULT_BASE_URL,
            'timeout' => 180,
            'connect_timeout' => 15,
        ]);
    }

    public function isConfigured(): bool
    {
        return $this->apiKey !== '';
    }

    public function getModel(): string
    {
        return $this->model;
    }

    /**
     * Проверка соединения с API
     */
    public function test(?string $apiKey = null, ?string $model = null): array
    {
        if ($apiKey !== null || $model !== null) {
            $override = new self($apiKey, $model);
            return $override->test();
        }

        if (!$this->isConfigured()) {
            return ['success' => false, 'message' => 'API-ключ DeepSeek не задан. Укажите его в поле выше.'];
        }

        $started = microtime(true);

        try {
            $this->chat([
                ['role' => 'user', 'content' => 'Ответь ровно одним словом: OK'],
            ], ['max_tokens' => 16, 'temperature' => 0]);

            $seconds = round(microtime(true) - $started, 1);

            return [
                'success' => true,
                'message' => "Соединение установлено. Модель: {$this->model}, ответ за {$seconds} с.",
            ];
        } catch (\Throwable $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Базовый вызов chat/completions
     */
    public function chat(array $messages, array $options = []): string
    {
        [$content, $finishReason] = $this->chatRaw($messages, $options);

        if ($finishReason === 'length') {
            throw new \RuntimeException('Ответ модели обрезан из-за лимита токенов. Попробуйте ещё раз.');
        }

        return $content;
    }

    /**
     * Вызов chat/completions с возвратом контента и finish_reason
     */
    public function chatRaw(array $messages, array $options = []): array
    {
        if (!$this->isConfigured()) {
            throw new \RuntimeException('API-ключ DeepSeek не задан. Укажите его в настройках магазина.');
        }

        try {
            $response = $this->client->post('chat/completions', [
                'headers' => [
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => array_merge([
                    'model' => $this->model,
                    'messages' => $messages,
                    'stream' => false,
                ], $options),
            ]);
        } catch (ConnectException $e) {
            throw new \RuntimeException('Не удалось подключиться к api.deepseek.com. Проверьте интернет-соединение.');
        } catch (ClientException | ServerException $e) {
            $response = $e->getResponse();
            $status = $response ? $response->getStatusCode() : 0;
            $apiMessage = null;
            if ($response) {
                $body = json_decode((string) $response->getBody(), true);
                $apiMessage = $body['error']['message'] ?? null;
            }
            throw $this->httpError($status, $apiMessage);
        }

        $data = json_decode((string) $response->getBody(), true);
        $content = $data['choices'][0]['message']['content'] ?? null;

        if (!is_string($content) || trim($content) === '') {
            throw new \RuntimeException('DeepSeek вернул пустой ответ.');
        }

        return [$content, $data['choices'][0]['finish_reason'] ?? null];
    }

    /**
     * Предложения SEO-полей по материалу
     */
    public function suggestSeo(array $input): array
    {
        $typeLabels = [
            'post' => 'статья блога',
            'page' => 'страница сайта',
            'product' => 'карточка товара',
            'category' => 'категория',
            'tag' => 'тег',
        ];
        $type = $input['type'] ?? 'post';
        $typeLabel = $typeLabels[$type] ?? 'материал';

        $parts = ["Тип материала: {$typeLabel}."];

        if (!empty($input['title'])) {
            $parts[] = "Заголовок: {$input['title']}";
        }
        if (!empty($input['context'])) {
            $parts[] = "Краткое описание: {$input['context']}";
        }

        $contentText = $this->htmlToText($input['content'] ?? '');
        if ($contentText !== '') {
            $parts[] = "Текст материала:\n" . Str::limit($contentText, 24000);
        }

        $answer = $this->chat([
            ['role' => 'system', 'content' => self::SEO_SYSTEM_PROMPT],
            ['role' => 'user', 'content' => implode("\n\n", $parts)],
        ], ['temperature' => 0.4]);

        return $this->decodeJsonAnswer($answer, [
            'seo_title', 'seo_description', 'seo_h1', 'seo_intro_text', 'excerpt',
        ]);
    }

    /**
     * Форматирование HTML статьи
     */
    public function formatArticle(string $html, string $title = ''): string
    {
        $userMessage = $title !== ''
            ? "Заголовок статьи: {$title}\n\nHTML статьи:\n{$html}"
            : "HTML статьи:\n{$html}";

        $answer = $this->chat([
            ['role' => 'system', 'content' => self::FORMAT_SYSTEM_PROMPT],
            ['role' => 'user', 'content' => $userMessage],
        ], ['temperature' => 0.2, 'max_tokens' => 8192]);

        $formatted = $this->stripCodeFence($answer);

        if (trim($formatted) === '') {
            throw new \RuntimeException('DeepSeek вернул пустой результат.');
        }

        return $formatted;
    }

    private function httpError(int $status, ?string $apiMessage): \RuntimeException
    {
        $hint = match (true) {
            $status === 401 => 'Неверный API-ключ DeepSeek.',
            $status === 402 => 'Недостаточно средств на балансе DeepSeek.',
            $status === 422 => 'API отклонил параметры запроса.',
            $status === 429 => 'Превышен лимит запросов к API (rate limit).',
            $status >= 500 => 'Ошибка на стороне DeepSeek (HTTP ' . $status . ').',
            $status > 0 => 'HTTP-ошибка ' . $status . '.',
            default => 'Неизвестная ошибка запроса к API.',
        };

        $apiMessage = trim((string) $apiMessage);

        return new \RuntimeException($hint . ($apiMessage !== '' ? ' ' . $apiMessage : ''));
    }

    private function decodeJsonAnswer(string $answer, array $keys): array
    {
        $clean = trim($answer);
        $start = strpos($clean, '{');
        $end = strrpos($clean, '}');

        if ($start === false || $end === false || $end <= $start) {
            throw new \RuntimeException('DeepSeek вернул ответ не в формате JSON.');
        }

        $data = json_decode(substr($clean, $start, $end - $start + 1), true);

        if (!is_array($data)) {
            throw new \RuntimeException('Не удалось разобрать JSON-ответ DeepSeek.');
        }

        $result = [];
        foreach ($keys as $key) {
            $result[$key] = isset($data[$key]) && is_scalar($data[$key]) ? trim((string) $data[$key]) : '';
        }

        return $result;
    }

    private function stripCodeFence(string $text): string
    {
        $text = trim($text);

        if (preg_match('/^```[a-z]*\s*(.*?)\s*```$/s', $text, $m)) {
            return trim($m[1]);
        }

        return $text;
    }

    private function htmlToText(string $html): string
    {
        if (trim($html) === '') {
            return '';
        }

        $text = preg_replace('/<br\s*\/?>/i', "\n", $html);
        $text = preg_replace('/<\/(?:p|div|h[1-6]|li|tr)>/i', "\n", $text);
        $text = strip_tags((string) $text);
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/[ \t]+/', ' ', $text);
        $text = preg_replace('/\n{3,}/', "\n\n", $text);

        return trim((string) $text);
    }
}
