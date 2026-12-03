<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PropertyReportRecord;
use App\Models\PropertyReportParty;
use App\Models\PropertyReportCash;
use App\Models\PropertyReportCrew;
use App\Models\PropertyReportSupply;
use App\Models\PropertyReportDiary;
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
                'name' => 'Metrotable Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9400000419',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@property-report.test'],
            [
                'name' => 'Amina Begum Metrotable',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+94000004191',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@property-report.test'],
            [
                'name' => 'Yusuf Islam Metrotable',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+94000004192',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Metrotable',
            'legal_name' => 'Metrotable Property Report',
            'tagline' => 'Property Report in Colombo',
            'brand_color' => '#be123c',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Sri Lanka',
            'city' => 'Colombo',
            'currency' => 'LKR',
            'address' => '519 Galle Road, Colombo, Sri Lanka',
            'timezone' => 'Asia/Colombo',
            'locale' => 'en_LK',
            'company_phone' => '+9400000419',
            'company_email' => 'hello@property-report.test',
            'whatsapp' => '9400000419',
            'service_area' => 'Colombo, Sri Lanka',
            'tax_name' => 'VAT',
            'tax_rate' => '18',
            'invoice_prefix' => 'METR-0419',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                PropertyReportRecord::query()->updateOrCreate(
            ['property_code' => 'Property Report record 1 · Amina Begum Metrotable · Metrotable'],
            [
                'property_code' => 'Property Report record 1 · Amina Begum Metrotable · Metrotable',
                'address_line' => 'Colombo Address 1',
                'available_on' => '2026-12-15',
                'property_state' => 'vacant',
                'opened_on' => '2026-12-15',
                'quantity_count' => 61
            ]
        );
        PropertyReportRecord::query()->updateOrCreate(
            ['property_code' => 'Property Report record 2 · Yusuf Islam Metrotable · Metrotable'],
            [
                'property_code' => 'Property Report record 2 · Yusuf Islam Metrotable · Metrotable',
                'address_line' => 'Colombo Address 2',
                'available_on' => '2026-12-16',
                'property_state' => 'occupied',
                'opened_on' => '2026-12-16',
                'quantity_count' => 66
            ]
        );
        PropertyReportRecord::query()->updateOrCreate(
            ['property_code' => 'Property Report record 3 · Noor Begum Metrotable · Metrotable'],
            [
                'property_code' => 'Property Report record 3 · Noor Begum Metrotable · Metrotable',
                'address_line' => 'Colombo Address 3',
                'available_on' => '2026-12-17',
                'property_state' => 'listed',
                'opened_on' => '2026-12-17',
                'quantity_count' => 71
            ]
        );
        PropertyReportRecord::query()->updateOrCreate(
            ['property_code' => 'Property Report record 4 · Farid Islam Metrotable · Metrotable'],
            [
                'property_code' => 'Property Report record 4 · Farid Islam Metrotable · Metrotable',
                'address_line' => 'Colombo Address 4',
                'available_on' => '2026-12-18',
                'property_state' => 'maintenance',
                'opened_on' => '2026-12-18',
                'quantity_count' => 76
            ]
        );
        PropertyReportParty::query()->updateOrCreate(
            ['account_name' => 'Property Report party 1 · Hana Begum Metrotable · Metrotable'],
            [
                'account_name' => 'Property Report party 1 · Hana Begum Metrotable · Metrotable',
                'contact_name' => 'Hana Begum Metrotable',
                'since_on' => '2026-12-15',
                'channel_name' => 'Hana Begum Metrotable',
                'window_end' => '2026-12-15 08:15:00',
                'approved_flag' => true
            ]
        );
        PropertyReportParty::query()->updateOrCreate(
            ['account_name' => 'Property Report party 2 · Imran Islam Metrotable · Metrotable'],
            [
                'account_name' => 'Property Report party 2 · Imran Islam Metrotable · Metrotable',
                'contact_name' => 'Imran Islam Metrotable',
                'since_on' => '2026-12-16',
                'channel_name' => 'Imran Islam Metrotable',
                'window_end' => '2026-12-16 09:15:00',
                'approved_flag' => false
            ]
        );
        PropertyReportParty::query()->updateOrCreate(
            ['account_name' => 'Property Report party 3 · Sadia Begum Metrotable · Metrotable'],
            [
                'account_name' => 'Property Report party 3 · Sadia Begum Metrotable · Metrotable',
                'contact_name' => 'Sadia Begum Metrotable',
                'since_on' => '2026-12-17',
                'channel_name' => 'Sadia Begum Metrotable',
                'window_end' => '2026-12-17 10:15:00',
                'approved_flag' => true
            ]
        );
        PropertyReportParty::query()->updateOrCreate(
            ['account_name' => 'Property Report party 4 · Rahim Islam Metrotable · Metrotable'],
            [
                'account_name' => 'Property Report party 4 · Rahim Islam Metrotable · Metrotable',
                'contact_name' => 'Rahim Islam Metrotable',
                'since_on' => '2026-12-18',
                'channel_name' => 'Rahim Islam Metrotable',
                'window_end' => '2026-12-18 11:15:00',
                'approved_flag' => false
            ]
        );
        PropertyReportCash::query()->updateOrCreate(
            ['currency_code' => 'Property Report cash 1 · Lamia Begum Metrotable · Metrotable'],
            [
                'currency_code' => 'Property Report cash 1 · Lamia Begum Metrotable · Metrotable',
                'late_fee' => 3223.00,
                'net_amount' => 3223.00,
                'paid_amount' => 3223.00,
                'money_state' => 'draft',
                'receipt_sent' => true
            ]
        );
        PropertyReportCash::query()->updateOrCreate(
            ['currency_code' => 'Property Report cash 2 · Kabir Islam Metrotable · Metrotable'],
            [
                'currency_code' => 'Property Report cash 2 · Kabir Islam Metrotable · Metrotable',
                'late_fee' => 3247.00,
                'net_amount' => 3247.00,
                'paid_amount' => 3247.00,
                'money_state' => 'sent',
                'receipt_sent' => false
            ]
        );
        PropertyReportCash::query()->updateOrCreate(
            ['currency_code' => 'Property Report cash 3 · Nusrat Begum Metrotable · Metrotable'],
            [
                'currency_code' => 'Property Report cash 3 · Nusrat Begum Metrotable · Metrotable',
                'late_fee' => 3271.00,
                'net_amount' => 3271.00,
                'paid_amount' => 3271.00,
                'money_state' => 'partial',
                'receipt_sent' => true
            ]
        );
        PropertyReportCash::query()->updateOrCreate(
            ['currency_code' => 'Property Report cash 4 · Tariq Islam Metrotable · Metrotable'],
            [
                'currency_code' => 'Property Report cash 4 · Tariq Islam Metrotable · Metrotable',
                'late_fee' => 3295.00,
                'net_amount' => 3295.00,
                'paid_amount' => 3295.00,
                'money_state' => 'paid',
                'receipt_sent' => false
            ]
        );
        PropertyReportCrew::query()->updateOrCreate(
            ['phone_no' => 'Property Report crew 1 · Amina Begum Metrotable · Metrotable'],
            [
                'phone_no' => 'Property Report crew 1 · Amina Begum Metrotable · Metrotable',
                'station_name' => 'Amina Begum Metrotable',
                'skill_name' => 'Amina Begum Metrotable',
                'review_on' => '2026-12-15',
                'emergency_name' => 'Amina Begum Metrotable',
                'language_name' => 'Amina Begum Metrotable'
            ]
        );
        PropertyReportCrew::query()->updateOrCreate(
            ['phone_no' => 'Property Report crew 2 · Yusuf Islam Metrotable · Metrotable'],
            [
                'phone_no' => 'Property Report crew 2 · Yusuf Islam Metrotable · Metrotable',
                'station_name' => 'Yusuf Islam Metrotable',
                'skill_name' => 'Yusuf Islam Metrotable',
                'review_on' => '2026-12-16',
                'emergency_name' => 'Yusuf Islam Metrotable',
                'language_name' => 'Yusuf Islam Metrotable'
            ]
        );
        PropertyReportCrew::query()->updateOrCreate(
            ['phone_no' => 'Property Report crew 3 · Noor Begum Metrotable · Metrotable'],
            [
                'phone_no' => 'Property Report crew 3 · Noor Begum Metrotable · Metrotable',
                'station_name' => 'Noor Begum Metrotable',
                'skill_name' => 'Noor Begum Metrotable',
                'review_on' => '2026-12-17',
                'emergency_name' => 'Noor Begum Metrotable',
                'language_name' => 'Noor Begum Metrotable'
            ]
        );
        PropertyReportCrew::query()->updateOrCreate(
            ['phone_no' => 'Property Report crew 4 · Farid Islam Metrotable · Metrotable'],
            [
                'phone_no' => 'Property Report crew 4 · Farid Islam Metrotable · Metrotable',
                'station_name' => 'Farid Islam Metrotable',
                'skill_name' => 'Farid Islam Metrotable',
                'review_on' => '2026-12-18',
                'emergency_name' => 'Farid Islam Metrotable',
                'language_name' => 'Farid Islam Metrotable'
            ]
        );
        PropertyReportSupply::query()->updateOrCreate(
            ['contact_name' => 'Property Report supply 1 · Hana Begum Metrotable · Metrotable'],
            [
                'contact_name' => 'Property Report supply 1 · Hana Begum Metrotable · Metrotable',
                'quality_ok' => true,
                'supply_note' => 'Property Report supply 1 · Hana Begum Metrotable · Metrotable is a real estate row for Metrotable in Colombo, Sri Lanka. The amount on this row is 3245.00 LKR. It belongs on the Suppliers · Property Report book and is not reused by another application.',
                'tax_number' => 'Colombo Tax number 1',
                'lead_days' => 61,
                'next_delivery' => '2026-12-15'
            ]
        );
        PropertyReportSupply::query()->updateOrCreate(
            ['contact_name' => 'Property Report supply 2 · Imran Islam Metrotable · Metrotable'],
            [
                'contact_name' => 'Property Report supply 2 · Imran Islam Metrotable · Metrotable',
                'quality_ok' => false,
                'supply_note' => 'Property Report supply 2 · Imran Islam Metrotable · Metrotable is a real estate row for Metrotable in Colombo, Sri Lanka. The amount on this row is 3269.00 LKR. It belongs on the Suppliers · Property Report book and is not reused by another application.',
                'tax_number' => 'Colombo Tax number 2',
                'lead_days' => 66,
                'next_delivery' => '2026-12-16'
            ]
        );
        PropertyReportSupply::query()->updateOrCreate(
            ['contact_name' => 'Property Report supply 3 · Sadia Begum Metrotable · Metrotable'],
            [
                'contact_name' => 'Property Report supply 3 · Sadia Begum Metrotable · Metrotable',
                'quality_ok' => true,
                'supply_note' => 'Property Report supply 3 · Sadia Begum Metrotable · Metrotable is a real estate row for Metrotable in Colombo, Sri Lanka. The amount on this row is 3293.00 LKR. It belongs on the Suppliers · Property Report book and is not reused by another application.',
                'tax_number' => 'Colombo Tax number 3',
                'lead_days' => 71,
                'next_delivery' => '2026-12-17'
            ]
        );
        PropertyReportSupply::query()->updateOrCreate(
            ['contact_name' => 'Property Report supply 4 · Rahim Islam Metrotable · Metrotable'],
            [
                'contact_name' => 'Property Report supply 4 · Rahim Islam Metrotable · Metrotable',
                'quality_ok' => false,
                'supply_note' => 'Property Report supply 4 · Rahim Islam Metrotable · Metrotable is a real estate row for Metrotable in Colombo, Sri Lanka. The amount on this row is 3317.00 LKR. It belongs on the Suppliers · Property Report book and is not reused by another application.',
                'tax_number' => 'Colombo Tax number 4',
                'lead_days' => 76,
                'next_delivery' => '2026-12-18'
            ]
        );
        PropertyReportDiary::query()->updateOrCreate(
            ['witness_name' => 'Property Report diary 1 · Lamia Begum Metrotable · Metrotable'],
            [
                'witness_name' => 'Property Report diary 1 · Lamia Begum Metrotable · Metrotable',
                'public_flag' => true,
                'next_step' => 'Colombo Next step 1',
                'diary_note' => 'Property Report diary 1 · Lamia Begum Metrotable · Metrotable is a real estate row for Metrotable in Colombo, Sri Lanka. The amount on this row is 3256.00 LKR. It belongs on the Diary · Metrotable book and is not reused by another application.',
                'follow_up_on' => '2026-12-15',
                'severity' => 'info'
            ]
        );
        PropertyReportDiary::query()->updateOrCreate(
            ['witness_name' => 'Property Report diary 2 · Kabir Islam Metrotable · Metrotable'],
            [
                'witness_name' => 'Property Report diary 2 · Kabir Islam Metrotable · Metrotable',
                'public_flag' => false,
                'next_step' => 'Colombo Next step 2',
                'diary_note' => 'Property Report diary 2 · Kabir Islam Metrotable · Metrotable is a real estate row for Metrotable in Colombo, Sri Lanka. The amount on this row is 3280.00 LKR. It belongs on the Diary · Metrotable book and is not reused by another application.',
                'follow_up_on' => '2026-12-16',
                'severity' => 'watch'
            ]
        );
        PropertyReportDiary::query()->updateOrCreate(
            ['witness_name' => 'Property Report diary 3 · Nusrat Begum Metrotable · Metrotable'],
            [
                'witness_name' => 'Property Report diary 3 · Nusrat Begum Metrotable · Metrotable',
                'public_flag' => true,
                'next_step' => 'Colombo Next step 3',
                'diary_note' => 'Property Report diary 3 · Nusrat Begum Metrotable · Metrotable is a real estate row for Metrotable in Colombo, Sri Lanka. The amount on this row is 3304.00 LKR. It belongs on the Diary · Metrotable book and is not reused by another application.',
                'follow_up_on' => '2026-12-17',
                'severity' => 'act'
            ]
        );
        PropertyReportDiary::query()->updateOrCreate(
            ['witness_name' => 'Property Report diary 4 · Tariq Islam Metrotable · Metrotable'],
            [
                'witness_name' => 'Property Report diary 4 · Tariq Islam Metrotable · Metrotable',
                'public_flag' => false,
                'next_step' => 'Colombo Next step 4',
                'diary_note' => 'Property Report diary 4 · Tariq Islam Metrotable · Metrotable is a real estate row for Metrotable in Colombo, Sri Lanka. The amount on this row is 3328.00 LKR. It belongs on the Diary · Metrotable book and is not reused by another application.',
                'follow_up_on' => '2026-12-18',
                'severity' => 'stop'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'property-report-open'],
            [
                'title' => 'How Metrotable opens Property Report',
                'excerpt' => 'Metrotable keeps Property Report on one screen so a real estate team in Colombo can see jobs, stock, and cash together.',
                'body' => 'Metrotable in Colombo runs Property Report from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'property-report-monday'],
            [
                'title' => 'Property Report Monday checklist',
                'category' => 'real estate',
                'body' => 'Open Property Report, then Money · Metrotable, then Diary · Metrotable. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
