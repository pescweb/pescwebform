# User guide — PescWebForm

## 1. Install
*System → Install → Extensions* → upload `com_pescwebform-X.Y.Z.zip`. Find it under *Components → PescWebForm*.

## 2. Set up e-mail (once)
PescWebForm uses Joomla's mail settings. In *System → Global Configuration → Server* check **Send Mail = Yes**, the mailer
(PHP Mail or **SMTP**), host/port/security/user/password, **From Email** and **From Name**; use *Send Test Mail*.
PHP Mail usually does not work on localhost; use SMTP.

## 3. Create a form
*PescWebForm → Forms → New*: set a **title**; on the **Fields** tab click a type in the left list to add it, use ✎ to edit and
↑ ↓ to reorder; set recipients on **E-mails**, messages/rate limit/captcha on **Messages and security**, allowed file types on
**Attachments**; **Save**.

Field types: text box, text area, dropdown, radio group, checkbox group, calendar (date), number, file upload, free text,
e-mail, phone/WhatsApp, and validated Brazilian **CPF, CNPJ and CEP**.

## 4. Publish
Click **Add to menu** (creates a published menu item) or use *Menus → New item → PescWebForm → PescWebForm form*.
**Preview** shows the last saved version.

## 5. Submissions
*PescWebForm → Received submissions*: search, filters, detail view, WhatsApp button, attachment download, e-mail status and CSV export.

## 6. Import / export
Select forms and click **Export** (`.json`, recipients are not included). **Import** creates unpublished forms.

## 7. Attachment security
Files are stored in `media/com_pescwebform_uploads` with random names and a `.dat` extension, downloadable only from the
administrator. On **Nginx**, deny that folder: `location ^~ /media/com_pescwebform_uploads/ { deny all; }`.

## 8. Uninstalling
By default your forms, submissions and attachments are **kept** when you uninstall, so reinstalling loses nothing. To delete everything, turn on *Delete all data when uninstalling* in *PescWebForm → Options* and **save it before** uninstalling.
