<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>MyIntern | Internship Report Manager</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body>
<header class="top"><a class="brand" href="#"><span class="mark">M</span><span>MyIntern<small>INTERNSHIP REPORT MANAGER</small></span></a><span class="private"><i></i> Personal workspace</span></header>
<main class="wrap">
<section class="hero"><div><p class="eyebrow">YOUR INTERNSHIP, ORGANIZED</p><h1>Make every internship day count.</h1><p class="sub">Record your attendance and accomplishments, then prepare reports using your CICS internship forms.</p></div><div class="today" id="today"></div></section>
<nav class="tabs"><button class="tab active" data-view="dashboard">Overview</button><button class="tab" data-view="daily">Daily Log</button><button class="tab" data-view="weekly">Weekly Report</button><button class="tab" data-view="evaluation">Evaluation Sheet</button><button class="tab" data-view="settings">Profile & Records</button></nav>
<section id="view-dashboard" class="view">
 <div class="heading"><div><p class="eyebrow">WORKSPACE</p><h2>Internship overview</h2></div><button class="btn primary" data-go="daily">＋ Add daily log</button></div>
 <div class="stats"><article class="stat"><span>Days recorded</span><b id="statDays">0</b><small>Saved daily entries</small></article><article class="stat"><span>Total hours</span><b id="statHours">0.0</b><small>Based on recorded time</small></article><article class="stat"><span>This week's logs</span><b id="statWeek">0</b><small>Monday to Saturday</small></article></div>
 <div class="panel"><div class="panel-head"><div><h3>Recent daily logs</h3><p>Your latest attendance and activities</p></div><button class="btn light" data-go="settings">View all records</button></div><div id="recent" class="records"></div></div>
 <div class="note"><b>Report workflow</b><span>1. Save each day's time and tasks → 2. Generate the Daily Attendance and Accomplishment Form → 3. Complete the Weekly Progress Report before submission.</span></div>
</section>
<section id="view-daily" class="view hide">
 <div class="heading"><div><p class="eyebrow">DAILY ATTENDANCE & ACCOMPLISHMENTS</p><h2>Daily time record</h2><p class="sub">Enter each attendance period separately, as shown in your official form.</p></div></div>
 <form id="dailyForm" class="panel">
  <input type="hidden" id="entryId"><div class="grid two">
   <label class="field">Date<input type="date" id="date" required></label><label class="field">Verified by (optional)<input id="verified" placeholder="Supervisor / authorized person"></label>
  </div>
  <div class="periods">
   <div class="period"><b>Morning</b><div class="grid two"><label class="field">Time in<input type="time" id="morningIn"></label><label class="field">Time out<input type="time" id="morningOut"></label></div></div>
   <div class="period"><b>Afternoon</b><div class="grid two"><label class="field">Time in<input type="time" id="afternoonIn"></label><label class="field">Time out<input type="time" id="afternoonOut"></label></div></div>
   <div class="period"><b>Overtime (if applicable)</b><div class="grid two"><label class="field">Time in<input type="time" id="overtimeIn"></label><label class="field">Time out<input type="time" id="overtimeOut"></label></div></div>
  </div>
  <label class="field">Accomplishments / tasks performed<textarea id="tasks" rows="5" required placeholder="Enter one task or accomplishment per line. Example: Assisted in organizing computer laboratory equipment."></textarea><small>Write clear, factual descriptions. MyIntern can help convert common action verbs to past tense, but review the final wording.</small></label>
  <div class="formend"><button type="button" class="btn light" id="resetDaily">Clear</button><button class="btn primary">Save daily log</button></div><p id="dailyMsg" class="msg"></p>
 </form>
</section>
<section id="view-weekly" class="view hide">
 <div class="heading"><div><p class="eyebrow">CICS OFFICIAL TEMPLATE</p><h2>Weekly progress report</h2><p class="sub">The report follows the sections in your uploaded Weekly Progress Report.</p></div></div>
 <form id="weeklyForm" class="panel">
  <div class="grid two"><label class="field">Week number<input id="weekNumber" placeholder="e.g. 1" required></label><label class="field">Choose a date within the week<input type="date" id="weekDate" required></label></div>
  <label class="field">Duties performed this week<textarea id="duties" rows="3" placeholder="Summarize the duties you performed."></textarea></label>
  <label class="field">What new training/s took place this week?<textarea id="training" rows="3" placeholder="Describe new training, orientation, or skills learned."></textarea></label>
  <div class="subhead"><b>Major accomplishments based on proposed activities</b><span>Add each proposed activity and its corresponding accomplishment.</span></div>
  <div id="activityRows"></div><button type="button" class="btn light" id="addActivity">＋ Add activity row</button>
  <label class="field">What problems did you encounter this week?<textarea id="problems" rows="3"></textarea></label>
  <label class="field">How did you overcome or solve those problems?<textarea id="solutions" rows="3"></textarea></label>
  <label class="field">One or two goals for next week<textarea id="goals" rows="3"></textarea></label>
  <div class="formend"><button type="button" class="btn light" id="clearWeekly">Clear</button><button type="button" class="btn primary" id="makeWeekly">Preview weekly report</button></div>
 </form><div id="weeklyPreview" class="preview hide"></div>
</section>
<section id="view-evaluation" class="view hide">
 <div class="heading"><div><p class="eyebrow">COOPERATING AGENCY SUPERVISOR</p><h2>Evaluation sheet</h2><p class="sub">Enter supervisor-provided ratings only. The form uses the five-point scale in your uploaded evaluation sheet.</p></div></div>
 <form id="evalForm" class="panel">
  <div class="grid two"><label class="field">Evaluation period<select id="evalPeriod"><option>Prelim Evaluation</option><option>Midterm Evaluation</option><option>Final Evaluation</option></select></label><label class="field">Practicum site<input id="evalSite" placeholder="Company / agency"></label></div>
  <div id="ratingGroups"></div>
  <label class="field">Student's strong points<textarea id="strengths" rows="3"></textarea></label><label class="field">Areas that need improvement<textarea id="improvements" rows="3"></textarea></label>
  <label class="field">Has this report been discussed with the student?<select id="discussed"><option value="">Select</option><option>Yes</option><option>No</option></select></label>
  <div class="formend"><button type="button" class="btn primary" id="previewEval">Preview evaluation sheet</button></div>
 </form><div id="evalPreview" class="preview hide"></div>
</section>
<section id="view-settings" class="view hide">
 <div class="heading"><div><p class="eyebrow">PERSONAL DETAILS</p><h2>Profile & saved records</h2></div></div>
 <form id="profileForm" class="panel">
  <div class="grid two"><label class="field">Student name<input id="studentName" placeholder="Full name"></label><label class="field">Internship site / Company / Agency<input id="site" placeholder="Agency name"></label><label class="field">Position / department<input id="department" placeholder="e.g. IT Support"></label><label class="field">Internship adviser (optional)<input id="adviser"></label></div>
  <div class="formend"><button class="btn primary">Save profile</button></div><p id="profileMsg" class="msg"></p>
 </form>
 <div class="panel"><div class="panel-head"><div><h3>All daily records</h3><p>Manage your saved attendance entries.</p></div><button class="btn primary" id="exportDtr">Generate DTR for selected week</button></div><div class="grid two"><label class="field">Beginning date<input type="date" id="periodStart"></label><label class="field">Ending date<input type="date" id="periodEnd"></label></div><div id="allRecords" class="records"></div></div>
</section>
<footer>MyIntern <span>•</span> CICS Internship Report Assistant</footer>
</main>
<script src="assets/js/app.js"></script></body></html>