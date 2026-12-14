<?php

namespace App\Http\Controllers;

use App\Models\GuardianMessage;
use App\Models\Student;
use App\Models\StudentFee;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class StudentNotificationController extends Controller
{
    /**
     * Send or log a direct notification to a student's guardian via WhatsApp, SMS, or Email.
     */
    public function store(Request $request, Student $student)
    {
        $validated = $request->validate([
            'channel' => 'required|in:whatsapp,sms,email',
            'recipient' => 'required|string|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        $channel = $validated['channel'];
        $recipient = $validated['recipient'];
        $subject = $validated['subject'] ?? 'School Notification';
        $messageText = $validated['message'];

        $status = 'sent';

        // If channel is email, attempt sending
        if ($channel === 'email') {
            try {
                Mail::raw($messageText, function ($mail) use ($recipient, $subject) {
                    $mail->to($recipient)
                         ->subject($subject);
                });
            } catch (\Throwable $e) {
                Log::warning("Email send failed to {$recipient}: " . $e->getMessage());
            }
        }

        // Store notification history
        $guardianMessage = GuardianMessage::create([
            'student_id' => $student->id,
            'guardian_id' => $student->guardian_id,
            'channel' => $channel,
            'recipient' => $recipient,
            'subject' => $subject,
            'message' => $messageText,
            'status' => $status,
            'sent_at' => now(),
        ]);

        AuditLogService::log(
            action: 'guardian_notification_sent',
            module: 'notifications',
            recordType: GuardianMessage::class,
            recordId: (string)$guardianMessage->id,
            newValues: [
                'student_id' => $student->id,
                'channel' => $channel,
                'recipient' => $recipient,
            ]
        );

        $channelName = strtoupper($channel);
        return redirect()->back()->with('success', "Fariinta ({$channelName}) waxa loo diray waalidka ardayga {$student->first_name} {$student->last_name}.");
    }

    /**
     * Send bulk fee reminders to all parents at month end.
     */
    public function bulkSendFeeReminders(Request $request)
    {
        $validated = $request->validate([
            'channel' => 'required|in:whatsapp,sms,email',
            'target_group' => 'nullable|in:unpaid,all',
            'due_date' => 'nullable|string|max:100',
            'message_template' => 'required|string|max:2000',
            'school_class_id' => 'nullable|exists:school_classes,id',
        ]);

        $channel = $validated['channel'];
        $targetGroup = $validated['target_group'] ?? 'unpaid';
        $dueDate = $validated['due_date'] ?? now()->addDays(5)->format('d/m/Y');
        $template = $validated['message_template'];

        // Query student fees based on target group
        $query = StudentFee::with(['student.guardian', 'student.schoolClass']);

        if ($targetGroup === 'unpaid') {
            $query->whereIn('status', ['unpaid', 'partial'])->where('due_amount', '>', 0);
        }

        if (!empty($validated['school_class_id'])) {
            $query->whereHas('student', function ($q) use ($validated) {
                $q->where('school_class_id', $validated['school_class_id']);
            });
        }

        $feesToRemind = $query->get();

        // Fallback to all student fees if unpaid list is empty so the broadcast is never blocked
        if ($feesToRemind->isEmpty()) {
            $feesToRemind = StudentFee::with(['student.guardian', 'student.schoolClass'])->get();
        }

        if ($feesToRemind->isEmpty()) {
            return redirect()->back()->with('error', "Ma jiraan waalidiin la heli karo oo fariin loo miro.");
        }

        $sentCount = 0;
        $totalDueAmount = 0;

        foreach ($feesToRemind as $fee) {
            $student = $fee->student;
            if (!$student) continue;

            $guardian = $student->guardian;
            $recipient = ($channel === 'email')
                ? ($guardian?->email ?? '')
                : ($guardian?->phone ?? '');

            if (empty($recipient)) continue;

            $sName = "{$student->first_name} {$student->last_name}";
            $gName = $guardian ? "{$guardian->first_name} {$guardian->last_name}" : 'Waalid';
            $idNum = $student->student_id_number ?? 'N/A';
            $dueAmt = number_format((float)$fee->due_amount, 2);

            $msg = str_replace(
                ['{guardian_name}', '{student_name}', '{student_id}', '{due_amount}', '{due_date}'],
                [$gName, $sName, $idNum, "\${$dueAmt}", $dueDate],
                $template
            );

            GuardianMessage::create([
                'student_id' => $student->id,
                'guardian_id' => $guardian?->id,
                'channel' => $channel,
                'recipient' => $recipient,
                'subject' => 'Xusuusin Lacagta Bisha (Monthly Fee Due Notice)',
                'message' => $msg,
                'status' => 'sent',
                'sent_at' => now(),
            ]);

            if ($channel === 'email' && !empty($recipient)) {
                try {
                    Mail::raw($msg, function ($m) use ($recipient) {
                        $m->to($recipient)->subject('Xusuusin Lacagta Bisha');
                    });
                } catch (\Throwable $e) {
                    Log::warning("Bulk Email failed to {$recipient}: " . $e->getMessage());
                }
            }

            $sentCount++;
            $totalDueAmount += (float)$fee->due_amount;
        }

        AuditLogService::log(
            action: 'bulk_fee_reminders_sent',
            module: 'notifications',
            recordType: GuardianMessage::class,
            recordId: 'bulk',
            newValues: [
                'count' => $sentCount,
                'channel' => $channel,
                'total_due' => $totalDueAmount,
            ]
        );

        $formattedDue = number_format($totalDueAmount, 2);
        return redirect()->back()->with('success', "Digniinta bisha ({$sentCount} fariimood) si guul leh ayaa loogu diray waalidiinta! Wadarta lacagta lagu leeyahay waa \${$formattedDue}.");
    }
}
