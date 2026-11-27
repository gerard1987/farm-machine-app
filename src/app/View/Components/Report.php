<?php

namespace App\View\Components;

use Closure;
use DateTimeInterface;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use InvalidArgumentException;

class Report extends Component
{
    /**
     * Column types the report can format and sort.
     */
    public const COLUMN_TYPES = ['text', 'number', 'currency', 'date'];

    /**
     * Shown in a cell that has no value.
     */
    private const EMPTY_VALUE = '—';

    public string $id;

    /**
     * @var list<array{key: string, label: string, type: string}>
     */
    public array $columns;

    /**
     * @var list<array<string, mixed>>
     */
    public array $rows;

    /**
     * Create a new component instance.
     *
     * @param  string  $title  Title of the report, also used as the table caption.
     * @param  list<array{key: string, label: string, type?: string}>  $columns  Columns in display order; the type defaults to text.
     * @param  iterable<array<string, mixed>>  $rows  Rows keyed by column key.
     * @param  string|null  $description  Short explanation shown under the title.
     * @param  string  $emptyMessage  Shown when the report has no rows.
     * @param  string|null  $id  Unique id of the report on the page; defaults to one based on the title.
     * @param  bool  $isTitleVisible  False when the page already shows the title, so it is only read by screen readers.
     */
    public function __construct(
        public string $title,
        array $columns,
        iterable $rows,
        public ?string $description = null,
        public string $emptyMessage = 'Er zijn geen gegevens.',
        ?string $id = null,
        public bool $isTitleVisible = true,
    ) {
        $this->id = $id ?? 'report-'.Str::slug($title);
        $this->columns = array_map(function (array $column): array {
            $column['type'] ??= 'text';

            if (! in_array($column['type'], self::COLUMN_TYPES, true)) {
                throw new InvalidArgumentException('Unknown report column type ['.$column['type'].'].');
            }

            return $column;
        }, $columns);
        $this->rows = collect($rows)->values()->all();
    }

    /**
     * Determine if the column holds numbers, which are aligned to the right.
     *
     * @param  array{key: string, label: string, type: string}  $column
     */
    public function isNumeric(array $column): bool
    {
        return in_array($column['type'], ['number', 'currency'], true);
    }

    /**
     * Get the value of a cell as it is shown.
     *
     * @param  array<string, mixed>  $row
     * @param  array{key: string, label: string, type: string}  $column
     */
    public function displayValue(array $row, array $column): string
    {
        $value = $row[$column['key']] ?? null;

        if ($value === null || $value === '') {
            return self::EMPTY_VALUE;
        }

        return match ($column['type']) {
            'number' => rtrim(rtrim(number_format((float) $value, 2, ',', '.'), '0'), ','),
            'currency' => '€ '.number_format((float) $value, 2, ',', '.'),
            'date' => $value instanceof DateTimeInterface ? $value->format('d-m-Y H:i') : (string) $value,
            default => (string) $value,
        };
    }

    /**
     * Get the value a cell is sorted by: a number for numbers, currency and dates, otherwise the text.
     * A cell without a value gets an empty sort value, so it is sorted last.
     *
     * @param  array<string, mixed>  $row
     * @param  array{key: string, label: string, type: string}  $column
     */
    public function sortValue(array $row, array $column): string
    {
        $value = $row[$column['key']] ?? null;

        if ($value === null || $value === '') {
            return '';
        }

        return match ($column['type']) {
            'number', 'currency' => (string) (float) $value,
            'date' => $value instanceof DateTimeInterface ? (string) $value->getTimestamp() : (string) $value,
            default => (string) $value,
        };
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.report');
    }
}
