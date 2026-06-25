<?php

namespace Modules\Hr\database\seeders;

use Illuminate\Database\Seeder;
use Modules\Hr\app\Models\EventType;

class EventTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $events = [
            ["name" => "Probation Period Started", "description" => "Event created on the joining date"],
            ["name" => "Probation Evaluation Scheduled", "description" => "Event scheduled for midway or end of the probation period"],
            ["name" => "Probation Period Completed", "description" => "Marks the end of the probation period with a status (e.g., confirmed or extended)"],
            ["name" => "Induction Training Completed", "description" => "Marks the completion of onboarding training"],
            ["name" => "Assigned to a Mentor", "description" => "Employee paired with a mentor for guidance"],
            ["name" => "Training Program Enrolled", "description" => "Employee is registered for specific skill enhancement programs"],
            ["name" => "Training Certification Achieved", "description" => "Employee completed a certified training program"],
            ["name" => "First Performance Review Scheduled", "description" => "Scheduled after the first 3 or 6 months"],
            ["name" => "Performance Appraisal Completed", "description" => "Regular appraisals conducted (e.g., annual or bi-annual)"],
            ["name" => "Promotion", "description" => "Employee moved to a higher role or designation"],
            ["name" => "Salary Increment", "description" => "Annual increment or role-based revision"],
            ["name" => "Recognition for Outstanding Performance", "description" => "Acknowledgment for notable achievements or contributions"],
            ["name" => "Team Milestone Celebration", "description" => "Participation in project completion or organizational achievements"],
            ["name" => "Work Anniversary", "description" => "Celebrating a year of employment with the company"],
            ["name" => "Policy Update Acknowledged", "description" => "Employee acknowledged an update in company policies"],
            ["name" => "Emergency Contact Updated", "description" => "Employee updated their contact information"],
            ["name" => "Transfer to Another Department/Team", "description" => "Role or department reassignment"],
            ["name" => "First Leave Taken", "description" => "Marking the first time the employee utilizes leave benefits"],
            ["name" => "Leave Request Approved", "description" => "Any future leaves granted to the employee"],
            ["name" => "Return from Extended Leave", "description" => "After a sabbatical or medical leave"]
        ];

        foreach ($events as $item) {
            if (!EventType::where('name', $item['name'])->exists()) {
                EventType::create($item);
            }
        }
    }
}
