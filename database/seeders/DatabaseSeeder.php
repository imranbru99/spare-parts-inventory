<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SparePartsInventoryRecord;
use App\Models\SparePartsInventoryParty;
use App\Models\SparePartsInventoryCash;
use App\Models\SparePartsInventoryCrew;
use App\Models\SparePartsInventorySupply;
use App\Models\SparePartsInventoryDiary;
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
                'name' => 'Lumenforge Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3100000204',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@spare-parts-inventory.test'],
            [
                'name' => 'Elena Moreau Lumenforge',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+31000002041',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@spare-parts-inventory.test'],
            [
                'name' => 'Jonas Costa Lumenforge',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+31000002042',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lumenforge',
            'legal_name' => 'Lumenforge Spare Parts Inventory',
            'tagline' => 'Spare Parts Inventory in Amsterdam',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Netherlands',
            'city' => 'Amsterdam',
            'currency' => 'EUR',
            'address' => '304 Damrak, Amsterdam, Netherlands',
            'timezone' => 'Europe/Amsterdam',
            'locale' => 'nl_NL',
            'company_phone' => '+3100000204',
            'company_email' => 'hello@spare-parts-inventory.test',
            'whatsapp' => '3100000204',
            'service_area' => 'Amsterdam, Netherlands',
            'tax_name' => 'BTW',
            'tax_rate' => '21',
            'invoice_prefix' => 'LUME-0204',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SparePartsInventoryRecord::query()->updateOrCreate(
            ['sku_code' => 'Spare Parts Inventory record 1 · Elena Moreau Lumenforge · Lumenforge'],
            [
                'sku_code' => 'Spare Parts Inventory record 1 · Elena Moreau Lumenforge · Lumenforge',
                'bin_code' => 'Amsterdam Bin 1',
                'on_hand' => 26,
                'released' => true,
                'reference_code' => 'Amsterdam Reference 1',
                'tax_amount' => 3916.00
            ]
        );
        SparePartsInventoryRecord::query()->updateOrCreate(
            ['sku_code' => 'Spare Parts Inventory record 2 · Jonas Costa Lumenforge · Lumenforge'],
            [
                'sku_code' => 'Spare Parts Inventory record 2 · Jonas Costa Lumenforge · Lumenforge',
                'bin_code' => 'Amsterdam Bin 2',
                'on_hand' => 31,
                'released' => false,
                'reference_code' => 'Amsterdam Reference 2',
                'tax_amount' => 3940.00
            ]
        );
        SparePartsInventoryRecord::query()->updateOrCreate(
            ['sku_code' => 'Spare Parts Inventory record 3 · Ines Moreau Lumenforge · Lumenforge'],
            [
                'sku_code' => 'Spare Parts Inventory record 3 · Ines Moreau Lumenforge · Lumenforge',
                'bin_code' => 'Amsterdam Bin 3',
                'on_hand' => 36,
                'released' => true,
                'reference_code' => 'Amsterdam Reference 3',
                'tax_amount' => 3964.00
            ]
        );
        SparePartsInventoryRecord::query()->updateOrCreate(
            ['sku_code' => 'Spare Parts Inventory record 4 · Hugo Costa Lumenforge · Lumenforge'],
            [
                'sku_code' => 'Spare Parts Inventory record 4 · Hugo Costa Lumenforge · Lumenforge',
                'bin_code' => 'Amsterdam Bin 4',
                'on_hand' => 41,
                'released' => false,
                'reference_code' => 'Amsterdam Reference 4',
                'tax_amount' => 3988.00
            ]
        );
        SparePartsInventoryParty::query()->updateOrCreate(
            ['account_name' => 'Spare Parts Inventory party 1 · Greta Moreau Lumenforge · Lumenforge'],
            [
                'account_name' => 'Spare Parts Inventory party 1 · Greta Moreau Lumenforge · Lumenforge',
                'contact_name' => 'Greta Moreau Lumenforge',
                'city_name' => 'Greta Moreau Lumenforge',
                'opened_on' => '2026-12-16',
                'money_amount' => 3927.00,
                'balance_due' => 3927.00
            ]
        );
        SparePartsInventoryParty::query()->updateOrCreate(
            ['account_name' => 'Spare Parts Inventory party 2 · Luca Costa Lumenforge · Lumenforge'],
            [
                'account_name' => 'Spare Parts Inventory party 2 · Luca Costa Lumenforge · Lumenforge',
                'contact_name' => 'Luca Costa Lumenforge',
                'city_name' => 'Luca Costa Lumenforge',
                'opened_on' => '2026-12-17',
                'money_amount' => 3951.00,
                'balance_due' => 3951.00
            ]
        );
        SparePartsInventoryParty::query()->updateOrCreate(
            ['account_name' => 'Spare Parts Inventory party 3 · Freya Moreau Lumenforge · Lumenforge'],
            [
                'account_name' => 'Spare Parts Inventory party 3 · Freya Moreau Lumenforge · Lumenforge',
                'contact_name' => 'Freya Moreau Lumenforge',
                'city_name' => 'Freya Moreau Lumenforge',
                'opened_on' => '2026-12-18',
                'money_amount' => 3975.00,
                'balance_due' => 3975.00
            ]
        );
        SparePartsInventoryParty::query()->updateOrCreate(
            ['account_name' => 'Spare Parts Inventory party 4 · Mateo Costa Lumenforge · Lumenforge'],
            [
                'account_name' => 'Spare Parts Inventory party 4 · Mateo Costa Lumenforge · Lumenforge',
                'contact_name' => 'Mateo Costa Lumenforge',
                'city_name' => 'Mateo Costa Lumenforge',
                'opened_on' => '2026-12-19',
                'money_amount' => 3999.00,
                'balance_due' => 3999.00
            ]
        );
        SparePartsInventoryCash::query()->updateOrCreate(
            ['payer_name' => 'Spare Parts Inventory cash 1 · Clara Moreau Lumenforge · Lumenforge'],
            [
                'payer_name' => 'Spare Parts Inventory cash 1 · Clara Moreau Lumenforge · Lumenforge',
                'issued_on' => '2026-12-16',
                'receipt_sent' => true,
                'currency_code' => 'Amsterdam Currency 1',
                'late_fee' => 3938.00,
                'approved_flag' => true
            ]
        );
        SparePartsInventoryCash::query()->updateOrCreate(
            ['payer_name' => 'Spare Parts Inventory cash 2 · Soren Costa Lumenforge · Lumenforge'],
            [
                'payer_name' => 'Spare Parts Inventory cash 2 · Soren Costa Lumenforge · Lumenforge',
                'issued_on' => '2026-12-17',
                'receipt_sent' => false,
                'currency_code' => 'Amsterdam Currency 2',
                'late_fee' => 3962.00,
                'approved_flag' => false
            ]
        );
        SparePartsInventoryCash::query()->updateOrCreate(
            ['payer_name' => 'Spare Parts Inventory cash 3 · Petra Moreau Lumenforge · Lumenforge'],
            [
                'payer_name' => 'Spare Parts Inventory cash 3 · Petra Moreau Lumenforge · Lumenforge',
                'issued_on' => '2026-12-18',
                'receipt_sent' => true,
                'currency_code' => 'Amsterdam Currency 3',
                'late_fee' => 3986.00,
                'approved_flag' => true
            ]
        );
        SparePartsInventoryCash::query()->updateOrCreate(
            ['payer_name' => 'Spare Parts Inventory cash 4 · Nolan Costa Lumenforge · Lumenforge'],
            [
                'payer_name' => 'Spare Parts Inventory cash 4 · Nolan Costa Lumenforge · Lumenforge',
                'issued_on' => '2026-12-19',
                'receipt_sent' => false,
                'currency_code' => 'Amsterdam Currency 4',
                'late_fee' => 4010.00,
                'approved_flag' => false
            ]
        );
        SparePartsInventoryCrew::query()->updateOrCreate(
            ['role_title' => 'Spare Parts Inventory crew 1 · Elena Moreau Lumenforge · Lumenforge'],
            [
                'role_title' => 'Spare Parts Inventory crew 1 · Elena Moreau Lumenforge · Lumenforge',
                'hourly_rate' => 3949.00,
                'phone_no' => 'Amsterdam Phone 1',
                'station_name' => 'Elena Moreau Lumenforge',
                'badge_code' => 'Amsterdam Badge 1',
                'language_name' => 'Elena Moreau Lumenforge'
            ]
        );
        SparePartsInventoryCrew::query()->updateOrCreate(
            ['role_title' => 'Spare Parts Inventory crew 2 · Jonas Costa Lumenforge · Lumenforge'],
            [
                'role_title' => 'Spare Parts Inventory crew 2 · Jonas Costa Lumenforge · Lumenforge',
                'hourly_rate' => 3973.00,
                'phone_no' => 'Amsterdam Phone 2',
                'station_name' => 'Jonas Costa Lumenforge',
                'badge_code' => 'Amsterdam Badge 2',
                'language_name' => 'Jonas Costa Lumenforge'
            ]
        );
        SparePartsInventoryCrew::query()->updateOrCreate(
            ['role_title' => 'Spare Parts Inventory crew 3 · Ines Moreau Lumenforge · Lumenforge'],
            [
                'role_title' => 'Spare Parts Inventory crew 3 · Ines Moreau Lumenforge · Lumenforge',
                'hourly_rate' => 3997.00,
                'phone_no' => 'Amsterdam Phone 3',
                'station_name' => 'Ines Moreau Lumenforge',
                'badge_code' => 'Amsterdam Badge 3',
                'language_name' => 'Ines Moreau Lumenforge'
            ]
        );
        SparePartsInventoryCrew::query()->updateOrCreate(
            ['role_title' => 'Spare Parts Inventory crew 4 · Hugo Costa Lumenforge · Lumenforge'],
            [
                'role_title' => 'Spare Parts Inventory crew 4 · Hugo Costa Lumenforge · Lumenforge',
                'hourly_rate' => 4021.00,
                'phone_no' => 'Amsterdam Phone 4',
                'station_name' => 'Hugo Costa Lumenforge',
                'badge_code' => 'Amsterdam Badge 4',
                'language_name' => 'Hugo Costa Lumenforge'
            ]
        );
        SparePartsInventorySupply::query()->updateOrCreate(
            ['item_name' => 'Spare Parts Inventory supply 1 · Greta Moreau Lumenforge · Lumenforge'],
            [
                'item_name' => 'Spare Parts Inventory supply 1 · Greta Moreau Lumenforge · Lumenforge',
                'pack_qty' => 26,
                'lead_days' => 26,
                'min_order' => 26,
                'quality_ok' => true,
                'tax_number' => 'Amsterdam Tax number 1'
            ]
        );
        SparePartsInventorySupply::query()->updateOrCreate(
            ['item_name' => 'Spare Parts Inventory supply 2 · Luca Costa Lumenforge · Lumenforge'],
            [
                'item_name' => 'Spare Parts Inventory supply 2 · Luca Costa Lumenforge · Lumenforge',
                'pack_qty' => 31,
                'lead_days' => 31,
                'min_order' => 31,
                'quality_ok' => false,
                'tax_number' => 'Amsterdam Tax number 2'
            ]
        );
        SparePartsInventorySupply::query()->updateOrCreate(
            ['item_name' => 'Spare Parts Inventory supply 3 · Freya Moreau Lumenforge · Lumenforge'],
            [
                'item_name' => 'Spare Parts Inventory supply 3 · Freya Moreau Lumenforge · Lumenforge',
                'pack_qty' => 36,
                'lead_days' => 36,
                'min_order' => 36,
                'quality_ok' => true,
                'tax_number' => 'Amsterdam Tax number 3'
            ]
        );
        SparePartsInventorySupply::query()->updateOrCreate(
            ['item_name' => 'Spare Parts Inventory supply 4 · Mateo Costa Lumenforge · Lumenforge'],
            [
                'item_name' => 'Spare Parts Inventory supply 4 · Mateo Costa Lumenforge · Lumenforge',
                'pack_qty' => 41,
                'lead_days' => 41,
                'min_order' => 41,
                'quality_ok' => false,
                'tax_number' => 'Amsterdam Tax number 4'
            ]
        );
        SparePartsInventoryDiary::query()->updateOrCreate(
            ['owner_name' => 'Spare Parts Inventory diary 1 · Clara Moreau Lumenforge · Lumenforge'],
            [
                'owner_name' => 'Spare Parts Inventory diary 1 · Clara Moreau Lumenforge · Lumenforge',
                'entry_body' => 'Spare Parts Inventory diary 1 · Clara Moreau Lumenforge · Lumenforge is a manufacturing row for Lumenforge in Amsterdam, Netherlands. The amount on this row is 3971.00 EUR. It belongs on the Diary · Lumenforge book and is not reused by another application.',
                'severity' => 'info',
                'public_flag' => true,
                'diary_note' => 'Spare Parts Inventory diary 1 · Clara Moreau Lumenforge · Lumenforge is a manufacturing row for Lumenforge in Amsterdam, Netherlands. The amount on this row is 3971.00 EUR. It belongs on the Diary · Lumenforge book and is not reused by another application.',
                'happened_on' => '2026-12-16'
            ]
        );
        SparePartsInventoryDiary::query()->updateOrCreate(
            ['owner_name' => 'Spare Parts Inventory diary 2 · Soren Costa Lumenforge · Lumenforge'],
            [
                'owner_name' => 'Spare Parts Inventory diary 2 · Soren Costa Lumenforge · Lumenforge',
                'entry_body' => 'Spare Parts Inventory diary 2 · Soren Costa Lumenforge · Lumenforge is a manufacturing row for Lumenforge in Amsterdam, Netherlands. The amount on this row is 3995.00 EUR. It belongs on the Diary · Lumenforge book and is not reused by another application.',
                'severity' => 'watch',
                'public_flag' => false,
                'diary_note' => 'Spare Parts Inventory diary 2 · Soren Costa Lumenforge · Lumenforge is a manufacturing row for Lumenforge in Amsterdam, Netherlands. The amount on this row is 3995.00 EUR. It belongs on the Diary · Lumenforge book and is not reused by another application.',
                'happened_on' => '2026-12-17'
            ]
        );
        SparePartsInventoryDiary::query()->updateOrCreate(
            ['owner_name' => 'Spare Parts Inventory diary 3 · Petra Moreau Lumenforge · Lumenforge'],
            [
                'owner_name' => 'Spare Parts Inventory diary 3 · Petra Moreau Lumenforge · Lumenforge',
                'entry_body' => 'Spare Parts Inventory diary 3 · Petra Moreau Lumenforge · Lumenforge is a manufacturing row for Lumenforge in Amsterdam, Netherlands. The amount on this row is 4019.00 EUR. It belongs on the Diary · Lumenforge book and is not reused by another application.',
                'severity' => 'act',
                'public_flag' => true,
                'diary_note' => 'Spare Parts Inventory diary 3 · Petra Moreau Lumenforge · Lumenforge is a manufacturing row for Lumenforge in Amsterdam, Netherlands. The amount on this row is 4019.00 EUR. It belongs on the Diary · Lumenforge book and is not reused by another application.',
                'happened_on' => '2026-12-18'
            ]
        );
        SparePartsInventoryDiary::query()->updateOrCreate(
            ['owner_name' => 'Spare Parts Inventory diary 4 · Nolan Costa Lumenforge · Lumenforge'],
            [
                'owner_name' => 'Spare Parts Inventory diary 4 · Nolan Costa Lumenforge · Lumenforge',
                'entry_body' => 'Spare Parts Inventory diary 4 · Nolan Costa Lumenforge · Lumenforge is a manufacturing row for Lumenforge in Amsterdam, Netherlands. The amount on this row is 4043.00 EUR. It belongs on the Diary · Lumenforge book and is not reused by another application.',
                'severity' => 'stop',
                'public_flag' => false,
                'diary_note' => 'Spare Parts Inventory diary 4 · Nolan Costa Lumenforge · Lumenforge is a manufacturing row for Lumenforge in Amsterdam, Netherlands. The amount on this row is 4043.00 EUR. It belongs on the Diary · Lumenforge book and is not reused by another application.',
                'happened_on' => '2026-12-19'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'spare-parts-inventory-open'],
            [
                'title' => 'How Lumenforge opens Spare Parts Inventory',
                'excerpt' => 'Spare Parts Inventory at Lumenforge is how a Amsterdam plant opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Lumenforge in Amsterdam runs Spare Parts Inventory from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'spare-parts-inventory-monday'],
            [
                'title' => 'Spare Parts Inventory Monday checklist',
                'category' => 'manufacturing',
                'body' => 'Open Spare Parts Inventory, then Money · Lumenforge, then Diary · Lumenforge. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
