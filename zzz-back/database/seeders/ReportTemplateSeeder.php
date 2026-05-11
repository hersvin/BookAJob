<?php

namespace Database\Seeders;

use App\Models\ReportsTemplate;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ReportTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ReportsTemplate::getQuery()->insert([
            ['report_category' => 'Harassment', 'report_description' => 'This template assists users in reporting instances of harassment within their workplace or community.'],
            ['report_category' => 'Fraud', 'report_description' => ' This template assists users to report fraudulent activities like financial fraud or intellectual property theft.'],
            ['report_category' => 'Safety Concern', 'report_description' => 'This template empowers users to report safety concerns or hazards encountered in various environments.'],
            ['report_category' => 'Discrimination', 'report_description' => 'Whenever users experience discrimination based on factors like race, gender, or disability, they can use this template to report it.'],
            ['report_category' => 'Abuse', 'report_description' => "This template allows users to report instances of abuse, whether it's physical, verbal, or emotional."],
            ['report_category' => 'Violation of Policies', 'report_description' => 'If users observe violations of organizational policies or codes of conduct, they can use this template to report them.'],
            ['report_category' => 'Misconduct', 'report_description' => 'If users witness instances of employee misconduct, such as insubordination or dishonesty, they can utilize this template to report them.'],
            ['report_category' => 'Compliance Violation', 'report_description' => 'This template enables users to report violations of regulatory requirements or internal compliance policies within their organization.'],
            ['report_category' => 'Security Breach', 'report_description' => 'When users become aware of security breaches compromising information or assets, they can use this template to report them promptly.'],
            ['report_category' => 'Others', 'report_description' => "Users can specify the nature of the report, whether it's related to unusual occurrences, miscellaneous concerns, or unique situations."]
        ]);
    }
}
