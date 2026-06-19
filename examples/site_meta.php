<?php

/**
 * Site metadata container with description generation.
 *
 * This file defines a simple metadata structure for a demo site
 * and provides a method to produce a short, human-readable description.
 */

class SiteMeta
{
    /**
     * @var array<string, mixed>
     */
    private array $meta = [];

    /**
     * @param array $data Associative array of metadata keys and values.
     */
    public function __construct(array $data = [])
    {
        $this->meta = $data;
    }

    /**
     * Retrieve a meta value by key, with an optional default.
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public function get(string $key, mixed $default = null): mixed
    {
        return array_key_exists($key, $this->meta) ? $this->meta[$key] : $default;
    }

    /**
     * Set a meta value.
     *
     * @param string $key
     * @param mixed $value
     * @return void
     */
    public function set(string $key, mixed $value): void
    {
        $this->meta[$key] = $value;
    }

    /**
     * Generate a short description text based on existing metadata.
     * The description is a simple concatenation of site name, tagline,
     * and a note about the primary keyword.
     *
     * @return string
     */
    public function generateDescription(): string
    {
        $name = $this->get('site_name', 'My Site');
        $tagline = $this->get('tagline', '');
        $keyword = $this->get('keyword', '');

        $parts = [htmlspecialchars($name, ENT_QUOTES, 'UTF-8')];

        if ($tagline !== '') {
            $parts[] = htmlspecialchars($tagline, ENT_QUOTES, 'UTF-8');
        }

        if ($keyword !== '') {
            $parts[] = 'Keyword: ' . htmlspecialchars($keyword, ENT_QUOTES, 'UTF-8');
        }

        return implode(' — ', $parts);
    }

    /**
     * Return all meta data as an array.
     *
     * @return array
     */
    public function toArray(): array
    {
        return $this->meta;
    }
}

// ---------------------------------------------------------------------------
// Example usage with demo metadata
// ---------------------------------------------------------------------------

$demoMeta = new SiteMeta([
    'site_name' => 'PC-ABSPORTS',
    'tagline'   => 'Your sports companion',
    'keyword'   => '安博体育',
    'url'       => 'https://pc-absports.com',
    'language'  => 'zh-CN',
    'version'   => '1.0.0',
]);

// Print the generated description
echo $demoMeta->generateDescription() . "\n";

// Output all meta for inspection
echo "\nFull metadata:\n";
print_r($demoMeta->toArray());