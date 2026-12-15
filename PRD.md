Technofra community website PRD
Dec 14, 2026 · @Digital Team
Summary
Version 1 of the Technofra Commercial Community Society website lets businesses create a digital business card in minutes, list their business in a community directory, and lets anyone search that directory. An admin panel shows all submitted data and controls which listings go public.
Goals
• Give every member business a shareable digital card with a link and QR code.
• Build a trusted, admin-approved business directory.
• Give the Technofra team one place to see and follow up on every submission.
Success measures (targets to be set by the team)
Measure
Where it is tracked
Digital cards created per month
Admin dashboard
Users who tick Physical card or I want to list business details
Admin: checkbox requests
Business listings submitted and approved
Admin dashboard
Searches per month and searches with no results
Admin: search activity
Scope and users
In version 1
Not in version 1 (later)
Homepage as per approved design
User accounts and login for members
Get Card form and instant digital card
Choice of card designs (one standard design only)
Two checkboxes on the success screen (choice saved only)
Physical card order form and payment
List Business form with admin approval
Enquiry form on business pages
Search page and business details page
Reviews and ratings
Privacy Policy and Contact Us pages
Paid plans and featured listings
Admin panel
Mobile app
User
What they do
Visitor
Searches the directory, views businesses and cards, uses Contact Us
Business owner
Creates a digital card, submits a business listing
Admin
Reviews listings, manages cards and data, follows up on checkbox requests, edits site content
Homepage
The homepage matches the approved design and leads to the three features.
ID
Element
Requirement
H1
Technofra logo
Top-left; links to homepage on every page
H2
"14 Years of Branding Excellence" badge
Beside the logo, static
H3
Eyebrow, headline, hero image
"Commercial Community Society", "A connected business community." (last word in cyan); text and image editable from admin
H4
Card: Get Your First Business Digital Card
Get Card button opens the card form
H5
Card: List Your Business with World Class Business Community
List Business button opens the listing form
H6
Card: Search Business List
Search button opens the search page
H7
Footer
© year Technofra (year auto-updates), Privacy Policy, Contact Us
H8
Mobile
The three cards stack vertically; all buttons stay visible without zooming
Feature 1: Get Your First Business Digital Card
A business owner fills one form and gets a live digital card instantly, with no login and no admin approval.
Flow
1.  User clicks Get Card → card form opens.
2.  User fills the form and ticks consent.
3.  Preview (optional) shows the card in the standard Technofra design.
4.  Submit → errors shown beside fields if any; otherwise the card is created instantly.
5.  Success screen shows the card, its link, Copy link, Download QR, Share on WhatsApp, and two checkboxes.
6.  Ticking a checkbox only saves the choice. No other form opens.
Form fields (* = required)
Section
Field
Type
Rules
Personal
Full name *
Text
2–60 letters

Designation *
Text


Profile photo
Image
JPG/PNG, max 2 MB
Business
Business name *
Text
2–80 characters

Business category *
Dropdown
List managed by admin

Logo
Image
JPG/PNG, max 2 MB

About business
Text box
Max 300 characters

Services / products
Tags
Up to 10
Contact
Mobile *
Phone
10 digits, +91

WhatsApp
Phone
"Same as mobile" tick

Email *
Email
Valid format

Website
URL

Address
Address line *
Text


City *
Text


State *
Dropdown
Indian states

Pincode *
Number
6 digits

Google Maps link
URL
Powers the Directions button
Social links
Facebook, Instagram, LinkedIn, YouTube, X
URL
Optional; shown as icons only if filled
Card link
Card link
Text
Auto-filled from name (technofra.com/card/name), editable, must be unique
Consent
"I confirm these details are correct and agree to the terms" *
Checkbox
Must be ticked
Success screen checkboxes
• ☐ Physical card
• ☐ I want to list business details
Both are optional. The choice is saved with the card and shown to admin.
Public card page (/card/<card link>): photo, logo, name, designation, business, about, services, social icons, and buttons for Call, WhatsApp, Email, Directions, Save Contact (vCard) and Share. Works well on mobile.
Feature 2: List Your Business with World Class Business Community
A business owner submits a listing form; it appears in Search only after admin approves it.
Flow
1.  User clicks List Business → listing form opens.
2.  User fills the form and ticks consent.
3.  Submit → errors shown beside fields if any; otherwise message: "Thank you, your listing is under review."
4.  Listing enters the admin Review queue with status Pending.
5.  Admin approves → status Live, listing shows in Search. Admin rejects with a reason → owner is told by email/SMS and can submit again.
Form fields (* = required)
Section
Fields
Basic
Business name *, Owner name *, Category *, Sub-category, Year started, About the business *, Services / products
Contact
Mobile *, WhatsApp, Email *, Website
Location
Address *, City *, State *, Pincode *, Map pin or Google Maps link
Timing
Working days and hours
Photos
Logo, Cover photo, Gallery (up to 6, JPG/PNG, max 2 MB each)
Verification
GST number (optional), Business proof upload (PDF/JPG/PNG, max 5 MB)
Consent
"I agree to the terms" *
Listing statuses: Pending → Live, or Pending → Rejected → Pending (after resubmit). Admin can also Suspend a live listing.
Feature 3: Search Business List
Anyone can search approved listings and open a business's details, with no login.
Flow
1.  User clicks Search → search page opens (/directory).
2.  User types a business name or keyword and/or picks a category and a city.
3.  Results show as cards: logo, business name, category, city, Call and View Details. Only Live listings appear. Paged, 12–20 per page.
4.  View Details opens /business/<name>: about, services, photos, working hours, address with map, Call / WhatsApp / Email / Directions buttons, and a link to the owner's digital card if one exists.
5.  No results → "No business found, try another search" and a List your business button that opens Feature 2.
Every search (keyword, category, city, number of results) is saved for the admin Search activity report.
Footer pages
Page
Requirement
Privacy Policy
Text page; content edited from admin. Add a Terms page too, linked from both forms' consent tick
Contact Us
Form: name *, email *, phone, message *, captcha. On submit: "Thanks, we'll get back to you." Saved to admin and emailed to the office. Page also shows office address, phone and email
Admin panel
The admin panel at /admin shows every submission; only business listings need approval.
ID
Section
Shows
Admin can
A1
Login
Email + password, separate from the public site
Log in, log out, reset password
A2
Dashboard
Totals: cards, checkbox requests, listings, pending reviews, contact messages
View
A3
Digital cards
All card form data, card link, QR code, date created
Search, view, edit, suspend, delete, export CSV
A4
Checkbox requests
Cards where Physical card and/or I want to list business details was ticked, with contact details
Filter by box, mark followed up, export CSV
A5
Business listings / Review queue
All listing data and uploaded proofs; Pending first
Approve, reject with reason, edit, suspend, export CSV
A6
Search activity
Keyword, category, city, results count, date
View, see top and no-result searches
A7
Contact Us messages
All contact form entries
View, mark replied, export
A8
Settings
Business categories, homepage text and hero image, Privacy and Terms text, admin users
Add, edit, remove
Every approve, reject, edit and delete is logged with the admin's name and time.
Data to store
Table
Main fields
digital_cards
All Get Card form fields, card link, QR image, wants_physical_card, wants_listing, followed_up, status (Live/Suspended), created_at
businesses
All List Business form fields, status (Pending/Live/Rejected/Suspended), rejection_reason, approved_by, approved_at
business_photos
business_id, type (logo/cover/gallery/proof), file URL
categories
Name, parent category, active
search_logs
Keyword, category, city, results count, date
contact_messages
Name, email, phone, message, replied, date
admins
Name, email, password hash, role
admin_logs
Admin, action, item, time
settings / pages
Homepage text, hero image, Privacy and Terms text
Non-functional requirements
• Mobile first: every page works on phones from 360 px wide.
• Speed: pages load in under 3 seconds on 4G; images compressed on upload.
• Security: HTTPS everywhere, captcha and rate limits on all public forms, file type and size checks on uploads, hashed admin passwords.
• Privacy: proof documents visible to admins only, never on public pages.
• Backups: daily database and file backups.
• SEO: card and business pages have proper titles and share previews; sitemap submitted to Google.
• Browsers: latest Chrome, Safari, Edge and Firefox.
Milestones and open questions
1.  Finalise details and design remaining screens.
2.  Set up hosting, database and test site; build backend and admin login.
3.  Build homepage and Feature 1 (Get Card).
4.  Build Feature 2 (List Business) and admin review.
5.  Build Feature 3 (Search) and the rest of the admin panel.
6.  Footer pages, emails/SMS, testing on mobile and desktop.
7.  Launch and add the first listings.
Open questions
[ ] Is the digital card free for everyone, or only for society members?
[ ] How should admin follow up on Physical card requests (call, WhatsApp, email)?
[ ] Which business categories go in the first list?
[ ] Can one person create more than one card, and how do they edit a card later without login?
[ ] Which business proof documents are accepted?