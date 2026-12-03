<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PayrollProfessionalRecord;
use App\Models\PayrollProfessionalParty;
use App\Models\PayrollProfessionalCash;
use App\Models\PayrollProfessionalCrew;
use App\Models\PayrollProfessionalSupply;
use App\Models\PayrollProfessionalDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Velvetgate Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3300000614',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@payroll-professional.test'],
            [
                'name' => 'Elena Moreau Velvetgate',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+33000006141',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@payroll-professional.test'],
            [
                'name' => 'Jonas Costa Velvetgate',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+33000006142',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Velvetgate',
            'legal_name' => 'Velvetgate Payroll Professional',
            'tagline' => 'Payroll Professional in Paris',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'France',
            'city' => 'Paris',
            'currency' => 'EUR',
            'address' => '714 Rue de Rivoli, Paris, France',
            'timezone' => 'Europe/Paris',
            'locale' => 'fr_FR',
            'company_phone' => '+3300000614',
            'company_email' => 'hello@payroll-professional.test',
            'whatsapp' => '3300000614',
            'service_area' => 'Paris, France',
            'tax_name' => 'TVA',
            'tax_rate' => '20',
            'invoice_prefix' => 'VELV-0614',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                PayrollProfessionalRecord::query()->updateOrCreate(
            ['pay_period' => 'Payroll Professional record 1 · Elena Moreau Velvetgate · Velvetgate'],
            [
                'pay_period' => 'Payroll Professional record 1 · Elena Moreau Velvetgate · Velvetgate',
                'worker_name' => 'Elena Moreau Velvetgate',
                'deduction_amt' => 2106.00,
                'opened_on' => '2026-12-21',
                'balance_due' => 2106.00,
                'source_name' => 'Elena Moreau Velvetgate'
            ]
        );
        PayrollProfessionalRecord::query()->updateOrCreate(
            ['pay_period' => 'Payroll Professional record 2 · Jonas Costa Velvetgate · Velvetgate'],
            [
                'pay_period' => 'Payroll Professional record 2 · Jonas Costa Velvetgate · Velvetgate',
                'worker_name' => 'Jonas Costa Velvetgate',
                'deduction_amt' => 2130.00,
                'opened_on' => '2026-12-22',
                'balance_due' => 2130.00,
                'source_name' => 'Jonas Costa Velvetgate'
            ]
        );
        PayrollProfessionalRecord::query()->updateOrCreate(
            ['pay_period' => 'Payroll Professional record 3 · Ines Moreau Velvetgate · Velvetgate'],
            [
                'pay_period' => 'Payroll Professional record 3 · Ines Moreau Velvetgate · Velvetgate',
                'worker_name' => 'Ines Moreau Velvetgate',
                'deduction_amt' => 2154.00,
                'opened_on' => '2026-12-23',
                'balance_due' => 2154.00,
                'source_name' => 'Ines Moreau Velvetgate'
            ]
        );
        PayrollProfessionalRecord::query()->updateOrCreate(
            ['pay_period' => 'Payroll Professional record 4 · Hugo Costa Velvetgate · Velvetgate'],
            [
                'pay_period' => 'Payroll Professional record 4 · Hugo Costa Velvetgate · Velvetgate',
                'worker_name' => 'Hugo Costa Velvetgate',
                'deduction_amt' => 2178.00,
                'opened_on' => '2026-12-24',
                'balance_due' => 2178.00,
                'source_name' => 'Hugo Costa Velvetgate'
            ]
        );
        PayrollProfessionalParty::query()->updateOrCreate(
            ['account_name' => 'Payroll Professional party 1 · Greta Moreau Velvetgate · Velvetgate'],
            [
                'account_name' => 'Payroll Professional party 1 · Greta Moreau Velvetgate · Velvetgate',
                'contact_name' => 'Greta Moreau Velvetgate',
                'reference_code' => 'Paris Reference 1',
                'priority_band' => 'low',
                'quantity_count' => 76,
                'sequence_no' => 76
            ]
        );
        PayrollProfessionalParty::query()->updateOrCreate(
            ['account_name' => 'Payroll Professional party 2 · Luca Costa Velvetgate · Velvetgate'],
            [
                'account_name' => 'Payroll Professional party 2 · Luca Costa Velvetgate · Velvetgate',
                'contact_name' => 'Luca Costa Velvetgate',
                'reference_code' => 'Paris Reference 2',
                'priority_band' => 'normal',
                'quantity_count' => 81,
                'sequence_no' => 81
            ]
        );
        PayrollProfessionalParty::query()->updateOrCreate(
            ['account_name' => 'Payroll Professional party 3 · Freya Moreau Velvetgate · Velvetgate'],
            [
                'account_name' => 'Payroll Professional party 3 · Freya Moreau Velvetgate · Velvetgate',
                'contact_name' => 'Freya Moreau Velvetgate',
                'reference_code' => 'Paris Reference 3',
                'priority_band' => 'high',
                'quantity_count' => 86,
                'sequence_no' => 86
            ]
        );
        PayrollProfessionalParty::query()->updateOrCreate(
            ['account_name' => 'Payroll Professional party 4 · Mateo Costa Velvetgate · Velvetgate'],
            [
                'account_name' => 'Payroll Professional party 4 · Mateo Costa Velvetgate · Velvetgate',
                'contact_name' => 'Mateo Costa Velvetgate',
                'reference_code' => 'Paris Reference 4',
                'priority_band' => 'urgent',
                'quantity_count' => 91,
                'sequence_no' => 91
            ]
        );
        PayrollProfessionalCash::query()->updateOrCreate(
            ['money_title' => 'Payroll Professional cash 1 · Clara Moreau Velvetgate · Velvetgate'],
            [
                'money_title' => 'Payroll Professional cash 1 · Clara Moreau Velvetgate · Velvetgate',
                'tax_amount' => 2128.00,
                'method_name' => 'cash',
                'receipt_sent' => true,
                'late_fee' => 2128.00,
                'money_note' => 'Payroll Professional cash 1 · Clara Moreau Velvetgate · Velvetgate is a professional services row for Velvetgate in Paris, France. The amount on this row is 2128.00 EUR. It belongs on the Money · Velvetgate book and is not reused by another application.'
            ]
        );
        PayrollProfessionalCash::query()->updateOrCreate(
            ['money_title' => 'Payroll Professional cash 2 · Soren Costa Velvetgate · Velvetgate'],
            [
                'money_title' => 'Payroll Professional cash 2 · Soren Costa Velvetgate · Velvetgate',
                'tax_amount' => 2152.00,
                'method_name' => 'card',
                'receipt_sent' => false,
                'late_fee' => 2152.00,
                'money_note' => 'Payroll Professional cash 2 · Soren Costa Velvetgate · Velvetgate is a professional services row for Velvetgate in Paris, France. The amount on this row is 2152.00 EUR. It belongs on the Money · Velvetgate book and is not reused by another application.'
            ]
        );
        PayrollProfessionalCash::query()->updateOrCreate(
            ['money_title' => 'Payroll Professional cash 3 · Petra Moreau Velvetgate · Velvetgate'],
            [
                'money_title' => 'Payroll Professional cash 3 · Petra Moreau Velvetgate · Velvetgate',
                'tax_amount' => 2176.00,
                'method_name' => 'transfer',
                'receipt_sent' => true,
                'late_fee' => 2176.00,
                'money_note' => 'Payroll Professional cash 3 · Petra Moreau Velvetgate · Velvetgate is a professional services row for Velvetgate in Paris, France. The amount on this row is 2176.00 EUR. It belongs on the Money · Velvetgate book and is not reused by another application.'
            ]
        );
        PayrollProfessionalCash::query()->updateOrCreate(
            ['money_title' => 'Payroll Professional cash 4 · Nolan Costa Velvetgate · Velvetgate'],
            [
                'money_title' => 'Payroll Professional cash 4 · Nolan Costa Velvetgate · Velvetgate',
                'tax_amount' => 2200.00,
                'method_name' => 'credit',
                'receipt_sent' => false,
                'late_fee' => 2200.00,
                'money_note' => 'Payroll Professional cash 4 · Nolan Costa Velvetgate · Velvetgate is a professional services row for Velvetgate in Paris, France. The amount on this row is 2200.00 EUR. It belongs on the Money · Velvetgate book and is not reused by another application.'
            ]
        );
        PayrollProfessionalCrew::query()->updateOrCreate(
            ['crew_name' => 'Payroll Professional crew 1 · Elena Moreau Velvetgate · Velvetgate'],
            [
                'crew_name' => 'Payroll Professional crew 1 · Elena Moreau Velvetgate · Velvetgate',
                'hours_week' => 76,
                'active_crew' => true,
                'crew_note' => 'Payroll Professional crew 1 · Elena Moreau Velvetgate · Velvetgate is a professional services row for Velvetgate in Paris, France. The amount on this row is 2139.00 EUR. It belongs on the Crew · Paris book and is not reused by another application.',
                'emergency_name' => 'Elena Moreau Velvetgate',
                'language_name' => 'Elena Moreau Velvetgate'
            ]
        );
        PayrollProfessionalCrew::query()->updateOrCreate(
            ['crew_name' => 'Payroll Professional crew 2 · Jonas Costa Velvetgate · Velvetgate'],
            [
                'crew_name' => 'Payroll Professional crew 2 · Jonas Costa Velvetgate · Velvetgate',
                'hours_week' => 81,
                'active_crew' => false,
                'crew_note' => 'Payroll Professional crew 2 · Jonas Costa Velvetgate · Velvetgate is a professional services row for Velvetgate in Paris, France. The amount on this row is 2163.00 EUR. It belongs on the Crew · Paris book and is not reused by another application.',
                'emergency_name' => 'Jonas Costa Velvetgate',
                'language_name' => 'Jonas Costa Velvetgate'
            ]
        );
        PayrollProfessionalCrew::query()->updateOrCreate(
            ['crew_name' => 'Payroll Professional crew 3 · Ines Moreau Velvetgate · Velvetgate'],
            [
                'crew_name' => 'Payroll Professional crew 3 · Ines Moreau Velvetgate · Velvetgate',
                'hours_week' => 86,
                'active_crew' => true,
                'crew_note' => 'Payroll Professional crew 3 · Ines Moreau Velvetgate · Velvetgate is a professional services row for Velvetgate in Paris, France. The amount on this row is 2187.00 EUR. It belongs on the Crew · Paris book and is not reused by another application.',
                'emergency_name' => 'Ines Moreau Velvetgate',
                'language_name' => 'Ines Moreau Velvetgate'
            ]
        );
        PayrollProfessionalCrew::query()->updateOrCreate(
            ['crew_name' => 'Payroll Professional crew 4 · Hugo Costa Velvetgate · Velvetgate'],
            [
                'crew_name' => 'Payroll Professional crew 4 · Hugo Costa Velvetgate · Velvetgate',
                'hours_week' => 91,
                'active_crew' => false,
                'crew_note' => 'Payroll Professional crew 4 · Hugo Costa Velvetgate · Velvetgate is a professional services row for Velvetgate in Paris, France. The amount on this row is 2211.00 EUR. It belongs on the Crew · Paris book and is not reused by another application.',
                'emergency_name' => 'Hugo Costa Velvetgate',
                'language_name' => 'Hugo Costa Velvetgate'
            ]
        );
        PayrollProfessionalSupply::query()->updateOrCreate(
            ['supplier_name' => 'Payroll Professional supply 1 · Greta Moreau Velvetgate · Velvetgate'],
            [
                'supplier_name' => 'Payroll Professional supply 1 · Greta Moreau Velvetgate · Velvetgate',
                'preferred' => true,
                'contract_until' => '2026-12-21',
                'quality_ok' => true,
                'tax_number' => 'Paris Tax number 1',
                'currency_code' => 'Paris Currency 1'
            ]
        );
        PayrollProfessionalSupply::query()->updateOrCreate(
            ['supplier_name' => 'Payroll Professional supply 2 · Luca Costa Velvetgate · Velvetgate'],
            [
                'supplier_name' => 'Payroll Professional supply 2 · Luca Costa Velvetgate · Velvetgate',
                'preferred' => false,
                'contract_until' => '2026-12-22',
                'quality_ok' => false,
                'tax_number' => 'Paris Tax number 2',
                'currency_code' => 'Paris Currency 2'
            ]
        );
        PayrollProfessionalSupply::query()->updateOrCreate(
            ['supplier_name' => 'Payroll Professional supply 3 · Freya Moreau Velvetgate · Velvetgate'],
            [
                'supplier_name' => 'Payroll Professional supply 3 · Freya Moreau Velvetgate · Velvetgate',
                'preferred' => true,
                'contract_until' => '2026-12-23',
                'quality_ok' => true,
                'tax_number' => 'Paris Tax number 3',
                'currency_code' => 'Paris Currency 3'
            ]
        );
        PayrollProfessionalSupply::query()->updateOrCreate(
            ['supplier_name' => 'Payroll Professional supply 4 · Mateo Costa Velvetgate · Velvetgate'],
            [
                'supplier_name' => 'Payroll Professional supply 4 · Mateo Costa Velvetgate · Velvetgate',
                'preferred' => false,
                'contract_until' => '2026-12-24',
                'quality_ok' => false,
                'tax_number' => 'Paris Tax number 4',
                'currency_code' => 'Paris Currency 4'
            ]
        );
        PayrollProfessionalDiary::query()->updateOrCreate(
            ['owner_name' => 'Payroll Professional diary 1 · Clara Moreau Velvetgate · Velvetgate'],
            [
                'owner_name' => 'Payroll Professional diary 1 · Clara Moreau Velvetgate · Velvetgate',
                'follow_up_on' => '2026-12-21',
                'entry_body' => 'Payroll Professional diary 1 · Clara Moreau Velvetgate · Velvetgate is a professional services row for Velvetgate in Paris, France. The amount on this row is 2161.00 EUR. It belongs on the Diary · Velvetgate book and is not reused by another application.',
                'witness_name' => 'Clara Moreau Velvetgate',
                'happened_on' => '2026-12-21',
                'happened_at' => '2026-12-21 08:15:00'
            ]
        );
        PayrollProfessionalDiary::query()->updateOrCreate(
            ['owner_name' => 'Payroll Professional diary 2 · Soren Costa Velvetgate · Velvetgate'],
            [
                'owner_name' => 'Payroll Professional diary 2 · Soren Costa Velvetgate · Velvetgate',
                'follow_up_on' => '2026-12-22',
                'entry_body' => 'Payroll Professional diary 2 · Soren Costa Velvetgate · Velvetgate is a professional services row for Velvetgate in Paris, France. The amount on this row is 2185.00 EUR. It belongs on the Diary · Velvetgate book and is not reused by another application.',
                'witness_name' => 'Soren Costa Velvetgate',
                'happened_on' => '2026-12-22',
                'happened_at' => '2026-12-22 09:15:00'
            ]
        );
        PayrollProfessionalDiary::query()->updateOrCreate(
            ['owner_name' => 'Payroll Professional diary 3 · Petra Moreau Velvetgate · Velvetgate'],
            [
                'owner_name' => 'Payroll Professional diary 3 · Petra Moreau Velvetgate · Velvetgate',
                'follow_up_on' => '2026-12-23',
                'entry_body' => 'Payroll Professional diary 3 · Petra Moreau Velvetgate · Velvetgate is a professional services row for Velvetgate in Paris, France. The amount on this row is 2209.00 EUR. It belongs on the Diary · Velvetgate book and is not reused by another application.',
                'witness_name' => 'Petra Moreau Velvetgate',
                'happened_on' => '2026-12-23',
                'happened_at' => '2026-12-23 10:15:00'
            ]
        );
        PayrollProfessionalDiary::query()->updateOrCreate(
            ['owner_name' => 'Payroll Professional diary 4 · Nolan Costa Velvetgate · Velvetgate'],
            [
                'owner_name' => 'Payroll Professional diary 4 · Nolan Costa Velvetgate · Velvetgate',
                'follow_up_on' => '2026-12-24',
                'entry_body' => 'Payroll Professional diary 4 · Nolan Costa Velvetgate · Velvetgate is a professional services row for Velvetgate in Paris, France. The amount on this row is 2233.00 EUR. It belongs on the Diary · Velvetgate book and is not reused by another application.',
                'witness_name' => 'Nolan Costa Velvetgate',
                'happened_on' => '2026-12-24',
                'happened_at' => '2026-12-24 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'payroll-professional-open'],
            [
                'title' => 'How Velvetgate opens Payroll Professional',
                'excerpt' => 'Paris is where Velvetgate put Payroll Professional. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Velvetgate in Paris runs Payroll Professional from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'payroll-professional-monday'],
            [
                'title' => 'Payroll Professional Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Payroll Professional, then Money · Velvetgate, then Diary · Velvetgate. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
