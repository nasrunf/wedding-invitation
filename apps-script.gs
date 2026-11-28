// Google Sheet with two tabs: "Guests" (column A = name, B = phone) and "RSVP" (auto-filled).
// Extensions > Apps Script > paste > Deploy > New deployment > Web app
// Execute as: Me. Who has access: Anyone. Paste the /exec URL into the admin page.

function doGet(e) {
  if ((e.parameter.action || '') !== 'guests') return json({ ok: true });
  const rows = SpreadsheetApp.getActive().getSheetByName('Guests').getDataRange().getValues().slice(1);
  return json(rows.filter(r => r[0]).map(r => ({ name: String(r[0]), phone: String(r[1] || '') })));
}

function doPost(e) {
  const d = JSON.parse(e.postData.contents);
  const sh = SpreadsheetApp.getActive().getSheetByName('RSVP') || SpreadsheetApp.getActive().insertSheet('RSVP');
  if (sh.getLastRow() === 0) sh.appendRow(['Time', 'Name', 'Attending', 'Guests', 'Wishes']);
  sh.appendRow([d.time, d.name, d.attendance, d.guests, d.message]);
  return json({ ok: true });
}

function json(o) {
  return ContentService.createTextOutput(JSON.stringify(o)).setMimeType(ContentService.MimeType.JSON);
}
