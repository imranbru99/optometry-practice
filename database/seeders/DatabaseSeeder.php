<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(503) 555-0191',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@clearvistaeyes.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0191',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'optical@clearvistaeyes.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0191',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Clearvista Optometry',
            'company_phone' => '(503) 555-0191',
            'company_email' => 'hello@clearvistaeyes.example',
            'whatsapp' => '15035550191',
            'service_area' => 'Portland, Beaverton, Hillsboro, Lake Oswego & Metro',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Comprehensive Eye Exam', 'sku' => 'OP-EXAM', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 165, 'stock_qty' => 999],
            ['name' => 'Contact Lens Fitting', 'sku' => 'OP-CL', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 120, 'stock_qty' => 999],
            ['name' => 'Dry Eye Consult', 'sku' => 'OP-DE', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Rx Renewal Visit', 'sku' => 'OP-RX', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Frame Credit — Standard', 'sku' => 'FRM-STD', 'category' => 'optical', 'unit_cost' => 45, 'unit_price' => 180, 'stock_qty' => 40],
            ['name' => 'Contact Trial Pack', 'sku' => 'SUP-CL', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 0, 'stock_qty' => 60],
            ['name' => 'Lens Cleaner Kit', 'sku' => 'SUP-CLN', 'category' => 'supplies', 'unit_cost' => 4, 'unit_price' => 12, 'stock_qty' => 90],
            ['name' => 'Phoropter Bay (day)', 'sku' => 'EQ-PHR', 'category' => 'equipment', 'unit_cost' => 10, 'unit_price' => 30, 'stock_qty' => 4],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Zoe Harper', 'email' => 'zoe@example.com', 'phone' => '(503) 555-3301', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '1000 NW Lovejoy St'],
            ['name' => 'Ian Brooks', 'email' => 'ian@pearldistrict.co', 'phone' => '(503) 555-3310', 'company' => 'Pearl District Co.', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '1120 NW Couch St'],
            ['name' => 'Ava Nguyen', 'email' => 'ava@beavertonlabs.com', 'phone' => '(503) 555-3399', 'company' => 'Beaverton Labs', 'city' => 'Beaverton', 'state' => 'OR', 'zip' => '97005', 'address' => '4800 SW Griffith Dr'],
            ['name' => 'Miles Ortega', 'email' => 'miles.ortega@example.com', 'phone' => '(503) 555-3188', 'company' => null, 'city' => 'Hillsboro', 'state' => 'OR', 'zip' => '97123', 'address' => '150 E Main St'],
            ['name' => 'Chloe Reid', 'email' => 'chloe@lakeoswegofamilies.org', 'phone' => '(503) 555-3177', 'company' => 'Lake Oswego Families', 'city' => 'Lake Oswego', 'state' => 'OR', 'zip' => '97034', 'address' => '380 A Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Annual comprehensive exam', 'service_type' => 'exam', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 165],
            ['customer' => 1, 'title' => 'Soft contact fitting', 'service_type' => 'contacts', 'status' => 'in_progress', 'sq_ft' => 2, 'quoted_amount' => 220],
            ['customer' => 2, 'title' => 'Dry eye consult', 'service_type' => 'dry_eye', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 95],
            ['customer' => 3, 'title' => 'Optical dispense — progressive', 'service_type' => 'optical', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 420, 'final_amount' => 410],
            ['customer' => 4, 'title' => 'Rx renewal — Nguyen', 'service_type' => 'renewal', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 75, 'final_amount' => 75],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Clearvista ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Exam — Harper'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'exam',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Contact follow-up — Pearl District Co.'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'contacts',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'What Your Eye Exam Should Cover',
                'excerpt' => 'More than a new Rx number.',
                'cover' => 'https://images.unsplash.com/photo-1551601651-2a8555f1a136?auto=format&fit=crop&w=1200&q=80',
                'body' => "Clearvista documents ocular health findings so you leave knowing the full picture.",
            ],
            [
                'title' => 'Contact Lenses: Why Follow-Ups Matter',
                'excerpt' => 'Comfort on day one is not the whole story.',
                'cover' => 'https://images.unsplash.com/photo-1582750433449-648ed127bb54?auto=format&fit=crop&w=1200&q=80',
                'body' => "We schedule check-ins so the final Rx matches real wear — not just the trial room.",
            ],
            [
                'title' => 'How We Track Optical Orders to Dispense',
                'excerpt' => 'Lab status belongs on the record.',
                'cover' => 'https://images.unsplash.com/photo-1581594693702-fbdc51b2763b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Frame pick, lens type, and QC notes live in ERP so pick-up day is predictable.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Contacts feel dry by afternoon', 'body' => "1. Confirm replacement schedule.
2. Review solution and case hygiene.
3. Book a dry-eye or contact follow-up.
4. Avoid sleeping in lenses unless prescribed."],
            ['category' => 'issues', 'title' => 'Glasses not ready on promised date', 'body' => "Check optical order status with front desk. Lab delays are noted on the order record."],
            ['category' => 'guides', 'title' => 'Prep for your Clearvista exam', 'body' => "1. Bring current glasses/contacts.
2. List medications.
3. Note visual complaints.
4. Arrange a driver if dilation is planned."],
            ['category' => 'guides', 'title' => 'From exam to optical pick-up', 'body' => "Exam.
Rx.
Frame select.
Lens order.
QC.
Dispense."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients/customers.
2. Create an exam/order case.
3. Schedule exams and fittings.
4. Track frames and trial packs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: exams, optical inventory, invoices, scheduling.
Staff: clinic-facing records and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Frame SKU shows zero but drawer has stock', 'body' => "Adjust inventory after receiving. Link frame credits to open optical orders."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
