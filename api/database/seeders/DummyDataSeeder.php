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
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Seeding reference tables...');
        $this->seedBookTypes();
        $this->seedCategories();
        $this->seedAuthors();
        $this->seedPublishers();

        $this->command->info('Seeding books...');
        $this->seedBooks();

        $this->command->info('Seeding users...');
        $this->seedUsers();

        $this->command->info('Seeding loans...');
        $this->seedLoans();

        $this->command->info('Seeding book requests...');
        $this->seedBookRequests();

        $this->command->info('Done! Dummy data seeded successfully.');
    }

    private function seedBookTypes(): void
    {
        foreach (['Textbook', 'Reference', 'Fiction', 'Non-Fiction', 'Journal', 'Magazine', 'Thesis', 'Encyclopedia'] as $name) {
            BookType::firstOrCreate(['name' => $name]);
        }
    }

    private function seedCategories(): void
    {
        $categories = [
            'Computer Science', 'Mathematics', 'Physics', 'Chemistry',
            'Biology', 'History', 'Literature', 'Engineering',
            'Economics', 'Philosophy', 'Psychology', 'Law',
            'Medicine', 'Arts', 'Political Science',
        ];
        foreach ($categories as $name) {
            Category::firstOrCreate(['name' => $name]);
        }
    }

    private function seedAuthors(): void
    {
        $authors = [
            'Donald Knuth', 'Bjarne Stroustrup', 'Robert C. Martin',
            'Martin Fowler', 'Kent Beck', 'Brian Kernighan',
            'Dennis Ritchie', 'Linus Torvalds', 'Andrew Tanenbaum',
            'Thomas Cormen', 'Charles Leiserson', 'Ronald Rivest',
            'Clifford Stein', 'James Gosling', 'Guido van Rossum',
            'Stephen Hawking', 'Richard Feynman', 'Carl Sagan',
            'Yuval Noah Harari', 'Malcolm Gladwell',
            'George Orwell', 'J.K. Rowling', 'Agatha Christie',
            'Dan Brown', 'Paulo Coelho',
        ];
        foreach ($authors as $name) {
            Author::firstOrCreate(['name' => $name]);
        }
    }

    private function seedPublishers(): void
    {
        $publishers = [
            ['name' => 'Pearson Education',       'email' => 'info@pearson.com',       'mobile' => '9800001111'],
            ['name' => 'McGraw-Hill',              'email' => 'contact@mcgrawhill.com', 'mobile' => '9800002222'],
            ['name' => 'O\'Reilly Media',          'email' => 'info@oreilly.com',       'mobile' => '9800003333'],
            ['name' => 'Wiley',                    'email' => 'support@wiley.com',      'mobile' => '9800004444'],
            ['name' => 'Springer',                 'email' => 'orders@springer.com',    'mobile' => '9800005555'],
            ['name' => 'Cambridge University Press','email' => 'info@cambridge.org',    'mobile' => '9800006666'],
            ['name' => 'Oxford University Press',  'email' => 'info@oup.com',           'mobile' => '9800007777'],
            ['name' => 'MIT Press',                'email' => 'info@mitpress.mit.edu',  'mobile' => '9800008888'],
            ['name' => 'Penguin Books',            'email' => 'info@penguin.com',       'mobile' => '9800009999'],
            ['name' => 'Harper Collins',           'email' => 'info@harpercollins.com', 'mobile' => '9800010000'],
        ];
        foreach ($publishers as $data) {
            Publisher::firstOrCreate(['name' => $data['name']], $data);
        }
    }

    private function seedBooks(): void
    {
        $books = [
            // Computer Science
            ['id' => 'CS001', 'title' => 'The Art of Computer Programming Vol. 1',     'author' => 'Donald Knuth',       'publisher' => 'Pearson Education',        'type' => 'Textbook',    'category' => 'Computer Science', 'edition' => '3',  'pages' => 672,  'price' => 1200],
            ['id' => 'CS002', 'title' => 'Introduction to Algorithms',                  'author' => 'Thomas Cormen',      'publisher' => 'MIT Press',                'type' => 'Textbook',    'category' => 'Computer Science', 'edition' => '4',  'pages' => 1312, 'price' => 1500],
            ['id' => 'CS003', 'title' => 'Clean Code',                                  'author' => 'Robert C. Martin',   'publisher' => 'Pearson Education',        'type' => 'Textbook',    'category' => 'Computer Science', 'edition' => '1',  'pages' => 431,  'price' => 950],
            ['id' => 'CS004', 'title' => 'The C Programming Language',                  'author' => 'Brian Kernighan',    'publisher' => 'Pearson Education',        'type' => 'Textbook',    'category' => 'Computer Science', 'edition' => '2',  'pages' => 272,  'price' => 800],
            ['id' => 'CS005', 'title' => 'Design Patterns: Elements of Reusable OO Software', 'author' => 'Martin Fowler','publisher' => 'Pearson Education',       'type' => 'Reference',   'category' => 'Computer Science', 'edition' => '1',  'pages' => 395,  'price' => 1100],
            ['id' => 'CS006', 'title' => 'Refactoring: Improving the Design of Existing Code', 'author' => 'Martin Fowler', 'publisher' => 'Pearson Education',     'type' => 'Textbook',    'category' => 'Computer Science', 'edition' => '2',  'pages' => 448,  'price' => 1050],
            ['id' => 'CS007', 'title' => 'The Pragmatic Programmer',                    'author' => 'Robert C. Martin',   'publisher' => 'Pearson Education',        'type' => 'Textbook',    'category' => 'Computer Science', 'edition' => '2',  'pages' => 352,  'price' => 900],
            ['id' => 'CS008', 'title' => 'Modern Operating Systems',                    'author' => 'Andrew Tanenbaum',   'publisher' => 'Pearson Education',        'type' => 'Textbook',    'category' => 'Computer Science', 'edition' => '4',  'pages' => 1136, 'price' => 1300],
            ['id' => 'CS009', 'title' => 'Computer Networks',                           'author' => 'Andrew Tanenbaum',   'publisher' => 'Pearson Education',        'type' => 'Textbook',    'category' => 'Computer Science', 'edition' => '5',  'pages' => 960,  'price' => 1250],
            ['id' => 'CS010', 'title' => 'Learning Python',                             'author' => 'Guido van Rossum',   'publisher' => 'O\'Reilly Media',          'type' => 'Textbook',    'category' => 'Computer Science', 'edition' => '5',  'pages' => 1648, 'price' => 1400],

            // Mathematics
            ['id' => 'MA001', 'title' => 'Calculus: Early Transcendentals',             'author' => 'Thomas Cormen',      'publisher' => 'McGraw-Hill',              'type' => 'Textbook',    'category' => 'Mathematics',      'edition' => '8',  'pages' => 1368, 'price' => 1100],
            ['id' => 'MA002', 'title' => 'Linear Algebra and Its Applications',         'author' => 'Charles Leiserson',  'publisher' => 'Pearson Education',        'type' => 'Textbook',    'category' => 'Mathematics',      'edition' => '5',  'pages' => 576,  'price' => 950],
            ['id' => 'MA003', 'title' => 'Discrete Mathematics and Its Applications',   'author' => 'Ronald Rivest',      'publisher' => 'McGraw-Hill',              'type' => 'Textbook',    'category' => 'Mathematics',      'edition' => '8',  'pages' => 992,  'price' => 1000],
            ['id' => 'MA004', 'title' => 'Probability and Statistics for Engineers',    'author' => 'Clifford Stein',     'publisher' => 'Wiley',                    'type' => 'Textbook',    'category' => 'Mathematics',      'edition' => '4',  'pages' => 816,  'price' => 880],
            ['id' => 'MA005', 'title' => 'Abstract Algebra',                            'author' => 'Ronald Rivest',      'publisher' => 'Wiley',                    'type' => 'Textbook',    'category' => 'Mathematics',      'edition' => '3',  'pages' => 944,  'price' => 1050],

            // Physics
            ['id' => 'PH001', 'title' => 'A Brief History of Time',                    'author' => 'Stephen Hawking',    'publisher' => 'Cambridge University Press','type' => 'Non-Fiction', 'category' => 'Physics',          'edition' => '1',  'pages' => 212,  'price' => 450],
            ['id' => 'PH002', 'title' => 'The Feynman Lectures on Physics Vol. 1',     'author' => 'Richard Feynman',    'publisher' => 'Pearson Education',        'type' => 'Textbook',    'category' => 'Physics',          'edition' => '1',  'pages' => 560,  'price' => 1200],
            ['id' => 'PH003', 'title' => 'University Physics',                          'author' => 'Richard Feynman',    'publisher' => 'Pearson Education',        'type' => 'Textbook',    'category' => 'Physics',          'edition' => '14', 'pages' => 1600, 'price' => 1350],
            ['id' => 'PH004', 'title' => 'Cosmos',                                     'author' => 'Carl Sagan',         'publisher' => 'Penguin Books',            'type' => 'Non-Fiction', 'category' => 'Physics',          'edition' => '1',  'pages' => 365,  'price' => 550],

            // Engineering
            ['id' => 'EN001', 'title' => 'Engineering Mathematics',                     'author' => 'Clifford Stein',     'publisher' => 'McGraw-Hill',              'type' => 'Textbook',    'category' => 'Engineering',      'edition' => '7',  'pages' => 1024, 'price' => 980],
            ['id' => 'EN002', 'title' => 'Fundamentals of Electric Circuits',           'author' => 'Charles Leiserson',  'publisher' => 'McGraw-Hill',              'type' => 'Textbook',    'category' => 'Engineering',      'edition' => '6',  'pages' => 928,  'price' => 1050],
            ['id' => 'EN003', 'title' => 'Signals and Systems',                         'author' => 'Ronald Rivest',      'publisher' => 'Pearson Education',        'type' => 'Textbook',    'category' => 'Engineering',      'edition' => '2',  'pages' => 957,  'price' => 1100],

            // History & Social
            ['id' => 'HI001', 'title' => 'Sapiens: A Brief History of Humankind',      'author' => 'Yuval Noah Harari',  'publisher' => 'Harper Collins',           'type' => 'Non-Fiction', 'category' => 'History',          'edition' => '1',  'pages' => 443,  'price' => 499],
            ['id' => 'HI002', 'title' => 'Homo Deus: A Brief History of Tomorrow',     'author' => 'Yuval Noah Harari',  'publisher' => 'Harper Collins',           'type' => 'Non-Fiction', 'category' => 'History',          'edition' => '1',  'pages' => 450,  'price' => 499],
            ['id' => 'HI003', 'title' => 'The Tipping Point',                           'author' => 'Malcolm Gladwell',   'publisher' => 'Penguin Books',            'type' => 'Non-Fiction', 'category' => 'History',          'edition' => '1',  'pages' => 301,  'price' => 399],

            // Literature / Fiction
            ['id' => 'LT001', 'title' => 'Nineteen Eighty-Four',                       'author' => 'George Orwell',      'publisher' => 'Penguin Books',            'type' => 'Fiction',     'category' => 'Literature',       'edition' => '1',  'pages' => 328,  'price' => 299],
            ['id' => 'LT002', 'title' => 'Animal Farm',                                'author' => 'George Orwell',      'publisher' => 'Penguin Books',            'type' => 'Fiction',     'category' => 'Literature',       'edition' => '1',  'pages' => 141,  'price' => 199],
            ['id' => 'LT003', 'title' => 'Harry Potter and the Philosopher\'s Stone',  'author' => 'J.K. Rowling',       'publisher' => 'Penguin Books',            'type' => 'Fiction',     'category' => 'Literature',       'edition' => '1',  'pages' => 223,  'price' => 350],
            ['id' => 'LT004', 'title' => 'Murder on the Orient Express',               'author' => 'Agatha Christie',    'publisher' => 'Harper Collins',           'type' => 'Fiction',     'category' => 'Literature',       'edition' => '1',  'pages' => 256,  'price' => 280],
            ['id' => 'LT005', 'title' => 'The Da Vinci Code',                          'author' => 'Dan Brown',          'publisher' => 'Penguin Books',            'type' => 'Fiction',     'category' => 'Literature',       'edition' => '1',  'pages' => 689,  'price' => 380],
            ['id' => 'LT006', 'title' => 'The Alchemist',                              'author' => 'Paulo Coelho',       'publisher' => 'Harper Collins',           'type' => 'Fiction',     'category' => 'Literature',       'edition' => '1',  'pages' => 208,  'price' => 250],

            // Economics
            ['id' => 'EC001', 'title' => 'Principles of Economics',                    'author' => 'Malcolm Gladwell',   'publisher' => 'McGraw-Hill',              'type' => 'Textbook',    'category' => 'Economics',        'edition' => '8',  'pages' => 896,  'price' => 1100],
            ['id' => 'EC002', 'title' => 'Microeconomics',                              'author' => 'Clifford Stein',     'publisher' => 'Wiley',                    'type' => 'Textbook',    'category' => 'Economics',        'edition' => '9',  'pages' => 720,  'price' => 980],

            // Philosophy / Psychology
            ['id' => 'PS001', 'title' => 'Thinking, Fast and Slow',                   'author' => 'Malcolm Gladwell',   'publisher' => 'Penguin Books',            'type' => 'Non-Fiction', 'category' => 'Psychology',       'edition' => '1',  'pages' => 499,  'price' => 499],
            ['id' => 'PS002', 'title' => 'Introduction to Psychology',                 'author' => 'Yuval Noah Harari',  'publisher' => 'McGraw-Hill',              'type' => 'Textbook',    'category' => 'Psychology',       'edition' => '10', 'pages' => 640,  'price' => 950],
        ];

        foreach ($books as $data) {
            $authorId    = Author::where('name', $data['author'])->first()?->id;
            $publisherId = Publisher::where('name', $data['publisher'])->first()?->id;
            $typeId      = BookType::where('name', $data['type'])->first()?->id;
            $categoryId  = Category::where('name', $data['category'])->first()?->id;

            Book::firstOrCreate(['id' => $data['id']], [
                'title'        => $data['title'],
                'author_id'    => $authorId,
                'publisher_id' => $publisherId,
                'book_type_id' => $typeId,
                'category_id'  => $categoryId,
                'edition'      => $data['edition'],
                'pages'        => $data['pages'],
                'price'        => $data['price'],
                'source'       => 'Library Acquisition',
            ]);
        }
    }

    private function seedUsers(): void
    {
        // Librarian
        User::firstOrCreate(['email' => 'librarian@library.local'], [
            'member_id'  => 'LIB001',
            'name'       => 'Priya Sharma',
            'mobile'     => '9876500001',
            'address'    => '12 Library Lane, City',
            'department' => 'Library',
            'role'       => 'librarian',
            'password'   => Hash::make('password'),
        ]);

        // Members
        $members = [
            ['member_id' => 'STU001', 'name' => 'Arjun Mehta',      'email' => 'arjun@student.local',   'mobile' => '9876500002', 'dept' => 'Computer Science'],
            ['member_id' => 'STU002', 'name' => 'Sneha Patel',      'email' => 'sneha@student.local',   'mobile' => '9876500003', 'dept' => 'Computer Science'],
            ['member_id' => 'STU003', 'name' => 'Rahul Gupta',      'email' => 'rahul@student.local',   'mobile' => '9876500004', 'dept' => 'Mathematics'],
            ['member_id' => 'STU004', 'name' => 'Ananya Singh',     'email' => 'ananya@student.local',  'mobile' => '9876500005', 'dept' => 'Physics'],
            ['member_id' => 'STU005', 'name' => 'Vikram Nair',      'email' => 'vikram@student.local',  'mobile' => '9876500006', 'dept' => 'Engineering'],
            ['member_id' => 'STU006', 'name' => 'Kavya Reddy',      'email' => 'kavya@student.local',   'mobile' => '9876500007', 'dept' => 'Computer Science'],
            ['member_id' => 'STU007', 'name' => 'Amit Joshi',       'email' => 'amit@student.local',    'mobile' => '9876500008', 'dept' => 'Economics'],
            ['member_id' => 'STU008', 'name' => 'Divya Krishnan',   'email' => 'divya@student.local',   'mobile' => '9876500009', 'dept' => 'Literature'],
            ['member_id' => 'STU009', 'name' => 'Rohit Sharma',     'email' => 'rohit@student.local',   'mobile' => '9876500010', 'dept' => 'Mathematics'],
            ['member_id' => 'STU010', 'name' => 'Priyanka Verma',   'email' => 'priyanka@student.local','mobile' => '9876500011', 'dept' => 'Psychology'],
            ['member_id' => 'STU011', 'name' => 'Karan Malhotra',   'email' => 'karan@student.local',   'mobile' => '9876500012', 'dept' => 'Engineering'],
            ['member_id' => 'STU012', 'name' => 'Deepa Iyer',       'email' => 'deepa@student.local',   'mobile' => '9876500013', 'dept' => 'Physics'],
            ['member_id' => 'STU013', 'name' => 'Suresh Kumar',     'email' => 'suresh@student.local',  'mobile' => '9876500014', 'dept' => 'Computer Science'],
            ['member_id' => 'STU014', 'name' => 'Nisha Agarwal',    'email' => 'nisha@student.local',   'mobile' => '9876500015', 'dept' => 'Economics'],
            ['member_id' => 'STU015', 'name' => 'Manoj Tiwari',     'email' => 'manoj@student.local',   'mobile' => '9876500016', 'dept' => 'History'],
        ];

        foreach ($members as $data) {
            User::firstOrCreate(['email' => $data['email']], [
                'member_id'  => $data['member_id'],
                'name'       => $data['name'],
                'mobile'     => $data['mobile'],
                'address'    => 'Campus Hostel, Block ' . substr($data['member_id'], -1),
                'department' => $data['dept'],
                'role'       => 'member',
                'password'   => Hash::make('password'),
            ]);
        }
    }

    private function seedLoans(): void
    {
        $members = User::where('role', 'member')->get()->keyBy('member_id');

        $loanDuration = (int) env('LOAN_DURATION_DAYS', 15);

        $loans = [
            // Returned loans (past)
            ['user' => 'STU001', 'book' => 'CS001', 'issued' => '-45 days', 'due_offset' => $loanDuration, 'returned_offset' => 12, 'fine' => 0],
            ['user' => 'STU002', 'book' => 'CS002', 'issued' => '-40 days', 'due_offset' => $loanDuration, 'returned_offset' => 14, 'fine' => 0],
            ['user' => 'STU003', 'book' => 'MA001', 'issued' => '-35 days', 'due_offset' => $loanDuration, 'returned_offset' => 15, 'fine' => 0],
            ['user' => 'STU004', 'book' => 'PH001', 'issued' => '-60 days', 'due_offset' => $loanDuration, 'returned_offset' => 10, 'fine' => 0],
            ['user' => 'STU005', 'book' => 'EN001', 'issued' => '-50 days', 'due_offset' => $loanDuration, 'returned_offset' => 20, 'fine' => 50],  // returned late, fine
            ['user' => 'STU006', 'book' => 'LT001', 'issued' => '-30 days', 'due_offset' => $loanDuration, 'returned_offset' => 13, 'fine' => 0],
            ['user' => 'STU007', 'book' => 'EC001', 'issued' => '-25 days', 'due_offset' => $loanDuration, 'returned_offset' => 15, 'fine' => 0],
            ['user' => 'STU008', 'book' => 'LT003', 'issued' => '-20 days', 'due_offset' => $loanDuration, 'returned_offset' => 11, 'fine' => 0],
            ['user' => 'STU009', 'book' => 'MA003', 'issued' => '-55 days', 'due_offset' => $loanDuration, 'returned_offset' => 22, 'fine' => 70],  // late return
            ['user' => 'STU010', 'book' => 'PS001', 'issued' => '-28 days', 'due_offset' => $loanDuration, 'returned_offset' => 14, 'fine' => 0],

            // Active loans (currently issued, not yet due)
            ['user' => 'STU001', 'book' => 'CS003', 'issued' => '-5 days',  'due_offset' => $loanDuration, 'returned_offset' => null, 'fine' => 0],
            ['user' => 'STU002', 'book' => 'CS010', 'issued' => '-7 days',  'due_offset' => $loanDuration, 'returned_offset' => null, 'fine' => 0],
            ['user' => 'STU003', 'book' => 'MA002', 'issued' => '-3 days',  'due_offset' => $loanDuration, 'returned_offset' => null, 'fine' => 0],
            ['user' => 'STU011', 'book' => 'EN002', 'issued' => '-10 days', 'due_offset' => $loanDuration, 'returned_offset' => null, 'fine' => 0],
            ['user' => 'STU012', 'book' => 'PH002', 'issued' => '-8 days',  'due_offset' => $loanDuration, 'returned_offset' => null, 'fine' => 0],

            // Overdue loans (issued, past due, not returned)
            ['user' => 'STU013', 'book' => 'CS004', 'issued' => '-25 days', 'due_offset' => $loanDuration, 'returned_offset' => null, 'fine' => 0],
            ['user' => 'STU014', 'book' => 'EC002', 'issued' => '-22 days', 'due_offset' => $loanDuration, 'returned_offset' => null, 'fine' => 0],
            ['user' => 'STU015', 'book' => 'HI001', 'issued' => '-30 days', 'due_offset' => $loanDuration, 'returned_offset' => null, 'fine' => 0],
        ];

        foreach ($loans as $data) {
            $user = $members->get($data['user']);
            if (!$user) continue;

            $issuedAt  = Carbon::now()->modify($data['issued']);
            $dueAt     = $issuedAt->copy()->addDays($data['due_offset']);
            $returnedAt = null;
            $returnStatus = 0;

            if ($data['returned_offset'] !== null) {
                $returnedAt   = $issuedAt->copy()->addDays($data['returned_offset']);
                $returnStatus = 1;
            }

            Loan::create([
                'book_id'       => $data['book'],
                'user_id'       => $user->id,
                'issued_at'     => $issuedAt,
                'due_at'        => $dueAt,
                'returned_at'   => $returnedAt,
                'return_status' => $returnStatus,
                'fine'          => $data['fine'],
                'renewal_count' => 0,
            ]);
        }
    }

    private function seedBookRequests(): void
    {
        $members = User::where('role', 'member')->get()->keyBy('member_id');

        $requests = [
            ['user' => 'STU001', 'title' => 'Artificial Intelligence: A Modern Approach', 'author' => 'Stuart Russell',   'publisher' => 'Pearson Education', 'edition' => '4', 'status' => 'pending',  'notes' => 'Required for AI elective course'],
            ['user' => 'STU002', 'title' => 'Database System Concepts',                   'author' => 'Silberschatz',      'publisher' => 'McGraw-Hill',        'edition' => '7', 'status' => 'approved', 'notes' => 'Core subject textbook'],
            ['user' => 'STU003', 'title' => 'Advanced Engineering Mathematics',            'author' => 'Erwin Kreyszig',    'publisher' => 'Wiley',              'edition' => '10','status' => 'pending',  'notes' => null],
            ['user' => 'STU004', 'title' => 'Quantum Mechanics',                           'author' => 'David Griffiths',  'publisher' => 'Pearson Education',  'edition' => '3', 'status' => 'approved', 'notes' => 'For advanced physics lab'],
            ['user' => 'STU005', 'title' => 'Fluid Mechanics',                             'author' => 'Frank White',      'publisher' => 'McGraw-Hill',        'edition' => '8', 'status' => 'rejected', 'notes' => 'Already have 2 copies in library'],
            ['user' => 'STU006', 'title' => 'Computer Organization and Architecture',     'author' => 'William Stallings', 'publisher' => 'Pearson Education',  'edition' => '10','status' => 'pending',  'notes' => null],
            ['user' => 'STU007', 'title' => 'Macroeconomics',                             'author' => 'N. Gregory Mankiw','publisher' => 'McGraw-Hill',        'edition' => '10','status' => 'pending',  'notes' => 'Needed for semester 4 course'],
            ['user' => 'STU008', 'title' => 'The Great Gatsby',                           'author' => 'F. Scott Fitzgerald','publisher' => 'Penguin Books',     'edition' => '1', 'status' => 'approved', 'notes' => 'For English literature class'],
        ];

        foreach ($requests as $data) {
            $user = $members->get($data['user']);
            if (!$user) continue;

            BookRequest::create([
                'user_id'   => $user->id,
                'title'     => $data['title'],
                'author'    => $data['author'],
                'publisher' => $data['publisher'],
                'edition'   => $data['edition'],
                'status'    => $data['status'],
                'notes'     => $data['notes'],
            ]);
        }
    }
}
