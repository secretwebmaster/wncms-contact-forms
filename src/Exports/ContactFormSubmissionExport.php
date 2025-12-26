<?php

namespace Secretwebmaster\WncmsContactForms\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ContactFormSubmissionExport implements FromCollection, WithHeadings, WithMapping
{
    protected array $keys;
    protected Collection $submissions;

    /**
     * @param array $keys        All field keys (ordered)
     * @param iterable $submissions
     */
    public function __construct(array $keys, iterable $submissions)
    {
        $this->keys = $keys;
        $this->submissions = collect($submissions);
    }

    /**
     * Rows source
     */
    public function collection(): Collection
    {
        return $this->submissions;
    }

    /**
     * Column headers
     */
    public function headings(): array
    {
        return array_merge(
            ['id', 'created_at'],
            $this->keys
        );
    }

    /**
     * Map each row
     */
    public function map($submission): array
    {
        $row = [
            $submission->id,
            $submission->created_at,
        ];

        $content = $submission->content ?? [];

        foreach ($this->keys as $key) {
            $row[] = is_scalar($content[$key] ?? null)
                ? $content[$key]
                : json_encode($content[$key] ?? null, JSON_UNESCAPED_UNICODE);
        }

        return $row;
    }
}
