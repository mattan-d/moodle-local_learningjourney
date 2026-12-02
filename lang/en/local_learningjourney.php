<?php

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Learning Journey';
$string['task_sendreminders'] = 'Send Learning Journey reminders';

$string['remindersettings'] = 'Reminder settings';
$string['activity'] = 'Activity';
$string['activity_all'] = 'All activities in this course';
$string['activity_none'] = 'No specific activity';
$string['defaultsubject_noactivity'] = 'Reminder for course {$a->course}';
$string['timetosend'] = 'Time to send reminder';
$string['completionfilter'] = 'Filter by';
$string['filter_completed'] = 'Only users who completed the activity';
$string['filter_notcompleted'] = 'Only users who have not completed the activity';
$string['filter_all'] = 'All enrolled users';
$string['filter_oncomplete'] = 'When users complete the activity (from now on)';
$string['subject'] = 'Email subject';
$string['message'] = 'Personal message';
$string['enabled'] = 'Enabled';
$string['preview'] = 'Preview email';
$string['log'] = 'Log';
$string['sendnow'] = 'Send now';
$string['sendnowconfirm'] = 'Send a batch of up to 50 emails now?';
$string['sendnow_done'] = 'Send completed. {$a} emails were sent.';
$string['sendnow_done_complete'] = 'Send completed. {$a} emails were sent in total.';
$string['sendnow_done_batch'] = 'Sent {$a->batch} emails in this batch (total {$a->total}). More recipients remain — click Send now again or wait for cron.';
$string['edit'] = 'Edit';
$string['delete'] = 'Delete';

$string['logheading'] = 'Reminder log';
$string['log_field'] = 'Field';
$string['log_value'] = 'Value';
$string['log_notes'] = 'Notes';
$string['log_completionenabled'] = 'Course completion enabled';
$string['log_enrolled'] = 'Enrolled users';
$string['log_students'] = 'Students';
$string['log_studentsmatching'] = 'Students matching filter';
$string['log_studentscomplete'] = 'Students completed';
$string['log_studentsincomplete'] = 'Students not completed';
$string['log_studentsunknown'] = 'Students with unknown completion';
$string['log_enrolledmanagers'] = 'Enrolled managers';
$string['log_managerrecipients'] = 'Managers who would get a summary';
$string['log_managerlearnerrows'] = 'Learner rows in manager summaries';
$string['log_externalmanagers'] = 'External managers';
$string['log_expectedrecipients'] = 'Expected recipients now';
$string['log_recipients_range'] = 'Showing {$a->from}-{$a->to} of {$a->total}';
$string['log_note_nousers'] = 'No users are enrolled in this course.';
$string['log_note_missingactivity'] = 'A specific activity is selected but it was not found in the course.';
$string['log_note_disabled'] = 'The reminder is disabled.';
$string['log_note_sentzero'] = 'The reminder was marked as sent with 0 recipients.';
$string['log_note_norecipients'] = 'No recipients currently match the reminder settings.';
$string['log_note_allcomplete'] = 'All students are marked complete, so the "not completed" filter returns 0 recipients.';
$string['log_note_nonecomplete'] = 'No students are marked complete, so the "completed" filter returns 0 recipients.';

$string['remindersaved'] = 'Reminder saved successfully.';
$string['reminder_help'] = 'Create a reminder for a specific activity in this course. The reminder will be sent by email at the configured time, with a direct link to the activity and the course.';
$string['placeholdersheading'] = 'Available placeholders';
$string['placeholdershelp'] = 'You can use these placeholders in the email subject and message: {firstname}, {activityname}, {duedateshortformat}, {modurl}, {modname}, {directmanager}, {directemployees}. Legacy format is also supported: {{firstname}}, {{activityname}}, {{courseurl}}, {{directmanager}}, {{directemployees}}, etc.';

$string['editingreminder'] = 'You are editing an existing reminder.';
$string['newreminder'] = 'Create new reminder';

$string['reminderlist'] = 'Existing reminders';
$string['status'] = 'Status';
$string['status_sent'] = 'Sent ({$a})';
$string['status_notsent'] = 'Not sent yet';
$string['status_sending'] = 'Sending in progress ({$a->sent} sent, last update: {$a->time})';
$string['actions'] = 'Actions';
$string['sentcount'] = 'Emails sent';

$string['managerheader'] = 'Reminder type';
$string['targettype'] = 'Send to';
$string['target_student'] = 'Students';
$string['target_manager'] = 'Managers enrolled in the course';
$string['target_manager_external'] = 'Direct managers not enrolled in the course';
$string['target_manager_combined'] = 'Managers enrolled in the course + direct managers not enrolled in the course';
$string['target_student_manager'] = 'Students + managers enrolled in the course';
$string['previewrecipientsheading'] = 'Expected recipients';
$string['preview_norecipients'] = 'No recipients match the current reminder settings.';
$string['preview_norecipients_external'] = 'No direct managers found who are not enrolled in this course.';
$string['managerstatusheading'] = 'Learner progress for activity {$a->activity}';
$string['managerstatus_complete'] = 'Completed';
$string['managerstatus_notcomplete'] = 'Not completed';
$string['managerprogress'] = 'Progress: {$a}%';
$string['manageractivitystatuses'] = 'Activity statuses';

$string['previewheading'] = 'Reminder email preview';
$string['previewsubjectlabel'] = 'Subject:';
$string['previewbodylabel'] = 'Body:';

$string['defaultsubject'] = 'Reminder: {$a->activity} in course {$a->course}';
$string['defaultsubject_course'] = 'Reminder: activities in course {$a->course}';
$string['defaultmessage'] = 'You have a pending activity in your Learning Journey.';
$string['messagefooter'] = 'Activity: {$a->activity} ({$a->activityurl}) - Course page: {$a->courseurl}';

$string['allactivities'] = 'All activities';

