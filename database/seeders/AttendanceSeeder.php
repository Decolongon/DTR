<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Training;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $training = Training::first();
        
        if (!$training) {
            $this->command->error('No training found. Please create a training first.');
            return;
        }

        $startDate = Carbon::parse('2026-02-02');
        $endDate = Carbon::parse('2026-04-01');
        $currentDate = $startDate->copy();
        
        $totalCompletedMinutes = 0;
        $attendancesCreated = 0;
        
        while ($currentDate <= $endDate) {
            // Skip Saturdays and Sundays
            if (!$currentDate->isSaturday() && !$currentDate->isSunday()) {
                
                // Set time in at 7:30 AM
                $timeIn = Carbon::parse('07:30:00');
                
                // Calculate working hours excluding 11 AM to 12 PM
                $morningStart = Carbon::parse('07:30:00');
                $morningEnd = Carbon::parse('11:00:00');
                $afternoonStart = Carbon::parse('12:00:00');
                $afternoonEnd = Carbon::parse('17:00:00');
                
                // Calculate minutes worked
                $morningMinutes = $morningStart->diffInMinutes($morningEnd); // 210 minutes (3.5 hours)
                $afternoonMinutes = $afternoonStart->diffInMinutes($afternoonEnd); // 300 minutes (5 hours)
                $totalDayMinutes = $morningMinutes + $afternoonMinutes; // 510 minutes (8.5 hours)
                
                // Set time out at 5:00 PM
                $timeOut = Carbon::parse('17:00:00');
                
                Attendance::create([
                    'training_id' => $training->id,
                    'user_id' => 1,
                    'attendance_date' => $currentDate->toDateString(),
                    'time_in' => $timeIn->toTimeString(),
                    'time_out' => $timeOut->toTimeString(),
                ]);
                
                $totalCompletedMinutes += $totalDayMinutes;
                $attendancesCreated++;
                
                $this->command->info("Created attendance for: " . $currentDate->format('Y-m-d (l)') . " - 8.5 hours worked");
            }
            
            $currentDate->addDay();
        }
        
        // Calculate total hours
        $totalCompletedHours = floor($totalCompletedMinutes / 60);
        $remainingMinutes = $totalCompletedMinutes % 60;
        
        // Format total hours as decimal
        $totalCompletedDecimal = round($totalCompletedMinutes / 60, 2);
        $remainingHours = max(0, $training->required_hours - $totalCompletedDecimal);
        
        // Update training with calculated hours
        $training->update([
            'completed_hours' => $totalCompletedDecimal,
            'remaining_hours' => $remainingHours,
        ]);
        
        // Output summary
        $this->command->newLine();
        $this->command->info("=====================================");
        $this->command->info("ATTENDANCE SEEDER COMPLETED");
        $this->command->info("=====================================");
        $this->command->info("Training: {$training->training_name}");
        $this->command->info("Schedule: 7:30 AM - 5:00 PM");
        $this->command->info("Lunch Break: 11:00 AM - 12:00 PM (1 hour)");
        $this->command->info("Working hours per day: 8.5 hours");
        $this->command->info("Date Range: Feb 2, 2026 - Apr 1, 2026");
        $this->command->info("Total working days: {$attendancesCreated}");
        $this->command->info("Total completed: {$totalCompletedHours} hours and {$remainingMinutes} minutes ({$totalCompletedDecimal} hours)");
        $this->command->info("Required hours: {$training->required_hours} hours");
        $this->command->info("Remaining hours: {$remainingHours} hours");
        $this->command->info("=====================================");
        
        // Show breakdown
        $this->command->info("\nBreakdown per day:");
        $this->command->info("7:30 AM - 11:00 AM = 3.5 hours (210 minutes)");
        $this->command->info("12:00 PM - 5:00 PM = 5 hours (300 minutes)");
        $this->command->info("Total per day = 8.5 hours (510 minutes)");
    }
}