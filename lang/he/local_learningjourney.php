<?php

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'Learning Journey - מסע למידה';
$string['task_sendreminders'] = 'שליחת תזכורות מסע למידה';

$string['remindersettings'] = 'הגדרות תזכורת';
$string['activity'] = 'בחירת פעילות';
$string['activity_all'] = 'כל הפעילויות בקורס';
$string['activity_none'] = 'ללא פעילות ספציפית';
$string['defaultsubject_noactivity'] = 'תזכורת: קורס {$a->course}';
$string['timetosend'] = 'זמן שליחת התזכורת';
$string['completionfilter'] = 'סינון לפי';
$string['filter_completed'] = 'רק למי שהשלים את הפעילות';
$string['filter_notcompleted'] = 'רק למי שלא השלים את הפעילות';
$string['filter_all'] = 'לכל הלומדים בקורס';
$string['filter_oncomplete'] = 'לשלוח כאשר משתמש משלים את הפעילות (מהרגע שהוגדר)';
$string['subject'] = 'נושא המייל';
$string['message'] = 'הודעה אישית';
$string['enabled'] = 'תזכורת פעילה';
$string['preview'] = 'תצוגה מקדימה למייל';
$string['log'] = 'לוג';
$string['sendnow'] = 'שליחה מיידית';
$string['sendnowconfirm'] = 'לשלוח באצ׳ של עד 50 מיילים עכשיו?';
$string['sendnow_done'] = 'השליחה הושלמה. נשלחו {$a} מיילים.';
$string['sendnow_done_complete'] = 'השליחה הושלמה. סה״כ נשלחו {$a} מיילים.';
$string['sendnow_done_batch'] = 'נשלחו {$a->batch} מיילים בבאצ׳ זה (סה״כ {$a->total}). יש עוד נמענים — לחצו שוב על שליחה מיידית או המתינו ל-cron.';
$string['edit'] = 'עריכה';
$string['delete'] = 'מחיקה';

$string['logheading'] = 'לוג תזכורת';
$string['log_field'] = 'שדה';
$string['log_value'] = 'ערך';
$string['log_notes'] = 'הערות';
$string['log_completionenabled'] = 'השלמת קורס מופעלת';
$string['log_enrolled'] = 'משתמשים רשומים בקורס';
$string['log_students'] = 'סטודנטים';
$string['log_studentsmatching'] = 'סטודנטים שעומדים בסינון';
$string['log_studentscomplete'] = 'סטודנטים שהשלימו';
$string['log_studentsincomplete'] = 'סטודנטים שלא השלימו';
$string['log_studentsunknown'] = 'סטודנטים ללא סטטוס השלמה';
$string['log_enrolledmanagers'] = 'מנהלים רשומים בקורס';
$string['log_managerrecipients'] = 'מנהלים שיקבלו סיכום';
$string['log_managerlearnerrows'] = 'שורות לומדים בסיכומי מנהלים';
$string['log_externalmanagers'] = 'מנהלים חיצוניים';
$string['log_expectedrecipients'] = 'נמענים צפויים כעת';
$string['log_recipients_range'] = 'מציג {$a->from}-{$a->to} מתוך {$a->total}';
$string['log_note_nousers'] = 'אין משתמשים רשומים בקורס.';
$string['log_note_missingactivity'] = 'נבחרה פעילות ספציפית אך היא לא נמצאה בקורס.';
$string['log_note_disabled'] = 'התזכורת כבויה (לא פעילה).';
$string['log_note_sentzero'] = 'התזכורת סומנה כנשלחה עם 0 נמענים.';
$string['log_note_norecipients'] = 'אין כרגע נמענים שתואמים להגדרות התזכורת.';
$string['log_note_allcomplete'] = 'כל הסטודנטים מסומנים כמי שהשלימו, ולכן סינון "לא השלים" מחזיר 0 נמענים.';
$string['log_note_nonecomplete'] = 'אין סטודנטים שהשלימו, ולכן סינון "השלים" מחזיר 0 נמענים.';

$string['remindersaved'] = 'התזכורת נשמרה בהצלחה.';
$string['reminder_help'] = 'כאן ניתן להגדיר תזכורת לפעילות מסוימת בקורס. התזכורת תישלח במייל למשתמשים בהתאם לסינון שבחרת, כולל שם הפעילות וקישורים ישירים לפעילות ולקורס.';
$string['placeholdersheading'] = 'משתנים זמינים';
$string['placeholdershelp'] = 'ניתן להשתמש במשתנים הבאים בנושא המייל ובהודעה האישית: {firstname}, {activityname}, {duedateshortformat}, {modurl}, {modname}, {directmanager}, {directemployees}. קיימת גם תאימות לפורמט הישן: {{firstname}}, {{activityname}}, {{courseurl}}, {{directmanager}}, {{directemployees}} וכו׳.';

$string['editingreminder'] = 'אתם נמצאים במצב עריכה של תזכורת קיימת.';
$string['newreminder'] = 'יצירת תזכורת חדשה';

$string['reminderlist'] = 'תזכורות קיימות בקורס';
$string['status'] = 'סטטוס';
$string['status_sent'] = 'נשלחה ({$a})';
$string['status_notsent'] = 'טרם נשלחה';
$string['status_sending'] = 'בתהליך שליחה ({$a->sent} נשלחו, עדכון אחרון: {$a->time})';
$string['actions'] = 'פעולות';
$string['sentcount'] = 'כמות נמענים';

$string['managerheader'] = 'למי לשלוח';
$string['targettype'] = 'למי לשלוח';
$string['target_student'] = 'סטודנטים';
$string['target_manager'] = 'מנהלים רשומים בקורס';
$string['target_manager_external'] = 'מנהלים ישירים שאינם רשומים בקורס';
$string['target_manager_combined'] = 'מנהלים רשומים בקורס + מנהלים ישירים שאינם רשומים בקורס';
$string['target_student_manager'] = 'סטודנטים + מנהלים רשומים בקורס';
$string['previewrecipientsheading'] = 'נמענים צפויים';
$string['preview_norecipients'] = 'אין נמענים התואמים להגדרות התזכורת הנוכחיות.';
$string['preview_norecipients_external'] = 'לא נמצאו מנהלים ישירים שאינם רשומים בקורס.';
$string['managerstatusheading'] = 'סטטוס לומדים בפעילות {$a->activity}';
$string['managerstatus_complete'] = 'הושלמה';
$string['managerstatus_notcomplete'] = 'לא הושלמה';
$string['managerprogress'] = 'אחוז התקדמות: {$a}%';
$string['manageractivitystatuses'] = 'סטטוס פעילויות';

$string['previewheading'] = 'תצוגה מקדימה של מייל התזכורת';
$string['previewsubjectlabel'] = 'נושא:';
$string['previewbodylabel'] = 'תוכן:';

$string['defaultsubject'] = 'תזכורת: {$a->activity} בקורס {$a->course}';
$string['defaultsubject_course'] = 'תזכורת: כל הפעילויות בקורס {$a->course}';
$string['defaultmessage'] = 'ממתינה לך פעילות במסגרת מסע הלמידה שלך.';
$string['messagefooter'] = 'פעילות: {$a->activity} ({$a->activityurl}) - דף הקורס: {$a->courseurl}';

$string['allactivities'] = 'כל הפעילויות';

