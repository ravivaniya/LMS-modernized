<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\BookRequest;
use App\Models\BookType;
use App\Models\Category;
use App\Models\Loan;
use App\Models\Publisher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Migrates data from the legacy MySQL `library` DB (via legacy_mysql connection)
 * into the new library_v2 schema. Safe to re-run (uses updateOrCreate).
 *
 * Prerequisites:
 *  - Configure LEGACY_DB_* vars in .env pointing to the old MySQL server
 *  - Run: php artisan db:seed --class=LegacyDataMigrationSeeder
 */
class LegacyDataMigrationSeeder extends Seeder
{
    public function run(): void
    {
        $legacy = DB::connection('legacy_mysql');

        $this->command->info('--- Migrating reference tables ---');

        // Authors
        foreach ($legacy->table('author')->get() as $row) {
            Author::firstOrCreate(['name' => trim($row->name)]);
        }
        $this->command->info('Authors done.');

        // Publishers
        foreach ($legacy->table('publisher')->get() as $row) {
            Publisher::firstOrCreate(
                ['name' => trim($row->name)],
                ['email' => $row->email ?? null, 'mobile' => $row->mobile ?? null]
            );
        }
        $this->command->info('Publishers done.');

        // Categories
        foreach ($legacy->table('category')->get() as $row) {
            Category::firstOrCreate(['name' => trim($row->name)]);
        }
        $this->command->info('Categories done.');

        // Book types
        foreach ($legacy->table('booktype')->get() as $row) {
            BookType::firstOrCreate(['name' => trim($row->name)]);
        }
        $this->command->info('Book types done.');

        $this->command->info('--- Migrating books ---');
        foreach ($legacy->table('book')->get() as $row) {
            $authorId    = $row->author    ? Author::firstOrCreate(['name' => trim($row->author)])->id    : null;
            $publisherId = $row->publisher ? Publisher::firstOrCreate(['name' => trim($row->publisher)])->id : null;
            $bookTypeId  = $row->booktype  ? BookType::firstOrCreate(['name' => trim($row->booktype)])->id  : null;
            $categoryId  = $row->category  ? Category::firstOrCreate(['name' => trim($row->category)])->id  : null;

            Book::updateOrCreate(
                ['id' => trim($row->id)],
                [
                    'title'        => $row->title,
                    'author_id'    => $authorId,
                    'publisher_id' => $publisherId,
                    'book_type_id' => $bookTypeId,
                    'category_id'  => $categoryId,
                    'edition'      => $row->edition ?? null,
                    'pages'        => is_numeric($row->page) ? (int) $row->page : null,
                    'price'        => is_numeric($row->price) ? (float) $row->price : 0,
                    'source'       => $row->source ?? null,
                ]
            );
        }
        $this->command->info('Books done.');

        $this->command->info('--- Migrating users ---');

        // Map legacy username → new user id for loan seeding
        $userIdMap = [];

        foreach ($legacy->table('login')->get() as $login) {
            $role = match($login->utype) {
                'admin'   => 'admin',
                'faculty' => 'librarian',
                default   => 'member',
            };

            // Fetch extra profile info
            $profile = null;
            if ($role === 'member') {
                $profile = $legacy->table('student')->where('s_id', $login->username)->first();
            } elseif ($role === 'librarian') {
                $profile = $legacy->table('faculty')->where('f_id', $login->username)->first();
            }

            $user = User::updateOrCreate(
                ['member_id' => $login->username],
                [
                    'name'       => $profile->name ?? $login->username,
                    'mobile'     => $profile->mobile ?? null,
                    'address'    => ($profile->address ?? null),
                    'department' => ($profile->study ?? null),
                    'role'       => $role,
                    'password'   => Hash::make($login->password),
                ]
            );

            $userIdMap[$login->username] = $user->id;
        }
        $this->command->info('Users done.');

        $this->command->info('--- Migrating loans ---');
        foreach ($legacy->table('bookissue')->get() as $row) {
            $userId = $userIdMap[$row->userid] ?? null;
            if (!$userId) {
                $this->command->warn("Skipping loan for unknown user: {$row->userid}");
                continue;
            }

            $bookExists = Book::where('id', trim($row->bookid))->exists();
            if (!$bookExists) {
                $this->command->warn("Skipping loan for unknown book: {$row->bookid}");
                continue;
            }

            Loan::updateOrCreate(
                ['id' => $row->id],
                [
                    'book_id'       => trim($row->bookid),
                    'user_id'       => $userId,
                    'issued_at'     => $row->issueDate,
                    'due_at'        => $row->returnDate,
                    'returned_at'   => $row->returnStatus ? $row->returnDate : null,
                    'return_status' => (int) $row->returnStatus,
                    'fine'          => (float) ($row->fine ?? 0),
                    'renewal_count' => (int) ($row->count ?? 0),
                ]
            );
        }
        $this->command->info('Loans done.');

        $this->command->info('--- Migration complete! ---');
    }
}
