<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Page extends Model
{
    protected $fillable = ['slug', 'title', 'intro', 'body', 'meta_title', 'meta_description', 'is_published', 'show_in_footer'];

    protected function casts(): array
    {
        return ['is_system' => 'boolean', 'is_published' => 'boolean', 'show_in_footer' => 'boolean'];
    }

    public function url(): string
    {
        return $this->is_system ? '/'.$this->slug : '/page/'.$this->slug;
    }

    /**
     * The body split at each "## Heading". Text is Markdown; any HTML typed into it is removed.
     *
     * @return array<int, array{id: string, heading: string, html: string}>
     */
    public function sections(): array
    {
        $sections = [];

        foreach (preg_split('/^(?=##\s)/m', str_replace("\r\n", "\n", trim((string) $this->body))) as $index => $part) {
            if (trim($part) === '') {
                continue;
            }

            $heading = $this->title;

            if (preg_match('/^##\s+(.+)$/m', $part, $match) && str_starts_with($part, '##')) {
                $heading = trim($match[1]);
                $part = substr($part, strlen($match[0]));
            }

            $sections[] = [
                'id' => (Str::slug($heading) ?: 'section').'-'.$index,
                'heading' => $heading,
                'html' => Str::markdown(trim($part), ['html_input' => 'strip', 'allow_unsafe_links' => false]),
            ];
        }

        return $sections;
    }
}
