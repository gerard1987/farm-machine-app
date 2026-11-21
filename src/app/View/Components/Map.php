<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Map extends Component
{
    private const OPENSTREETMAP_URL = 'https://www.openstreetmap.org';

    /**
     * Create a new component instance.
     */
    public function __construct(
        public float $latitude,
        public float $longitude,
        public int $zoom = 15,
        public string $label = 'Locatie',
    ) {}

    /**
     * Get the OpenStreetMap embed URL with a marker on the location.
     *
     * The bounding box is derived from the zoom level, so a higher zoom shows a smaller area.
     */
    public function embedUrl(): string
    {
        $longitudeOffset = 360 / (2 ** $this->zoom);
        $latitudeOffset = $longitudeOffset * cos(deg2rad($this->latitude)) / 2;

        $boundingBox = array_map(fn (float $coordinate) => round($coordinate, 6), [
            $this->longitude - $longitudeOffset,
            $this->latitude - $latitudeOffset,
            $this->longitude + $longitudeOffset,
            $this->latitude + $latitudeOffset,
        ]);

        return self::OPENSTREETMAP_URL.'/export/embed.html?'.http_build_query([
            'bbox' => implode(',', $boundingBox),
            'layer' => 'mapnik',
            'marker' => $this->latitude.','.$this->longitude,
        ]);
    }

    /**
     * Get the URL of the location on the OpenStreetMap website.
     */
    public function largerMapUrl(): string
    {
        return self::OPENSTREETMAP_URL.'/?'.http_build_query([
            'mlat' => $this->latitude,
            'mlon' => $this->longitude,
        ]).'#map='.$this->zoom.'/'.$this->latitude.'/'.$this->longitude;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.map');
    }
}
