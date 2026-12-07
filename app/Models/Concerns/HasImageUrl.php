<?php

namespace App\Models\Concerns;

/**
 * @property string|null $image
 */
trait HasImageUrl
{
    // Texte utilisé pour choisir la couleur (défini dans chaque modèle)
    abstract protected function imageSeed(): string;

    public function getImageUrlAttribute(): string
    {
        $image = $this->image;

        if ($image && str_starts_with($image, 'http')) {
            return $image;
        }

        if ($image && ! str_starts_with($image, 'emoji:')) {
            return asset('storage/' . $image);
        }

        $emoji = $image ? substr($image, 6) : '🛍️';
        $hue = crc32($this->imageSeed()) % 360;
        $hue2 = ($hue + 40) % 360;

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="600" height="400" viewBox="0 0 600 400">
  <defs>
    <linearGradient id="g" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="hsl({$hue},70%,58%)"/>
      <stop offset="100%" stop-color="hsl({$hue2},70%,38%)"/>
    </linearGradient>
  </defs>
  <rect width="600" height="400" fill="url(#g)"/>
  <circle cx="500" cy="60" r="140" fill="#ffffff" fill-opacity="0.12"/>
  <circle cx="80" cy="360" r="110" fill="#ffffff" fill-opacity="0.10"/>
  <text x="300" y="215" font-size="190" text-anchor="middle" dominant-baseline="middle"
        font-family="'Segoe UI Emoji','Apple Color Emoji','Noto Color Emoji',sans-serif">{$emoji}</text>
</svg>
SVG;

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }
}