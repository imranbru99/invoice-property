<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\InvoicePropertyRecord;
use App\Models\InvoicePropertyParty;
use App\Models\InvoicePropertyCash;
use App\Models\InvoicePropertyCrew;
use App\Models\InvoicePropertySupply;
use App\Models\InvoicePropertyDiary;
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
                'name' => 'Rivertable Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8400000411',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@invoice-property.test'],
            [
                'name' => 'Hana Sato Rivertable',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+84000004111',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@invoice-property.test'],
            [
                'name' => 'Kenji Suzuki Rivertable',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+84000004112',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Rivertable',
            'legal_name' => 'Rivertable Invoice Property',
            'tagline' => 'Invoice Property in Hanoi',
            'brand_color' => '#9a3412',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Vietnam',
            'city' => 'Hanoi',
            'currency' => 'VND',
            'address' => '511 Pho Hue, Hanoi, Vietnam',
            'timezone' => 'Asia/Ho_Chi_Minh',
            'locale' => 'vi_VN',
            'company_phone' => '+8400000411',
            'company_email' => 'hello@invoice-property.test',
            'whatsapp' => '8400000411',
            'service_area' => 'Hanoi, Vietnam',
            'tax_name' => 'VAT',
            'tax_rate' => '10',
            'invoice_prefix' => 'RIVE-0411',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                InvoicePropertyRecord::query()->updateOrCreate(
            ['property_code' => 'Invoice Property record 1 · Hana Sato Rivertable · Rivertable'],
            [
                'property_code' => 'Invoice Property record 1 · Hana Sato Rivertable · Rivertable',
                'address_line' => 'Hanoi Address 1',
                'unit_count' => 53,
                'available_on' => '2026-12-07',
                'priority_band' => 'low',
                'quantity_count' => 53
            ]
        );
        InvoicePropertyRecord::query()->updateOrCreate(
            ['property_code' => 'Invoice Property record 2 · Kenji Suzuki Rivertable · Rivertable'],
            [
                'property_code' => 'Invoice Property record 2 · Kenji Suzuki Rivertable · Rivertable',
                'address_line' => 'Hanoi Address 2',
                'unit_count' => 58,
                'available_on' => '2026-12-08',
                'priority_band' => 'normal',
                'quantity_count' => 58
            ]
        );
        InvoicePropertyRecord::query()->updateOrCreate(
            ['property_code' => 'Invoice Property record 3 · Mei Sato Rivertable · Rivertable'],
            [
                'property_code' => 'Invoice Property record 3 · Mei Sato Rivertable · Rivertable',
                'address_line' => 'Hanoi Address 3',
                'unit_count' => 63,
                'available_on' => '2026-12-09',
                'priority_band' => 'high',
                'quantity_count' => 63
            ]
        );
        InvoicePropertyRecord::query()->updateOrCreate(
            ['property_code' => 'Invoice Property record 4 · Sora Suzuki Rivertable · Rivertable'],
            [
                'property_code' => 'Invoice Property record 4 · Sora Suzuki Rivertable · Rivertable',
                'address_line' => 'Hanoi Address 4',
                'unit_count' => 68,
                'available_on' => '2026-12-10',
                'priority_band' => 'urgent',
                'quantity_count' => 68
            ]
        );
        InvoicePropertyParty::query()->updateOrCreate(
            ['account_name' => 'Invoice Property party 1 · Minh Sato Rivertable · Rivertable'],
            [
                'account_name' => 'Invoice Property party 1 · Minh Sato Rivertable · Rivertable',
                'contact_name' => 'Minh Sato Rivertable',
                'since_on' => '2026-12-07',
                'priority_band' => 'low',
                'location_name' => 'Minh Sato Rivertable',
                'sequence_no' => 53
            ]
        );
        InvoicePropertyParty::query()->updateOrCreate(
            ['account_name' => 'Invoice Property party 2 · Aya Suzuki Rivertable · Rivertable'],
            [
                'account_name' => 'Invoice Property party 2 · Aya Suzuki Rivertable · Rivertable',
                'contact_name' => 'Aya Suzuki Rivertable',
                'since_on' => '2026-12-08',
                'priority_band' => 'normal',
                'location_name' => 'Aya Suzuki Rivertable',
                'sequence_no' => 58
            ]
        );
        InvoicePropertyParty::query()->updateOrCreate(
            ['account_name' => 'Invoice Property party 3 · Wei Sato Rivertable · Rivertable'],
            [
                'account_name' => 'Invoice Property party 3 · Wei Sato Rivertable · Rivertable',
                'contact_name' => 'Wei Sato Rivertable',
                'since_on' => '2026-12-09',
                'priority_band' => 'high',
                'location_name' => 'Wei Sato Rivertable',
                'sequence_no' => 63
            ]
        );
        InvoicePropertyParty::query()->updateOrCreate(
            ['account_name' => 'Invoice Property party 4 · Haruto Suzuki Rivertable · Rivertable'],
            [
                'account_name' => 'Invoice Property party 4 · Haruto Suzuki Rivertable · Rivertable',
                'contact_name' => 'Haruto Suzuki Rivertable',
                'since_on' => '2026-12-10',
                'priority_band' => 'urgent',
                'location_name' => 'Haruto Suzuki Rivertable',
                'sequence_no' => 68
            ]
        );
        InvoicePropertyCash::query()->updateOrCreate(
            ['reference_code' => 'Invoice Property cash 1 · Linh Sato Rivertable · Rivertable'],
            [
                'reference_code' => 'Invoice Property cash 1 · Linh Sato Rivertable · Rivertable',
                'receipt_sent' => true,
                'money_note' => 'Invoice Property cash 1 · Linh Sato Rivertable · Rivertable is a real estate row for Rivertable in Hanoi, Vietnam. The amount on this row is 3071.00 VND. It belongs on the Money · Rivertable book and is not reused by another application.',
                'net_amount' => 3071.00,
                'tax_amount' => 3071.00,
                'money_state' => 'draft'
            ]
        );
        InvoicePropertyCash::query()->updateOrCreate(
            ['reference_code' => 'Invoice Property cash 2 · Jiwoo Suzuki Rivertable · Rivertable'],
            [
                'reference_code' => 'Invoice Property cash 2 · Jiwoo Suzuki Rivertable · Rivertable',
                'receipt_sent' => false,
                'money_note' => 'Invoice Property cash 2 · Jiwoo Suzuki Rivertable · Rivertable is a real estate row for Rivertable in Hanoi, Vietnam. The amount on this row is 3095.00 VND. It belongs on the Money · Rivertable book and is not reused by another application.',
                'net_amount' => 3095.00,
                'tax_amount' => 3095.00,
                'money_state' => 'sent'
            ]
        );
        InvoicePropertyCash::query()->updateOrCreate(
            ['reference_code' => 'Invoice Property cash 3 · An Sato Rivertable · Rivertable'],
            [
                'reference_code' => 'Invoice Property cash 3 · An Sato Rivertable · Rivertable',
                'receipt_sent' => true,
                'money_note' => 'Invoice Property cash 3 · An Sato Rivertable · Rivertable is a real estate row for Rivertable in Hanoi, Vietnam. The amount on this row is 3119.00 VND. It belongs on the Money · Rivertable book and is not reused by another application.',
                'net_amount' => 3119.00,
                'tax_amount' => 3119.00,
                'money_state' => 'partial'
            ]
        );
        InvoicePropertyCash::query()->updateOrCreate(
            ['reference_code' => 'Invoice Property cash 4 · Riku Suzuki Rivertable · Rivertable'],
            [
                'reference_code' => 'Invoice Property cash 4 · Riku Suzuki Rivertable · Rivertable',
                'receipt_sent' => false,
                'money_note' => 'Invoice Property cash 4 · Riku Suzuki Rivertable · Rivertable is a real estate row for Rivertable in Hanoi, Vietnam. The amount on this row is 3143.00 VND. It belongs on the Money · Rivertable book and is not reused by another application.',
                'net_amount' => 3143.00,
                'tax_amount' => 3143.00,
                'money_state' => 'paid'
            ]
        );
        InvoicePropertyCrew::query()->updateOrCreate(
            ['phone_no' => 'Invoice Property crew 1 · Hana Sato Rivertable · Rivertable'],
            [
                'phone_no' => 'Invoice Property crew 1 · Hana Sato Rivertable · Rivertable',
                'hours_week' => 53,
                'station_name' => 'Hana Sato Rivertable',
                'skill_name' => 'Hana Sato Rivertable',
                'crew_note' => 'Invoice Property crew 1 · Hana Sato Rivertable · Rivertable is a real estate row for Rivertable in Hanoi, Vietnam. The amount on this row is 3082.00 VND. It belongs on the Crew · Hanoi book and is not reused by another application.',
                'language_name' => 'Hana Sato Rivertable'
            ]
        );
        InvoicePropertyCrew::query()->updateOrCreate(
            ['phone_no' => 'Invoice Property crew 2 · Kenji Suzuki Rivertable · Rivertable'],
            [
                'phone_no' => 'Invoice Property crew 2 · Kenji Suzuki Rivertable · Rivertable',
                'hours_week' => 58,
                'station_name' => 'Kenji Suzuki Rivertable',
                'skill_name' => 'Kenji Suzuki Rivertable',
                'crew_note' => 'Invoice Property crew 2 · Kenji Suzuki Rivertable · Rivertable is a real estate row for Rivertable in Hanoi, Vietnam. The amount on this row is 3106.00 VND. It belongs on the Crew · Hanoi book and is not reused by another application.',
                'language_name' => 'Kenji Suzuki Rivertable'
            ]
        );
        InvoicePropertyCrew::query()->updateOrCreate(
            ['phone_no' => 'Invoice Property crew 3 · Mei Sato Rivertable · Rivertable'],
            [
                'phone_no' => 'Invoice Property crew 3 · Mei Sato Rivertable · Rivertable',
                'hours_week' => 63,
                'station_name' => 'Mei Sato Rivertable',
                'skill_name' => 'Mei Sato Rivertable',
                'crew_note' => 'Invoice Property crew 3 · Mei Sato Rivertable · Rivertable is a real estate row for Rivertable in Hanoi, Vietnam. The amount on this row is 3130.00 VND. It belongs on the Crew · Hanoi book and is not reused by another application.',
                'language_name' => 'Mei Sato Rivertable'
            ]
        );
        InvoicePropertyCrew::query()->updateOrCreate(
            ['phone_no' => 'Invoice Property crew 4 · Sora Suzuki Rivertable · Rivertable'],
            [
                'phone_no' => 'Invoice Property crew 4 · Sora Suzuki Rivertable · Rivertable',
                'hours_week' => 68,
                'station_name' => 'Sora Suzuki Rivertable',
                'skill_name' => 'Sora Suzuki Rivertable',
                'crew_note' => 'Invoice Property crew 4 · Sora Suzuki Rivertable · Rivertable is a real estate row for Rivertable in Hanoi, Vietnam. The amount on this row is 3154.00 VND. It belongs on the Crew · Hanoi book and is not reused by another application.',
                'language_name' => 'Sora Suzuki Rivertable'
            ]
        );
        InvoicePropertySupply::query()->updateOrCreate(
            ['contact_name' => 'Invoice Property supply 1 · Minh Sato Rivertable · Rivertable'],
            [
                'contact_name' => 'Invoice Property supply 1 · Minh Sato Rivertable · Rivertable',
                'min_order' => 53,
                'contract_until' => '2026-12-07',
                'warehouse_name' => 'Minh Sato Rivertable',
                'supply_note' => 'Invoice Property supply 1 · Minh Sato Rivertable · Rivertable is a real estate row for Rivertable in Hanoi, Vietnam. The amount on this row is 3093.00 VND. It belongs on the Suppliers · Invoice Property book and is not reused by another application.',
                'last_cost' => 3093.00
            ]
        );
        InvoicePropertySupply::query()->updateOrCreate(
            ['contact_name' => 'Invoice Property supply 2 · Aya Suzuki Rivertable · Rivertable'],
            [
                'contact_name' => 'Invoice Property supply 2 · Aya Suzuki Rivertable · Rivertable',
                'min_order' => 58,
                'contract_until' => '2026-12-08',
                'warehouse_name' => 'Aya Suzuki Rivertable',
                'supply_note' => 'Invoice Property supply 2 · Aya Suzuki Rivertable · Rivertable is a real estate row for Rivertable in Hanoi, Vietnam. The amount on this row is 3117.00 VND. It belongs on the Suppliers · Invoice Property book and is not reused by another application.',
                'last_cost' => 3117.00
            ]
        );
        InvoicePropertySupply::query()->updateOrCreate(
            ['contact_name' => 'Invoice Property supply 3 · Wei Sato Rivertable · Rivertable'],
            [
                'contact_name' => 'Invoice Property supply 3 · Wei Sato Rivertable · Rivertable',
                'min_order' => 63,
                'contract_until' => '2026-12-09',
                'warehouse_name' => 'Wei Sato Rivertable',
                'supply_note' => 'Invoice Property supply 3 · Wei Sato Rivertable · Rivertable is a real estate row for Rivertable in Hanoi, Vietnam. The amount on this row is 3141.00 VND. It belongs on the Suppliers · Invoice Property book and is not reused by another application.',
                'last_cost' => 3141.00
            ]
        );
        InvoicePropertySupply::query()->updateOrCreate(
            ['contact_name' => 'Invoice Property supply 4 · Haruto Suzuki Rivertable · Rivertable'],
            [
                'contact_name' => 'Invoice Property supply 4 · Haruto Suzuki Rivertable · Rivertable',
                'min_order' => 68,
                'contract_until' => '2026-12-10',
                'warehouse_name' => 'Haruto Suzuki Rivertable',
                'supply_note' => 'Invoice Property supply 4 · Haruto Suzuki Rivertable · Rivertable is a real estate row for Rivertable in Hanoi, Vietnam. The amount on this row is 3165.00 VND. It belongs on the Suppliers · Invoice Property book and is not reused by another application.',
                'last_cost' => 3165.00
            ]
        );
        InvoicePropertyDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Invoice Property diary 1 · Linh Sato Rivertable · Rivertable'],
            [
                'attachment_ref' => 'Invoice Property diary 1 · Linh Sato Rivertable · Rivertable',
                'public_flag' => true,
                'diary_note' => 'Invoice Property diary 1 · Linh Sato Rivertable · Rivertable is a real estate row for Rivertable in Hanoi, Vietnam. The amount on this row is 3104.00 VND. It belongs on the Diary · Rivertable book and is not reused by another application.',
                'follow_up_on' => '2026-12-07',
                'closed_flag' => true,
                'severity' => 'info'
            ]
        );
        InvoicePropertyDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Invoice Property diary 2 · Jiwoo Suzuki Rivertable · Rivertable'],
            [
                'attachment_ref' => 'Invoice Property diary 2 · Jiwoo Suzuki Rivertable · Rivertable',
                'public_flag' => false,
                'diary_note' => 'Invoice Property diary 2 · Jiwoo Suzuki Rivertable · Rivertable is a real estate row for Rivertable in Hanoi, Vietnam. The amount on this row is 3128.00 VND. It belongs on the Diary · Rivertable book and is not reused by another application.',
                'follow_up_on' => '2026-12-08',
                'closed_flag' => false,
                'severity' => 'watch'
            ]
        );
        InvoicePropertyDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Invoice Property diary 3 · An Sato Rivertable · Rivertable'],
            [
                'attachment_ref' => 'Invoice Property diary 3 · An Sato Rivertable · Rivertable',
                'public_flag' => true,
                'diary_note' => 'Invoice Property diary 3 · An Sato Rivertable · Rivertable is a real estate row for Rivertable in Hanoi, Vietnam. The amount on this row is 3152.00 VND. It belongs on the Diary · Rivertable book and is not reused by another application.',
                'follow_up_on' => '2026-12-09',
                'closed_flag' => true,
                'severity' => 'act'
            ]
        );
        InvoicePropertyDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Invoice Property diary 4 · Riku Suzuki Rivertable · Rivertable'],
            [
                'attachment_ref' => 'Invoice Property diary 4 · Riku Suzuki Rivertable · Rivertable',
                'public_flag' => false,
                'diary_note' => 'Invoice Property diary 4 · Riku Suzuki Rivertable · Rivertable is a real estate row for Rivertable in Hanoi, Vietnam. The amount on this row is 3176.00 VND. It belongs on the Diary · Rivertable book and is not reused by another application.',
                'follow_up_on' => '2026-12-10',
                'closed_flag' => false,
                'severity' => 'stop'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'invoice-property-open'],
            [
                'title' => 'How Rivertable opens Invoice Property',
                'excerpt' => 'Rivertable keeps Invoice Property on one screen so a real estate team in Hanoi can see jobs, stock, and cash together.',
                'body' => 'Rivertable in Hanoi runs Invoice Property from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'invoice-property-monday'],
            [
                'title' => 'Invoice Property Monday checklist',
                'category' => 'real estate',
                'body' => 'Open Invoice Property, then Money · Rivertable, then Diary · Rivertable. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
