<?php

namespace App\Services;

class CardRenderer
{
    public function renderHtml(array $design): string
    {
        $width = $design['width'] ?? 1050;
        $height = $design['height'] ?? 600;
        $bg = $design['background'] ?? '#ffffff';

        $objects = '';
        foreach ($design['objects'] ?? [] as $obj) {
            $objects .= $this->renderObject($obj);
        }

        return <<<HTML
        <div class="card-canvas" style="position:relative;width:{$width}px;height:{$height}px;background:{$bg};overflow:hidden;font-family:Inter, Arial, sans-serif;">
            {$objects}
        </div>
        HTML;
    }

    private function renderObject(array $obj): string
    {
        $left = $obj['left'] ?? 0;
        $top = $obj['top'] ?? 0;
        $opacity = $obj['opacity'] ?? 1;
        $type = $obj['type'] ?? 'text';

        switch ($type) {
            case 'rect':
                $w = $obj['width'] ?? 100;
                $h = $obj['height'] ?? 100;
                $fill = $obj['fill'] ?? '#000';
                return "<div style=\"position:absolute;left:{$left}px;top:{$top}px;width:{$w}px;height:{$h}px;background:{$fill};opacity:{$opacity};\"></div>";

            case 'circle':
                $r = $obj['radius'] ?? 50;
                $d = $r * 2;
                $fill = $obj['fill'] ?? '#000';
                return "<div style=\"position:absolute;left:{$left}px;top:{$top}px;width:{$d}px;height:{$d}px;background:{$fill};border-radius:50%;opacity:{$opacity};\"></div>";

            case 'image':
                $w = $obj['width'] ?? 200;
                $h = $obj['height'] ?? 200;
                $src = $obj['src'] ?? '';
                return "<img src=\"{$src}\" style=\"position:absolute;left:{$left}px;top:{$top}px;width:{$w}px;height:{$h}px;object-fit:cover;opacity:{$opacity};\" />";

            case 'text':
            default:
                $w = $obj['width'] ?? 400;
                $text = htmlspecialchars($obj['text'] ?? '', ENT_QUOTES);
                $fontFamily = $obj['fontFamily'] ?? 'Inter';
                $fontSize = $obj['fontSize'] ?? 24;
                $fontWeight = $obj['fontWeight'] ?? '400';
                $fill = $obj['fill'] ?? '#000';
                $textAlign = $obj['textAlign'] ?? 'left';
                $letterSpacing = $obj['letterSpacing'] ?? 0;
                $lineHeight = $obj['lineHeight'] ?? 1.2;
                return "<div style=\"position:absolute;left:{$left}px;top:{$top}px;width:{$w}px;font-family:'{$fontFamily}',Inter,Arial,sans-serif;font-size:{$fontSize}px;font-weight:{$fontWeight};color:{$fill};text-align:{$textAlign};letter-spacing:{$letterSpacing}px;line-height:{$lineHeight};opacity:{$opacity};word-wrap:break-word;\">{$text}</div>";
        }
    }
}
