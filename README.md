# MyIntern — CICS Internship Report Manager

A PHP + HTML + CSS + JavaScript internship log and report assistant, updated to follow the uploaded Cagayan State University–Lal-lo Campus, College of Information and Computing Sciences forms.

## Included report templates

1. **Daily Attendance and Accomplishment Form** — student name, internship site, inclusive period, morning/afternoon/overtime time-in and time-out, accomplishments, total hours, verified by, and signature lines.
2. **Weekly Progress Report** — student name, company/agency, week number, inclusive dates, duties performed, new training, proposed activities and accomplishments, problems, solutions, next-week goals, and supervisor acknowledgment.
3. **Evaluation Sheet** — prelim/midterm/final evaluation, practicum site, rating categories from the uploaded sheet, strong points, areas for improvement, discussion confirmation, and signature lines.

## Run locally
- Install XAMPP/WAMP or another PHP-enabled server.
- Copy this folder into `htdocs`.
- Start Apache and open `http://localhost/MyIntern_Updated/`.
- PHP creates `data/store.json` automatically. Ensure `data/` is writable.

## Export
- **Word:** Downloads an HTML-based `.doc` file that opens in Microsoft Word or LibreOffice. It is Word-compatible, not a native `.docx`.
- **PDF:** Use Print / Save PDF and select Save as PDF in the browser print dialog.
- The exported forms are clean digital recreations of the uploaded forms, not exact pixel-perfect copies. Confirm the school accepts the recreated layout before submitting. The original files' school logo artwork is not embedded in this version.

## Notes and limitations
- The uploaded Daily Attendance form includes morning, afternoon and overtime IN/OUT columns, accomplishments, total hours and verified-by fields. MyIntern records these separately.
- The weekly report includes open-ended reflection sections. MyIntern does not invent missing answers; enter your own training, problems, solutions and goals.
- Past-tense conversion handles a limited set of common verbs. Review every generated sentence for accuracy and grammar.
- Evaluation ratings must be supplied by the cooperating supervisor. MyIntern does not assign ratings.
- This starter has no login, multi-user access, database backup, CSRF protection or account separation. Keep it private; do not put sensitive records on a public server until security controls are added.
- GitHub Pages cannot run PHP. GitHub can store the source, but hosting must support PHP.
