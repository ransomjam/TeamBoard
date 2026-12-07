<?php

namespace Database\Seeders;

use App\Enums\NoticeCategory;
use App\Enums\NoticePriority;
use App\Enums\NoticeStatus;
use App\Models\Notice;
use App\Models\User;
use Illuminate\Database\Seeder;

class NoticeSeeder extends Seeder
{
    /**
     * Seed realistic internal announcements across categories and priorities.
     */
    public function run(): void
    {
        $authors = User::pluck('id', 'email');
        $fallbackId = User::value('id');

        if ($fallbackId === null) {
            return;
        }

        $notices = [
            [
                'author_email' => 'admin@teamboard.test',
                'title' => 'Scheduled Intranet Maintenance Window This Sunday',
                'body' => "The IT Systems team will perform routine server security updates and database backups this Sunday between 02:00 and 04:00.\n\nTeamBoard and shared document downloads will be briefly unavailable during this window. Please save any drafts before 01:45.",
                'category' => NoticeCategory::IT,
                'priority' => NoticePriority::Urgent,
                'status' => NoticeStatus::Published,
                'published_at' => now()->subHours(6),
                'expires_at' => now()->addDays(14),
            ],
            [
                'author_email' => 'amelia.clarke@teamboard.test',
                'title' => 'Updated Annual Leave & Hybrid Working Policy (2026)',
                'body' => "Human Resources has published the updated Annual Leave and Hybrid Working Policy for the 2026–2027 cycle.\n\nKey highlights include streamlined leave carry-over requests and clearer core collaboration hours (10:00–15:00). Please review the full policy PDF in the Shared Documents repository.",
                'category' => NoticeCategory::HumanResources,
                'priority' => NoticePriority::Important,
                'status' => NoticeStatus::Published,
                'published_at' => now()->subDays(2),
                'expires_at' => null,
            ],
            [
                'author_email' => 'daniel.okafor@teamboard.test',
                'title' => 'Quarter 4 All-Hands Staff Briefing & Town Hall',
                'body' => "All staff are invited to attend the Q4 Town Hall next Wednesday at 10:30 in the Main Auditorium (with a live stream link for remote colleagues).\n\nDepartment leads will present key milestones, upcoming academic projects and next semester's operational priorities.",
                'category' => NoticeCategory::Events,
                'priority' => NoticePriority::Important,
                'status' => NoticeStatus::Published,
                'published_at' => now()->subDays(4),
                'expires_at' => now()->addDays(21),
            ],
            [
                'author_email' => 'samuel.boateng@teamboard.test',
                'title' => 'Cybersecurity Awareness & Phishing Simulation Reminder',
                'body' => "As part of our ongoing information security programme, all employees should verify sender domains before opening unexpected attachments or clicking links.\n\nNever share your TeamBoard password or one-time reset links with anyone. Report suspicious emails immediately to the IT Helpdesk.",
                'category' => NoticeCategory::Policy,
                'priority' => NoticePriority::Normal,
                'status' => NoticeStatus::Published,
                'published_at' => now()->subDays(7),
                'expires_at' => null,
            ],
            [
                'author_email' => 'thomas.reid@teamboard.test',
                'title' => 'Staff Digital Skills & Intranet Workshop Series',
                'body' => "Academic Affairs and IT are hosting two practical 45-minute workshops on document version naming, effective internal communication and accessibility standards.\n\nSessions run every Thursday afternoon in Room B204. Contact Academic Affairs to reserve a seat.",
                'category' => NoticeCategory::Training,
                'priority' => NoticePriority::Normal,
                'status' => NoticeStatus::Published,
                'published_at' => now()->subDays(10),
                'expires_at' => now()->addDays(30),
            ],
            [
                'author_email' => 'fatima.bello@teamboard.test',
                'title' => 'Campus Reception & Facilities Opening Hours Update',
                'body' => "From next Monday, the main reception desk will be staffed from 07:45 to 18:30 Monday through Friday.\n\nStaff requiring out-of-hours building access must carry their ID badge at all times.",
                'category' => NoticeCategory::General,
                'priority' => NoticePriority::Normal,
                'status' => NoticeStatus::Published,
                'published_at' => now()->subDays(12),
                'expires_at' => null,
            ],
            [
                'author_email' => 'oliver.bennett@teamboard.test',
                'title' => 'Draft: Brand Refresh Guidelines Preview',
                'body' => 'Internal draft awaiting final sign-off from the Executive Office before publishing to all staff.',
                'category' => NoticeCategory::General,
                'priority' => NoticePriority::Normal,
                'status' => NoticeStatus::Draft,
                'published_at' => null,
                'expires_at' => null,
            ],
        ];

        foreach ($notices as $data) {
            $userId = $authors[$data['author_email']] ?? $fallbackId;

            Notice::updateOrCreate(
                ['title' => $data['title']],
                [
                    'user_id' => $userId,
                    'body' => $data['body'],
                    'category' => $data['category'],
                    'priority' => $data['priority'],
                    'status' => $data['status'],
                    'published_at' => $data['published_at'],
                    'expires_at' => $data['expires_at'],
                ]
            );
        }
    }
}
