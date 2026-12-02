<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\InvoiceFoodRecord;
use App\Models\InvoiceFoodParty;
use App\Models\InvoiceFoodCash;
use App\Models\InvoiceFoodCrew;
use App\Models\InvoiceFoodSupply;
use App\Models\InvoiceFoodDiary;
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
                'name' => 'Keeldesk Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6100000137',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@invoice-food.test'],
            [
                'name' => 'Elena Vogel Keeldesk',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+61000001371',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@invoice-food.test'],
            [
                'name' => 'Jonas Novak Keeldesk',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+61000001372',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Keeldesk',
            'legal_name' => 'Keeldesk Invoice Food',
            'tagline' => 'Invoice Food in Sydney',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Australia',
            'city' => 'Sydney',
            'currency' => 'AUD',
            'address' => '237 George Street, Sydney, Australia',
            'timezone' => 'Australia/Sydney',
            'locale' => 'en_AU',
            'company_phone' => '+6100000137',
            'company_email' => 'hello@invoice-food.test',
            'whatsapp' => '6100000137',
            'service_area' => 'Sydney, Australia',
            'tax_name' => 'GST',
            'tax_rate' => '10',
            'invoice_prefix' => 'KEEL-0137',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                InvoiceFoodRecord::query()->updateOrCreate(
            ['invoice_no' => 'Invoice Food record 1 · Elena Vogel Keeldesk · Keeldesk'],
            [
                'invoice_no' => 'Invoice Food record 1 · Elena Vogel Keeldesk · Keeldesk',
                'bill_to' => 'Sydney Bill to 1',
                'issued_on' => '2026-12-03',
                'table_code' => 'Sydney Table 1',
                'pass_note' => 'Invoice Food record 1 · Elena Vogel Keeldesk · Keeldesk is a restaurant row for Keeldesk in Sydney, Australia. The amount on this row is 2643.00 AUD. It belongs on the Invoice Food book and is not reused by another application.',
                'approved_flag' => true
            ]
        );
        InvoiceFoodRecord::query()->updateOrCreate(
            ['invoice_no' => 'Invoice Food record 2 · Jonas Novak Keeldesk · Keeldesk'],
            [
                'invoice_no' => 'Invoice Food record 2 · Jonas Novak Keeldesk · Keeldesk',
                'bill_to' => 'Sydney Bill to 2',
                'issued_on' => '2026-12-04',
                'table_code' => 'Sydney Table 2',
                'pass_note' => 'Invoice Food record 2 · Jonas Novak Keeldesk · Keeldesk is a restaurant row for Keeldesk in Sydney, Australia. The amount on this row is 2667.00 AUD. It belongs on the Invoice Food book and is not reused by another application.',
                'approved_flag' => false
            ]
        );
        InvoiceFoodRecord::query()->updateOrCreate(
            ['invoice_no' => 'Invoice Food record 3 · Ines Vogel Keeldesk · Keeldesk'],
            [
                'invoice_no' => 'Invoice Food record 3 · Ines Vogel Keeldesk · Keeldesk',
                'bill_to' => 'Sydney Bill to 3',
                'issued_on' => '2026-12-05',
                'table_code' => 'Sydney Table 3',
                'pass_note' => 'Invoice Food record 3 · Ines Vogel Keeldesk · Keeldesk is a restaurant row for Keeldesk in Sydney, Australia. The amount on this row is 2691.00 AUD. It belongs on the Invoice Food book and is not reused by another application.',
                'approved_flag' => true
            ]
        );
        InvoiceFoodRecord::query()->updateOrCreate(
            ['invoice_no' => 'Invoice Food record 4 · Hugo Novak Keeldesk · Keeldesk'],
            [
                'invoice_no' => 'Invoice Food record 4 · Hugo Novak Keeldesk · Keeldesk',
                'bill_to' => 'Sydney Bill to 4',
                'issued_on' => '2026-12-06',
                'table_code' => 'Sydney Table 4',
                'pass_note' => 'Invoice Food record 4 · Hugo Novak Keeldesk · Keeldesk is a restaurant row for Keeldesk in Sydney, Australia. The amount on this row is 2715.00 AUD. It belongs on the Invoice Food book and is not reused by another application.',
                'approved_flag' => false
            ]
        );
        InvoiceFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Invoice Food party 1 · Greta Vogel Keeldesk · Keeldesk'],
            [
                'guest_name' => 'Invoice Food party 1 · Greta Vogel Keeldesk · Keeldesk',
                'favourite_dish' => 'Sydney Favourite dish 1',
                'cover_count' => 49,
                'account_name' => 'Greta Vogel Keeldesk',
                'location_name' => 'Greta Vogel Keeldesk',
                'window_start' => '2026-12-03 08:15:00'
            ]
        );
        InvoiceFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Invoice Food party 2 · Luca Novak Keeldesk · Keeldesk'],
            [
                'guest_name' => 'Invoice Food party 2 · Luca Novak Keeldesk · Keeldesk',
                'favourite_dish' => 'Sydney Favourite dish 2',
                'cover_count' => 54,
                'account_name' => 'Luca Novak Keeldesk',
                'location_name' => 'Luca Novak Keeldesk',
                'window_start' => '2026-12-04 09:15:00'
            ]
        );
        InvoiceFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Invoice Food party 3 · Freya Vogel Keeldesk · Keeldesk'],
            [
                'guest_name' => 'Invoice Food party 3 · Freya Vogel Keeldesk · Keeldesk',
                'favourite_dish' => 'Sydney Favourite dish 3',
                'cover_count' => 59,
                'account_name' => 'Freya Vogel Keeldesk',
                'location_name' => 'Freya Vogel Keeldesk',
                'window_start' => '2026-12-05 10:15:00'
            ]
        );
        InvoiceFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Invoice Food party 4 · Mateo Novak Keeldesk · Keeldesk'],
            [
                'guest_name' => 'Invoice Food party 4 · Mateo Novak Keeldesk · Keeldesk',
                'favourite_dish' => 'Sydney Favourite dish 4',
                'cover_count' => 64,
                'account_name' => 'Mateo Novak Keeldesk',
                'location_name' => 'Mateo Novak Keeldesk',
                'window_start' => '2026-12-06 11:15:00'
            ]
        );
        InvoiceFoodCash::query()->updateOrCreate(
            ['money_title' => 'Invoice Food cash 1 · Clara Vogel Keeldesk · Keeldesk'],
            [
                'money_title' => 'Invoice Food cash 1 · Clara Vogel Keeldesk · Keeldesk',
                'tax_amount' => 2665.00,
                'paid_amount' => 2665.00,
                'money_state' => 'draft',
                'reference_code' => 'Sydney Reference 1',
                'money_note' => 'Invoice Food cash 1 · Clara Vogel Keeldesk · Keeldesk is a restaurant row for Keeldesk in Sydney, Australia. The amount on this row is 2665.00 AUD. It belongs on the Money · Keeldesk book and is not reused by another application.'
            ]
        );
        InvoiceFoodCash::query()->updateOrCreate(
            ['money_title' => 'Invoice Food cash 2 · Soren Novak Keeldesk · Keeldesk'],
            [
                'money_title' => 'Invoice Food cash 2 · Soren Novak Keeldesk · Keeldesk',
                'tax_amount' => 2689.00,
                'paid_amount' => 2689.00,
                'money_state' => 'sent',
                'reference_code' => 'Sydney Reference 2',
                'money_note' => 'Invoice Food cash 2 · Soren Novak Keeldesk · Keeldesk is a restaurant row for Keeldesk in Sydney, Australia. The amount on this row is 2689.00 AUD. It belongs on the Money · Keeldesk book and is not reused by another application.'
            ]
        );
        InvoiceFoodCash::query()->updateOrCreate(
            ['money_title' => 'Invoice Food cash 3 · Petra Vogel Keeldesk · Keeldesk'],
            [
                'money_title' => 'Invoice Food cash 3 · Petra Vogel Keeldesk · Keeldesk',
                'tax_amount' => 2713.00,
                'paid_amount' => 2713.00,
                'money_state' => 'partial',
                'reference_code' => 'Sydney Reference 3',
                'money_note' => 'Invoice Food cash 3 · Petra Vogel Keeldesk · Keeldesk is a restaurant row for Keeldesk in Sydney, Australia. The amount on this row is 2713.00 AUD. It belongs on the Money · Keeldesk book and is not reused by another application.'
            ]
        );
        InvoiceFoodCash::query()->updateOrCreate(
            ['money_title' => 'Invoice Food cash 4 · Nolan Novak Keeldesk · Keeldesk'],
            [
                'money_title' => 'Invoice Food cash 4 · Nolan Novak Keeldesk · Keeldesk',
                'tax_amount' => 2737.00,
                'paid_amount' => 2737.00,
                'money_state' => 'paid',
                'reference_code' => 'Sydney Reference 4',
                'money_note' => 'Invoice Food cash 4 · Nolan Novak Keeldesk · Keeldesk is a restaurant row for Keeldesk in Sydney, Australia. The amount on this row is 2737.00 AUD. It belongs on the Money · Keeldesk book and is not reused by another application.'
            ]
        );
        InvoiceFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Invoice Food crew 1 · Elena Vogel Keeldesk · Keeldesk'],
            [
                'crew_name' => 'Invoice Food crew 1 · Elena Vogel Keeldesk · Keeldesk',
                'hired_on' => '2026-12-03',
                'station_name' => 'Elena Vogel Keeldesk',
                'review_on' => '2026-12-03',
                'emergency_name' => 'Elena Vogel Keeldesk',
                'language_name' => 'Elena Vogel Keeldesk'
            ]
        );
        InvoiceFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Invoice Food crew 2 · Jonas Novak Keeldesk · Keeldesk'],
            [
                'crew_name' => 'Invoice Food crew 2 · Jonas Novak Keeldesk · Keeldesk',
                'hired_on' => '2026-12-04',
                'station_name' => 'Jonas Novak Keeldesk',
                'review_on' => '2026-12-04',
                'emergency_name' => 'Jonas Novak Keeldesk',
                'language_name' => 'Jonas Novak Keeldesk'
            ]
        );
        InvoiceFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Invoice Food crew 3 · Ines Vogel Keeldesk · Keeldesk'],
            [
                'crew_name' => 'Invoice Food crew 3 · Ines Vogel Keeldesk · Keeldesk',
                'hired_on' => '2026-12-05',
                'station_name' => 'Ines Vogel Keeldesk',
                'review_on' => '2026-12-05',
                'emergency_name' => 'Ines Vogel Keeldesk',
                'language_name' => 'Ines Vogel Keeldesk'
            ]
        );
        InvoiceFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Invoice Food crew 4 · Hugo Novak Keeldesk · Keeldesk'],
            [
                'crew_name' => 'Invoice Food crew 4 · Hugo Novak Keeldesk · Keeldesk',
                'hired_on' => '2026-12-06',
                'station_name' => 'Hugo Novak Keeldesk',
                'review_on' => '2026-12-06',
                'emergency_name' => 'Hugo Novak Keeldesk',
                'language_name' => 'Hugo Novak Keeldesk'
            ]
        );
        InvoiceFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Invoice Food supply 1 · Greta Vogel Keeldesk · Keeldesk'],
            [
                'supplier_name' => 'Invoice Food supply 1 · Greta Vogel Keeldesk · Keeldesk',
                'next_delivery' => '2026-12-03',
                'contact_name' => 'Greta Vogel Keeldesk',
                'quality_ok' => true,
                'supply_note' => 'Invoice Food supply 1 · Greta Vogel Keeldesk · Keeldesk is a restaurant row for Keeldesk in Sydney, Australia. The amount on this row is 2687.00 AUD. It belongs on the Suppliers · Invoice Food book and is not reused by another application.',
                'currency_code' => 'Sydney Currency 1'
            ]
        );
        InvoiceFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Invoice Food supply 2 · Luca Novak Keeldesk · Keeldesk'],
            [
                'supplier_name' => 'Invoice Food supply 2 · Luca Novak Keeldesk · Keeldesk',
                'next_delivery' => '2026-12-04',
                'contact_name' => 'Luca Novak Keeldesk',
                'quality_ok' => false,
                'supply_note' => 'Invoice Food supply 2 · Luca Novak Keeldesk · Keeldesk is a restaurant row for Keeldesk in Sydney, Australia. The amount on this row is 2711.00 AUD. It belongs on the Suppliers · Invoice Food book and is not reused by another application.',
                'currency_code' => 'Sydney Currency 2'
            ]
        );
        InvoiceFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Invoice Food supply 3 · Freya Vogel Keeldesk · Keeldesk'],
            [
                'supplier_name' => 'Invoice Food supply 3 · Freya Vogel Keeldesk · Keeldesk',
                'next_delivery' => '2026-12-05',
                'contact_name' => 'Freya Vogel Keeldesk',
                'quality_ok' => true,
                'supply_note' => 'Invoice Food supply 3 · Freya Vogel Keeldesk · Keeldesk is a restaurant row for Keeldesk in Sydney, Australia. The amount on this row is 2735.00 AUD. It belongs on the Suppliers · Invoice Food book and is not reused by another application.',
                'currency_code' => 'Sydney Currency 3'
            ]
        );
        InvoiceFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Invoice Food supply 4 · Mateo Novak Keeldesk · Keeldesk'],
            [
                'supplier_name' => 'Invoice Food supply 4 · Mateo Novak Keeldesk · Keeldesk',
                'next_delivery' => '2026-12-06',
                'contact_name' => 'Mateo Novak Keeldesk',
                'quality_ok' => false,
                'supply_note' => 'Invoice Food supply 4 · Mateo Novak Keeldesk · Keeldesk is a restaurant row for Keeldesk in Sydney, Australia. The amount on this row is 2759.00 AUD. It belongs on the Suppliers · Invoice Food book and is not reused by another application.',
                'currency_code' => 'Sydney Currency 4'
            ]
        );
        InvoiceFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Invoice Food diary 1 · Clara Vogel Keeldesk · Keeldesk'],
            [
                'entry_title' => 'Invoice Food diary 1 · Clara Vogel Keeldesk · Keeldesk',
                'severity' => 'info',
                'attachment_ref' => 'Sydney File reference 1',
                'minutes_spent' => 49,
                'cost_impact' => 2698.00,
                'public_flag' => true
            ]
        );
        InvoiceFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Invoice Food diary 2 · Soren Novak Keeldesk · Keeldesk'],
            [
                'entry_title' => 'Invoice Food diary 2 · Soren Novak Keeldesk · Keeldesk',
                'severity' => 'watch',
                'attachment_ref' => 'Sydney File reference 2',
                'minutes_spent' => 54,
                'cost_impact' => 2722.00,
                'public_flag' => false
            ]
        );
        InvoiceFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Invoice Food diary 3 · Petra Vogel Keeldesk · Keeldesk'],
            [
                'entry_title' => 'Invoice Food diary 3 · Petra Vogel Keeldesk · Keeldesk',
                'severity' => 'act',
                'attachment_ref' => 'Sydney File reference 3',
                'minutes_spent' => 59,
                'cost_impact' => 2746.00,
                'public_flag' => true
            ]
        );
        InvoiceFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Invoice Food diary 4 · Nolan Novak Keeldesk · Keeldesk'],
            [
                'entry_title' => 'Invoice Food diary 4 · Nolan Novak Keeldesk · Keeldesk',
                'severity' => 'stop',
                'attachment_ref' => 'Sydney File reference 4',
                'minutes_spent' => 64,
                'cost_impact' => 2770.00,
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'invoice-food-open'],
            [
                'title' => 'How Keeldesk opens Invoice Food',
                'excerpt' => 'Invoice Food is the operating desk Keeldesk uses in Sydney for restaurant work: customers, stock, money, and the people on the kitchen.',
                'body' => 'Keeldesk in Sydney runs Invoice Food from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'invoice-food-monday'],
            [
                'title' => 'Invoice Food Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Invoice Food, then Money · Keeldesk, then Diary · Keeldesk. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
