<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserRolesClinicRecord;
use App\Models\UserRolesClinicParty;
use App\Models\UserRolesClinicCash;
use App\Models\UserRolesClinicCrew;
use App\Models\UserRolesClinicSupply;
use App\Models\UserRolesClinicDiary;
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
                'name' => 'Swiftandco Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9200000325',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@user-roles-clinic.test'],
            [
                'name' => 'Amina Akter Swiftandco',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+92000003251',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@user-roles-clinic.test'],
            [
                'name' => 'Yusuf Ali Swiftandco',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+92000003252',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Swiftandco',
            'legal_name' => 'Swiftandco User Roles Clinic',
            'tagline' => 'User Roles Clinic in Karachi',
            'brand_color' => '#1e3a8a',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Pakistan',
            'city' => 'Karachi',
            'currency' => 'PKR',
            'address' => '425 Shahrah-e-Faisal, Karachi, Pakistan',
            'timezone' => 'Asia/Karachi',
            'locale' => 'en_PK',
            'company_phone' => '+9200000325',
            'company_email' => 'hello@user-roles-clinic.test',
            'whatsapp' => '9200000325',
            'service_area' => 'Karachi, Pakistan',
            'tax_name' => 'GST',
            'tax_rate' => '18',
            'invoice_prefix' => 'SWIF-0325',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                UserRolesClinicRecord::query()->updateOrCreate(
            ['chart_no' => 'User Roles Clinic record 1 · Amina Akter Swiftandco · Swiftandco'],
            [
                'chart_no' => 'User Roles Clinic record 1 · Amina Akter Swiftandco · Swiftandco',
                'clinician_name' => 'Amina Akter Swiftandco',
                'fee_amount' => 1415.00,
                'due_on' => '2026-12-02',
                'tax_amount' => 1415.00,
                'approved_flag' => true
            ]
        );
        UserRolesClinicRecord::query()->updateOrCreate(
            ['chart_no' => 'User Roles Clinic record 2 · Yusuf Ali Swiftandco · Swiftandco'],
            [
                'chart_no' => 'User Roles Clinic record 2 · Yusuf Ali Swiftandco · Swiftandco',
                'clinician_name' => 'Yusuf Ali Swiftandco',
                'fee_amount' => 1439.00,
                'due_on' => '2026-12-03',
                'tax_amount' => 1439.00,
                'approved_flag' => false
            ]
        );
        UserRolesClinicRecord::query()->updateOrCreate(
            ['chart_no' => 'User Roles Clinic record 3 · Noor Akter Swiftandco · Swiftandco'],
            [
                'chart_no' => 'User Roles Clinic record 3 · Noor Akter Swiftandco · Swiftandco',
                'clinician_name' => 'Noor Akter Swiftandco',
                'fee_amount' => 1463.00,
                'due_on' => '2026-12-04',
                'tax_amount' => 1463.00,
                'approved_flag' => true
            ]
        );
        UserRolesClinicRecord::query()->updateOrCreate(
            ['chart_no' => 'User Roles Clinic record 4 · Farid Ali Swiftandco · Swiftandco'],
            [
                'chart_no' => 'User Roles Clinic record 4 · Farid Ali Swiftandco · Swiftandco',
                'clinician_name' => 'Farid Ali Swiftandco',
                'fee_amount' => 1487.00,
                'due_on' => '2026-12-05',
                'tax_amount' => 1487.00,
                'approved_flag' => false
            ]
        );
        UserRolesClinicParty::query()->updateOrCreate(
            ['patient_name' => 'User Roles Clinic party 1 · Hana Akter Swiftandco · Swiftandco'],
            [
                'patient_name' => 'User Roles Clinic party 1 · Hana Akter Swiftandco · Swiftandco',
                'chart_no' => 'Karachi Chart 1',
                'visit_count' => 57,
                'next_visit' => '2026-12-02',
                'reference_code' => 'Karachi Reference 1',
                'window_start' => '2026-12-02 08:15:00'
            ]
        );
        UserRolesClinicParty::query()->updateOrCreate(
            ['patient_name' => 'User Roles Clinic party 2 · Imran Ali Swiftandco · Swiftandco'],
            [
                'patient_name' => 'User Roles Clinic party 2 · Imran Ali Swiftandco · Swiftandco',
                'chart_no' => 'Karachi Chart 2',
                'visit_count' => 62,
                'next_visit' => '2026-12-03',
                'reference_code' => 'Karachi Reference 2',
                'window_start' => '2026-12-03 09:15:00'
            ]
        );
        UserRolesClinicParty::query()->updateOrCreate(
            ['patient_name' => 'User Roles Clinic party 3 · Sadia Akter Swiftandco · Swiftandco'],
            [
                'patient_name' => 'User Roles Clinic party 3 · Sadia Akter Swiftandco · Swiftandco',
                'chart_no' => 'Karachi Chart 3',
                'visit_count' => 67,
                'next_visit' => '2026-12-04',
                'reference_code' => 'Karachi Reference 3',
                'window_start' => '2026-12-04 10:15:00'
            ]
        );
        UserRolesClinicParty::query()->updateOrCreate(
            ['patient_name' => 'User Roles Clinic party 4 · Rahim Ali Swiftandco · Swiftandco'],
            [
                'patient_name' => 'User Roles Clinic party 4 · Rahim Ali Swiftandco · Swiftandco',
                'chart_no' => 'Karachi Chart 4',
                'visit_count' => 72,
                'next_visit' => '2026-12-05',
                'reference_code' => 'Karachi Reference 4',
                'window_start' => '2026-12-05 11:15:00'
            ]
        );
        UserRolesClinicCash::query()->updateOrCreate(
            ['reference_code' => 'User Roles Clinic cash 1 · Lamia Akter Swiftandco · Swiftandco'],
            [
                'reference_code' => 'User Roles Clinic cash 1 · Lamia Akter Swiftandco · Swiftandco',
                'currency_code' => 'Karachi Currency 1',
                'approved_flag' => true,
                'issued_on' => '2026-12-02',
                'net_amount' => 1437.00,
                'money_state' => 'draft'
            ]
        );
        UserRolesClinicCash::query()->updateOrCreate(
            ['reference_code' => 'User Roles Clinic cash 2 · Kabir Ali Swiftandco · Swiftandco'],
            [
                'reference_code' => 'User Roles Clinic cash 2 · Kabir Ali Swiftandco · Swiftandco',
                'currency_code' => 'Karachi Currency 2',
                'approved_flag' => false,
                'issued_on' => '2026-12-03',
                'net_amount' => 1461.00,
                'money_state' => 'sent'
            ]
        );
        UserRolesClinicCash::query()->updateOrCreate(
            ['reference_code' => 'User Roles Clinic cash 3 · Nusrat Akter Swiftandco · Swiftandco'],
            [
                'reference_code' => 'User Roles Clinic cash 3 · Nusrat Akter Swiftandco · Swiftandco',
                'currency_code' => 'Karachi Currency 3',
                'approved_flag' => true,
                'issued_on' => '2026-12-04',
                'net_amount' => 1485.00,
                'money_state' => 'partial'
            ]
        );
        UserRolesClinicCash::query()->updateOrCreate(
            ['reference_code' => 'User Roles Clinic cash 4 · Tariq Ali Swiftandco · Swiftandco'],
            [
                'reference_code' => 'User Roles Clinic cash 4 · Tariq Ali Swiftandco · Swiftandco',
                'currency_code' => 'Karachi Currency 4',
                'approved_flag' => false,
                'issued_on' => '2026-12-05',
                'net_amount' => 1509.00,
                'money_state' => 'paid'
            ]
        );
        UserRolesClinicCrew::query()->updateOrCreate(
            ['emergency_name' => 'User Roles Clinic crew 1 · Amina Akter Swiftandco · Swiftandco'],
            [
                'emergency_name' => 'User Roles Clinic crew 1 · Amina Akter Swiftandco · Swiftandco',
                'shift_name' => 'open',
                'hired_on' => '2026-12-02',
                'hours_week' => 57,
                'review_on' => '2026-12-02',
                'crew_note' => 'User Roles Clinic crew 1 · Amina Akter Swiftandco · Swiftandco is a healthcare row for Swiftandco in Karachi, Pakistan. The amount on this row is 1448.00 PKR. It belongs on the Crew · Karachi book and is not reused by another application.'
            ]
        );
        UserRolesClinicCrew::query()->updateOrCreate(
            ['emergency_name' => 'User Roles Clinic crew 2 · Yusuf Ali Swiftandco · Swiftandco'],
            [
                'emergency_name' => 'User Roles Clinic crew 2 · Yusuf Ali Swiftandco · Swiftandco',
                'shift_name' => 'mid',
                'hired_on' => '2026-12-03',
                'hours_week' => 62,
                'review_on' => '2026-12-03',
                'crew_note' => 'User Roles Clinic crew 2 · Yusuf Ali Swiftandco · Swiftandco is a healthcare row for Swiftandco in Karachi, Pakistan. The amount on this row is 1472.00 PKR. It belongs on the Crew · Karachi book and is not reused by another application.'
            ]
        );
        UserRolesClinicCrew::query()->updateOrCreate(
            ['emergency_name' => 'User Roles Clinic crew 3 · Noor Akter Swiftandco · Swiftandco'],
            [
                'emergency_name' => 'User Roles Clinic crew 3 · Noor Akter Swiftandco · Swiftandco',
                'shift_name' => 'close',
                'hired_on' => '2026-12-04',
                'hours_week' => 67,
                'review_on' => '2026-12-04',
                'crew_note' => 'User Roles Clinic crew 3 · Noor Akter Swiftandco · Swiftandco is a healthcare row for Swiftandco in Karachi, Pakistan. The amount on this row is 1496.00 PKR. It belongs on the Crew · Karachi book and is not reused by another application.'
            ]
        );
        UserRolesClinicCrew::query()->updateOrCreate(
            ['emergency_name' => 'User Roles Clinic crew 4 · Farid Ali Swiftandco · Swiftandco'],
            [
                'emergency_name' => 'User Roles Clinic crew 4 · Farid Ali Swiftandco · Swiftandco',
                'shift_name' => 'night',
                'hired_on' => '2026-12-05',
                'hours_week' => 72,
                'review_on' => '2026-12-05',
                'crew_note' => 'User Roles Clinic crew 4 · Farid Ali Swiftandco · Swiftandco is a healthcare row for Swiftandco in Karachi, Pakistan. The amount on this row is 1520.00 PKR. It belongs on the Crew · Karachi book and is not reused by another application.'
            ]
        );
        UserRolesClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'User Roles Clinic supply 1 · Hana Akter Swiftandco · Swiftandco'],
            [
                'sku_code' => 'User Roles Clinic supply 1 · Hana Akter Swiftandco · Swiftandco',
                'lead_days' => 57,
                'contract_until' => '2026-12-02',
                'warehouse_name' => 'Hana Akter Swiftandco',
                'supply_note' => 'User Roles Clinic supply 1 · Hana Akter Swiftandco · Swiftandco is a healthcare row for Swiftandco in Karachi, Pakistan. The amount on this row is 1459.00 PKR. It belongs on the Suppliers · User Roles Clinic book and is not reused by another application.',
                'currency_code' => 'Karachi Currency 1'
            ]
        );
        UserRolesClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'User Roles Clinic supply 2 · Imran Ali Swiftandco · Swiftandco'],
            [
                'sku_code' => 'User Roles Clinic supply 2 · Imran Ali Swiftandco · Swiftandco',
                'lead_days' => 62,
                'contract_until' => '2026-12-03',
                'warehouse_name' => 'Imran Ali Swiftandco',
                'supply_note' => 'User Roles Clinic supply 2 · Imran Ali Swiftandco · Swiftandco is a healthcare row for Swiftandco in Karachi, Pakistan. The amount on this row is 1483.00 PKR. It belongs on the Suppliers · User Roles Clinic book and is not reused by another application.',
                'currency_code' => 'Karachi Currency 2'
            ]
        );
        UserRolesClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'User Roles Clinic supply 3 · Sadia Akter Swiftandco · Swiftandco'],
            [
                'sku_code' => 'User Roles Clinic supply 3 · Sadia Akter Swiftandco · Swiftandco',
                'lead_days' => 67,
                'contract_until' => '2026-12-04',
                'warehouse_name' => 'Sadia Akter Swiftandco',
                'supply_note' => 'User Roles Clinic supply 3 · Sadia Akter Swiftandco · Swiftandco is a healthcare row for Swiftandco in Karachi, Pakistan. The amount on this row is 1507.00 PKR. It belongs on the Suppliers · User Roles Clinic book and is not reused by another application.',
                'currency_code' => 'Karachi Currency 3'
            ]
        );
        UserRolesClinicSupply::query()->updateOrCreate(
            ['sku_code' => 'User Roles Clinic supply 4 · Rahim Ali Swiftandco · Swiftandco'],
            [
                'sku_code' => 'User Roles Clinic supply 4 · Rahim Ali Swiftandco · Swiftandco',
                'lead_days' => 72,
                'contract_until' => '2026-12-05',
                'warehouse_name' => 'Rahim Ali Swiftandco',
                'supply_note' => 'User Roles Clinic supply 4 · Rahim Ali Swiftandco · Swiftandco is a healthcare row for Swiftandco in Karachi, Pakistan. The amount on this row is 1531.00 PKR. It belongs on the Suppliers · User Roles Clinic book and is not reused by another application.',
                'currency_code' => 'Karachi Currency 4'
            ]
        );
        UserRolesClinicDiary::query()->updateOrCreate(
            ['next_step' => 'User Roles Clinic diary 1 · Lamia Akter Swiftandco · Swiftandco'],
            [
                'next_step' => 'User Roles Clinic diary 1 · Lamia Akter Swiftandco · Swiftandco',
                'diary_note' => 'User Roles Clinic diary 1 · Lamia Akter Swiftandco · Swiftandco is a healthcare row for Swiftandco in Karachi, Pakistan. The amount on this row is 1470.00 PKR. It belongs on the Diary · Swiftandco book and is not reused by another application.',
                'happened_at' => '2026-12-02 08:15:00',
                'closed_flag' => true,
                'minutes_spent' => 57,
                'cost_impact' => 1470.00
            ]
        );
        UserRolesClinicDiary::query()->updateOrCreate(
            ['next_step' => 'User Roles Clinic diary 2 · Kabir Ali Swiftandco · Swiftandco'],
            [
                'next_step' => 'User Roles Clinic diary 2 · Kabir Ali Swiftandco · Swiftandco',
                'diary_note' => 'User Roles Clinic diary 2 · Kabir Ali Swiftandco · Swiftandco is a healthcare row for Swiftandco in Karachi, Pakistan. The amount on this row is 1494.00 PKR. It belongs on the Diary · Swiftandco book and is not reused by another application.',
                'happened_at' => '2026-12-03 09:15:00',
                'closed_flag' => false,
                'minutes_spent' => 62,
                'cost_impact' => 1494.00
            ]
        );
        UserRolesClinicDiary::query()->updateOrCreate(
            ['next_step' => 'User Roles Clinic diary 3 · Nusrat Akter Swiftandco · Swiftandco'],
            [
                'next_step' => 'User Roles Clinic diary 3 · Nusrat Akter Swiftandco · Swiftandco',
                'diary_note' => 'User Roles Clinic diary 3 · Nusrat Akter Swiftandco · Swiftandco is a healthcare row for Swiftandco in Karachi, Pakistan. The amount on this row is 1518.00 PKR. It belongs on the Diary · Swiftandco book and is not reused by another application.',
                'happened_at' => '2026-12-04 10:15:00',
                'closed_flag' => true,
                'minutes_spent' => 67,
                'cost_impact' => 1518.00
            ]
        );
        UserRolesClinicDiary::query()->updateOrCreate(
            ['next_step' => 'User Roles Clinic diary 4 · Tariq Ali Swiftandco · Swiftandco'],
            [
                'next_step' => 'User Roles Clinic diary 4 · Tariq Ali Swiftandco · Swiftandco',
                'diary_note' => 'User Roles Clinic diary 4 · Tariq Ali Swiftandco · Swiftandco is a healthcare row for Swiftandco in Karachi, Pakistan. The amount on this row is 1542.00 PKR. It belongs on the Diary · Swiftandco book and is not reused by another application.',
                'happened_at' => '2026-12-05 11:15:00',
                'closed_flag' => false,
                'minutes_spent' => 72,
                'cost_impact' => 1542.00
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'user-roles-clinic-open'],
            [
                'title' => 'How Swiftandco opens User Roles Clinic',
                'excerpt' => 'Open Swiftandco when the clinic in Karachi needs User Roles Clinic handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Swiftandco in Karachi runs User Roles Clinic from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'user-roles-clinic-monday'],
            [
                'title' => 'User Roles Clinic Monday checklist',
                'category' => 'healthcare',
                'body' => 'Open User Roles Clinic, then Money · Swiftandco, then Diary · Swiftandco. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
