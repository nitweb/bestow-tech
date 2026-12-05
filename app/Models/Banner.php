<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    public const PLACEMENTS = ['hero' => 'Home slider', 'tile' => 'Home side tile'];

    public const TONES = ['sand' => 'bg-sand', 'brand' => 'bg-brand-50', 'white' => 'bg-white'];

    /** Internal paths ("/offers") or full https addresses only, so a banner can never run a script. */
    public const LINK_RULE = 'regex:#^(/(?![/\\\\])[^\s]*|https://[^\s]+)$#';

    protected $fillable = ['placement', 'eyebrow', 'title', 'text', 'button_label', 'link', 'image', 'tone', 'sort', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'sort' => 'integer'];
    }

    public static function shown(string $placement)
    {
        return static::where('placement', $placement)->where('is_active', true)->orderBy('sort')->orderBy('id')->get();
    }

    public function toneClass(): string
    {
        return self::TONES[$this->tone] ?? 'bg-sand';
    }
}
