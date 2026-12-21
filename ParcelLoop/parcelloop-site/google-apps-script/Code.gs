/**
 * ParcelLoop — Contact form → Google Sheet + email notification
 *
 * This is NOT part of the website build — it runs on Google's servers as an
 * Apps Script bound to a Google Sheet. Paste this into Extensions > Apps
 * Script on the sheet that should collect contact.html submissions, set
 * OWNER_EMAIL below, then deploy as a Web App (Deploy > New deployment >
 * Web app, Execute as: Me, Who has access: Anyone).
 *
 * The deployed Web app URL (ends in /exec) goes into CONTACT_FORM_ENDPOINT
 * in ../js/main.js.
 *
 * Kept here for reference/version history — full step-by-step deployment
 * guide (with screenshots-style walkthrough) was published separately as an
 * artifact for the non-technical site owner to follow.
 */

// The address that gets notified of new enquiries. Change this.
const OWNER_EMAIL = 'you@example.com';

function doPost(e) {
  const sheet = SpreadsheetApp.getActiveSpreadsheet().getActiveSheet();

  const name = (e.parameter.name || '').trim();
  const email = (e.parameter.email || '').trim();
  const phone = (e.parameter.phone || '').trim();
  const message = (e.parameter.message || '').trim();
  const timestamp = new Date();

  // Sheet header row (row 1) should read: Timestamp | Name | Email | Phone | Message
  sheet.appendRow([timestamp, name, email, phone, message]);

  if (OWNER_EMAIL && OWNER_EMAIL !== 'you@example.com') {
    MailApp.sendEmail({
      to: OWNER_EMAIL,
      subject: `New ParcelLoop enquiry from ${name || 'website visitor'}`,
      body:
        `Name: ${name}\nEmail: ${email}\nPhone: ${phone}\n\n` +
        `Message:\n${message}\n\nSubmitted: ${timestamp.toLocaleString()}`,
    });
  }

  return ContentService.createTextOutput(
    JSON.stringify({ result: 'success' })
  ).setMimeType(ContentService.MimeType.JSON);
}
