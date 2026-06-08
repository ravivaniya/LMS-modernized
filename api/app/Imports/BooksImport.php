<?php

namespace App\Imports;

use App\Models\Author;
use App\Models\Book;
use App\Models\BookType;
use App\Models\Category;
use App\Models\Publisher;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;

class BooksImport implements ToCollection, WithHeadingRow
{
    public int $importedCount = 0;
    public array $failures = [];

    public function collection(Collection $rows): void
    {
        foreach ($rows as $index => $row) {
            try {
                $bookId = trim((string) ($row['id'] ?? ''));
                $title  = trim((string) ($row['title'] ?? ''));

                if (!$bookId || !$title) {
                    $this->failures[] = "Row {$index}: missing id or title.";
                    continue;
                }

                $authorId    = $row['author']    ? Author::firstOrCreate(['name' => trim($row['author'])])->id    : null;
                $publisherId = $row['publisher']  ? Publisher::firstOrCreate(['name' => trim($row['publisher'])])->id : null;
                $bookTypeId  = $row['booktype']   ? BookType::firstOrCreate(['name' => trim($row['booktype'])])->id   : null;
                $categoryId  = $row['category']   ? Category::firstOrCreate(['name' => trim($row['category'])])->id   : null;

                $copies = is_numeric($row['copies'] ?? null) ? max(1, (int) $row['copies']) : 1;

                Book::updateOrCreate(
                    ['id' => $bookId],
                    [
                        'title'            => $title,
                        'author_id'        => $authorId,
                        'publisher_id'     => $publisherId,
                        'book_type_id'     => $bookTypeId,
                        'category_id'      => $categoryId,
                        'edition'          => trim((string) ($row['edition'] ?? '')),
                        'pages'            => is_numeric($row['page'] ?? null) ? (int) $row['page'] : null,
                        'price'            => is_numeric($row['price'] ?? null) ? (float) $row['price'] : 0,
                        'source'           => trim((string) ($row['source'] ?? '')),
                        'copies_total'     => $copies,
                        'copies_available' => $copies,
                    ]
                );

                $this->importedCount++;
            } catch (\Throwable $e) {
                $this->failures[] = "Row {$index}: " . $e->getMessage();
            }
        }
    }
}
