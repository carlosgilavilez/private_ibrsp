<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class MemberPortraits
{
    public function styles(): array
    {
        $disk = Storage::disk('local');
        $path = 'membros/portrait-framing.json';
        if (! $disk->exists($path)) {
            return [];
        }

        $framing = json_decode($disk->get($path), true);
        $photos = $framing['photos'] ?? [];
        if (! is_array($photos)) {
            return [];
        }
        $styles = [];
        foreach ($photos as $filename => $frame) {
            if (! is_array($frame)) {
                continue;
            }
            foreach (['width', 'height', 'x', 'y', 'size'] as $key) {
                if (! isset($frame[$key]) || ! is_numeric($frame[$key]) || ! is_finite((float) $frame[$key]) || abs((float) $frame[$key]) > 20000) {
                    continue 2;
                }
            }
            if ($frame['width'] <= 0 || $frame['height'] <= 0 || $frame['size'] <= 0) {
                continue;
            }

            $styles[basename($filename)] = sprintf(
                '--portrait-width:%.4F%%;--portrait-height:%.4F%%;--portrait-left:%.4F%%;--portrait-top:%.4F%%',
                100 * $frame['width'] / $frame['size'],
                100 * $frame['height'] / $frame['size'],
                -100 * $frame['x'] / $frame['size'],
                -100 * $frame['y'] / $frame['size'],
            );
        }

        return $styles;
    }
}
