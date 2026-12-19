<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    /**
     * Fixed tags. Colors are design token names; the front maps them to classes.
     *
     * @var array<string, string>
     */
    public const FIXED_TAGS = [
        'SaaS' => 'primary',
        'cliente' => 'warning',
        'pessoal' => 'success',
        'estudo' => 'info',
        'conteúdo' => 'secondary',
    ];

    public function run(): void
    {
        foreach (self::FIXED_TAGS as $name => $color) {
            Tag::query()->updateOrCreate(
                ['name' => $name],
                ['color' => $color, 'is_fixed' => true],
            );
        }
    }
}
