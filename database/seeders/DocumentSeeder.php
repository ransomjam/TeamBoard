<?php

namespace Database\Seeders;

use App\Enums\DocumentCategory;
use App\Models\Document;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocumentSeeder extends Seeder
{
    /**
     * Seed sample shared documents and write real downloadable files to private storage.
     */
    public function run(): void
    {
        $authors = User::pluck('id', 'email');
        $fallbackId = User::value('id');

        if ($fallbackId === null) {
            return;
        }

        $documents = [
            [
                'uploader_email' => 'amelia.clarke@teamboard.test',
                'title' => 'Employee Handbook & Code of Conduct',
                'description' => 'Core workplace policies, attendance expectations, hybrid working rules and staff welfare guidance.',
                'category' => DocumentCategory::Policy,
                'original_filename' => 'employee-handbook-2026.txt',
                'mime_type' => 'text/plain',
                'content' => "TEAMBOARD ORGANISATION - EMPLOYEE HANDBOOK (2026 EDITION)\n===========================================================\n\n1. Core Working Hours: 09:00 - 17:00 (Monday to Friday).\n2. Hybrid Policy: Core collaboration hours 10:00 - 15:00.\n3. Communication: Use TeamBoard Announcements for department-wide updates.\n4. Data Protection: Never share internal documents outside authorised channels.\n",
            ],
            [
                'uploader_email' => 'priya.sharma@teamboard.test',
                'title' => 'Staff Expense Claim Template',
                'description' => 'Standard CSV template for submitting travel, subsistence and approved training expenses.',
                'category' => DocumentCategory::Template,
                'original_filename' => 'staff-expense-claim-template.csv',
                'mime_type' => 'text/csv',
                'content' => "Date,Employee Name,Department,Category,Description,Amount (GBP)\n2026-12-01,Example Staff,Finance,Travel,Rail ticket for conference,48.50\n",
            ],
            [
                'uploader_email' => 'samuel.boateng@teamboard.test',
                'title' => 'IT Support & Acceptable Use Guide',
                'description' => 'Step-by-step instructions for password security, VPN access and reporting hardware faults.',
                'category' => DocumentCategory::Guide,
                'original_filename' => 'it-support-acceptable-use-guide.txt',
                'mime_type' => 'text/plain',
                'content' => "IT SUPPORT & ACCEPTABLE USE GUIDE\n=================================\n\n- Keep your workstation locked when unattended.\n- Use strong unique passwords for TeamBoard.\n- Report suspicious emails or login prompts to IT Support immediately.\n",
            ],
            [
                'uploader_email' => 'amelia.clarke@teamboard.test',
                'title' => 'Annual Leave Request Form',
                'description' => 'Printable/fillable form for requesting planned annual leave or compassionate leave.',
                'category' => DocumentCategory::Form,
                'original_filename' => 'annual-leave-request-form.txt',
                'mime_type' => 'text/plain',
                'content' => "ANNUAL LEAVE REQUEST FORM\n=========================\n\nEmployee Name:\nDepartment:\nStart Date:\nEnd Date:\nLine Manager Approval:\n",
            ],
            [
                'uploader_email' => 'daniel.okafor@teamboard.test',
                'title' => 'Q3 Organisational Operations Summary',
                'description' => 'Quarterly summary of departmental goals, staffing milestones and infrastructure improvements.',
                'category' => DocumentCategory::Report,
                'original_filename' => 'q3-operations-summary.txt',
                'mime_type' => 'text/plain',
                'content' => "Q3 ORGANISATIONAL OPERATIONS SUMMARY\n====================================\n\n- Intranet modernisation Phase 1 completed.\n- Staff onboarding turnaround reduced by 30%.\n- Zero critical security incidents recorded in Q3.\n",
            ],
        ];

        foreach ($documents as $item) {
            if (Document::where('title', $item['title'])->exists()) {
                continue;
            }

            $extension = pathinfo($item['original_filename'], PATHINFO_EXTENSION);
            $storagePath = 'documents/'.Str::uuid()->toString().'.'.$extension;
            Storage::disk('local')->put($storagePath, $item['content']);

            Document::create([
                'user_id' => $authors[$item['uploader_email']] ?? $fallbackId,
                'title' => $item['title'],
                'description' => $item['description'],
                'category' => $item['category'],
                'original_filename' => $item['original_filename'],
                'file_path' => $storagePath,
                'mime_type' => $item['mime_type'],
                'file_size' => strlen($item['content']),
            ]);
        }
    }
}
