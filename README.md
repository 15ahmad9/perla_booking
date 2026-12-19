# Perla Platform — PHP & MySQL
English-language graduation-project starter for women's salons and beauty clinics.

## XAMPP setup
1. Copy the salon_booking folder to C:\xampp\htdocs\.
2. Start Apache and MySQL. Use PHP 8.1+ with PDO MySQL and fileinfo.
3. Import sql/database.sql in phpMyAdmin. This creates a separate perla_booking database; do not import over existing data. The SQL is intended for a fresh database.
4. Default local DB configuration: root, empty password, 127.0.0.1. Change environment settings DB_HOST, DB_NAME, DB_USER, DB_PASSWORD or config/db.php if needed.
5. In the XAMPP shell run:
   cd C:\xampp\htdocs\salon_booking
   C:\xampp\php\php.exe sql\create_admin.php admin@example.com "Choose-A-Unique-Password"
6. Open http://localhost/salon_booking/. Register a customer via the website. As admin, create a provider account, then a salon or clinic assigned to that provider, then services.

## Features
- Public discovery, filtered salon/clinic services, registration, login with return URL, account/profile, appointment requests and contact messages.
- Admin management for users, salons, services, appointments and messages. Providers only manage their own services and appointments.
- All booking creation/edit paths use booking_save() in includes/functions.php. Customer row locking serializes simultaneous booking attempts. Pending/confirmed appointments cannot overlap for the same customer and salon; timing uses service duration. Cancelled/completed bookings do not block future slots. This is a deterministic integrity rule, not AI. Salon capacity and employee scheduling are not implemented.
- Recommendation prototype in includes/recommendations.php: content-based ranking, using booking category affinity and service popularity for cold start. No external AI API, no trained model, no medical advice.
- Role checks, prepared PDO statements, CSRF tokens, password hashing, upload MIME validation.
- No default admin credentials are shipped. Public signup always creates customer role. Deleting records with dependent records is blocked by foreign keys.
- Images can be uploaded by an administrator. The home hero uses CSS artwork until a licensed salon.jpg is supplied.

## Manual acceptance checklist
- Register, sign in, edit profile, verify name updates.
- Create provider, salon, and two 30-minute services. Verify provider only sees assigned services.
- Customer books 10:00, then attempts 10:15 at same salon: rejected. 10:30: allowed (assuming future date and opening hours).
- Cancel first booking, then retry 10:00: allowed.
- Another customer can request same time (staff capacity is not modeled).
- Try provider URL while signed in as customer: 403. Try another provider's booking ID: 404.
- Submit contact message and verify administrator can see and delete it.
- Check responsive navigation on phone.
- Verify recommendations after confirmed/completed appointments.

Original archive could not be retrieved; this is an independent starter, not a migration of existing production data. PHP/MySQL runtime was unavailable during generation, so execute the manual checks locally before deploying.

## Perla visual refresh
- Full-screen homepage, shared footer and public page styling.
- Category and service cards, appointment summary, account and profile pages, authentication and contact forms.
- Shared Admin/Provider dashboard, active sidebar navigation, record tables, forms and booking status indicators.
- Existing database schema, authentication, booking rules and routes are retained. No migration is required for this visual update.

## Create a salon and provider account
In Admin → Salons & Clinics → Add Salon, enter the location details and the
new provider's first name, last name, unique email and password. Saving
creates the provider in users with role=provider and links salons.provider_id
to the new user's ID in one database transaction. The provider can sign in
with the entered email and password. Phone, date of birth and city can be
completed later in the provider profile.
Existing salons and Edit Salon retain their original provider selection.
No database migration is required.
